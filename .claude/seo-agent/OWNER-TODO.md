# Owner to-do (things only you can do — these move local rankings the most)

1. **Google Business Profile** — two listings, Amritsar and Hisar (opposite Hisar Cantt). Category "Packers and movers"
   (+ "Moving company", "Car shipping service"). Same name/phone/address as the website. Add 10+ real photos, services, service areas.
2. **Reviews** — after every move, send the customer the GBP review link on WhatsApp. Aim 5+ new reviews a month. Never fake ones.
3. **Google Search Console** — verify movemyvehicle.in, submit https://movemyvehicle.in/sitemap.xml, and add the agent's email as a user
   if you want it to read real ranking data (tell Claude).
4. **Directory listings (same NAP everywhere)** — Justdial, Sulekha, IndiaMART, Bing Places, Apple Maps, Facebook page.
5. **Bing Webmaster Tools** — import from Search Console (one click).

## Security (added 2026-11-26)
6. **Change the FTP password** in Hostinger (hPanel → Files → FTP Accounts), then update `.vscode/sftp.json`. The old one was sent over unencrypted FTP and is in an old local git commit.
7. **Turn on 2-step verification** for Hostinger, GoDaddy, Google (Search Console / Analytics / Business Profile) and Razorpay.
8. Use long, unique passwords for /office and /review-admin (12+ characters, not used anywhere else).
9. In Hostinger, enable automatic daily backups and the malware scanner (hPanel → Security).
10. If Hostinger offers SFTP for this plan, switch the VS Code extension to `"protocol": "sftp"` too (or keep FTPS).

## Ranking data for the agent (added 2026-11-26) — most useful thing you can do
11. **Every 2 weeks, export Search Console data** for the agent: Search Console → Performance → set the date to "Last 28 days" → **Export → Download CSV**. Unzip it and put `Queries.csv` and `Pages.csv` in `data/seo/gsc/` (replace the old ones). The agent then finds keywords sitting at positions 4–30 and pushes those pages up first. This folder is never uploaded to the website.
12. After every big deploy, use **URL Inspection → Request Indexing** in Search Console for the 5–10 most important new or changed pages (about 10 a day are allowed).
13. Post on your Google Business Profile once a week (a job photo plus one line, e.g. "Shifted a 2BHK from Sector 14 Hisar to Gurugram today"). This strongly helps "near me" and local map rankings.
