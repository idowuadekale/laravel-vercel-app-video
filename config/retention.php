<?php

return [
    // Size of the database plan (MB). The Health page warns at 70% and 85%.
    'db_limit_mb' => (int) env('DB_LIMIT_MB', 4096),

    // Rows older than this are exported to the backup destination (Google Drive), then removed.
    // Tables that do not exist yet are skipped. Lists you manage yourself (subscribers, birthdays, ...) are never touched.
    'tables' => [
        'audit_trails' => ['label' => 'Audit trail', 'column' => 'created_at', 'months' => 12],
        'attendances' => ['label' => 'Program attendance', 'column' => 'created_at', 'months' => 24],
        'newsletter_deliveries' => ['label' => 'Newsletter delivery log', 'column' => 'created_at', 'months' => 12],
        'contact_messages' => ['label' => 'Contact messages', 'column' => 'created_at', 'months' => 24],
        'gift_notices' => ['label' => 'Gift notices', 'column' => 'created_at', 'months' => 24],
    ],

    // Tables copied in full (never deleted) once a month so a restore is always possible. Passwords are never exported.
    'snapshot' => [
        'tables' => ['users', 'subscribes', 'birthdays', 'programs', 'announcements', 'executives', 'secretaries', 'teams', 'faqs', 'activities', 'galleries', 'images', 'hero_images', 'landing_pages', 'social_media', 'administration_years', 'email_templates', 'site_settings'],
        'hidden_columns' => ['password', 'remember_token'],
    ],

    'rows_per_run' => 3000,     // per table, per run (keeps each run fast; the rest follows in the next run)
    'error_log_days' => 90,     // error log entries older than this are removed
];
