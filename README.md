# Shree Ji Enterprises — Hostinger Git Deployment Ready

PHP 8.1+ website with an authenticated content editor (`/admin.php`), product catalog, multi-image product detail pages, and local SEO service-area landing pages for Jhansi.

## Deployment Folder Structure (Hostinger Git Auto-Deploy to `public_html/`)

```text
/domains/shreeji.codnzy.online/public_html/   ← Repository root deployed directly here
├── .htaccess             ← HTTPS redirect, clean URLs & strict protection for app/ and storage/
├── index.php             ← Entrypoint
├── services.php / services/
├── products.php / products/
├── product.php / product/
├── portfolio.php / portfolio/
├── testimonials.php / testimonials/
├── contact.php / contact/
├── service-area.php / service-area/
├── admin.php
├── 404.php
├── robots.txt
├── sitemap.xml
├── assets/
│   ├── css/
│   ├── images/
│   ├── js/
│   └── uploads.php       ← Streams uploaded images securely from app/uploads/
├── app/                  ← Protected by root .htaccess & app/.htaccess (HTTP 403)
│   ├── .htaccess
│   ├── config/
│   ├── data/             ← Writable by PHP (stores content.json & admin.json)
│   ├── helpers/
│   ├── includes/
│   └── uploads/          ← Writable by PHP (stores uploaded images)
└── storage/              ← Protected by root .htaccess & storage/.htaccess (HTTP 403)
```

## Hostinger Configuration Checklist

1. In Hostinger **hPanel → Git**, deploy `main` directly into `/domains/shreeji.codnzy.online/public_html` (leave the deploy path empty / root `public_html`).
2. Ensure **PHP 8.1+** and **SSL (HTTPS)** are enabled for `shreeji.codnzy.online`.
3. Ensure `app/data/` and `app/uploads/` have `755` permissions so `/admin.php` can save `content.json`, `admin.json`, and uploaded images.
4. Visit `https://shreeji.codnzy.online/admin.php` to create your 12+ character admin password.

## Local Preview

```bash
php -S 127.0.0.1:8000
```
