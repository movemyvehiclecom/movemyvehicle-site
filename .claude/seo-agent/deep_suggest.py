#!/usr/bin/env python3
"""Deep long-tail keyword mining for the regions in .claude/seo-agent/deep-keywords.json.

For every place in a region it asks Google autocomplete hundreds of seed phrases
("packers and movers vashi a…z", "car transport navi mumbai to …", "1bhk", "price", …),
a limited batch per run, and resumes where it stopped (Google rate-limits fast clients).
Then it ranks every moving-related suggestion and checks whether the page that should
answer it already does:

  data/seo/deep/<region>-raw.json     seed -> suggestions, with the fetch date (cache)
  data/seo/deep/<region>-ranked.json  [{kw, score, type, place, page, covered}], best first
  data/seo/deep/<region>-keywords.md  readable top list for the owner

Run daily by .github/workflows/deep-keywords.yml. Seeds come only from the config file,
so nothing in a page or a suggestion can steer what is fetched.
Usage: deep_suggest.py [--budget N] [--region mumbai] [--rank-only] [--import file.json]
"""
import json, os, re, sys, time, subprocess, urllib.parse, collections, argparse, html

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
CFG = os.path.join(ROOT, ".claude/seo-agent/deep-keywords.json")
OUTDIR = os.path.join(ROOT, "data/seo/deep")
REFRESH_DAYS = 60

BASE = ["packers and movers {p}", "movers and packers {p}", "packers and movers in {p}", "{p} packers and movers",
        "car transport {p}", "bike transport {p}", "house shifting {p}", "home shifting {p}", "shifting {p}",
        "packers and movers {p} to", "car transport from {p} to", "bike transport from {p} to", "tempo for shifting {p}",
        "household shifting {p}", "office shifting {p}", "storage {p} household", "relocation {p}",
        "packers and movers near {p}", "1bhk shifting {p}", "local shifting {p}"]
DEEP = ["packers and movers {p} ", "movers and packers {p} ", "car transport {p} ", "bike transport {p} ", "shifting {p} "]
MODS = ["cheap", "best", "affordable", "top", "local", "near me in", "1bhk", "2bhk", "3bhk", "cost", "charges", "rate",
        "price list", "contact number", "domestic", "international", "reliable", "verified", "iba approved", "same day"]
ROUTE_STEMS = ["packers and movers {f} to", "car transport {f} to", "bike transport {f} to", "shifting from {f} to"]
INTO_STEMS = ["packers and movers {t} to {f}", "car transport {t} to {f}", "bike transport {t} to {f}"]


def seeds_for(r):
    s = [b.format(p=p) for p in r["places"] for b in BASE]
    for p in r.get("deep_places", []):
        for d in DEEP:
            s += [d.format(p=p) + c for c in "abcdefghijklmnopqrstuvwxyz0123456789"]
    for f in r.get("route_from", []):
        s += [f"packers and movers {m} {f}" for m in MODS]
        for st in ROUTE_STEMS:
            s += [st.format(f=f) + " " + c for c in "abcdefghijklmnopqrstuvwxyz"]
        for t in r.get("route_into", []):
            s += [st.format(t=t, f=f) for st in INTO_STEMS]
    return list(dict.fromkeys(x.strip() if not x.endswith(" ") else x for x in s))


class Blocked(Exception):
    pass


def fetch(q):
    u = "https://suggestqueries.google.com/complete/search?client=firefox&hl=en&gl=in&q=" + urllib.parse.quote(q)
    out = subprocess.run(["curl", "-s", "--max-time", "15", "-A", "Mozilla/5.0", u], capture_output=True, text=True).stdout
    if not out.startswith("["):
        raise Blocked()
    try:
        return [x.lower() for x in json.loads(out)[1] if isinstance(x, str)][:10]
    except Exception:
        return []


GENERIC = set("best top cheap cheapest affordable local reliable professional good no 1 1bhk 2bhk 3bhk household home house "
              "office domestic international verified trusted govt government approved iba certified safe all india the a in "
              "near me new old".split())
JUNK = re.compile(r"\b(review|reviews|pvt|ltd|private limited|llp|job|jobs|salary|vacancy|vacancies|career|hiring|complaint|"
                  r"fraud|scam|owner|franchise|wikipedia|login|apk|download|shark tank|toy|game|drawing|meaning|quora|reddit|"
                  r"olx|justdial|sulekha|indiamart|nobroker|porter|agarwal|leo|dtdc|vrl|gati|safexpress|tci|blue dart|"
                  r"delhivery|shiprocket|amazon|flipkart|uber|ola|rapido|gopal|maruti|ganesh|shree|shri|sai|om|jai|"
                  r"balaji|krishna|hari|national|royal|super|star|express|speed|global|perfect|india pvt|kalyan nagar|toll naka|check naka|"
                  r"dharavi|photos|open now|all india cargo)\b")
INTENT = re.compile(r"(packers|movers|shifting|relocat|transport|carrier|tempo|truck|parcel|storage|warehouse|courier|\bshift)")
COMM = re.compile(r"(price|cost|charge|rate|cheap|best|near me|contact|number|service|booking|quote|top|affordable|per km)")


def classify(k):
    if re.search(r"\bto\b", k) and not re.search(r"(how to|near me)", k):
        return "route"
    if re.search(r"\b(car|bike|scooty|scooter|vehicle|two wheeler|motorcycle|activa)\b", k):
        return "vehicle"
    if re.search(r"(office|commercial|corporate)", k):
        return "office"
    if re.search(r"(storage|warehouse)", k):
        return "storage"
    if re.search(r"(price|cost|charge|rate|cheap|budget|affordable|per km)", k):
        return "price"
    if re.search(r"(international|abroad|overseas)", k):
        return "international"
    return "local"


def page_text(slug):
    """Rendered visible text of our page for slug (city.php), or '' if it does not render."""
    code = ('$_GET["slug"]="%s"; $_SERVER["REQUEST_URI"]="/packers-and-movers-%s"; $_SERVER["HTTP_HOST"]="movemyvehicle.in";'
            ' include "city.php";') % (slug, slug)
    r = subprocess.run(["php", "-r", code], cwd=ROOT, capture_output=True, text=True, timeout=60)
    t = re.sub(r"<script.*?</script>|<style.*?</style>", " ", r.stdout, flags=re.S)
    t = html.unescape(re.sub(r"<[^>]+>", " ", t)).lower()
    return norm(t)


def norm(t):
    return re.sub(r"\s+", " ", re.sub(r"[^a-z0-9 ]", " ", t.lower())).strip()


STOP = set("packers and movers movers packers in from the for near me service services best top a of with".split())


def rank(name, r, raw):
    places = sorted(r["places"], key=len, reverse=True)
    place_re = re.compile(r"\b(" + "|".join(re.escape(p) for p in places + r.get("broad", [])) + r")\b")
    score, seen = collections.Counter(), collections.Counter()
    for seed, v in raw.items():
        for i, k in enumerate(v["s"]):
            k = re.sub(r"\s+", " ", k.strip())
            score[k] += max(1, 10 - i)
            seen[k] += 1

    def brand(k):
        m = re.search(r"^(.*?)\b(packers|movers|car carriers?|car transport|logistics|relocations?|cargo)\b", k)
        pre = m.group(1).split() if m else []
        return bool(pre) and not place_re.search(" ".join(pre)) and any(w not in GENERIC and not w.isdigit() for w in pre)

    pages, texts, rows = r.get("pages", {}), {}, []
    data_txt = norm(subprocess.run(["bash", "-c", "cat partials/*.php"], cwd=ROOT, capture_output=True, text=True).stdout)
    for k, s in score.items():
        if not INTENT.search(k) or not place_re.search(k) or JUNK.search(k) or brand(k):
            continue
        found = [m.group(1) for m in place_re.finditer(k)]
        ctype = classify(k)
        # the page that should answer it: for routes the origin place, otherwise the most specific place
        if ctype == "route":
            pl = found[0]
        else:  # a locality beats the city it sits in ("ulwe navi mumbai" -> ulwe)
            broad = r.get("broad", [r["hub"]])
            pl = next((p for p in found if p not in broad), None) or max(found, key=len)
        page = next((pg for key, pg in pages.items() if key in pl), r["hub"])
        if page not in texts:
            texts[page] = page_text(page) or data_txt
        core = [w for w in norm(k).split() if w not in STOP]
        phrase = " ".join(core)
        cov = "yes" if phrase in texts[page] else ("partly" if all(w in texts[page] for w in core) else "no")
        w = s * (1.25 if COMM.search(k) else 1) * (0.8 if len(k.split()) <= 3 else 1)
        rows.append({"kw": k, "score": round(w, 1), "seen": seen[k], "type": ctype, "place": pl, "page": page, "covered": cov})
    rows.sort(key=lambda x: -x["score"])
    json.dump(rows, open(os.path.join(OUTDIR, f"{name}-ranked.json"), "w"), indent=0)

    todo = [x for x in rows if x["covered"] != "yes"]
    by_page = collections.Counter(x["page"] for x in todo[:300])
    by_type = collections.Counter(x["type"] for x in rows)
    md = [f"# {name.title()} long-tail keywords (Google autocomplete)", "",
          f"Updated {time.strftime('%Y-%m-%d')}. {len(rows)} moving-related searches, ranked by how often and how high Google "
          f"suggests them (and buying intent: price, near me, contact). Other companies' names are removed.", "",
          f"Already answered on the right page: {sum(x['covered'] == 'yes' for x in rows)} · words present but not the exact "
          f"phrase: {sum(x['covered'] == 'partly' for x in rows)} · not answered: {sum(x['covered'] == 'no' for x in rows)}", "",
          "By type: " + ", ".join(f"{t} {n}" for t, n in by_type.most_common()), "",
          "Pages with the most open keywords (top 300): " + ", ".join(f"{p} {n}" for p, n in by_page.most_common(12)), "",
          "## Top 150 still to answer", "", "| # | Keyword | Score | Type | Page | Covered |", "|---|---|---|---|---|---|"]
    md += [f"| {i} | {x['kw']} | {x['score']} | {x['type']} | {x['page']} | {x['covered']} |" for i, x in enumerate(todo[:150], 1)]
    md += ["", "## Top 50 overall", "", "| # | Keyword | Score | Page | Covered |", "|---|---|---|---|---|"]
    md += [f"| {i} | {x['kw']} | {x['score']} | {x['page']} | {x['covered']} |" for i, x in enumerate(rows[:50], 1)]
    open(os.path.join(OUTDIR, f"{name}-keywords.md"), "w").write("\n".join(md) + "\n")
    print(f"{name}: {len(rows)} ranked, {len(todo)} not fully answered")


ALIAS = {"gurugram": ["gurgaon", "gurugram"], "panaji": ["panjim", "panaji"], "margao": ["margao", "madgaon"],
         "vasco-da-gama": ["vasco", "vasco da gama"], "firozpur": ["firozpur", "ferozepur"], "bhattu-kalan": ["bhattu", "bhattu kalan"],
         "mira-bhayandar": ["mira road", "bhayandar"], "vasai-virar": ["vasai", "virar"], "new-chandigarh": ["new chandigarh", "mullanpur"]}
# Cities that also get the a–z/0–9 expansion and route seeds
MAJOR = {"hisar", "rohtak", "gurugram", "faridabad", "karnal", "panipat", "sonipat", "ambala", "sirsa", "bhiwani", "jind", "rewari",
         "kurukshetra", "yamunanagar", "bahadurgarh", "panchkula", "zirakpur", "mohali", "panaji", "margao", "mapusa", "vasco-da-gama",
         "amritsar", "ludhiana", "jalandhar", "patiala", "bathinda"}
DEFAULT_INTO = ["delhi", "bangalore", "pune", "mumbai", "hyderabad", "gurgaon", "chandigarh", "noida", "jaipur", "kolkata",
                "chennai", "ahmedabad", "goa", "lucknow"]


def site_regions():
    """Every region hub and its city pages, straight from the site data, so new pages are mined automatically."""
    code = ('include "config.php"; include "partials/locations-data.php"; $o=[];'
            ' foreach($locations as $r=>$x){ $c=[]; foreach(($x["cities"]??[]) as $s=>$v) $c[$s]=$v["name"]; $o[$r]=["name"=>$x["name"],"cities"=>$c]; }'
            ' echo json_encode($o);')
    out = subprocess.run(["php", "-r", code], cwd=ROOT, capture_output=True, text=True).stdout
    regs = {}
    for hub, x in json.loads(out).items():
        places, pages, deep, frm = [x["name"].lower()], {}, [x["name"].lower()], [x["name"].lower()]
        for slug, nm in x["cities"].items():
            names = ALIAS.get(slug, [nm.lower().split(" & ")[0].split(" (")[0]])
            for n in names:
                places.append(n); pages[n] = slug
            if slug in MAJOR:
                deep.append(names[0]); frm.append(names[0])
        regs[hub] = {"hub": hub, "broad": [x["name"].lower()], "places": places, "pages": pages,
                     "deep_places": deep, "route_from": frm, "route_into": DEFAULT_INTO}
    return regs


def regions():
    """Site regions merged with the hand-tuned ones in deep-keywords.json (config wins, site adds new pages)."""
    cfg = json.load(open(CFG))["regions"]
    auto = site_regions()
    out = {}
    for name in list(cfg) + [n for n in auto if n not in cfg]:
        r = dict(auto.get(name, {}))
        r.update(cfg.get(name, {}))
        if name in auto and name in cfg:
            r["places"] = list(dict.fromkeys(cfg[name].get("places", []) + auto[name]["places"]))
            r["pages"] = {**auto[name]["pages"], **cfg[name].get("pages", {})}
        out[name] = r
    return out


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--budget", type=int, default=600, help="Google lookups per region")
    ap.add_argument("--region")
    ap.add_argument("--rank-only", action="store_true")
    ap.add_argument("--import", dest="imp")
    a = ap.parse_args()
    os.makedirs(OUTDIR, exist_ok=True)
    cfg = regions()
    today = time.strftime("%Y-%m-%d")
    for name, r in cfg.items():
        left = a.budget  # per region
        if a.region and name != a.region:
            continue
        path = os.path.join(OUTDIR, f"{name}-raw.json")
        raw = json.load(open(path)) if os.path.exists(path) else {}
        if a.imp:
            for s, v in json.load(open(a.imp)).items():
                if v and s not in raw:
                    raw[s] = {"d": today, "s": v}
        seeds = seeds_for(r)
        cutoff = time.strftime("%Y-%m-%d", time.localtime(time.time() - REFRESH_DAYS * 86400))
        due = [s for s in seeds if s not in raw or raw[s]["d"] < cutoff]
        blocks = done = 0
        while due and left > 0 and not a.rank_only:
            s = due[0]
            try:
                raw[s] = {"d": today, "s": fetch(s)}
                due.pop(0); left -= 1; done += 1; blocks = 0
                time.sleep(1.5)
            except Blocked:
                blocks += 1
                if blocks > 3:
                    print("Google is rate-limiting; stopping, the next run resumes")
                    break
                time.sleep(120 * blocks)
            if done % 50 == 0:
                json.dump(raw, open(path, "w"), indent=0)
        json.dump(raw, open(path, "w"), indent=0)
        print(f"{name}: fetched {done} this run, {len(due)} seeds still due of {len(seeds)}")
        rank(name, r, raw)


if __name__ == "__main__":
    main()
