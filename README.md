# Shree Ji Enterprises website

PHP 8.2+ website with administrator sign-in at `/login` and a MySQL-backed dashboard at `/admin.php`. Use PHP 8.3 on Hostinger. The application uses PDO MySQL, fileinfo and sessions. Excel import uses the bundled Composer dependencies and PHP's zip, XML, mbstring, iconv and GD extensions.

## Deploy to Hostinger

1. In hPanel, open the destination PHP/HTML website and select PHP 8.3 in **PHP Configuration**. Enable `pdo_mysql`, `fileinfo`, `zip`, `mbstring`, `iconv`, `gd`, `dom`, `simplexml`, `xml`, `xmlreader` and `xmlwriter` where applicable.
2. Upload the Hostinger ZIP through File Manager and extract it inside `public_html`. `index.php`, `.htaccess`, `.user.ini`, `app/`, `assets/`, `database/` and `vendor/` should be directly in `public_html`. The release ZIP includes `vendor/`, so Composer is already taken care of. Make sure `app/uploads/` is writable by the hosting account.
<<<<<<< HEAD
3. Create a MySQL database and assign a database user in hPanel. In phpMyAdmin, select that database before importing `database/schema.sql` from the unzipped package. The file creates the four application tables and seeds the starter site content.
=======
3. Create a MySQL database and user in hPanel. In phpMyAdmin, select the new database and import `database/schema.sql` from the unzipped package. It creates the tables and loads the starter website catalog.
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
4. In `public_html`, duplicate `.env.example` as `.env`. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASSWORD` from hPanel. Copy the full database and user names, including any account prefix. Set `DB_SETUP_KEY` to a private random value from your password manager and keep `APP_DEBUG=false`.
5. Open `https://your-domain/login`, enter your setup key and create your administrator account. Open the homepage and `/products/`, then sign into `/admin.php` to verify the catalog. You can clear `DB_SETUP_KEY` once the admin account is created.

The package includes upload settings for a spreadsheet up to 4 MB and a photo ZIP up to 48 MB. If the host enforces smaller limits, use hPanel to set `upload_max_filesize` to at least `48M` and `post_max_size` to at least `54M`, or upload smaller batches.

Official hPanel instructions are available for [uploading a PHP website](https://www.hostinger.com/support/1583289-how-to-manually-transfer-a-website-from-another-provider-to-hostinger/), [importing the database](https://www.hostinger.com/support/1864324-how-to-upload-and-set-up-your-database-at-hostinger/) and [setting PHP options](https://www.hostinger.com/support/4667515-how-to-manage-php-extensions-and-options-in-hostinger/).

## Configure MySQL

1. Create a MySQL database and a database user with access to it. Use `utf8mb4`.
2. Copy `.env.example` to `.env`. Enter `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`. Set `DB_SETUP_KEY` to a long, random private value. The local file is ignored by Git and protected from HTTP access. If working from source, run `composer install` for Excel import.
3. From the repository root, run:

   ```sh
   php database/install.php
   ```

   The installer creates the tables, imports existing `app/data/content.json` and `app/data/admin.json` if present, and otherwise seeds the site content. It never replaces existing MySQL content or an existing admin account. Run it again safely after deployment if needed.

4. Open `/login`. Sign in with the configured administrator email and password. For a new installation, enter the private setup key, an administrator email and a password with 12 to 72 characters. Imported password-only accounts must have an email assigned before signing in. Run the installer to add the email column when upgrading an older database.
5. Ensure PHP can write to `app/uploads/`. Database content and password hashes are stored in MySQL; uploaded image files are stored in this protected directory and served by `assets/uploads.php`.

The project automatically loads `.env` for web requests and CLI commands, including the database installer. Server environment variables take priority over `.env`; both take priority over the optional legacy `app/config/database.local.php`. `.env.example` contains no private setup key and can be committed. Never publish or commit your real `.env`.

Additional connected settings are `APP_URL` (leave empty to detect the current host), `APP_TIMEZONE`, `APP_DEBUG`, `ADMIN_SESSION_LIFETIME`, `ADMIN_LOGIN_MAX_ATTEMPTS`, `ADMIN_LOGIN_WINDOW_SECONDS`, `UPLOAD_MAX_BYTES`, and `UPLOAD_MAX_PIXELS`. Limits are validated on startup. PHP's own `upload_max_filesize` and `post_max_size` can impose lower upload limits. `APP_URL`, when specified, must be a root origin such as `http://localhost:8000`; the site's existing absolute asset links require a web root or virtual host rather than a subfolder deployment.

For a fresh database, use either the phpMyAdmin import or the PHP installer. After importing, point `.env` to the same database and open `/login` to create the first administrator with `DB_SETUP_KEY`. The database username and password go in `.env`. The email and password you create at `/login` are your dashboard credentials.

Use the PHP installer to upgrade an existing database or migrate legacy JSON files. Back up the database and JSON files before upgrading.

Database errors return HTTP 503; the site does not silently fall back to file storage. Back up the MySQL database and `app/uploads/` together. Old JSON files can be archived outside the web root after verifying the migration.

## Website dashboard

Sign in at `/login` and open the dashboard at `/admin.php` to manage products, services, brands, service areas, AMC plans, testimonials and the homepage hero.

- View published products with real product, category and photo counts.
- Search, filter by category, sort by name and browse the product list.
- Add a product with a name, category, cover photo and optional price. Leaving the price empty displays “Request price”.
- Publish up to 100 products. Each product requires one cover photo and supports up to two additional photos. The product form previews JPG, PNG and WebP uploads.
- Edit descriptions, capacity, badges, warranty, features and custom specifications. Product URLs are generated automatically unless supplied.
- Replace cover photos, keep or remove existing gallery photos, and delete products through a confirmation dialog.
- Open the corresponding public product page directly from the dashboard.

Choose **Bulk import** to download the template and add multiple products using CSV, XLSX or XLS. The first sheet must have one header row and one row per product. Fill in `name`, `category` and `image_1`, with `image_2` and `image_3` available for extra photos. Upload a ZIP containing the exact photo filenames from the sheet. Existing website images may also be referenced by filename. Enter plain values in Excel and use separate lines for features and for specifications in `Label: Value` format. The importer identifies errors by row and publishes the batch only after all rows pass validation and the catalog has enough slots.

Saved products appear on the website immediately. The broad website configuration menus remain removed. A focused Homepage hero editor is available alongside Products. Existing website content remains intact in MySQL.

Administrator sessions use a separate HttpOnly, SameSite cookie. Sign-in rotates the session ID and CSRF token; sign-out destroys the session. Saves and deletions require authentication and valid CSRF tokens. Catalog versions prevent stale edits from overwriting changes made in another window. Existing image files are retained when a product is deleted because other products may use them.

## Homepage hero editor

Open `/admin.php?section=hero`, or choose **Homepage hero** in the dashboard sidebar.

- Edit the badge, small heading, main heading, highlighted heading, description and trust highlights.
- Change both button labels and destinations, or hide either button.
- Upload, remove and reorder background images. Configure autoplay, slide timing, navigation dots and desktop/mobile image position. Remove all images to use a solid background.
- Set text, accent, button, background and overlay colours; adjust overlay darkness.
- Choose heading font and case, desktop/mobile heading sizes, content alignment, minimum section heights and text width.
- Edit customer rating, star count, proof caption and avatar initials; hide customer proof when not needed.
- Add, remove and reorder up to eight statistics, with editable values, labels and icons.
- Show or hide the complete hero section.

The live desktop/mobile preview updates as you type. Preview changes are local to the editor until **Save hero** is clicked. Preview buttons cannot navigate away, and preview access requires administrator authentication. Saves check for changes made in another window and preserve the product catalog and other website content. Background uploads use the same secure validation as product photos. Existing image files are retained when removed from the hero because other content may use them.

## Services editor

Choose **Services** in the sidebar to add, edit, reorder or delete service cards. Edit the name, price label, description, highlights, image and booking button for each service. **Section headings** controls the shared card section and the introduction at the top of the Services page. Changes apply to the cards on both the homepage and the Services page.

## Brands editor

Choose **Brands** in the sidebar to manage the homepage logo gallery. Enter one brand per line in display order and save the list. Use **Add logo** or **Replace logo** beside a brand to upload a PNG, JPG or WebP. The homepage gallery displays only brands with a logo. The Products page uses the full brand list.

## Service areas editor

Choose **Service areas** to edit the badge, headings, introduction and coverage list shown on the homepage and Portfolio page. Add one location per line in display order. The footer and service-area directory use the same list. Renaming a location can change its page link.

## AMC Plans editor

Choose **AMC Plans** to add, edit, reorder or remove maintenance plans. Each card has editable pricing, billing period, included features, featured status and booking options. Open **Section text and defaults** to update the headings, introduction, badge text, default booking button text and footnote shared by the homepage and Services page.

## Testimonials editor

Choose **Testimonials** to add, edit, reorder or delete customer reviews. Enter the customer’s words, location and optional date and rating. Enable the Google badge for reviews sourced from Google. **Section and page text** controls the review headings, introduction and summary badge, as well as the introduction at the top of the Testimonials page.

## Deploy and preview

Run `php database/install.php` on existing installations to add the contact inbox table. Once installed, submissions from the homepage and Contact page appear under **Contact enquiries** in the admin dashboard.

Deploy this repository directly to the web root (for example, Hostinger `public_html/`). Keep `.htaccess` files in place: they protect application, database and test files and route uploaded assets. On Apache, `/sitemap.xml` and `/robots.txt` are generated dynamically; the sitemap reflects current products and service areas.

For a local preview after database setup:

```sh
php -d upload_max_filesize=48M -d post_max_size=54M -S 127.0.0.1:8100 tests/local-router.php
```

Open `http://127.0.0.1:8100/` for the storefront and `http://127.0.0.1:8100/login` for the admin panel. The preview router serves clean product and service area URLs and the dynamic sitemap. Run it from the project root.

## Integration verification

Run `php tests/environment.php` to check dotenv parsing and configuration wiring without changing database contents. Run `php tests/auth-session.php` to verify session rotation, expiry, account-change invalidation and logout without changing the administrator account.

Use a separate database whose name ends in `_test`. Configure both the local server and the test process with the same `DB_*` values, including `DB_SETUP_KEY`. Install the tables and start the server on `127.0.0.1:8088`, then run:

```sh
php database/install.php
php tests/integration.php
```

Set `CMS_TEST_URL` if the test server uses a different address. The checks exercise authentication, product limits, CSV and Excel imports, image uploads, duplicate URLs, CSRF, concurrent edits, website editors and contact enquiries. The suite temporarily replaces content and the admin account in the dedicated test database and restores them afterward. Run it only against the test database.
