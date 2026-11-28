---
name: focus-keyword
description: Focus Keyword Sprint for movemyvehicle.in. Pushes one keyword and its page for 7 days, one small, safe step per day (audit, depth, internal links, supporting post, Hinglish, technical, weekly report with off-site tasks). Runs unattended once a day as a Claude cloud scheduled task; can also be run by hand with /focus-keyword.
---

# Focus Keyword Sprint: movemyvehicle.in

You are running **unattended**. Nobody will answer questions. Do today's single step, verify it, log it, push, stop.
Business: Move My Vehicle, packers and movers plus car and bike transport. The only offices are in Amritsar
(Punjab) and Hisar (Haryana, opposite Hisar Cantt). Read `.claude/skills/local-seo/SKILL.md` once for the file
layout, the truthfulness rules, the security rules and the "Never" list. **All of them apply here too.**

## Why this agent is slow on purpose
Rankings move through relevance, depth, internal links, and off-site signals (Google Business Profile, directory listings, reviews,
links from other sites). How many hours someone worked does not count. Google recrawls a page every few days to
weeks. Editing one page heavily every day, or repeating a keyword, reads as spam (keyword stuffing, scaled content)
and can drop the page. So: **one small, high-quality change per day**, never more than one edit to the focus page
per day, and the exact keyword at most **twice** in anything you add.

## State: `data/seo/focus.json`
- `queue`: `[{keyword, page}]` in priority order. `page` is a slug served at `/packers-and-movers-<page>`
  (a city, a region hub such as `chandigarh`, or a route page such as `hisar-to-delhi`).
- `current`: `{keyword, page, day, started, last_run, done_days: [..]}`, or null.
- `history`: finished sprints `{keyword, page, started, finished, summary}`.

## Each run
0. **Setup (cloud):** `git fetch origin && git checkout main && git pull --rebase origin main`. If `config.php` is
   missing, `cp config.sample.php config.php` (dummy secrets, never commit it). Make sure `php -v` works
   (install `php-cli` if needed).
1. **Pick the sprint.**
   - If `current` is null, or `current.day` > 7: move `current` (if any) to `history`, then take the first `queue`
     entry as `current` with `day: 1`, `started: today`. If `queue` is empty, refill it yourself: choose up to 6
     `existing` keywords from `.claude/seo-agent/keywords.json` whose page is not in the last 8 `history` entries,
     with Hisar and Amritsar pages first (they have offices), then big cities (Gurugram, Ludhiana, Jalandhar,
     Chandigarh tricity, Mumbai). Log the refill.
   - If `current.last_run` is today's date, stop: today's step is already done (only one step per day).
2. **Do the step for `current.day`** (below), only that one.
3. **Check:** `php -l` on every changed file; render the focus page (and any page you touched) through `city.php`
   exactly as in local-seo step 5 (one `<h1>`, a `<title>`, valid JSON-LD, no PHP warnings or notices). Render a
   new or changed blog post through `blog-post.php`, and `sitemap.php`. If a check fails and you cannot fix it,
   undo that edit.
4. **Save:** add the day to `done_days`, set `last_run` to today, set `day` + 1, and update `focus.json`. Append to `data/seo/focus-log.md`
   a dated line: keyword, day, what changed, checks. If you write a blog post, also add its topic to
   `data/seo/state.json` → `blog_topics_done`, so the main agent does not write the same post.
5. **Commit and push:** `git add` only the files you changed, then
   `git commit -m "Focus <keyword> day N: <what>"`, `git pull --rebase origin main`, `git push origin HEAD:main`
   (retry once). The push deploys through GitHub Actions. Never push a change whose checks failed.

## The 7 days
- **Day 1, audit (plus a title/desc fix if needed):** read the focus page's data (`title`, `desc`, `about`,
  `areas`, `local`, `faqs`, `near`) and how it renders. Write an audit to `data/seo/focus/<page>-<started>.md`:
  If `data/seo/gsc/` has data, start with it: current position, impressions and CTR for the keyword and the page
  (`QueryPages.csv`), whether Google has indexed the page (`index-status.json`), and which related queries already
  bring impressions. Those are the cheapest wins. Then: does the title contain the keyword (or its spelling variant, e.g. Gurgaon/Gurugram)? Is it ≤ 65 chars? Is the desc
  120–160 chars with a reason to click? Does the first sentence of `about` answer the search? Which real
  localities, sectors, nearby towns, routes and questions (from `data/seo/suggest.json` for this page and from
  `keywords.json` → `existing[<page>]`) are not covered? Which pages link to it (`near` lists, blog links)? Then
  list the plan for days 2–6. If the title or desc is weak, fix only that today (`title`/`desc` override).
- **Day 2, depth:** add **one** `local` section (80–140 words) or **two** FAQs to the focus page that answer the
  biggest gap in the audit: a named locality or sector, a real route with a transit range, a documents/insurance
  question, or a student/transfer/office move. Answer in the first sentence. Facts only (local-seo rule 3).
- **Day 3, internal links:** make 3–5 relevant pages link to the focus page: add its slug to the `near` list of
  real neighbouring cities (never more than 8 `near` entries per city), and/or add one natural, contextual
  `<a href="/packers-and-movers-<page>">…</a>` link inside 1–2 existing blog posts in `partials/blog-data.php`
  where it truly fits the text. Anchor text should be descriptive ("packers and movers in Hisar", "Hisar car
  transport"), not the same exact phrase every time. Route pages link to their from/to cities automatically.
- **Day 4, supporting post:** one 700–1000 word blog post that answers a question people search around the keyword
  (from `suggest.json` or the audit), e.g. "How to shift a house within Hisar: a sector-by-sector guide" or "Car
  transport from Amritsar: documents and steps". It must not duplicate an existing post (check `blog_topics_done`
  and the slugs in `blog-data.php`). Link the focus page 2 times with different anchors, plus `/get-quote`. Same
  format and rules as local-seo step 4.
- **Day 5, Hindi/Hinglish:** add one short Hinglish or Hindi-intent FAQ or `local` section to the focus page for
  how people really type it ("<city> mein ghar shift karna", "<city> se bike bhejna", Devanagari city name in the
  answer). One only.
- **Day 6, technical and polish:** re-render the page. Check heading order (one h1; h2/h3 make sense), duplicate
  or near-duplicate sections, keyword repeated more than twice in our additions (fix by rephrasing), JSON-LD
  validity, `areas` with real localities only, and title/desc lengths. Make small fixes only. If nothing needs
  fixing, write "no changes needed" and still log it.
- **Day 7, weekly report and owner kit:** write `data/seo/focus/<page>-<started>-report.md` with what changed this
  week (dates, sections, links, post), and a ready-to-paste **owner kit** for this keyword. These are the things
  only the owner can do, and they move rankings the most:
  Read `focus.json` → `gbp_verified`. While it is **false** (the owner's Google Business Profile could not be
  verified), write no Business Profile items. Give these instead:
  1. A WhatsApp message asking a recent customer in that city for a review on https://movemyvehicle.in/reviews
     (polite, short, Hinglish). Real customers only, never fake reviews.
  2. An Instagram post caption for that city and service (80–120 words, 5–8 relevant hashtags, no prices), plus what
     real photo to take (e.g. "packed car on the carrier in Hisar").
  3. Listing text for directories: one short (≤ 250 characters) and one long (≤ 750 characters) business
     description for Justdial, Sulekha, IndiaMART, Bing Places and Apple Business Connect, with that city's service
     areas. Use the name, phone and address exactly as on the website (from the rendered page), and never invent new ones.
  3b. When `gbp_verified` is true, also add a Business Profile post (100–150 words) and 2–3 Business Profile Q&A entries.
  4. From `data/seo/gsc/` (pulled automatically every morning): the keyword's and the page's position, clicks
     and impressions now vs. the sprint start (`gsc/history/<date>.csv`), related queries the page ranks for
     (`QueryPages.csv`), and the page's index verdict (`index-status.json`). If the folder is empty, say so.
  Add one line to `.claude/seo-agent/OWNER-TODO.md` pointing at the report, and remove that keyword's line from the
  previous week if there is one. Then set `day` to 8 so tomorrow starts the next sprint.

## Rules specific to this agent
- Never change the page's slug, never delete content, never add a new city page (that is the main agent's job).
- The main local-seo agent skips the page in `focus.json` → `current.page` for its second pass, so you do not clash.
  You own that page this week.
- If today's step has nothing worth adding (it is already covered well), do a smaller useful thing for the same
  keyword, or log "nothing needed today". Never pad.
