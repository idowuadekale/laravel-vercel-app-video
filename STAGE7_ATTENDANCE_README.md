# Stage 7: program check-in and check-out (QR code)

## Apply
1. Copy this zip into the project root (overwrite when asked).
2. `php artisan migrate`   (adds checkin_token + checkin_open to programs, creates the attendances table;
   every existing program gets its own check-in link automatically)
3. `php artisan optimize:clear`, then deploy as usual (the build runs migrate).

## How it works
Admin > Attendance > pick a program (or click the clipboard icon on the Programs page):
- Shows the program's QR code and link. Print a poster (print dialog), download the QR as a PNG, or copy the link.
- "Open check-in" when the program starts, "Close check-in" when late-comers should stop.
- People scan the QR with their phone camera, enter name (department and level are optional) and tap Check in.
  The phone remembers them, so the same page then shows a big Check out button for when they leave.
  On another phone they can check out by typing the name they used.
- Admin sees who is here, in/out times and stay length, average stay, can search, remove a record, add people
  manually (no phone), export CSV (times in Lagos time), and "Check everyone out" at the end of the program.

## Details worth knowing
- One record per person per program (matched by name ignoring case and extra spaces), so double scans do not create duplicates.
- Check-in only works while it is open; check-out always works.
- Spam protection: hidden honeypot field + 60 requests/minute per IP (generous, because a venue shares one Wi-Fi address).
- The check-in pages are never cached by the service worker and are hidden from search engines (robots.txt + noindex).
- The QR generator is built into the site (public/assets/js/qr.js, no external service). I tested it by decoding
  38 generated codes across all supported sizes with OpenCV: all decoded correctly.
- Attendee data collected: name, optional department and level, in/out times. Nothing else.

## Test checklist
1. Admin > Attendance > open a program; the QR and link appear. Press "Open check-in".
2. On your phone scan the QR (or open the link): check in with a name; reload: you see "You are checked in" and a Check out button.
3. Check out; the admin page shows the time and stay.
4. Try the link while check-in is closed (should say not open); try a second phone checking out by name.
5. "Print poster" shows only the poster in the print preview; "Download QR" saves a PNG; Export CSV opens in Excel.
