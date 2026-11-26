# Stage 3b: all public pages on the new layout

## Apply
1. Commit or copy your project first.
2. Copy this zip into the project root (overwrite when asked), then `php artisan optimize:clear`.
3. No npm step: public/assets/css/site.css is rebuilt and included.

## Pages moved to the Tailwind layout
About, Programs (list + detail), Announcements (list + detail), Executives, Gallery, Leaders, Contact, 404.
Shared: includes/site/page-header (dark title band), vendor/pagination/site (pagination), share button (native share on phones, copy link elsewhere).
Admin pages still use the old Bootstrap layout (unchanged).

## Behaviour notes / small fixes
- Executives page: it loaded 12 per list but had no page links, so anyone beyond the 12th was hidden. It now shows everyone.
- Executives and Leaders have a live search box (name / position / class).
- Programs list marks past programs, hides RSVP and calendar for them.
- Pagination now shows page numbers (Programs, Announcements, Gallery, Leaders).
- About: years since 1987 are computed on the server; hymn and beliefs text were copied over unchanged.
- Contact: shows field errors, keeps what you typed; the map shows only if set on the Landing page.
- Announcement pages show the posted date (created_at). The old page used a `date` field that the admin form never fills in.
- Shared composer no longer breaks the 404 page if the database is down.

## Test checklist
Open each page on phone width and desktop: /aboutus, /programs and one program, /announcements and one announcement,
/executives (try the search), /leaders, /gallery, /contact (send a message; it should arrive at the email set on the Landing page),
and a wrong URL for the 404 page. On Programs, click Share (phone: share sheet; desktop: "Link copied").
