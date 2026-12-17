# Admin Panel User Guide (`/admin/`)

- **Dashboard (`/admin/dashboard.php`)**: View total & daily visitors, page views, wishes, images, generated greetings, greeting visits, tracked shares, 14-day traffic chart, top 10 pages, country & device breakdown, and latest activity logs.
- **Wishes & Quotes (`/admin/wishes.php`)**: Add, edit, delete, tag, schedule (`status = scheduled` + `scheduled_at`), and set **Christmas Greeting of the Day** (`is_daily_featured` + `daily_date`). Supports English & Hindi wishes, quotes, Hindi shayari, and captions.
- **Categories (`/admin/categories.php`)**: Manage all 15 wish categories and 10 image categories. Changing a wish category slug automatically registers a 301 redirect.
- **Image Gallery (`/admin/images.php`)**: Upload validated images (max 5 MB, JPG/PNG/WebP/GIF) with automatic GD WebP copy generation, SEO alt text, featured toggle, and sort order.
- **Greeting Templates (`/admin/templates.php`)**: Customize or add greeting card color palettes, fonts, stickers, and active status.
- **User Greetings (`/admin/greetings.php`)**: Inspect generated greeting links, delete inappropriate content, and purge expired greetings according to your retention window.
- **Adsterra Ads (`/admin/advertisements.php`)**: Manage all 8 ad slots (Header, Below Hero, Between Wishes, Between Gallery, Sidebar, Before Footer, Footer, Custom HTML) with per-page and desktop/mobile toggles.
- **SEO & Redirects (`/admin/seo.php`)**: Edit global meta tags, Google Search Console verification, `robots.txt`, Schema.org JSON-LD toggle, and 301 redirect rules.
- **Analytics (`/admin/analytics.php`)**: Review daily traffic, referrers, share platforms, and ad slot renders (distinct from verified Adsterra dashboard revenue).
- **Static Pages (`/admin/pages.php`)**: Edit About Us, Privacy Policy, Terms & Conditions, Disclaimer, Cookie Policy, and Contact Us.
- **Games & Quiz (`/admin/games.php`)**: Toggle each of the 4 games independently and add/remove Christmas trivia questions.
- **Messages & Privacy (`/admin/messages.php`)**: Review Contact Us submissions, reported greetings, and GDPR/DPDP personal data deletion requests.
- **Site & Animations (`/admin/settings.php`)**: Manage logo, favicon, theme colors, announcement bar, countdown, snowfall/Santa/lights/confetti/bell controls, cookie consent gating, and data retention periods.
- **Admin Account (`/admin/users.php`)**: Update admin name, email, and securely hashed password.
