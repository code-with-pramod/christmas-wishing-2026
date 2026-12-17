# Pre-Launch Testing Checklist

1. **Installation Wizard**: Verify redirect from `/` to `/install/`, requirements check, DB import, admin creation, and `config/installed.lock` blocking re-access.
2. **Admin Panel Security**: Verify login rate limiting (5 failed attempts), CSRF protection on forms, session regeneration, and logout.
3. **Frontend & Responsive**: Test Chrome Desktop, Firefox Desktop, Android Chrome, and iPhone Safari — confirm zero horizontal scroll and crisp contrast.
4. **Greeting Generator**: Test all 14 relationships, 8 themes, live Canvas preview, PNG download, shareable `/greeting/{token}` generation, and WhatsApp/Facebook/Native sharing.
5. **Wishes, Quotes & Gallery**: Test category SEO URLs (`/christmas-wishes-for-friends/`, `/christmas-wishes-in-hindi/`), Copy, Copy All, Favorites (`localStorage`), Random Wish, Load More, Image Lightbox, and Pinterest Pin button.
6. **Animations & Games**: Verify snowfall, Santa, Christmas lights, gift surprise, confetti, bell sound OFF by default, `prefers-reduced-motion`, and all 4 games.
7. **Adsterra & Privacy**: Verify non-essential ad scripts stay blocked until advertising consent is granted when consent gating is enabled; verify ads never overlap greeting cards or buttons.
8. **SEO & PWA**: Verify `/sitemap.xml`, `/robots.txt`, canonical tags, Schema.org JSON-LD, `/manifest.json`, `/sw.js`, and `/offline.html`.
