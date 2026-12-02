# Stage 8D: email fix + new emails, campuses, contact inbox, gift notices

## Apply
1. Copy this zip into the project root (overwrite when asked).
2. `php artisan migrate`   (campus column, contact_messages, gift_notices)
3. `php artisan optimize:clear`
No new environment variables. (MAIL_TIMEOUT is optional, default 8 seconds.)

## 1. The subscription error (fixed)
Cause: the "welcome" email sent right after someone subscribes used a template copied from the newsletter, which needs
variables ($subject, $content ...) that the welcome email never supplies, so sending it crashed. The person was already saved,
so a second try said "already subscribed", and the form looked broken.
Fixed three ways: a proper welcome template; the subscription is saved and confirmed even if the welcome email cannot be sent
(the mail problem is recorded in Developer > Health > Errors); and a mail-server timeout (8 s) so a dead mail server cannot hang the page.

## 2. New email design (all emails share one modern layout)
Logo header with gold line, clean typography, big buttons, social links and address in the footer, mobile friendly.
- Newsletter / announcement email: cover picture, headline, your rich text, attached picture, buttons, signed unsubscribe link.
- Welcome email on subscribing.
- Contact notification to you: sender, email, WhatsApp, message, Reply and Chat on WhatsApp buttons, link to the inbox.
- Gift notice email to you (with the receipt picture).
- Password-reset email (branded, replaces the plain Laravel one).
- Unsubscribe is now two steps (confirm page), because mail scanners open links and used to unsubscribe people by accident.
Images in emails are served as PNG/JPG (many mail apps cannot show WebP).

## 3. Campuses and executives (replaces "Past and present leaders")
- Executives and secretaries now have a Campus (Ojo main, Ikeja, Epe). Edit the list in config/fellowship.php.
- Public Executives page: campus tabs with counts, search after 3 letters. A "Secretaries & assistants" section appears for a
  campus only when someone was added there, so nothing is shown unless the new exco approves it.
- "Other executives" is now "Secretaries & assistants" (menu, pages).
- The Past and present leaders page, its admin pages, menu items, footer link and sitemap entry are removed. The old
  `leaders` database table is left untouched so no data is lost (it can be dropped later).
- Existing executives and secretaries are set to Ojo; change the ones serving at Ikeja or Epe.

## 4. Contact inbox
Contact page messages are now SAVED first, then emailed (a mail problem can no longer lose a message). New optional WhatsApp number.
Admin > Inbox > Messages: numbered list with total, unread highlighted, search (after 3 letters) and status filter that update
without reloading, WhatsApp chip that opens WhatsApp with a ready greeting, message page with Reply by email / Chat on WhatsApp /
Mark replied / Delete. Unread count badge in the menu and a dashboard tile.

## 5. Gift notices ("I have sent my gift")
In the Support window: name (optional), amount (optional), WhatsApp (optional), receipt photo (optional, resized automatically).
You get an email, and Admin > Inbox > Gift notices lists them with the receipt (click to enlarge), Confirm button, "Say thanks"
WhatsApp link, totals of confirmed gifts. Amounts are what the giver typed, so confirm against your bank alert.

## Also
- Public pages now show form validation messages in the toast (for example a wrong WhatsApp number).
- Tables on phones turn into cards on the new inbox and gift pages.
- Service worker v6 (leaders page removed from the offline list).

## Test checklist
Subscribe with a new email on the home page (success message, welcome email arrives, button in it works), subscribe again
(says already subscribed). Click Unsubscribe in an email (confirm page, then done).
Contact page: send a message with and without a WhatsApp number; see it in Admin > Messages; click the WhatsApp chip.
Support window: send a gift notice with a receipt; see it in Admin > Gift notices; Confirm it.
Executives page: tabs for Ojo / Ikeja / Epe. Admin > Executives: choose the campus when adding.
Developer > Health > Send test email.
