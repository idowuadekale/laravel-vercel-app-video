# Stage 8A: home page, images and everyday polish

## Apply
1. Copy this zip into the project root (overwrite when asked), then `php artisan optimize:clear`.
2. No migration needed.

## What is in it
- Home banner: 1 fixed image (the existing hero4 picture, always first) + up to 4 you add = 5 maximum.
  Admin > Home images shows the fixed image locked, counts "x of 5", and after the 4th upload the add form is replaced by a
  disabled "Maximum reached" button. The server also refuses a 5th upload.
- Photos: every photo is resized and recompressed IN THE BROWSER before upload (about 1600 px, usually 200-800 KB),
  Cloudinary then stores a capped copy (max 1600 px, q_auto:good). The "20 MB" wording is gone. Server limit is 4 MB because
  Vercel rejects request bodies above ~4.5 MB before PHP even sees them.
- Watch button: plays the YouTube video in a window on the same page (watch, youtu.be, live, shorts and playlist links).
  Non-YouTube links still open normally.
- Back-to-top button on the public site and the admin.
- Upcoming programs: up to 6 cards, 3 visible on desktop (2 on tablets, 1 on phones), arrow buttons, swipe, gentle auto-scroll
  that pauses on hover/touch and respects "reduce motion".
- Program cards (home + Programs page): Share menu (phone: native share sheet; computer: WhatsApp, Facebook, X, Telegram, copy)
  and a gold "Check in" button while check-in is open.
- Link previews: program and announcement pages now publish their own title, description and image (1200x630 JPEG),
  so WhatsApp/Facebook show the picture and details when the link is shared. Note: WhatsApp caches previews, so a link
  that was shared before this update may keep the old preview.
- Click any image to see it full size (site and admin, including thumbnails in the dashboard tables). Close with click or Esc.
- Home page stays short: at most 8 leaders, 8 gallery photos, 8 birthdays, 6 programs, each with a "see all" link.
- Admin forms: the Save/Cancel row now stays pinned at the bottom of the screen so nothing can cover it, and the rich-text
  box has a fixed height. (If you ever still see a box covering a button, send me a screenshot of that page.)
- Offline/online notice appears automatically when the connection drops.

## Test checklist
Admin > Home images (add until the limit); upload a big phone photo anywhere (it should say "Optimising" then "Ready (xxx KB)");
home page: Watch, program carousel (arrows, auto-scroll), Share on a card, back-to-top, click a leader photo;
share a program link to WhatsApp and check the preview; turn on airplane mode and reload a page you visited before.
