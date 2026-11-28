# Shree Ji Enterprises website

A PHP 8+ website with an authenticated content editor. Upload the contents of `public_html/` to the hosting account's web root. Upload `app/` as a sibling folder beside `public_html`, and keep it outside the public web root. Make `app/data/` writable by PHP; it stores the content JSON and admin password hash. Uploaded images are kept in `app/uploads/` and served by the `assets/uploads/` rewrite in `.htaccess`.

## First launch

1. Enable HTTPS and PHP 8.1 or newer.
2. Set the canonical URL in `app/config/config.php`. The starter business phone, WhatsApp number, and address can be updated from `/admin.php`.
3. Visit `/admin.php` and create a strong administrator password (12+ characters). The editor covers business settings, homepage text, hero image uploads, brands, services, products and spares, AMC plans, gallery, customer reviews, FAQs, and service areas.
4. Use the editor's preview link to review changes. Booking requests open a WhatsApp message for the visitor to review and send.

The site uses JSON content rather than a database and requires PHP 8.1+, Apache `mod_rewrite`, and permission for PHP to write to `app/data/` and `app/uploads/`. `public_html/.htaccess` handles HTTPS redirect, private paths, upload routing, and security headers. Back up `app/data/content.json`, `app/data/admin.json`, and `app/uploads/` along with the site files. Check `public_html/robots.txt` and `public_html/sitemap.xml` and set the canonical domain before launch.
