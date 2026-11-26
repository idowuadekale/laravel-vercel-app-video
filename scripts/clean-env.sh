#!/bin/bash
# Removes settings this app no longer uses from your local .env (keeps a backup at .env.bak).
#   bash scripts/clean-env.sh            # cleans ./.env
#   bash scripts/clean-env.sh path/.env  # or any other file
# Removed: Pusher/Vite-Pusher, AWS, Redis, Memcached, BROADCAST_DRIVER, WhatsApp (WA_*), APP_LOGO_URL.
# Added if missing: APP_MAIL, MYSQL_ATTR_SSL_CA, NEWSLETTER_BATCH, UNSPLASH_ACCESS_KEY.
set -e
f="${1:-.env}"
[ -f "$f" ] || { echo "No $f found"; exit 1; }
cp "$f" "$f.bak"
grep -vE '^(PUSHER_|VITE_|AWS_|REDIS_|MEMCACHED_|BROADCAST_DRIVER=|WA_|APP_LOGO_URL=)' "$f.bak" | cat -s > "$f"
for kv in "APP_MAIL=" "MYSQL_ATTR_SSL_CA=" "NEWSLETTER_BATCH=5" "UNSPLASH_ACCESS_KEY="; do
  key="${kv%%=*}"
  grep -q "^${key}=" "$f" || printf '%s\n' "$kv" >> "$f"
done
echo "Cleaned $f (backup: $f.bak). Lines: $(wc -l < "$f.bak") -> $(wc -l < "$f")"
