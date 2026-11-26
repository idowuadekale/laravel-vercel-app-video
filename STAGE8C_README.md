# Stage 8C: friendly errors, health check, archive and backups

## Apply
1. Copy this zip into the project root (overwrite when asked).
2. `php artisan migrate`  (adds error_logs and archive_runs)
3. `php artisan optimize:clear`
4. Add to Vercel (and your .env): CRON_SECRET (long random text). For Google Drive follow BACKUP_SETUP.md.
   Optional: DB_LIMIT_MB (default 4096).

## Visitors never see an error
Branded pages for 403, 404, 419 (page expired), 429 (too many requests), 500 and 503. They are standalone (no database, no
login lookups), so they still show when the database itself is down. With APP_DEBUG=false there are no technical details anywhere.

## You see everything: Developer > Health
- Status banner and 10 live checks: database connection, database space (% of 4 GB), cache/rate limits, email,
  Cloudinary (plan and usage), errors, newsletter failures, backups, the installable-app files and key settings.
- Every real error is stored (same error = one line with a counter), with page, user, and technical details; mark resolved.
  A red number on the Health menu item shows errors from the last 24 hours. In production you also get an email for a NEW error
  (at most one email per 30 minutes).
- "Send test email" proves mail works. A weekly email warns you when the database passes 85%.
- Account changes, settings changes and sends are already in the audit trail.

## Space plan for the 4 GB database (the site is meant to run forever)
- Archive (monthly, 1st to 3rd): rows older than 12 months from the audit trail, 24 months of attendance, 12 months of
  newsletter delivery logs (and contact messages / gift notices when those arrive) are saved to Google Drive, then removed.
  Nothing is deleted unless the upload succeeded. Edit months in config/retention.php.
- Daily clean-up: expired cache entries, old password-reset tokens, error log older than 90 days.
- Full snapshot (no passwords) of your important tables once a month, never deleted.
- Subscribers, birthdays, programs and the other lists you manage are never auto-deleted.
- Health page: Run archive now / Take full snapshot now; list of the last backup files.
- Terminal alternative: php artisan data:maintain --snapshot

## Test checklist
Visit /something-that-does-not-exist (friendly 404). Developer > Health: all cards load; Send test email arrives.
After setting Google variables: Take full snapshot now, check your Drive folder. To test errors: with APP_DEBUG=false trigger
any 500 in a test copy and see the entry (and email) appear.
