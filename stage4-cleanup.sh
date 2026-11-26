#!/bin/bash
# Removes the old Bootstrap/jQuery site (layouts, includes, CSS, JS, fonts) that nothing uses any more.
# Run ONLY after you have clicked through the public pages and the admin pages and everything looks right.
# Git Bash / Linux / macOS, from the project root.
set -e
rm -f resources/views/layouts/default.blade.php resources/views/layouts/app.blade.php resources/views/layouts/navigation.blade.php
rm -f resources/views/includes/{header,footer,script,style,topsection,seo,pagination,Dashpagination}.blade.php
rm -f resources/views/components/{dropdown,dropdown-link,nav-link,responsive-nav-link}.blade.php
rm -f resources/views/birthdays/index.blade.php
# old public assets (keep site.css, site.js, admin.js, alpine.min.js, favicon)
find public/assets/css -type f ! -name 'site.css' -delete
find public/assets/js  -type f ! \( -name 'site.js' -o -name 'admin.js' -o -name 'alpine.min.js' \) -delete
rm -rf public/assets/js/vendor public/assets/fonts public/assets/swiper
# static images now live on Cloudinary (Stage 1); keep only the favicon locally
rm -rf public/assets/img/hero public/assets/img/blog public/assets/img/gallery public/assets/img/logo
php artisan optimize:clear
echo "Old site removed. public/assets is now:"; du -sh public/assets
