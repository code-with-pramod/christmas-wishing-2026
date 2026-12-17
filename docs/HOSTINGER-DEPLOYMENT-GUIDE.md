# Hostinger Shared Hosting Deployment Guide (hPanel – Zero SSH / Zero Node.js)

## 1. Create a MySQL Database in Hostinger hPanel
1. Log in to **Hostinger hPanel** and open **Websites → Manage** for your domain.
2. In the left sidebar, click **Databases → Management**.
3. Create a new MySQL Database Name, Username, and strong Password.
4. Copy the exact **Database Name**, **Username**, **Password**, and **Host** (`localhost`).

## 2. Verify PHP Version (8.1+)
1. In hPanel, go to **Advanced → PHP Configuration**.
2. Select **PHP 8.1** or **PHP 8.2** (or 8.3) and click **Save**.
3. Ensure `pdo_mysql`, `fileinfo`, `mbstring`, and `gd` are enabled (all enabled by default on Hostinger).

## 3. Upload & Extract `christmas-wishing-2026.zip`
1. Open **Files → File Manager** and navigate into `public_html/`.
2. Remove any default `default.php` placeholder file.
3. Click **Upload** (top right) and upload `christmas-wishing-2026.zip`.
4. Right-click `christmas-wishing-2026.zip` → **Extract** → enter `.` (current `public_html` folder) so `index.php` and `.htaccess` sit directly inside `public_html/`.
5. Delete `christmas-wishing-2026.zip` after extraction.

## 4. Run the Browser Installation Wizard
1. Visit `https://yourdomain.com/` in your browser — you will automatically redirect to `https://yourdomain.com/install/`.
2. Complete all 7 steps:
   - Step 1: Welcome
   - Step 2: Server Requirements check
   - Step 3: Enter Hostinger MySQL credentials (`localhost`, DB name, user, password)
   - Step 4: Enter Website Name, Website URL, and your Admin account credentials
   - Step 5: Click **Install Database Now** (imports all 20 tables and 130+ original wishes/quotes/templates)
   - Step 6: Click **Finish Setup & Lock Installer**
   - Step 7: Log in at `/admin/login.php` (optionally delete `/install/` via File Manager).

## 5. Enable SSL & Force HTTPS in `.htaccess`
1. In Hostinger hPanel, go to **Security → SSL** and activate Free Lifetime SSL for your domain.
2. Open `public_html/.htaccess` in File Manager and uncomment the two HTTPS redirect lines:
   ```apache
   RewriteCond %{HTTPS} !=on
   RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

## 6. Configure Adsterra Monetization
1. Sign in to `/admin/login.php` → **Adsterra Ads**.
2. Paste your official Adsterra Display Banner, Native Banner, or Social Bar scripts into the desired slots.
3. Choose desktop/mobile visibility and page visibility, then check **Enable Slot** and save.

## 7. Connect Google Search Console & Submit Sitemap
1. Add your domain in Google Search Console and copy the HTML verification meta `content` token.
2. In `/admin/seo.php`, paste the token into **Google Search Console Verification Meta Content** and save.
3. Verify ownership in Search Console, then submit your dynamic sitemap URL:
   `https://yourdomain.com/sitemap.xml`

## 8. Live Verification
- Test homepage countdown, live Canvas greeting preview, PNG download, and `/greeting/{token}` shareable URL.
- Test mobile responsiveness on Android Chrome and iPhone Safari.
