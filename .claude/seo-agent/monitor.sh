#!/bin/zsh
# Uptime monitor for movemyvehicle.in, started by launchd every 10 minutes.
# Checks a few key pages; after 2 failed checks in a row it shows a macOS notification,
# and it shows another one when the site is back. Log: .claude/seo-agent/logs/monitor.log
export PATH="/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin"
D="/Users/sonumaheriya/Sites/MMV public_html/.claude/seo-agent"
LOG="$D/logs/monitor.log"; STATE="$D/.monitor_fails"
# no internet on this Mac -> nothing to say about the site
curl -s -o /dev/null --max-time 10 https://www.google.com/generate_204 || exit 0
bad=""
for u in / /get-quote /packers-and-movers-hisar /packers-and-movers-mumbai /sitemap.xml; do
  r=$(curl -s -o /dev/null -w "%{http_code} %{time_total}" --max-time 20 -A "mmv-uptime-monitor" "https://movemyvehicle.in$u")
  code=${r%% *}; t=${r##* }
  if [ "$code" != "200" ]; then bad="$bad $u=$code"
  elif [ ${t%%.*} -ge 8 ]; then bad="$bad $u=slow(${t}s)"; fi
done
fails=$(cat "$STATE" 2>/dev/null || echo 0)
if [ -n "$bad" ]; then
  fails=$((fails+1)); echo $fails > "$STATE"
  echo "$(date '+%F %T') FAIL($fails):$bad" >> "$LOG"
  [ $fails -eq 2 ] && osascript -e "display notification \"Site problem:$bad\" with title \"movemyvehicle.in DOWN or slow\" sound name \"Basso\"" 2>/dev/null
else
  if [ $fails -ge 2 ]; then
    echo "$(date '+%F %T') RECOVERED" >> "$LOG"
    osascript -e 'display notification "All pages answer normally again." with title "movemyvehicle.in is back up"' 2>/dev/null
  fi
  echo 0 > "$STATE"
  # keep the log small: one OK line per hour
  [ "$(date +%M)" -lt 10 ] && echo "$(date '+%F %T') ok" >> "$LOG"
fi
tail -n 2000 "$LOG" > "$LOG.tmp" 2>/dev/null && mv "$LOG.tmp" "$LOG"
