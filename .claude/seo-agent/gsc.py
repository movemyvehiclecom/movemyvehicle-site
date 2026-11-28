#!/usr/bin/env python3
"""Daily Search Console pull for the SEO agents (run by .github/workflows/gsc.yml).

Needs the GitHub secret GSC_SA_JSON: a Google service-account key whose e-mail the owner added as a user of the
Search Console property. Writes, for the agents to read:
  data/seo/gsc/Queries.csv       query, clicks, impressions, ctr, position (last 28 days)
  data/seo/gsc/Pages.csv         page, clicks, impressions, ctr, position (last 28 days)
  data/seo/gsc/QueryPages.csv    query, page, clicks, impressions, position (which page ranks for what)
  data/seo/gsc/index-status.json Google's index verdict for our most important pages (URL Inspection API)
  data/seo/gsc/history/<date>.csv daily snapshot of query positions, so progress can be compared
It also (re)submits the sitemap. Google offers no API for "Request indexing" of normal pages.
"""
import csv, datetime, json, os, re, sys, urllib.parse, urllib.request
from google.oauth2 import service_account
from google.auth.transport.requests import AuthorizedSession

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
OUT = os.path.join(ROOT, "data/seo/gsc")
SITES = ["sc-domain:movemyvehicle.in", "https://movemyvehicle.in/"]
BASE = "https://movemyvehicle.in"

creds = service_account.Credentials.from_service_account_info(
    json.loads(os.environ["GSC_SA_JSON"]), scopes=["https://www.googleapis.com/auth/webmasters"])
s = AuthorizedSession(creds)
API = "https://searchconsole.googleapis.com/webmasters/v3/sites/"


def q(site):
    return urllib.parse.quote(site, safe="")


site = None
listed = s.get("https://searchconsole.googleapis.com/webmasters/v3/sites").json().get("siteEntry", [])
have = {e["siteUrl"] for e in listed}
for cand in SITES:
    if cand in have:
        site = cand
        break
if not site:
    print("::error::The service account cannot see the Search Console property. Add its e-mail as a user "
          "(Search Console > Settings > Users and permissions). Visible:", sorted(have))
    sys.exit(1)
print("property:", site)
os.makedirs(os.path.join(OUT, "history"), exist_ok=True)

end = datetime.date.today() - datetime.timedelta(days=2)   # Search Console data lags ~2 days
start = end - datetime.timedelta(days=27)


def rows(dims):
    out, start_row = [], 0
    while True:
        r = s.post(API + q(site) + "/searchAnalytics/query", json={
            "startDate": str(start), "endDate": str(end), "dimensions": dims,
            "rowLimit": 25000, "startRow": start_row, "dataState": "all"}).json()
        if "error" in r:
            print("::error::searchAnalytics:", r["error"].get("message"))
            sys.exit(1)
        got = r.get("rows", [])
        out += got
        if len(got) < 25000:
            return out
        start_row += 25000


def write(name, header, data):
    with open(os.path.join(OUT, name), "w", newline="", encoding="utf-8") as f:
        w = csv.writer(f)
        w.writerow(header)
        w.writerows(data)


qr = rows(["query"])
write("Queries.csv", ["Top queries", "Clicks", "Impressions", "CTR", "Position"],
      [[r["keys"][0], r["clicks"], r["impressions"], f'{r["ctr"]*100:.2f}%', round(r["position"], 1)] for r in qr])
write(f"history/{end}.csv", ["query", "clicks", "impressions", "position"],
      [[r["keys"][0], r["clicks"], r["impressions"], round(r["position"], 1)] for r in qr])
pr = rows(["page"])
write("Pages.csv", ["Top pages", "Clicks", "Impressions", "CTR", "Position"],
      [[r["keys"][0], r["clicks"], r["impressions"], f'{r["ctr"]*100:.2f}%', round(r["position"], 1)] for r in pr])
qp = rows(["query", "page"])
write("QueryPages.csv", ["query", "page", "clicks", "impressions", "position"],
      [[r["keys"][0], r["keys"][1], r["clicks"], r["impressions"], round(r["position"], 1)] for r in qp])
print(f"::notice::Search Console connected: {len(qr)} queries, {len(pr)} pages with impressions, {start}..{end}")

# Sitemap (re)submit: tells Google to re-read it.
r = s.put(API + q(site) + "/sitemaps/" + q(BASE + "/sitemap.xml"))
print("sitemap submit:", r.status_code)

# Index status of the important pages (quota: 2000 inspections a day; we use far fewer).
sm = urllib.request.urlopen(urllib.request.Request(BASE + "/sitemap.xml", headers={"User-Agent": "mmv-gsc"}), timeout=30).read().decode()
urls = re.findall(r"<loc>(.*?)</loc>", sm)
prev_path = os.path.join(OUT, "index-status.json")
prev = json.load(open(prev_path)) if os.path.exists(prev_path) else {}
# Check pages not yet indexed every day, indexed pages once a week (rotating), max 150 calls.
today = datetime.date.today()
todo = [u for u in urls if prev.get(u, {}).get("verdict") != "PASS"]
todo += [u for i, u in enumerate(urls) if prev.get(u, {}).get("verdict") == "PASS" and i % 7 == today.weekday()]
status = dict(prev)
for u in todo[:150]:
    r = s.post("https://searchconsole.googleapis.com/v1/urlInspection/index:inspect",
               json={"inspectionUrl": u, "siteUrl": site}).json()
    res = r.get("inspectionResult", {}).get("indexStatusResult", {})
    if not res:
        print("inspect failed:", u, str(r)[:200])
        continue
    status[u] = {"verdict": res.get("verdict"), "coverage": res.get("coverageState"),
                 "lastCrawl": res.get("lastCrawlTime"), "checked": str(today)}
status = {u: v for u, v in status.items() if u in urls}
json.dump(dict(sorted(status.items())), open(prev_path, "w"), indent=1)
n_ok = sum(1 for v in status.values() if v.get("verdict") == "PASS")
print(f"::notice::Index status: {n_ok} of {len(urls)} sitemap URLs indexed by Google")
