# Stage 1: static images to Cloudinary (+ dead weight removed)

## Apply (about 5 minutes)
1. Copy everything from this zip into the project root, overwriting files when asked.
2. Check .env has CLOUDINARY_URL (it already does). Nothing new is required.
3. `php artisan config:clear` then `php artisan assets:upload`
   Uploads 17 compressed images (4 MB total) to Cloudinary folder `static/`.
4. `php artisan serve`: open Home, About, Executives, Programs, Announcements, a 404 page.
   Every image should load from res.cloudinary.com.
5. Only now run `bash stage1-cleanup.sh` to delete the old ~42 MB of local images and unused libs.
6. Commit and deploy. Delete `_upload/` afterwards if you want (it is git/vercel-ignored).

## What changed
- NEW  app/helpers.php            cld('hero/top4') -> optimised Cloudinary URL (auto format, auto quality, resized)
- NEW  config/static_images.php   default width per image
- NEW  app/Console/Commands/UploadStaticAssets.php   `php artisan assets:upload`
- EDIT app/Providers/AppServiceProvider.php, config/services.php   load helper, read cloud name
- EDIT 14 views: asset('assets/img/...') and relative "assets/img/..." replaced with cld(...)
  (the relative paths were also broken on nested pages like /program/5)
- EDIT public/assets/css/custom.css + includes/style.blade.php   hero backgrounds come from Cloudinary via CSS variables
- EDIT includes/script + style: removed unused modernizr, swiper, jquery.sticky, animated.headline, gijgo, flaticon
- EDIT public/assets/js/main.js: removed the datepicker/timepicker calls that belonged to gijgo
- EDIT .gitignore, .vercelignore: ignore _upload/

## If something looks wrong
- Image missing: check assets:upload printed a check mark for it.
- Everything is reversible: the old files stay in your git history until you run the cleanup.
