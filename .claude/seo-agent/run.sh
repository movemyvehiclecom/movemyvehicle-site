#!/bin/zsh
# Fully automatic local-SEO loop. launchd starts this at login and every hour while the Mac is on.
# A new round runs only if the last finished round is >= MIN_GAP_H hours old; after the round,
# deploy.py uploads the changed files to the live site with verification and auto-rollback.
export PATH="/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin"
MIN_GAP_H=6
ROOT="/Users/sonumaheriya/Sites/MMV public_html"
D="$ROOT/.claude/seo-agent"
cd "$ROOT" || exit 1
LOCK="/tmp/mmv-seo.lock"
if [ -e "$LOCK" ] && kill -0 "$(cat $LOCK)" 2>/dev/null; then exit 0; fi
echo $$ > "$LOCK"; trap 'rm -f "$LOCK"' EXIT

STAMP="$D/.last_round"   # last successful round
FAIL="$D/.last_fail"      # last failed round: retry after RETRY_MIN instead of waiting MIN_GAP_H
RETRY_MIN=60
if [ "$1" != "--force" ]; then
  if [ -e "$STAMP" ]; then
    age=$(( $(date +%s) - $(stat -f %m "$STAMP") ))
    [ $age -lt $((MIN_GAP_H*3600)) ] && exit 0
  fi
  if [ -e "$FAIL" ]; then
    fage=$(( $(date +%s) - $(stat -f %m "$FAIL") ))
    [ $fage -lt $((RETRY_MIN*60)) ] && exit 0
  fi
fi
# need internet (launchd also starts this script whenever the network changes)
curl -s -o /dev/null --max-time 15 https://movemyvehicle.in/ || exit 0

LOG="$D/logs/$(date +%Y-%m-%d_%H%M).log"
# Refresh real Google autocomplete keywords every 14 days (fixed seeds; the agent has no internet itself)
SUG="$ROOT/data/seo/suggest.json"
if [ ! -e "$SUG" ] || [ $(( $(date +%s) - $(stat -f %m "$SUG") )) -ge $((14*86400)) ]; then
  python3 -I "$D/suggest.py" >> "$LOG" 2>&1
fi
echo "=== round start $(date) ===" >> "$LOG"
for attempt in 1 2; do
  claude -p "/local-seo — run one full round now, following the skill exactly. You are unattended." \
    --permission-mode acceptEdits \
    --allowedTools "Read" "Edit" "Write" "Glob" "Grep" "Skill" \
       "Bash(php:*)" "Bash(git add:*)" "Bash(git commit:*)" "Bash(git status:*)" "Bash(git diff:*)" "Bash(git checkout -- :*)" \
       "Bash(ls:*)" "Bash(wc:*)" "Bash(date:*)" "Bash(xmllint:*)" \
    --disallowedTools "Bash(curl:*)" "Bash(wget:*)" "Bash(python:*)" "Bash(python3:*)" "Bash(ftp:*)" "Bash(lftp:*)" "Bash(rm:*)" \
       "Bash(cat:*)" "Bash(sed:*)" "Bash(grep:*)" "Bash(git push:*)" "Bash(git remote:*)" "WebFetch" "WebSearch" \
       "Read(./.env)" "Read(./.env.*)" "Read(./.vscode/**)" "Read(./config.php)" "Read(./data/office/**)" \
       "Read(./data/*.json)" "Read(./.git/**)" \
       "Edit(./.htaccess)" "Edit(./config.php)" "Edit(./quote-handler.php)" "Edit(./office/**)" "Edit(./api/**)" \
       "Edit(./partials/razorpay.php)" "Edit(./partials/head-meta.php)" "Edit(./.claude/**)" "Edit(./route.php)" \
       "Write(./.htaccess)" "Write(./config.php)" "Write(./quote-handler.php)" "Write(./office/**)" "Write(./api/**)" \
       "Write(./partials/razorpay.php)" "Write(./partials/head-meta.php)" "Write(./.claude/**)" "Write(./route.php)" \
    >> "$LOG" 2>&1
  rc=$?
  [ $rc -eq 0 ] && break
  echo "--- round attempt $attempt failed ($rc), retrying in 60s" >> "$LOG"; sleep 60
done
echo "=== round end $(date) exit $rc ===" >> "$LOG"
if [ $rc -eq 0 ]; then
  touch "$STAMP"; rm -f "$FAIL"
else
  touch "$FAIL"
  osascript -e 'display notification "SEO round failed, will retry in 1 hour. See .claude/seo-agent/logs" with title "MMV SEO agent"' 2>/dev/null
fi

echo "=== deploy $(date) ===" >> "$LOG"
python3 -I "$D/deploy.py" >> "$LOG" 2>&1
drc=$?
echo "=== deploy exit $drc ===" >> "$LOG"
if [ $drc -eq 0 ]; then
  echo "- $(date '+%Y-%m-%d %H:%M') deploy ok (log: logs/$(basename $LOG))" >> "$D/deploys.md"
  # keep GitHub (used by the cloud agent) in step with what is live
  git push -q origin main >> "$LOG" 2>&1 || echo "--- git push to GitHub failed" >> "$LOG"
else
  echo "- $(date '+%Y-%m-%d %H:%M') DEPLOY FAILED code $drc, live site rolled back (log: logs/$(basename $LOG))" >> "$D/deploys.md"
  osascript -e 'display notification "Deploy failed, live site rolled back. See .claude/seo-agent/deploys.md" with title "MMV SEO agent"' 2>/dev/null
fi
