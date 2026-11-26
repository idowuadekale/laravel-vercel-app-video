# Production checklist (Vercel)

## 1. Environment variables to set in Vercel (Project > Settings > Environment Variables, "Production")

| Variable                                                                                                            | Value                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| APP_NAME                                                                                                            | LASU C&S Chapter                                                                                         |
| APP_ENV                                                                                                             | production                                                                                               |
| APP_DEBUG                                                                                                           | false (never true in production: it prints secrets in error pages)                                       |
| APP_KEY                                                                                                             | output of `php artisan key:generate --show` (keep the SAME value forever, changing it logs everyone out) |
| APP_URL                                                                                                             | https://lasucns.vercel.app                                                                               |
| APP_MAIL                                                                                                            | optional fallback for contact-form messages (the email on the Landing page wins)                         |
| LOG_CHANNEL                                                                                                         | stderr                                                                                                   |
| LOG_LEVEL                                                                                                           | warning                                                                                                  |
| DB_CONNECTION / DB_HOST / DB_PORT / DB_DATABASE / DB_USERNAME / DB_PASSWORD                                         | your hosted MySQL                                                                                        |
| MYSQL_ATTR_SSL_CA                                                                                                   | only if your database requires TLS (path to the CA file inside the project)                              |
| SESSION_DRIVER                                                                                                      | cookie (Vercel instances are temporary, so file sessions would log people out)                           |
| SESSION_LIFETIME                                                                                                    | 120                                                                                                      |
| SESSION_SECURE_COOKIE                                                                                               | true                                                                                                     |
| CACHE_DRIVER                                                                                                        | database (needed so login/contact/subscribe rate-limits work; the table is created by `migrate`)         |
| QUEUE_CONNECTION                                                                                                    | sync                                                                                                     |
| MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION, MAIL_FROM_ADDRESS, MAIL_FROM_NAME | your SMTP provider                                                                                       |
| NEWSLETTER_BATCH                                                                                                    | 5 on the free Hobby plan (10 s function limit); up to 20 on Pro                                          |
| CLOUDINARY_URL                                                                                                      | cloudinary://API_KEY:API_SECRET@CLOUD_NAME                                                               |
| UNSPLASH_ACCESS_KEY                                                                                                 | your (rotated) Unsplash key                                                                              |

Do NOT set: PROD*DB*_ (only for `db:pull`/`db:push` on your computer), PUSHER\__, AWS*\*, REDIS*_, WA\__.

## 2. Mail provider

Gmail/personal SMTP is limited (about 500 emails a day) and often blocks bulk mail. For a growing list use a
transactional SMTP service (Brevo, Resend, Mailgun, SendGrid, Amazon SES) and put its SMTP details in the MAIL\_\* variables.

## 3. What a deploy does now (composer "vercel-build")

config:cache, route:cache, view:cache, migrate --force. The old `npm ci` + `npm run build` step is gone (no Vite any more),
so deploys are faster. Because config is cached at build time, change variables in Vercel and REDEPLOY for them to apply.

## 4. Before the first production deploy of this version

- Rotate: DB password, mail password, Cloudinary secret, Unsplash key, WhatsApp token (if it ever worked), any AWS/Pusher keys that were in .env.
- `bash scripts/clean-env.sh` on your computer, then `git status` and make sure `.env` is NOT tracked.
- Run the migrations locally once (`php artisan migrate`): this adds the cache and newsletter_deliveries tables and drops the WhatsApp tables.
- After deploy open: /, /programs, /sitemap.xml, /login, log in, send yourself a test newsletter (create a subscriber with your own email first).

## 5. Things that are intentionally different in production

- No public registration: super admins/developers create accounts in Admin accounts.
- Login: 10 attempts/min; contact form: 5/min; newsletter signup: 6/min (per visitor).
- Newsletter: sent in small batches with a progress window; nobody gets the same newsletter twice; failed addresses can be retried.
- Static files (CSS/JS/icons) are cached for a year by content hash; pages are never cached by the CDN.
