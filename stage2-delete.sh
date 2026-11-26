#!/bin/bash
# Removes files that no longer exist in Stage 2. Run from the project root (Git Bash / Linux / macOS).
rm -f config/laravelpwa.php config/broadcasting.php \
      app/Providers/BroadcastServiceProvider.php routes/channels.php \
      app/Mail/LasuMail.php resources/views/mail/test-email.blade.php
rm -rf resources/views/wa
php artisan optimize:clear
echo "Stage 2 cleanup done."
