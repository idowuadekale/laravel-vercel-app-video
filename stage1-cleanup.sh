#!/bin/bash
# Run ONLY after `php artisan assets:upload` succeeded and the site shows all images.
# Git Bash / Linux / macOS. Run from the project root.
set -e
rm -rf public/assets/img/hero public/assets/img/blog public/assets/img/gallery public/assets/img/logo
rm -f  public/assets/css/gijgo.css public/assets/css/flaticon.css public/assets/css/style.map
rm -f  public/assets/js/gijgo.min.js public/assets/js/animated.headline.js
rm -rf public/assets/js/vendor/modernizr-3.5.0.min.js public/assets/swiper
# local-only junk that should never be deployed
: > storage/logs/laravel.log
rm -f storage/framework/sessions/* 2>/dev/null || true
echo "Cleanup done. public/assets/img now only keeps favicon.png"
