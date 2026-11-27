#!/usr/bin/env python3
"""Collects real Google autocomplete searches for every local page into data/seo/suggest.json.
Run by run.sh every 14 days, before the agent's round. The agent itself has no internet access;
it only reads this file. Seeds are fixed here, so nothing in a page can steer what is fetched."""
import json, os, subprocess, time, urllib.parse
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
OUT = os.path.join(ROOT, "data/seo/suggest.json")
ALIAS = {"gurugram": ["gurgaon", "gurugram"], "panaji": ["panjim", "panaji", "goa"], "margao": ["margao", "madgaon"],
         "kalyan": ["kalyan", "dombivli"], "vasai-virar": ["vasai", "virar"], "mira-bhayandar": ["mira road", "bhayandar"],
         "vasco-da-gama": ["vasco"], "new-chandigarh": ["new chandigarh", "mullanpur"], "firozpur": ["firozpur", "ferozepur"],
         "bhattu-kalan": ["bhattu"], "charkhi-dadri": ["charkhi dadri", "dadri"]}
# Big cities also get "packers and movers <city> a…z", which surfaces localities and long-tail phrases
MAJOR = ["hisar", "amritsar", "gurugram", "ludhiana", "jalandhar", "chandigarh", "mohali", "panchkula", "zirakpur", "faridabad", "mumbai",
         "thane", "navi-mumbai", "panaji", "rohtak", "karnal", "panipat", "sonipat", "patiala", "bathinda"]

def suggest(q):
    u = "https://suggestqueries.google.com/complete/search?client=firefox&hl=en&gl=in&q=" + urllib.parse.quote(q)
    r = subprocess.run(["curl", "-s", "--max-time", "15", "-A", "Mozilla/5.0", u], capture_output=True, text=True)
    try:
        return [x.lower() for x in json.loads(r.stdout)[1]]
    except Exception:
        return []

names = json.loads(subprocess.run(["php", "-r", 'include "config.php"; include "partials/locations-data.php"; $o=[]; foreach($locCities as $s=>$c) $o[$s]=$c["name"]; foreach($locations as $s=>$r) $o[$s]=$r["name"]; echo json_encode($o);'],
                                  cwd=ROOT, capture_output=True, text=True).stdout)
out = {"_fetched": time.strftime("%Y-%m-%d"), "_note": "Real Google autocomplete searches per page slug. Ignore other companies' brand names and non-moving meanings."}
for slug, name in names.items():
    found = set()
    for n in ALIAS.get(slug, [name.lower().split(" & ")[0]]):
        seeds = [f"packers and movers {n}", f"packers and movers in {n}", f"movers and packers {n}", f"{n} packers and movers",
                 f"packers and movers {n} to", f"home shifting {n}", f"house shifting {n}", f"car transport {n}", f"bike transport {n}", f"shifting {n}"]
        if slug in MAJOR and n == ALIAS.get(slug, [n])[0]:
            seeds += [f"packers and movers {n} {c}" for c in "abcdefghijklmnopqrstuvwxyz"]
        for seed in seeds:
            found.update(suggest(seed))
            time.sleep(0.5)
    out[slug] = sorted(found)
json.dump(out, open(OUT, "w"), indent=1)
print("saved", OUT, sum(len(v) for k, v in out.items() if not k.startswith("_")), "suggestions")
