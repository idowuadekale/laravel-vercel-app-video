# Stage 4: admin redesign (Tailwind)

## Apply
1. Commit or copy your project first.
2. Copy this zip into the project root (overwrite when asked).
3. `php artisan optimize:clear`
4. Unsplash image search now goes through the server so its key is no longer in the browser:
   add `UNSPLASH_ACCESS_KEY=<your key>` to .env (copy the value from the old announcements/create or
   templates/create view in git history) and then ROTATE that key in your Unsplash account, because it was
   visible in client-side code and is in your git history.
5. Test (checklist below). When everything is fine, run `bash stage4-cleanup.sh` to delete the old
   Bootstrap/jQuery site (about 40 files + the old CSS/JS/fonts).

## What changed
- New admin layout (sidebar by role, top bar, delete-confirmation dialog, toast messages) in
  layouts/admin.blade.php + includes/admin/nav.blade.php. `<x-app-layout>` (Breeze) now renders it, so the
  dashboard and Profile page share it.
- 10 small reusable components (components/admin/*): input, select, textarea, image upload with preview,
  rich text (Quill), Unsplash picker, card, row actions, empty state, submit.
- All 36 admin pages rewritten on those components: Dashboard (stats, quick actions, next program, recent
  activity), Executives, Other executives, Team, Leaders, Birthdays, Gallery albums, Announcements, Programs,
  Weekly activities, FAQs, Group images, Home images, Home page content, Social links, Administration year,
  Newsletter (list, new, edit, preview), Audit trail, Admin accounts (admins, super admins, developer view).
- Native date/time inputs replace flatpickr; no jQuery, Bootstrap, DataTables or Font Awesome in the admin.
- public/assets/css/site.css rebuilt (56 KB, 9.9 KB gzipped) to include the admin.

## Bugs found and fixed
- Birthdays edit page was a copy of the Leaders page (wrong fields, wrong route): rewritten properly.
- birthdays/index and BirthdayController::index were dead copies of the Leaders list (no route): removed.
- Audit trail loaded EVERY log row into the browser plus 8 heavy libraries: now server-side paging (25 per
  page) with user/action/record/date filters and a CSV export.
- Unsplash API key was hard-coded in two views: moved server-side (/admin/unsplash). Picks now store the
  1080 px image instead of the multi-megabyte original.
- Old delete buttons used a browser alert; now a proper confirmation dialog.
- "Wednessday" is still spelled that way in the Day list on purpose: existing records and the home page ordering
  use that exact text. Say the word and I will migrate it to "Wednesday".

## Test checklist (log in as admin; then as super and developer if you have them)
Dashboard; for ONE record type with an image (Executives): add, edit (change image), delete.
Programs (date, time, flyer, rich text), Announcements (try Search Unsplash), Activities, FAQs,
Home page content, Social links, Administration year, Home images, Group images,
Newsletter: create, preview, edit; DO NOT press send unless you mean it.
Super/developer: Audit trail filters + Export CSV, Admin accounts.
Phone width: the sidebar opens with the menu button.

## Not touched
Login / register / forgot-password pages still use the Breeze guest layout (Vite).
