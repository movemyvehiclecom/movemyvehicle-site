#!/usr/bin/env python3
"""Publishes the day's Instagram posts written by the instagram-daily skill.

For the oldest data/social/posts/<date>.json (date <= today) that is not fully published:
  1. image: fills template.html, screenshots it with headless Chrome (1080x1350), converts to JPEG
  2. video: HeyGen talking-presenter video (9:16) from script_tts, then ffmpeg adds an
     "AI presenter" label and the phone/website bar
  3. uploads both to https://movemyvehicle.in/social/ over FTPS (Instagram needs public URLs)
  4. posts the image and the Reel through the Instagram Graph API
Progress is written back into the post file after every step, so a failed run never pays
HeyGen twice and never posts twice. Runs in GitHub Actions (.github/workflows/social.yml).

Secrets (environment): HEYGEN_API_KEY, IG_USER_ID, IG_ACCESS_TOKEN, optional IG_API_BASE,
FTP_HOST/FTP_USER/FTP_PASS. None of them is ever written to a file or printed.
Usage: publish.py [--dry-run]
"""
import json, os, re, sys, time, glob, html, shutil, subprocess, tempfile, argparse, io, urllib.parse

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
HERE = os.path.dirname(os.path.abspath(__file__))
POSTS = os.path.join(ROOT, "data/social/posts")
LOG = os.path.join(ROOT, "data/social/log.md")
CFG = json.load(open(os.path.join(HERE, "config.json")))
SITE = "https://movemyvehicle.in"
sys.path.insert(0, os.path.join(ROOT, ".claude/seo-agent"))


def log(msg):
    print(msg, flush=True)


def curl(args, data=None):
    """curl wrapper; secrets go in headers/form fields, never on a printed line."""
    cmd = ["curl", "-sS", "--max-time", "120"] + args
    r = subprocess.run(cmd, input=data, capture_output=True, text=True)
    if r.returncode != 0:
        raise RuntimeError("request failed: " + r.stderr.strip()[:300])
    return r.stdout


def jget(url, headers=()):
    args = []
    for h in headers:
        args += ["-H", h]
    return json.loads(curl(args + [url]))


# ------------------------------------------------------------------ HeyGen
def heygen_headers():
    return ["X-Api-Key: " + os.environ["HEYGEN_API_KEY"], "Content-Type: application/json"]


def heygen_choose():
    """Avatar + voice per presenter/language: config.json values if set, else picked once and saved."""
    path = os.path.join(ROOT, "data/social/heygen-choice.json")
    choice = json.load(open(path)) if os.path.exists(path) else {}
    for who in ("female", "male"):
        c = CFG["presenters"][who]
        if c.get("avatar_id"):
            choice.setdefault(who, {})["avatar_id"] = c["avatar_id"]
        for lang in ("english", "hinglish"):
            if c.get("voice_" + lang):
                choice.setdefault(who, {})["voice_" + lang] = c["voice_" + lang]
    need = any(not choice.get(w, {}).get(k) for w in ("female", "male") for k in ("avatar_id", "voice_english", "voice_hinglish"))
    if need:
        av = jget("https://api.heygen.com/v2/avatars", heygen_headers())["data"]["avatars"]
        vo = jget("https://api.heygen.com/v2/voices", heygen_headers())["data"]["voices"]
        for who in ("female", "male"):
            ch = choice.setdefault(who, {})
            if not ch.get("avatar_id"):
                # prefer a business-looking avatar of that gender
                cands = [a for a in av if (a.get("gender") or "").lower() == who]
                cands.sort(key=lambda a: (0 if re.search(r"office|business|suit|professional|casual", (a.get("avatar_name") or ""), re.I) else 1, a.get("avatar_name") or ""))
                if cands:
                    ch["avatar_id"], ch["avatar_name"] = cands[0]["avatar_id"], cands[0].get("avatar_name", "")
            for lang, want in (("english", r"english"), ("hinglish", r"hindi")):
                if not ch.get("voice_" + lang):
                    vs = [v for v in vo if re.search(want, v.get("language") or "", re.I) and (v.get("gender") or "").lower() == who]
                    vs.sort(key=lambda v: (0 if re.search(r"india", (v.get("language") or "") + (v.get("name") or ""), re.I) else 1, v.get("name") or ""))
                    if vs:
                        ch["voice_" + lang], ch["voice_" + lang + "_name"] = vs[0]["voice_id"], vs[0].get("name", "")
        json.dump(choice, open(path, "w"), indent=2)
    return choice


def heygen_video(post, st):
    v = st.setdefault("video", {})
    if not v.get("heygen_id"):
        ch = heygen_choose()[post["presenter"]]
        body = {"video_inputs": [{
                    "character": {"type": "avatar", "avatar_id": ch["avatar_id"], "avatar_style": "normal"},
                    "voice": {"type": "text", "input_text": post["video"]["script_tts"], "voice_id": ch["voice_" + post["lang"]]},
                    "background": {"type": "image", "url": SITE + "/assets/img/" + post["video"].get("background", "hero-truck.jpg")}}],
                "dimension": {"width": 720, "height": 1280}}
        args = ["-X", "POST"]
        for h in heygen_headers():
            args += ["-H", h]
        r = json.loads(curl(args + ["--data-binary", "@-", "https://api.heygen.com/v2/video/generate"], json.dumps(body)))
        if r.get("error") or not (r.get("data") or {}).get("video_id"):
            raise RuntimeError("HeyGen refused the video: " + json.dumps(r.get("error"))[:300])
        v["heygen_id"] = r["data"]["video_id"]
        save(post, st)
        log("HeyGen video started")
    for _ in range(90):  # up to 45 minutes
        r = jget("https://api.heygen.com/v1/video_status.get?video_id=" + v["heygen_id"], heygen_headers())["data"]
        if r.get("status") == "completed":
            return r["video_url"]
        if r.get("status") == "failed":
            v.pop("heygen_id", None)
            save(post, st)
            raise RuntimeError("HeyGen video failed: " + json.dumps(r.get("error"))[:300])
        time.sleep(30)
    raise RuntimeError("HeyGen video not ready after 45 minutes; the next run continues")


# ------------------------------------------------------------------ media
OVERLAY = """<!DOCTYPE html><html><head><meta charset="utf-8"><style>
*{margin:0;padding:0;box-sizing:border-box} html,body{width:720px;height:1280px;background:transparent;overflow:hidden;
font-family:"Noto Sans","DejaVu Sans",Arial,sans-serif}
.ai{position:absolute;top:40px;left:28px;background:rgba(0,0,0,.5);color:#fff;font-size:24px;font-weight:700;padding:8px 16px;border-radius:24px}
.bar{position:absolute;left:0;right:0;bottom:0;height:110px;background:#f7931e;color:#10213a;display:flex;align-items:center;
justify-content:center;font-size:34px;font-weight:800}
</style></head><body><div class="ai">AI presenter · Move My Vehicle</div><div class="bar">Call {{PHONE}} · movemyvehicle.in</div></body></html>"""


def brand_video(src_url, out):
    """Adds the 'AI presenter' label and the phone/website bar (an overlay drawn by Chrome, so any ffmpeg build works)."""
    raw = out + ".raw.mp4"
    curl(["-f", "-L", "-o", raw, src_url])
    work = os.path.dirname(out)
    page = os.path.join(work, "overlay.html")
    open(page, "w", encoding="utf-8").write(OVERLAY.replace("{{PHONE}}", html.escape(CFG["phone_display"])))
    png = os.path.join(work, "overlay.png")
    subprocess.run([chrome(), "--headless=new", "--no-sandbox", "--disable-gpu", "--hide-scrollbars", "--force-device-scale-factor=1",
                    "--default-background-color=00000000", "--window-size=720,1280", "--screenshot=" + png, "file://" + page],
                   check=True, capture_output=True)
    subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-i", raw, "-i", png, "-filter_complex",
                    "[1:v][0:v]scale2ref=w=iw:h=ih[ov][base];[base][ov]overlay=0:0",
                    "-c:v", "libx264", "-preset", "veryfast", "-crf", "23", "-pix_fmt", "yuv420p", "-c:a", "aac", "-b:a", "128k",
                    "-movflags", "+faststart", out], check=True)
    os.remove(raw)


def chrome():
    for c in ("google-chrome", "chromium", "chromium-browser", "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"):
        if shutil.which(c) or os.path.exists(c):
            return c
    raise RuntimeError("no Chrome found")


def render_image(post, out, work):
    im = post["image"]
    photo = os.path.join(work, "photo" + os.path.splitext(im.get("photo", "gallery-truck-1.jpg"))[1])
    curl(["-f", "-L", "-o", photo, SITE + "/assets/img/" + im.get("photo", "gallery-truck-1.jpg")])
    logo = os.path.join(work, "logo.png")
    curl(["-f", "-L", "-o", logo, SITE + "/assets/img/logo-large.png"])
    t = open(os.path.join(HERE, "template.html"), encoding="utf-8").read()
    e = lambda s: html.escape(s or "")
    t = (t.replace("{{PHOTO}}", "file://" + photo).replace("{{LOGO}}", "file://" + logo).replace("{{TAG}}", e(im.get("tag", "Move My Vehicle")))
          .replace("{{HEADLINE}}", e(im["headline"])).replace("{{SUB}}", e(im.get("sub", ""))).replace("{{PHONE}}", e(CFG["phone_display"]))
          .replace("{{POINTS}}", "".join(f"<li>{e(p)}</li>" for p in im.get("points", [])[:3])))
    page = os.path.join(work, "post.html")
    open(page, "w", encoding="utf-8").write(t)
    png = os.path.join(work, "post.png")
    subprocess.run([chrome(), "--headless=new", "--no-sandbox", "--disable-gpu", "--hide-scrollbars", "--force-device-scale-factor=1",
                    "--allow-file-access-from-files", "--window-size=1080,1350", "--virtual-time-budget=4000",
                    "--screenshot=" + png, "file://" + page], check=True, capture_output=True)
    subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-i", png, "-q:v", "2", out], check=True)


def upload(local, name):
    import deploy  # FTPS helpers (Hostinger certificate check)
    data = open(local, "rb").read()
    path = "social/" + name
    for attempt in range(1, 5):
        try:
            f = deploy.connect()
            try:
                f.mkd("/social")
            except Exception:
                pass
            f.storbinary("STOR /" + path + ".uploading", io.BytesIO(data))
            if f.size("/" + path + ".uploading") != len(data):
                raise IOError("size mismatch")
            try:
                f.delete("/" + path)
            except Exception:
                pass
            f.rename("/" + path + ".uploading", "/" + path)
            f.quit()
            break
        except Exception as e:
            log(f"upload attempt {attempt} failed: {type(e).__name__}")
            time.sleep(5 * attempt)
    else:
        raise RuntimeError("upload failed")
    url = f"{SITE}/{path}"
    for _ in range(10):
        if subprocess.run(["curl", "-sf", "-o", "/dev/null", "-r", "0-99", url]).returncode == 0:
            return url
        time.sleep(6)
    raise RuntimeError("uploaded file is not reachable")


# ------------------------------------------------------------------ Instagram
def ig(path, params=None, method="POST"):
    base = os.environ.get("IG_API_BASE") or "https://graph.facebook.com/v21.0"
    args = ["-X", method]
    form = dict(params or {})
    form["access_token"] = os.environ["IG_ACCESS_TOKEN"]
    if method == "GET":
        url = f"{base}/{path}?" + urllib.parse.urlencode(form)
        out = curl([url])  # the token is only in this process's arguments, never logged
    else:
        for k, v in form.items():
            args += ["--form-string", f"{k}={v}"]
        out = curl(args + [f"{base}/{path}"])
    r = json.loads(out)
    if "error" in r:
        raise RuntimeError("Instagram: " + (r["error"].get("message") or "error")[:300])
    return r


def ig_publish(kind, url, caption):
    uid = os.environ["IG_USER_ID"]
    p = {"caption": caption}
    if kind == "image":
        p["image_url"] = url
    else:
        p.update({"media_type": "REELS", "video_url": url, "share_to_feed": "true"})
    cid = ig(f"{uid}/media", p)["id"]
    for _ in range(60):
        s = ig(cid, {"fields": "status_code"}, "GET").get("status_code")
        if s in (None, "FINISHED"):
            break
        if s in ("ERROR", "EXPIRED"):
            raise RuntimeError(f"Instagram could not process the {kind}: {s}")
        time.sleep(10)
    mid = ig(f"{uid}/media_publish", {"creation_id": cid})["id"]
    link = ig(mid, {"fields": "permalink"}, "GET").get("permalink", "")
    return mid, link


def caption(part, post):
    c = part["caption"].strip()
    tags = " ".join("#" + re.sub(r"[^A-Za-z0-9_]", "", t.lstrip("#")) for t in part.get("hashtags", [])[:12])
    if part is post["video"] and "AI" not in c:
        c += "\n\n🤖 AI presenter"
    c += f"\n\n📞 {CFG['phone_display']} · movemyvehicle.in"
    return (c + "\n\n" + tags).strip()[:2150]


# ------------------------------------------------------------------ main
def save(post, st):
    post["status"] = st
    json.dump(post, open(post["_path"], "w", encoding="utf-8"), indent=2, ensure_ascii=False)


def pending(any_date=False):
    today = "9999" if any_date else time.strftime("%Y-%m-%d")
    for p in sorted(glob.glob(os.path.join(POSTS, "*.json"))):
        post = json.load(open(p, encoding="utf-8"))
        st = post.get("status", {})
        if post.get("date", "") <= today and not (st.get("image", {}).get("ig_id") and st.get("video", {}).get("ig_id")):
            post["_path"] = p
            return post
    return None


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--dry-run", action="store_true", help="render the image only, no HeyGen, upload or posting")
    a = ap.parse_args()
    post = pending(a.dry_run)
    if not post:
        log("nothing to publish")
        return
    st = post.get("status", {})
    date = post["date"]
    log(f"publishing {date}: {post.get('topic', '')}")
    work = tempfile.mkdtemp()
    errors = []
    lines = []
    # image post
    try:
        im = st.setdefault("image", {})
        if not im.get("ig_id"):
            if not im.get("url"):
                jpg = os.path.join(work, f"{date}-post.jpg")
                render_image(post, jpg, work)
                if a.dry_run:
                    shutil.copy(jpg, os.path.join(ROOT, f"data/social/{date}-preview.jpg"))
                    log("dry run: image rendered to data/social/" + f"{date}-preview.jpg")
                    return
                im["url"] = upload(jpg, f"{date}-post.jpg"); save(post, st)
            im["ig_id"], im["permalink"] = ig_publish("image", im["url"], caption(post["image"], post)); save(post, st)
            lines.append(f"image posted {im['permalink']}")
    except Exception as e:
        errors.append(f"image: {e}")
    # video Reel
    try:
        vd = st.setdefault("video", {})
        if not vd.get("ig_id"):
            if not vd.get("url"):
                src = heygen_video(post, st)
                mp4 = os.path.join(work, f"{date}-reel.mp4")
                brand_video(src, mp4)
                vd["url"] = upload(mp4, f"{date}-reel.mp4"); save(post, st)
            vd["ig_id"], vd["permalink"] = ig_publish("video", vd["url"], caption(post["video"], post)); save(post, st)
            lines.append(f"reel posted {vd['permalink']}")
    except Exception as e:
        errors.append(f"video: {e}")
    st["last_try"] = time.strftime("%Y-%m-%d %H:%M UTC", time.gmtime())
    st["errors"] = errors
    save(post, st)
    with open(LOG, "a", encoding="utf-8") as f:
        f.write(f"- {date} | {post.get('lang')} | {post.get('presenter')} | {post.get('topic', '')} | "
                + ("; ".join(lines) or "nothing posted") + ("" if not errors else " | ERRORS: " + "; ".join(errors)) + "\n")
    for l in lines + errors:
        log(l)
    if errors:
        print("::warning::" + " | ".join(errors))


if __name__ == "__main__":
    main()
