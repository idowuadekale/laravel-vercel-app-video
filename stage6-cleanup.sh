#!/bin/bash
# Removes files that no longer exist in Stage 6 (registration, e-mail verification, Vite toolchain, old profile partials).
# Run from the project root (Git Bash / Linux / macOS), after copying the Stage 6 patch in.
set -e
rm -f app/Http/Controllers/Auth/{RegisteredUserController,EmailVerificationPromptController,VerifyEmailController,EmailVerificationNotificationController}.php
rm -f resources/views/auth/{register,verify-email}.blade.php
rm -f resources/views/profile/partials/{update-profile-information-form,update-password-form,delete-user-form}.blade.php
rm -f resources/views/components/{modal,secondary-button,danger-button}.blade.php resources/views/layouts/{app,navigation}.blade.php
rm -f tests/Feature/Auth/{RegistrationTest,EmailVerificationTest}.php
rm -f vite.config.js postcss.config.js tailwind.config.js resources/css/app.css public/sitemap.xml
rm -rf resources/js public/build node_modules package-lock.json
php artisan optimize:clear
echo "Stage 6 cleanup done. Next: php artisan migrate"
