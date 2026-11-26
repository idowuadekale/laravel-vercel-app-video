# Stage 6: production readiness + public birthdays

## Apply (in this order)
1. Commit/copy your project first. Make sure Stage 4 (admin) and Stage 5 (PWA) are already applied.
2. Copy this zip into the project root (overwrite when asked).
3. `bash stage6-cleanup.sh`      (removes registration, e-mail verification, the Vite toolchain, old profile partials)
4. `bash scripts/clean-env.sh`   (removes unused keys from your local .env, keeps .env.bak; adds the new ones)
5. `php artisan migrate`         (cache table, newsletter_deliveries table, drops the WhatsApp tables)
6. Test, then follow PRODUCTION.md for the Vercel variables and first deploy.

## New / changed
- Public Birthdays page (/birthdays): month picker, "celebrating today", day and month only (no birth year).
  A "Birthdays in <month>" band on the home page (up to 8) and a footer link.
- Newsletter sending rebuilt: sent in batches of NEWSLETTER_BATCH (default 5) from a progress window, resumable, nobody
  gets the same newsletter twice, failed addresses can be retried. (Old version emailed everyone inside one request,
  which would time out on Vercel.)
- Admin: Subscribers page (search, remove, export CSV).
- Login, forgot/reset/confirm password and Profile restyled on the new design. No more public registration or
  email-verification step (accounts are created by super admins; the old register page could never have worked: users have no default role).
- Vite/Node build removed: deploys no longer run npm. package.json has no dependencies. To rebuild CSS after editing
  site views: `npm run build:site` (uses npx, nothing to install).
- vercel.json: long-lived caching for CSS/JS/icons, security headers; asset URLs use a content hash.
- Rate limits: login 10/min, contact 5/min, newsletter signup 6/min, password-reset email 5/min.
- Dynamic /sitemap.xml (pages, programs, announcements) + robots.txt (hides admin, points to the sitemap).
- Config: personal Gmail address removed from config/app.php (APP_MAIL / MAIL_FROM_ADDRESS now); unused APP_LOGO_URL removed.
- New .env.example (only keys the app uses), scripts/clean-env.sh, PRODUCTION.md.
- Newsletter and subscribe form: signup validation errors now show under the home page form.

## Test checklist
/birthdays (try the months), home page birthdays band, /login, forgot password email, Profile (save, change password),
Subscribers page, Newsletter > send to a test list (add your own email as a subscriber first): progress bar, then
send again (should say everyone already received it), /sitemap.xml, a wrong page for the 404, contact form 6 times quickly (should be throttled).
