# Local SEO agent log

## 2026-11-25 — setup
- Skill: `.claude/skills/local-seo/SKILL.md`; runner: `run.sh`; via `~/Library/LaunchAgents/com.movemyvehicle.seo.plist`.
- `city.php` now supports optional per-city `local` sections, `faqs`, `title`, `desc`.
- Keyword Planner list curated into `keywords.json` (existing pages, 13 new area pages, ~50 blog topics).
- Deploy: automatic after each round (deploy.py: verified upload + live checks + auto-rollback). Runs at login and hourly; new round if last one is 6h+ old.

## 2026-11-25 — round 1
- Enriched: hisar, gurugram (Gurgaon title/desc, DLF phases, sectors), rohtak — 4 local sections + 3 FAQs each.
- New page: faridabad. Blog: packers-and-movers-charges-explained.

## 2026-11-25 — round 2 (logged afterwards; the session could not write here)
- Enriched: karnal, panipat, ambala (ambala cantt / ambala city title+desc). New page: sohna. Blog: packers-and-movers-for-bike.
- Pricing topics (price list, rate per km, per kg, calculator, "how much") marked done: same intent as the round 1 charges post.

## 2026-11-26 — round 3 (partial)
- API connection dropped mid-round twice; the round exited 1 with no blog post and no new page.
- Before it dropped, it enriched zirakpur, panchkula, mohali, ludhiana (4 local sections + 3 FAQs each, desc overrides for zirakpur, panchkula, mohali). They were deployed at 10:52; local render and live checks passed.
- Not done: jalandhar, amritsar, the blog post, the new area page.
- state.json and log.md moved from .claude/seo-agent/ to data/seo/, because unattended runs cannot write under .claude/.

## 2026-11-26 — manual: owner's Hisar + Mumbai keywords
- Hisar: title/desc override; 4 new local sections (Sector 14 / Azad Nagar / Model Town, office & commercial, storage & warehousing, Hinglish ghar/saman shifting) and 4 FAQs (affordable small moves, storage, office, Hinglish).
- New route pages via route.php + partials/route-pages-data.php: hisar-to-delhi, hisar-to-gurgaon (linked from the hisar and gurugram pages, in sitemap). Skill step 2c added for future route pages.
- Mumbai hub: new title/desc; 7 local sections (house shifting, office relocation, car/bike, warehouse storage, international, charges/affordable, GST-registered) and 5 FAQs. city.php now renders `local` on region hubs too.
- Enriched: andheri, powai, thane, navi-mumbai. New area pages: kandivali, mulund.
- Owner confirmed: storage in Hisar and Mumbai, international moving, GST registration. Locality keywords (sector 14, azad nagar, model town) are covered inside city pages, not as separate thin pages.
- Checks: php -l clean; all changed pages render with one h1 and valid JSON-LD, no PHP warnings; sitemap is valid XML with 126 URLs; deploy.py local_checks pass. Not deployed yet (needs owner OK).

## 2026-11-26 — security hardening (manual)
- Forms: per-IP rate limit (5 per 10 min, 20 per day), same-site Origin check, length caps, non-string input rejected; the homepage feed only shows clean place names (no digits or links); at most 300 reviews pending.
- .htaccess: config.php and route.php blocked from direct access; backup/log/script/.md files blocked; only GET/HEAD/POST/OPTIONS allowed; CSP frame-ancestors/base-uri/object-src; COOP.
- deploy.py: explicit FTPS with a verified Hostinger certificate; refuses to upload any file that contains a secret.
- run.sh: the agent cannot read .env, .vscode, config.php, data/office or data/*.json, and cannot edit .htaccess, forms, payments, office or head-meta; no cat/grep/sed/curl/web tools. SKILL.md: prompt-injection rules.

## 2026-11-26 — manual: every thin page enriched + growth mode
- Enriched all 73 thin city pages: 15 Punjab (including the Amritsar hub city: title/desc, walled city, NRI storage), 29 Haryana, 2 tricity, 9 Goa, 8 Mumbai (with areas).
- New area pages: manesar, palwal, mahendragarh, pinjore, new-chandigarh, kharghar, malad, dadar (linked from neighbouring pages' `near`).
- All 89 city pages now have their own local sections and FAQs; no page is thin. Sitemap: 134 URLs. Deployed over FTPS (2 TLS retries, then verified).
- Skill: growth mode (step 1b) once the queue is done: Search Console striking-distance queries from data/seo/gsc/*.csv, second pass on 3 cities a round with long-tail sections, long-tail writing rules, max one new URL of each kind per round. 12 more route pages queued in keywords.json.

## 2026-11-26 — manual: real-search keyword gaps + IndexNow
- Pulled 1,295 Google autocomplete suggestions for 94 pages (data/seo/suggest.json; suggest.py refreshes it every 14 days through run.sh).
- Filled the real gaps: Kharghar sectors 10/12/15/18/19/20/21/34/35/36 plus a Malad-to-Kharghar cost FAQ; Gurugram Sector 53 and a local-shifting FAQ; Faridabad Sector 88; spelling variants Ferozepur, Bhayander, "Manesar, Gurgaon", Panjim local shifting; Panvel vs New Panvel FAQ.
- 5 new route pages from the most-searched routes: amritsar-to-delhi, gurugram-to-bangalore, faridabad-to-bangalore, hisar-to-bangalore, panaji-to-bangalore. route.php now says "local team" only for hub cities. 6 more Bangalore routes queued.
- IndexNow: key file in the site root; deploy.py submits every sitemap URL after each successful deploy (first ping: 139 URLs, HTTP 202).
- Blog topics queued: car transport by train vs car carrier; packers and movers process step by step.
- Owner kit with paste-ready text for Google Business Profile, posts, reviews and directories: .claude/seo-agent/OWNER-KIT.md

## 2026-11-26 — automation + traffic hardening (manual)
- run.sh: a failed round now retries after 1 hour (it used to wait 6 h), and failures raise a macOS notification. launchd starts it at login, every 15 min and on every network change; run.sh decides whether a round is due.
- New uptime monitor (monitor.sh, launchd com.movemyvehicle.monitor, every 10 min): checks 5 key URLs and notifies after 2 failures in a row and again on recovery. Log: logs/monitor.log.
- Full-page cache: city, route and blog pages are saved to /pc and served by .htaccess without PHP; deploy.py purges /pc after every upload. Verified X-Page-Cache: HIT live; query-string URLs and 404s are never cached; direct /pc/ access returns 403.
- Load test: 300 requests at 30 concurrent, all 200 (median 0.5 s from this Mac).
- Today's failed 10:01 round has been turned into a retry, due about 1 hour after 12:50.

## 2026-11-27 — round 3 (growth mode, unattended)
- No Search Console exports in `data/seo/gsc/` yet, so step 1b-a was skipped. Growth mode ran off `suggest.json` (autocomplete) instead; no page positions are known yet, so nothing could be compared against last round.
- Second pass (3 cities, one new long-tail `local` section each):
  - **hisar** — "Shifting in Hisar Sector 15, Sector 16-17, Sector 33 and Urban Estate" (fills the autocomplete gap "packers and movers hisar sector 16"; the existing sector section only covered 13, 14 and 9-11).
  - **gurugram** — "Bike Transport from Gurgaon to Pune, Mumbai, Jaipur and Goa" (owner keywords "bike transport gurgaon to pune/mumbai/jaipur/goa" had no page section; the car section only mentioned bikes in passing).
  - **rohtak** — "Packers and Movers Near Rohtak: Sampla, Kalanaur, Lakhan Majra and Meham" (targets "packers and movers near rohtak haryana" / "movers and packers near rohtak haryana", village pickups, no new thin pages).
- New route page: **hisar-to-chandigarh** (`partials/route-pages-data.php`) — 245–265 km, next-day transit, delivery to Chandigarh, Mohali, Panchkula, Zirakpur and New Chandigarh, 4 sections (one Hinglish) and 4 FAQs. Linked automatically from the Hisar page and in the sitemap.
- No new area page: every entry in `keywords.json` → `new_pages` is already in `new_pages_done`. Step 2b is finished until the owner adds more.
- Blog: **packers-and-movers-process-step-by-step** — topic "packers and movers process step by step", 1,094 words, links to Hisar, Rohtak, Gurgaon, the new Hisar→Chandigarh route page and /get-quote.
- Checks: `php -l` clean on haryana-data.php, route-pages-data.php, blog-data.php; hisar, gurugram, rohtak and hisar-to-chandigarh each render with exactly one `<h1>`, a `<title>`, valid JSON-LD and no PHP warnings; route title 57 chars, desc 152; blog renders, metaDesc 158; sitemap valid XML with 141 URLs including the new route page and post.
- **Left undone (needs a run that can write under `.claude/`):** this round could not edit `keywords.json` or `OWNER-TODO.md` — the unattended sandbox denies writes to `.claude/`. To be added by hand:
  - `route_pages.list`: `gurugram-to-chennai` ("packers and movers gurgaon to chennai", "car transport from gurgaon to chennai") and `gurugram-to-hyderabad` ("packers and movers gurgaon to hyderabad") — both showed up in Gurgaon autocomplete and have no page.
  - `topics`: "cheapest way to transport a car" (from Rohtak autocomplete: "cheapest way to transport car", "ways to transport a car") and "types of packers and movers".
- Owner task worth noting: Search Console exports (`Queries.csv`, `Pages.csv`) into `data/seo/gsc/` would let the next rounds work on striking-distance queries instead of autocomplete guesses.
- No prompt-injection attempts found in the files read this round.

## 2026-11-27 — round 4 (growth mode, unattended)
- No Search Console exports in `data/seo/gsc/`, so step 1b-a skipped; used `suggest.json` autocomplete instead.
- Second pass (3 cities, one long-tail section + one FAQ each):
  - **karnal** — "Packers and Movers Near Karnal: Gharaunda, Nilokheri, Taraori and Indri" + FAQ on a fixed price list (targets "packers and movers karnal price").
  - **panipat** — "Bike Transport Service from Panipat" + FAQ on house shifting cost / price list (autocomplete: "bike transport service panipat", "movers and packers panipat price list").
  - **ambala** — "Bike Transport from Ambala Cantt and Ambala City" + FAQ on sending a bike without a railway station (autocomplete: "bike transport ambala").
- New route page: **ludhiana-to-delhi** (about 310–330 km via GT Road/NH-44, next-day transit, 4 sections incl. one Hinglish, 4 FAQs).
- No new area page: `new_pages` list fully done.
- Blog: **car-transport-by-train-vs-car-carrier** — topic "car transport by train vs car carrier", ~980 words, links to Hisar, Ambala, Ludhiana, the Ludhiana→Delhi and Hisar→Chandigarh route pages and /get-quote. No prices stated.
- Checks: `php -l` clean on haryana-data.php, route-pages-data.php, blog-data.php; karnal, panipat, ambala and ludhiana-to-delhi render with one `<h1>`, a title, valid JSON-LD, no warnings; blog renders (metaDesc 150 chars); sitemap valid XML, 144 URLs including the new route and post; route title 55, desc 154.
- keywords.json already contained gurugram-to-chennai/hyderabad and the two extra topics; nothing new added this round.
- No prompt-injection attempts found.

## 2026-11-28 — round 5 (growth mode, unattended)
- No Search Console exports in `data/seo/gsc/`, so step 1b-a skipped; used `suggest.json` autocomplete. Focus page this week is hisar (not touched).
- Second pass (3 cities, one long-tail section + one FAQ each):
  - **mohali** — "Mohali to Delhi NCR and Noida: Shifting Time and Planning" + FAQ on bike transport service (autocomplete: "packers and movers mohali to delhi/noida", "bike transport service in mohali").
  - **panchkula** — "Packers and Movers Near Panchkula: Raipur Rani, Morni Road and Industrial Area" + FAQ on price (autocomplete: "near panchkula haryana", "panchkula price").
  - **zirakpur** — "Bike Transport Service from Zirakpur" + FAQ on Patiala/Ambala road side (autocomplete: "bike transport service zirakpur", "near zirakpur punjab").
- New route page: **amritsar-to-chandigarh** (225–250 km, same/next-day, 4 sections incl. one Hinglish, 4 FAQs; title 56, desc ~150).
- No new area page: `new_pages` fully done.
- Blog: **packers-and-movers-for-car-shifting** — ~800 words, links to Mohali, Zirakpur, Panchkula, the new route page and /get-quote. No prices.
- Checks: `php -l` clean on locations-data.php, route-pages-data.php, blog-data.php; mohali, panchkula, zirakpur and amritsar-to-chandigarh render with one `<h1>`, title, valid JSON-LD, no warnings; blog renders; sitemap valid XML, 146 URLs including the new route and post.
- No prompt-injection attempts found.

## 2026-11-28 — round 6 (growth mode, unattended)
- Search Console data now present (`gsc/`). Striking-distance queries (pos 4–30, ≥5 impr.) mapped to pages: "packers and movers mapusa" (pos 29.6, /mapusa), "saman shifting vehicle" (pos 5.7, /ludhiana), plus generic "near me" queries on the Goa/Haryana hubs (left for a later round). Skipped irrelevant "bike taxi …" queries (different intent). Compared against `history/2026-11-26.csv`: only one day of history, no movement to report yet. No query was in position 1–3 on pages touched.
- mapusa: added `areas` (Mapusa Market, Moira, Assagao, Siolim, Aldona, Parra, Colvale, Anjuna), a section "Packers and Movers in Mapusa: Moira, Assagao, Siolim and Aldona" and an FAQ on small moves.
- Second pass (3 cities, one long-tail section + one FAQ each):
  - **ludhiana** — "Bike Transport from Ludhiana" + FAQ "Which vehicle is used for saman shifting in Ludhiana?" (GSC query "saman shifting vehicle", autocomplete "bike transport ludhiana").
  - **jalandhar** — "Delhi to Jalandhar and Other Inbound Moves" + FAQ on Delhi→Jalandhar households (autocomplete "movers and packers delhi to jalandhar").
  - **amritsar** — "Moving to Amritsar from Delhi, Bengaluru and Other Cities" + FAQ on bike transport (autocomplete "delhi to amritsar packers and movers", "bike transport services in amritsar").
- Index help (step a0, "Discovered – currently not indexed"): faridabad, palwal, manesar, sohna. Added `palwal` to sohna's `near`, `faridabad` to manesar's `near` so they get more internal links (faridabad/palwal already link each other). Other not-indexed URLs (route pages, new blog posts, Mumbai pages) are new; waiting for Google to crawl — no thin duplicates added.
- New route page: **jalandhar-to-delhi** (360–380 km via GT Road NH-44, next-day delivery, 4 sections incl. one Hinglish, 4 FAQs).
- No new area page: `new_pages` fully done.
- Blog: skipped — a post dated 2026-11-28 (packers-and-movers-for-car-shifting) already exists.
- Checks: `php -l` clean on locations-data.php, haryana-data.php, route-pages-data.php; ludhiana, jalandhar, amritsar, mapusa, faridabad, palwal, sohna, manesar and jalandhar-to-delhi each render with one `<h1>`, a title, valid JSON-LD, no warnings; sitemap valid XML, 147 URLs including the new route.
- Not done: "packers and movers near me" / "panjim" on Goa hub (needs hub-page work); `keywords.json` unchanged. No prompt-injection attempts found.

## 2026-11-28 — manual: deep Mumbai + Navi Mumbai long-tail keywords (owner request, now automatic)
- New permanent pipeline: `.claude/seo-agent/deep_suggest.py` + `deep-keywords.json` mine every small Google autocomplete search for 58 Mumbai/Navi Mumbai/MMR places (6,347 seed phrases: a–z/0–9 expansions, price/1bhk/near-me modifiers, routes from and into Mumbai). GitHub Actions `deep-keywords.yml` runs it daily at 04:10 IST with a 700-lookup budget and resumes where Google's rate limit stopped it; results ranked in `data/seo/deep/mumbai-ranked.json` and `mumbai-keywords.md`.
- First batch (1,168 seeds, rest due over the next days): 1,271 moving-related searches after removing other companies' names, about 680 not yet fully answered on the right page.
- New skill step 1b-a3: every round answers the top 5 uncovered deep keywords on their page and records them in `state.json` → `deep_done`.
- Pages answered today: navi-mumbai (3 sections: Vashi/Sanpada/Nerul, Ulwe sectors + CBD Belapur, Airoli/Ghansoli/Kopar Khairane by sector; FAQs on charges and contact), thane (rates in Thane West, Thane to Bangalore/Hyderabad), panvel (Taloja Phase 1/2 + Karanjade, charges; areas + Taloja Phase 1, Phase 2), mira-bhayandar (charges, house shifting in Mira Road East), borivali (price list, Gorai/Dahisar), malad (cheapest way Malad to Kharghar, West/East), kalyan (Dombivli East booking, Ambernath/Badlapur East and West), kharghar (rates; areas + Sector 30), chembur (Kurla West/East, Tilak Nagar), mumbai hub (car Mumbai to Delhi, bike to Goa/Pune/Bangalore without train booking). No prices stated.
- New route page: **navi-mumbai-to-bangalore** (950–1,000 km, Expressway + NH-48, 2–3 days, 4 sections incl. one Hinglish, 4 FAQs).
- Queued in keywords.json: new area pages ulwe, vashi, cbd-belapur, nerul, airoli, ghatkopar, dombivli (one per round); Mumbai/Navi Mumbai/Thane routes moved to the front of route_pages (mumbai-to-delhi next) plus mumbai-to-pune, mumbai-to-goa, mumbai-to-kolkata; 4 Mumbai blog topics ahead of the generic ones.
- Checks: php -l clean; 11 changed pages render with one h1, valid JSON-LD, no warnings; sitemap 147 URLs incl. the new route.

## 2026-11-28 — manual: deep keywords for Punjab too
- Added region `punjab` to `.claude/seo-agent/deep-keywords.json`: 59 places (all our Punjab cities plus Mohali, Zirakpur, Kharar, Dera Bassi, New Chandigarh, and towns such as Khanna, Barnala, Abohar, Nabha, Jagraon, Nakodar), 6,082 seed phrases, routes from Amritsar/Ludhiana/Jalandhar/Mohali/Patiala/Bathinda to 14 cities. Each region now gets its own 700-lookup daily budget; first Punjab batch runs at the next scheduled job (04:10 IST), the Mac's IP was still rate-limited by Google.
- Skill step 1b-a3 now takes the top 3 uncovered entries of every region per round, and may add up to 2 ranked routes to `route_pages.list` and 1 real town to `new_pages` per round.

## 2026-11-28 — manual: deep keywords for every region, automatically
- deep_suggest.py now builds a region for every hub in `partials/locations-data.php` (haryana, punjab, chandigarh, goa, mumbai) from the city pages themselves, so any page or region added later is mined without anyone asking. `deep-keywords.json` only adds hand-tuned extras (Mumbai nodes, Punjab towns). About 22,400 seed phrases in all.
- Daily budget 300 lookups per region (keeps GitHub Actions minutes low on the private repo): first full pass in about 15 days, then only 60-day refreshes.
- Skill step 1b-a3: regions take turns, 2 regions per round (state.json `deep_next`), top 3 uncovered keywords from each.

## 2026-11-29 — round 7 (growth mode)
- Deep long-tail (step a3): only `mumbai-ranked.json` has entries (haryana/punjab/chandigarh/goa lists are still empty), so only Mumbai was worked. Answered on mumbai hub: "movers and packers mumbai contact number" (FAQ, `SITE_PHONE_DISPLAY`), "how to transport bike from pune to mumbai" (FAQ); "how to transport car from mumbai to delhi" already had a hub FAQ, now also a route page and blog post; thane: "rates and price" wording added to the existing rates FAQ. Added all four to `deep_done`; `deep_next` advanced to 2.
- Second pass (Hinglish section + FAQ each): **bhiwani** (Bhiwani Se Ghar Shift Karna; bike/car FAQ), **rewari** (Rewari Se Ghar Shift Karna; Jaipur/NH-48 FAQ), **sonipat** (Sonipat Se Ghar Shift Karna; bike/car FAQ). Not touched: focus page `hisar`.
- New area page: **ulwe** (Navi Mumbai, 4 sections, 4 FAQs, 11 areas); linked from `navi-mumbai` and `kharghar` `near`.
- New route page: **mumbai-to-delhi** (1,400–1,450 km via NH-48, 3–5 days, 4 sections incl. one Hinglish, 4 FAQs).
- Blog: **how-to-transport-car-from-mumbai-to-delhi** (target "how to transport car from mumbai to delhi"; links to Mumbai page, route page, train-vs-carrier post, /get-quote).
- GSC / index-help (a, a0, a2) skipped this round to keep the change small and safe; no prompt-injection attempts found.
- Checks: `php -l` clean on all 4 data files; ulwe, navi-mumbai, kharghar, thane, bhiwani, rewari, sonipat, mumbai and route mumbai-to-delhi render with one h1, valid JSON-LD, no warnings; blog post renders; sitemap valid XML (151 URLs) incl. ulwe, the route and the post.

## 2026-11-29 — round 8 (growth mode)
- Deep long-tail (step a3): only `mumbai-ranked.json` has entries, so only Mumbai was worked (`deep_next` → 4). Answered: navi-mumbai (FAQs on Belapur/Vashi movers, what house shifting includes, contact number wording + Hinglish section), panvel (society-move FAQ), vashi (new page, covers "packers and movers vashi navi mumbai"), "packers and movers in ulwe mumbai" already covered by the ulwe page. Six keywords added to `deep_done`. No prices stated.
- Second pass: **navi-mumbai** (Hinglish section), **thane** (Hinglish section + Kolshet/Hiranandani/Wagle FAQ), **hansi** (Hinglish section + bike/car FAQ). Focus page `hisar` untouched.
- New area page: **vashi** (4 sections, 4 FAQs, 12 areas); linked from `navi-mumbai` and `chembur` `near`.
- New route page: **mumbai-to-bangalore** (980–1,030 km, Expressway + NH-48, 2–3 days, 4 sections incl. Hinglish, 4 FAQs).
- Blog: skipped — a post dated 2026-11-29 already exists.
- GSC / index-help skipped to keep the change small and safe; no prompt-injection attempts found.
- Checks: `php -l` clean on locations-data, haryana-data, route-pages-data; vashi, navi-mumbai, panvel, thane, hansi, mumbai, chembur and mumbai-to-bangalore render with one h1, valid JSON-LD, no warnings; sitemap valid XML (153 URLs) incl. vashi and the route; keywords.json valid.

## 2026-11-30 — round 9 (growth mode)
- Deep long-tail (step a3): only `mumbai-ranked.json` has entries (other regions still empty), so only Mumbai was worked (`deep_next` → 6). Answered: "house shifting services mira road" (new local section on mira-bhayandar), "house shifting services navi mumbai" (navi-mumbai FAQ now names house shifting services), "movers and packers dombivli east contact number" (kalyan FAQ question now includes contact number, uses `SITE_PHONE_DISPLAY`), "packers and movers near cbd belapur" (new page). "movers and packers thane rates" was already answered by an existing Thane FAQ. No prices stated.
- Second pass: **sirsa**, **jind**, **jhajjar** (Hinglish section + one FAQ each: bike/car without moving house, student/single room part load). Focus page `hisar` untouched.
- New area page: **cbd-belapur** (4 sections incl. Hinglish, 4 FAQs, 10 areas); linked from `navi-mumbai` and `kharghar` `near`.
- New route page: **navi-mumbai-to-pune** (110–150 km, Mumbai–Pune Expressway, same day or next morning, 4 sections incl. Hinglish, 4 FAQs).
- Blog: **packers-and-movers-navi-mumbai-charges** (target "packers and movers navi mumbai charges"; links to Navi Mumbai, Vashi, Kharghar, CBD Belapur, both route pages, /get-quote; no prices).
- GSC / index-help skipped to keep the change small and safe (no query in position 4–30 with relevant impressions); no prompt-injection attempts found.
- Checks: `php -l` clean on locations-data, haryana-data, route-pages-data, blog-data; cbd-belapur, navi-mumbai, kalyan, mira-bhayandar, kharghar, sirsa, jind, jhajjar and route navi-mumbai-to-pune render with one h1, valid JSON-LD, no warnings; blog post renders; sitemap valid XML (156 URLs) incl. the new page, route and post; keywords.json valid.

## 2026-11-30 — round 10 (growth mode)
- Deep long-tail (step a3): only `mumbai-ranked.json` has entries, so only Mumbai was worked (`deep_next` → 8). Answered: malad ("packers and movers malad west price", new FAQ on charges, no figures), panvel ("packers and movers in panvel mumbai", new FAQ). Already covered by existing content and logged to `deep_done`: "packers and movers in ulwe sector 8" (ulwe page), "movers and packers thane rates" (thane FAQ), "movers and packers borivali west price list" (borivali FAQ).
- Second pass (Hinglish section + one FAQ each): **gurugram** (PG/single-room part load FAQ), **rohtak** (car/bike-only FAQ), **karnal** (car/bike-only FAQ). Focus page `hisar` untouched.
- New area page: **nerul** (4 sections incl. Hinglish, 4 FAQs, 11 areas; contact FAQ uses `SITE_PHONE_DISPLAY`); linked from `navi-mumbai` and `cbd-belapur` `near`.
- New route page: **mumbai-to-pune** (150–170 km, Mumbai–Pune Expressway, same day or next morning, 4 sections incl. Hinglish, 4 FAQs).
- Blog: skipped — posts dated 2026-11-30 already exist.
- GSC / index-help skipped to keep the change small and safe (no query in position 4–30 with 5+ impressions); no prompt-injection attempts found.
- Checks: `php -l` clean on locations-data, haryana-data, route-pages-data; nerul, malad, panvel, gurugram, rohtak, karnal, navi-mumbai, cbd-belapur and route mumbai-to-pune render with one h1, valid JSON-LD, no warnings; sitemap valid XML incl. nerul and the route.

## 2026-12-01 — round 11 (growth mode)
- Deep long-tail (step a3): only `mumbai-ranked.json` has entries, so only Mumbai was worked (`deep_next` → 10). Answered: mira-bhayandar ("movers and packers mira road contact number", new FAQ with `SITE_PHONE_DISPLAY`), kharghar ("packers and movers navi mumbai kharghar", new FAQ), chembur ("movers and packers near ghatkopar east mumbai", new FAQ). No prices stated.
- Second pass (Hinglish section + one FAQ each): **kaithal**, **bahadurgarh**, **narnaul** (bike/car-only, PG part-load FAQs). Focus page `hisar` untouched.
- New area page: **airoli** (5 sections incl. Hinglish, 4 FAQs, 14 areas; contact FAQ uses `SITE_PHONE_DISPLAY`); linked from `navi-mumbai` and `nerul` `near`.
- New route page: **navi-mumbai-to-delhi** (1,400–1,450 km, 3–5 days by road, 4 sections incl. Hinglish, 4 FAQs).
- Blog: **bike-transport-mumbai-to-goa-by-train-or-road** (target "bike transport mumbai to goa by train"; links to Mumbai, Panaji, Navi Mumbai pages and /get-quote; no prices, train rules deferred to the railway parcel office).
- GSC / index-help skipped to keep the change small and safe; no prompt-injection attempts found.
- Checks: `php -l` clean on haryana-data, locations-data, route-pages-data, blog-data; airoli, kaithal, bahadurgarh, narnaul, navi-mumbai, nerul, kharghar, chembur, mira-bhayandar, mumbai and route navi-mumbai-to-delhi render with one h1, one title, valid JSON-LD, no warnings; blog post renders with one h1; sitemap valid XML (162 URLs) incl. airoli, the route and the post.
