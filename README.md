# Shree Ji Enterprises — Hostinger-Ready PHP Website

PHP 8.1+ website with a built-in authenticated content editor (`/admin.php`), product catalog, multi-image product detail pages, and local SEO service-area landing pages for Jhansi.

## Folder Structure (Hostinger Standard)

```text
shreeji/                  ← Domain root on Hostinger (domains/yourdomain.com/)
├── app/                  ← Private backend files, JSON data & uploaded images (outside web root)
│   ├── config/
│   ├── data/             ← Writable by PHP (stores content.json & admin.json)
│   ├── helpers/
│   ├── includes/
│   └── uploads/          ← Writable by PHP (stores uploaded images)
├── public_html/          ← Hostinger web root (upload contents here)
│   ├── assets/
│   │   ├── css/
│   │   ├── images/
│   │   ├── js/
│   │   └── uploads.php   ← Streams uploaded images securely from ../app/uploads/
│   ├── .htaccess
│   ├── index.php
│   ├── services.php
│   ├── products.php
│   ├── product.php
│   ├── portfolio.php
│   ├── testimonials.php
│   ├── contact.php
│   ├── service-area.php
│   ├── admin.php
│   ├── 404.php
│   ├── robots.txt
│   └── sitemap.xml
└── storage/              ← Protected storage directory
```

## Deploying to Hostinger

1. Enable **PHP 8.1+** and **SSL (HTTPS)** in Hostinger hPanel.
2. Open Hostinger **File Manager** → `domains/yourdomain.com/`:
   - Upload `app/` and `storage/` directly inside `domains/yourdomain.com/` (alongside `public_html/`).
   - Upload the contents of `public_html/` into `domains/yourdomain.com/public_html/`.
3. Ensure `app/data/` and `app/uploads/` have `755` permissions (writable by PHP).
4. Update your live domain in `public_html/robots.txt` and `public_html/sitemap.xml` (canonical URLs in `app/config/config.php` auto-detect your Hostinger domain automatically).
5. Visit `https://yourdomain.com/admin.php` to create your 12+ character admin password and manage site content.

## Local Preview

```bash
php -S 127.0.0.1:8000 -t public_html
```
