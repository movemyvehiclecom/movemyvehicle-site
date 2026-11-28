# Owner to-do (things only you can do — these move local rankings the most)

1. **Google Business Profile (on hold: verification not working, 2026-11-27)** — when it works: two listings, Amritsar and Hisar (opposite Hisar Cantt). Category "Packers and movers"
   (+ "Moving company", "Car shipping service"). Same name/phone/address as the website. Add 10+ real photos, services, service areas.
   Retry tips: choose **video verification** (record the office sign board, the street, and you opening the office or showing business
   documents in one continuous video); the address must exactly match the website; avoid many retries in one day. When it is verified,
   set `"gbp_verified": true` in `data/seo/focus.json` so the weekly reports include Business Profile posts again.
2. **Reviews** — after every move, send the customer the review link on WhatsApp: https://movemyvehicle.in/reviews (the GBP link once it is verified). Aim 5+ new reviews a month. Never fake ones.
3. **Google Search Console** — verify movemyvehicle.in, submit https://movemyvehicle.in/sitemap.xml, and add the agent's email as a user
   if you want it to read real ranking data (tell Claude).
4. **Directory listings (same NAP everywhere)**: Justdial, Sulekha, IndiaMART, Bing Places, Apple Business Connect, Facebook page.
   **Most important while Google Business is on hold**: these listings and their reviews are your local signals for now.
5. **Bing Webmaster Tools** — import from Search Console (one click).

## Security (added 2026-11-26)
6. **Change the FTP password** in Hostinger (hPanel → Files → FTP Accounts), then update `.vscode/sftp.json` **and** the GitHub secret `FTP_PASS` (repo → Settings → Secrets and variables → Actions), or cloud deploys stop. The old one was sent over unencrypted FTP and is in an old local git commit.
7. **Turn on 2-step verification** for Hostinger, GoDaddy, Google (Search Console / Analytics / Business Profile) and Razorpay.
8. Use long, unique passwords for /office and /review-admin (12+ characters, not used anywhere else).
9. In Hostinger, enable automatic daily backups and the malware scanner (hPanel → Security).
10. If Hostinger offers SFTP for this plan, switch the VS Code extension to `"protocol": "sftp"` too (or keep FTPS).

## Ranking data for the agent (added 2026-11-26) — most useful thing you can do
11. **Every 2 weeks, export Search Console data** for the agent: Search Console → Performance → set the date to "Last 28 days" → **Export → Download CSV**. Unzip it and put `Queries.csv` and `Pages.csv` in `data/seo/gsc/` (replace the old ones). The agent then finds keywords sitting at positions 4–30 and pushes those pages up first. This folder is never uploaded to the website.
12. After every big deploy, use **URL Inspection → Request Indexing** in Search Console for the 5–10 most important new or changed pages (about 10 a day are allowed).
13. (When Google Business is verified) Post on your Google Business Profile once a week (a job photo plus one line, e.g. "Shifted a 2BHK from Sector 14 Hisar to Gurugram today"). This strongly helps "near me" and local map rankings.
