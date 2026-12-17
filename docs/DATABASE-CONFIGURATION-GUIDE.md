# Database Configuration Guide

## Manual Configuration (If Needed)
The `/install/` wizard automatically writes `config/config.php`. If you migrate servers or change your Hostinger MySQL password later, edit `config/config.php`:

```php
<?php
declare(strict_types=1);

return [
    'db_host'    => 'localhost',
    'db_name'    => 'u123456789_christmas',
    'db_user'    => 'u123456789_user',
    'db_pass'    => 'YOUR_STRONG_PASSWORD',
    'db_charset' => 'utf8mb4',
    'site_url'   => 'https://yourdomain.com',
    'app_env'    => 'production',
    'app_secret' => '64_HEX_CHARACTER_SECRET',
];
```

## Schema Overview (20 Tables)
`database/install.sql` creates: `admin_users`, `settings`, `pages`, `wish_categories`, `wishes`, `wish_tags`, `image_categories`, `images`, `greeting_templates`, `greetings`, `ad_slots`, `analytics`, `page_views`, `share_events`, `games`, `quiz_questions`, `contact_messages`, `cookie_consent_logs`, `redirect_logs`, and `activity_logs`.

## Security Protections
- `config/.htaccess` and `database/.htaccess` block all direct HTTP access.
- All queries use PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`.
- Production errors are logged to `logs/error.log` (blocked from public web access).
