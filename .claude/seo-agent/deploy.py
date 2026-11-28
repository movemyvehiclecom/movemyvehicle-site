#!/usr/bin/env python3
"""Verified, rollback-safe deploy of the SEO agent's files to movemyvehicle.in.

Only files in ALLOW are ever uploaded. Steps:
 1. Local checks: php -l on every file, render every city page, every blog post and the sitemap.
 2. For each file whose bytes differ from the server: back up the server copy, upload to a temp
    name in 2 KB chunks with re-download verification, then rename onto the real name.
 3. Live checks: every city/blog URL in the live sitemap must answer 200 with a full page.
 4. Any failure after upload -> restore all backed-up files and exit non-zero.
Runs from GitHub Actions (repository secrets FTP_HOST/FTP_USER/FTP_PASS) or from the Mac (.vscode/sftp.json).
FTP gotchas (see memory ftp-deploy): EPSV via AF_INET6 set after connect(); large uploads corrupt
silently; server drops connections mid-upload.
"""
import ftplib, io, json, os, re, socket, ssl, subprocess, sys, time, urllib.request

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
# New dependencies first: city.php requires route-pages-data.php and route.php.
ALLOW = ["partials/page-cache.php", "partials/route-pages-data.php", "route.php", "partials/haryana-data.php", "partials/locations-data.php", "partials/blog-data.php",
         "city.php", "blog-post.php", "blog.php", "sitemap.php",
         "partials/nav.php", "assets/css/header-3d.css", "partials/vehicle-icons.php", "assets/css/hiw-3d.css"]  # site header (owner-requested design fixes)
# IndexNow (Bing, Yandex, Seznam…): the key file is public by design and lives in the site root.
_KEYFILE = os.path.join(ROOT, ".claude/seo-agent/indexnow.key")
INDEXNOW_KEY = open(_KEYFILE).read().strip() if os.path.exists(_KEYFILE) else ""
if INDEXNOW_KEY:
    ALLOW.append(INDEXNOW_KEY + ".txt")
CHUNK = 2048
BASE = "https://movemyvehicle.in"


def log(*a):
    print(time.strftime("%H:%M:%S"), *a, flush=True)


def php(code):
    r = subprocess.run(["php", "-r", code], cwd=ROOT, capture_output=True, text=True, timeout=60)
    return r.returncode, r.stdout + r.stderr


def page_ok(html):
    return "</html>" in html and not re.search(r"(Fatal error|Parse error|Warning:|Deprecated:|Notice:)", html)


def local_checks():
    for f in ALLOW:
        r = subprocess.run(["php", "-l", f], cwd=ROOT, capture_output=True, text=True)
        if r.returncode != 0:
            return f"php -l failed: {f}: {r.stdout}{r.stderr}"
    _, out = php('include "config.php"; include "partials/locations-data.php"; include "partials/blog-data.php";'
                 'include "partials/route-pages-data.php";'
                 'echo json_encode(["c"=>array_merge(array_keys($locations), array_keys($locCities), array_keys($routePages)),'
                 '"b"=>array_column($blogPosts,"slug")]);')
    try:
        slugs = json.loads(out.strip().splitlines()[-1])
    except Exception:
        return "could not list slugs: " + out[:500]
    for s in slugs["c"]:
        _, html = php(f'$_GET["slug"]="{s}"; $_SERVER["REQUEST_URI"]="/packers-and-movers-{s}"; include "city.php";')
        if not page_ok(html) or html.count("<h1") != 1:
            return f"city render failed: {s}"
        for block in re.findall(r'<script type="application/ld\+json">(.*?)</script>', html, re.S):
            try:
                json.loads(block)
            except Exception:
                return f"bad JSON-LD on city {s}"
    for s in slugs["b"]:
        _, html = php(f'$_GET["slug"]="{s}"; $_SERVER["REQUEST_URI"]="/blog/{s}"; include "blog-post.php";')
        if not page_ok(html):
            return f"blog render failed: {s}"
    _, xml = php('include "sitemap.php";')
    if "</urlset>" not in xml:
        return "sitemap render failed"
    return None


def ftp_config():
    """Mac: .vscode/sftp.json. GitHub Actions: FTP_HOST / FTP_USER / FTP_PASS repository secrets."""
    path = os.path.join(ROOT, ".vscode/sftp.json")
    if os.path.exists(path):
        return json.load(open(path))
    return {"host": os.environ["FTP_HOST"], "port": int(os.environ.get("FTP_PORT") or 21),
            "username": os.environ["FTP_USER"], "password": os.environ["FTP_PASS"]}


def connect():
    # Explicit FTPS: the password and every file travel encrypted. The server is
    # reached by IP, so the hostname check is done by hand: the certificate chain
    # must verify against the macOS CA bundle and be Hostinger's (*.hstgr.io).
    cfg = ftp_config()
    ca = "/etc/ssl/cert.pem" if os.path.exists("/etc/ssl/cert.pem") else None  # macOS bundle; Linux uses the system default
    ctx = ssl.create_default_context(cafile=ca)
    ctx.check_hostname = False
    ctx.verify_mode = ssl.CERT_REQUIRED
    f = ftplib.FTP_TLS(context=ctx)
    f.connect(cfg["host"], cfg.get("port", 21), timeout=60)
    f.af = socket.AF_INET6  # force EPSV (server answers PASV with 229); must be after connect()
    f.auth()
    names = [v for k, v in f.sock.getpeercert().get("subjectAltName", ()) if k == "DNS"]
    if not any(n in ("hstgr.io", "*.hstgr.io") for n in names):
        f.close()
        raise ssl.SSLError("FTP server certificate is not Hostinger's: " + ", ".join(names))
    f.login(cfg["username"], cfg["password"])
    f.prot_p()
    return f


def secrets():
    """Every secret this site has, so none of them can ever be uploaded inside a page."""
    out = []
    try:
        out.append(json.load(open(os.path.join(ROOT, ".vscode/sftp.json"))).get("password", ""))
    except Exception:
        pass
    out += [os.environ.get(k, "") for k in ("FTP_PASS", "RAZORPAY_KEY_SECRET")]
    env = os.path.join(ROOT, ".env")
    if os.path.exists(env):
        for line in open(env, encoding="utf-8", errors="ignore"):
            if "=" in line and not line.lstrip().startswith("#"):
                out.append(line.split("=", 1)[1].strip().strip("\"'"))
    cfgp = os.path.join(ROOT, "config.php")
    cfg = open(cfgp, encoding="utf-8", errors="ignore").read() if os.path.exists(cfgp) else ""
    out += re.findall(r"define\('[A-Z_]*(?:HASH|SECRET|KEY|PASS)[A-Z_]*',\s*'([^']+)'", cfg)
    return [x for x in out if len(x) >= 8]


def secret_leak():
    found = secrets()
    for p in ALLOW:
        data = open(os.path.join(ROOT, p), encoding="utf-8", errors="ignore").read()
        if any(x in data for x in found):
            return p
        if re.search(r"rzp_(live|test)_[A-Za-z0-9]{8,}|-----BEGIN [A-Z ]*PRIVATE KEY", data):
            return p
    return None


def download(f, path):
    buf = io.BytesIO()
    try:
        f.retrbinary("RETR /" + path, buf.write)
    except ftplib.error_perm:
        return None
    return buf.getvalue()


def upload_verified(path, data):
    """Upload with chunk verification; retry on dropped connections."""
    tmp = "/" + path + ".uploading"
    for attempt in range(1, 6):
        try:
            f = connect()
            try:
                f.delete(tmp)
            except ftplib.error_perm:
                pass
            for i in range(0, len(data), CHUNK):
                f.storbinary("APPE " + tmp, io.BytesIO(data[i:i + CHUNK]))
                got = io.BytesIO()
                f.retrbinary("RETR " + tmp, got.write)
                if got.getvalue() != data[:i + CHUNK]:
                    raise IOError(f"chunk mismatch at {i}")
            f.rename(tmp, "/" + path)
            if download(f, path) != data:
                raise IOError("final compare failed")
            f.quit()
            return True
        except (EOFError, OSError, ftplib.Error) as e:
            log(f"  upload {path} attempt {attempt} failed: {e}")
            time.sleep(5 * attempt)
    return False


def fetch(u):
    # curl uses the system certificates (python's urllib has none under launchd on macOS)
    r = subprocess.run(["curl", "-sS", "-f", "--max-time", "30", "-A", "mmv-deploy-check", u], capture_output=True, text=True)
    if r.returncode != 0:
        raise IOError(r.stderr.strip() or f"curl exit {r.returncode}")
    return r.stdout


def live_checks():
    try:
        sm = fetch(BASE + "/sitemap.xml")
    except Exception as e:
        return f"sitemap fetch failed: {e}"
    urls = [u for u in re.findall(r"<loc>(.*?)</loc>", sm) if "/packers-and-movers-" in u or "/blog" in u]
    urls.append(BASE + "/")
    for u in urls:
        for attempt in range(3):
            try:
                html = fetch(u)
                if page_ok(html):
                    break
                err = "bad page"
            except Exception as e:
                err = str(e)
            time.sleep(3)
        else:
            return f"live check failed: {u}: {err}"
    log(f"live checks ok: {len(urls)} URLs")
    return None


def main():
    err = local_checks()
    if err:
        log("ABORT before upload:", err)
        return 2
    log("local checks ok")
    leak = secret_leak()
    if leak:
        log("ABORT before upload: a password or secret key was found in", leak)
        return 5
    try:
        f = connect()
    except Exception as e:
        have = {k: bool(os.environ.get(k)) for k in ("FTP_HOST", "FTP_USER", "FTP_PASS")}
        msg = f"FTP connect failed: {type(e).__name__}: {str(e)[:200]} (secrets set: {have})"
        try:  # safe diagnostics: a short fingerprint of the host (never the value) and which ports answer
            import hashlib
            h = ftp_config()["host"].strip()
            ports = {}
            for p in (21, 990, 22, 65002, 443):
                try:
                    socket.create_connection((h, p), timeout=8).close(); ports[p] = "open"
                except Exception as pe:
                    ports[p] = type(pe).__name__
            msg += f" host#{hashlib.sha256(h.encode()).hexdigest()[:8]} len{len(h)} ports {ports}"
        except Exception:
            pass
        log(msg)
        if os.environ.get("GITHUB_ACTIONS"):
            print("::error::" + msg, flush=True)  # shows in the run summary without a login
        return 6
    changed, backups = [], {}
    for p in ALLOW:
        local = open(os.path.join(ROOT, p), "rb").read()
        remote = download(f, p)
        if remote != local:
            changed.append(p)
            backups[p] = remote
    f.quit()
    if not changed:
        log("nothing to deploy")
        return 0
    os.makedirs(os.path.join(ROOT, ".claude/seo-agent/backups"), exist_ok=True)
    stamp = time.strftime("%Y%m%d-%H%M%S")
    for p, b in backups.items():
        if b is not None:
            open(os.path.join(ROOT, ".claude/seo-agent/backups", stamp + "_" + p.replace("/", "__")), "wb").write(b)
    log("deploying:", ", ".join(changed))
    done = []
    for p in changed:
        if not upload_verified(p, open(os.path.join(ROOT, p), "rb").read()):
            log("upload failed:", p)
            rollback(done, backups)
            return 3
        done.append(p)
        log("  uploaded", p)
    purge_page_cache()
    err = live_checks()
    if err:
        log("LIVE CHECK FAILED:", err)
        rollback(done, backups)
        purge_page_cache()
        return 4
    log("deploy ok")
    indexnow_ping()
    return 0


def indexnow_ping():
    """Tell IndexNow search engines that the site's pages changed. Best-effort: never fails a deploy."""
    if not INDEXNOW_KEY:
        return
    try:
        urls = re.findall(r"<loc>(.*?)</loc>", fetch(BASE + "/sitemap.xml"))[:10000]
        body = json.dumps({"host": "movemyvehicle.in", "key": INDEXNOW_KEY,
                           "keyLocation": BASE + "/" + INDEXNOW_KEY + ".txt", "urlList": urls})
        r = subprocess.run(["curl", "-sS", "-o", "/dev/null", "-w", "%{http_code}", "--max-time", "30",
                            "-H", "Content-Type: application/json; charset=utf-8", "--data-binary", body,
                            "https://api.indexnow.org/indexnow"], capture_output=True, text=True)
        log(f"IndexNow: submitted {len(urls)} URLs, HTTP {r.stdout or r.stderr.strip()}")
    except Exception as e:
        log("IndexNow ping skipped:", e)


def purge_page_cache():
    """Empty /pc (saved page copies) so every page is rebuilt from the files just uploaded."""
    for attempt in range(3):
        try:
            f = connect()
            try:
                names = f.nlst("/pc")
            except ftplib.all_errors:
                names = []  # no /pc folder yet: nothing cached
            n = 0
            for name in names:
                base = name.rsplit("/", 1)[-1]
                if base.endswith(".html") or (base.startswith(".") and base not in (".", "..", ".htaccess")):
                    try:
                        f.delete("/pc/" + base); n += 1
                    except ftplib.all_errors:
                        pass
            f.quit()
            log(f"page cache purged: {n} files")
            return True
        except Exception as e:
            log(f"page cache purge attempt {attempt + 1} failed: {e}")
            time.sleep(5)
    return False


def rollback(done, backups):
    for p in done:
        if backups.get(p) is not None:
            ok = upload_verified(p, backups[p])
            log("  rolled back", p, "ok" if ok else "FAILED")


if __name__ == "__main__":
    sys.exit(main())
