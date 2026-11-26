# Stage 3: new public layout + premium home page (Tailwind)

## Before you apply
Commit or copy your current project first: this replaces resources/views/welcome.blade.php.

## Apply
1. Copy this zip's contents into the project root (overwrite when asked).
2. `php artisan optimize:clear`
3. `php artisan serve`, open http://127.0.0.1:8000 and test the checklist below.
No npm install or build is needed: public/assets/css/site.css is already compiled and committed.

## What is new
- layouts/site.blade.php            new public layout (SEO, fonts, header, footer, toast, give modal)
- includes/site/*                   header, footer, socials, give modal
- components/icon.blade.php         <x-icon name="..."/> inline SVG icons (no Font Awesome needed)
- welcome.blade.php                 the new home page (hero slider, next-gathering countdown, about, leaders,
                                    weekly activities, upcoming programs, gallery + lightbox, FAQ, giving,
                                    newsletter, journal, announcements popup)
- public/assets/css/site.css        compiled Tailwind (38 KB, 7 KB gzipped; the old Bootstrap stack was about 300 KB)
- public/assets/js/site.js          countdown + popup + scroll reveal (2 KB)
- public/assets/js/alpine.min.js    Alpine 3.14.9, served locally (no CDN)
- helpers: cloud_img($url, $width)  resizes/optimises admin-uploaded Cloudinary images on the fly; asset_v() cache-busting
- tailwind.site.config.js, resources/css/site.css, package.json scripts: npm run build:site / watch:site
  (run it only when you change classes in the site views)

## Small fixes included
- Share image (og:image) and JSON-LD logo pointed to a file that never existed -> now Cloudinary
- Home page runs 2 fewer queries (announcements moved out of the view) and loads the 12 latest gallery photos instead of all
- The old page had two <title> tags; the new layout has one per page
- Admin uploads were served as full-size originals; the new page requests resized WebP/AVIF versions
- Program countdowns now use Lagos time (+01:00) for every visitor
- Add to calendar is a plain Google Calendar link (no script)
- Service-worker registration no longer reloads the page on a visitor's first visit
- AppServiceProvider: https detection uses app()->environment() (env() returns null when config is cached)

## Test checklist
Home on phone width and desktop: hero images fade, countdown ticks, nav menu opens on mobile.
Leaders cards, activities expand/collapse, programs show RSVP + calendar link, gallery lightbox opens/closes (Esc),
FAQ opens, "Support the fellowship" modal + copy buttons, newsletter subscribe (a green toast should appear),
announcements popup appears once per day (clear localStorage key announcementShownToday to see it again).

## Not migrated yet
About, Programs, Announcements, Executives, Gallery, Contact still use the old Bootstrap layout,
so their header/footer look different until Stage 3b. Admin pages are untouched.
