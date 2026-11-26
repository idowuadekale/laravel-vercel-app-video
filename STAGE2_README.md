# Stage 2 (2a cleanup + 2b controllers)

## Apply
1. Copy this zip's contents into the project root (overwrite when asked).
2. `bash stage2-delete.sh`      (removes dead files and clears caches)
3. `php artisan migrate`        (drops the two WhatsApp tables if they exist)
4. `php artisan route:list`     (should list without errors)

## Click-through test (5 minutes, logged in as admin)
For ONE record type that has an image (e.g. Executives) and ONE without (e.g. FAQs):
create -> edit (change text, then change image) -> delete.
Then once each: Programs (check the time shows correctly), Announcements, Team, Hero image, Landing page, Social links, Administration year, a Newsletter template.
Public side: Home, Programs, a program page, Announcements, Executives, contact form.

## 2a: cleanup and safety
- Removed the public /testroute (anyone could trigger an email) and its mail class and view
- Unsubscribe links are now signed: nobody can unsubscribe someone else by guessing an email.
  NOTE: unsubscribe links in newsletters already sent will stop working (403). New emails work.
- TrustProxies now trusts Vercel's proxy (needed for https detection and for signed links to validate)
- Contact form now sends to the email set on the Landing page (it was reading a column that does not exist, so it always fell back to the hardcoded APP_MAIL Gmail)
- Removed duplicate "/" route, commented WhatsApp block, empty wa views folder
- Added migration that drops wa_messages and wa_subscribers
- Removed dead config: laravelpwa (still said "My Lite App"), broadcasting, BroadcastServiceProvider, channels routes

## 2b: controllers
- NEW app/Services/CloudinaryService.php   upload() and delete() in one place (never deletes static/ images)
- NEW app/Http/Controllers/Concerns/ManagesRecords.php   validate + save + image + audit trail, once
- AuditService gained created()/updated()/deleted() helpers
- 12 controllers rewritten on top of them: 2,124 -> about 1,470 lines in total including the new shared code
- Route names, URLs and views are unchanged

## Bugs fixed on the way
- Deleting a Secretary was broken: the route called destroySec(), which did not exist
- Editing a Program, Announcement or Newsletter generated a new slug every time (changing its link). Slugs are now created once
- A new image now uploads before the old one is deleted (a failed upload no longer loses the old picture)
- Name length rule was 150 on create and 100 on edit for Executives/Secretaries; both are 150 now
