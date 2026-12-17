# VIP Digital Hub — Core PHP Website and Admin Panel

VIP Digital Hub runs on Core PHP, MySQL PDO, and bundled browser assets. It supports a domain root or subdirectory on Apache and cPanel.

## Folder Structure

- `includes/header.php` — Shared `<head>`, sticky header, mega menu, mobile drawer, and `<main>` wrapper.
- `includes/footer.php` — Shared footer, floating WhatsApp/Consultation buttons, and local JS includes.
- `*.php` — Root pages (`index.php`, `about.php`, `contact.php`, `consultation.php`, `start-project.php`, `privacy-policy.php`, `terms-and-conditions.php`, `404.php`)
- `services/` — Services overview & 13 dedicated service PHP pages
- `industries/` — Industries overview & 6 dedicated industry PHP pages
- `portfolio/` — Portfolio & project detail PHP pages
- `case-studies/` — Strategy framework & case study detail PHP pages
- `blog/` — Insights & article detail PHP pages
- `assets/css/` — `fonts.css`, `tailwind.min.css`, `swiper-bundle.min.css`, `style.css`
- `assets/js/` — `main.js` and `assets/js/vendor/` (jQuery, GSAP, ScrollTrigger, Lenis, Swiper, Lucide + licenses)
- `assets/fonts/` — Local WOFF2 fonts (`Space Grotesk`, `Plus Jakarta Sans`, `JetBrains Mono`)
- `assets/images/` — Original VIP Digital Hub logos and optimized WebP visuals
- `seo-feed.php`, `robots.txt` and `sitemap.xml` — Dynamic crawler feeds and fail-closed static fallbacks.

## How Each Page Works (Core PHP)

Every page defines simple variables before including `includes/header.php`:

```php
<?php
$basePath = ''; // '' for root pages, '../' for nested pages
$pageTitle = 'Page Title — VIP Digital Hub';
$pageDescription = 'Unique meta description.';
$activeNav = 'about'; // home | about | services | industries | portfolio | blog | contact
include __DIR__ . '/includes/header.php';
?>
<!-- Page-specific semantic HTML -->
<?php include __DIR__ . '/includes/footer.php'; ?>
```

## Local Development & Production Hosting

- **Localhost (Apache / XAMPP / LAMP):** Place the folder in `/var/www/html/vip/` and open `http://localhost/vip/` directly. No Node.js, npm, Composer, or build steps are required.
- **Production (cPanel / shared hosting):** Follow the release checklist below. The admin indexing switch controls the production robots policy and meta directives.

## Content Verification List

- **Verified from `vipdigitalhub.com`:**
  - Brand Name: VIP Digital Hub
  - Logos: `assets/images/logos/company-logo.jpg`, `logo-dark.svg`, `logo-white.svg`
  - Verified Brand Colors: `#F9760C` (Orange), `#E4110C` (Red), `#080808` (Black), `#FFFFFF` (White)
  - Phone / WhatsApp: `+91 7000153244`
  - Email: `vipdigitalhub@gmail.com`
  - Address: `Front of Petrol Pump, House No. 2, Shravan Kanta, NZM Bypass Road, Estate, Bhopal, Madhya Pradesh 462021, India`
  - Socials: Facebook (`https://www.facebook.com/vipdigitalhub/`), Instagram (`https://www.instagram.com/vipdigitalhub/`)
- **Pending Verification (Omitted or Labeled):**
  - **Client Testimonials (Section 16):** Hidden from public view until verified client quotes are provided.
  - **Meet Our Team (Section 17):** Hidden from public view until verified team member names, roles, and photos are provided.
  - **Portfolio & Case Studies:** Explicitly labeled as `Concept Showcase` and `Illustrative Framework`.
  - **Performance Dashboard:** Explicitly labeled as `Demonstration Data`.

## Phase 2.1 Admin Setup

1. In cPanel, select a supported PHP 8.x version with PDO MySQL and mbstring. Create the `vip_digital_hub` database, create a dedicated MySQL user, and grant the user access to that database. Use the full names shown in cPanel if the host adds an account prefix.
2. Select the database in phpMyAdmin and import `config/database.sql`.
3. Copy `config/database.example.php` to `config/database.php` and fill in the six settings manually. The actual config is excluded from Git. Deploy the `config/.htaccess` file with the directory.
4. Generate a password hash on a trusted local machine. Use a password of at least eight characters and at most 72 bytes. In Bash, these commands read it without echoing it or placing it in shell history.

   ```sh
   read -rs -p 'Admin password: ' vip_admin_password
   printf '\n'
   printf '%s' "$vip_admin_password" | php -r '$password = stream_get_contents(STDIN); if (mb_strlen($password, "UTF-8") < 8 || strlen($password) > 72) { exit("Use 8 or more characters and at most 72 bytes.\n"); } echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;'
   unset vip_admin_password
   ```

5. In phpMyAdmin, run this statement with your chosen username, email and the generated hash. Use a username without `@` to distinguish it from email during sign-in.

   ```sql
   INSERT INTO admin_users (username, email, password_hash)
   VALUES ('<chosen username>', '<chosen email>', '<generated hash>');
   ```

6. Open `/admin/login.php` over HTTPS and sign in with the username or email. The dashboard is at `/admin/dashboard.php`. Include the site's base path for subdirectory installations, for example `/vip/admin/login.php`.

## Phase 2.2 Website Management

Upload the updated files, keep the existing private `config/database.php`, and import `config/database.sql` in phpMyAdmin with the existing database selected. The SQL seeds the original website content once. Re-import preserves records, edits, and deletions. Keep `config/media/` writable by PHP and retain its parent access rules. Back up the upload directory with the database.

Use the admin sidebar for settings, menus, media, fixed homepage sections, static pages, services, industries, projects, case studies, blog categories and posts, platforms, and team. Select uploaded and bundled images from the editors. Uploaded images allow JPEG, PNG, WebP, and GIF up to 5 MB.

Static service and industry URLs remain available after import. New detail URLs are generated by their listings. Before import or when the database cannot connect, the original public markup is used where available.

## Phase 2.3 Enquiries and SMTP

Upload the application files, select the existing database in phpMyAdmin, and import `config/database.sql`. For an existing Phase 2.2 installation, you can also run the SQL from the `-- Phase 2.3: Enquiry management and SMTP` marker through the end of the file. The additive tables are created with `IF NOT EXISTS`. Existing data is preserved.

Open **Admin → Settings → Email / SMTP**. Set the site URL, sender and provider details, save, and use **Send Test Email** with an inbox you control. The SMTP result confirms server acceptance. Check the destination inbox for actual delivery. Enable the admin and customer notifications independently. The templates accept plain text and list their available placeholders on the same page.

The built-in transport uses PHP streams and OpenSSL, with verified TLS certificates for SSL and STARTTLS. It supports password authentication over encrypted connections and unauthenticated relays. PHP creates `config/smtp.key` with owner-only permissions when you first save an SMTP password. Keep the existing `config/.htaccess`, allow PHP to write the protected directory for initial key creation, and back up the key separately from the database. Restore it during a move or resave the SMTP password on the destination.

Enquiries are saved before the two synchronous SMTP attempts. Open an enquiry in the admin panel to check each result or retry a failed attempt. If the connection drops after message transfer and acceptance is uncertain, check the SMTP provider's records before sending another copy.

## Phase 2.4 SEO, analytics and consent

1. Upload the application files and import `config/database.sql` into the existing database, or apply the Phase 2.4 and Navigation Links blocks to an existing Phase 2.3 database. The import adds `site_seo` and preserves saved content and settings.
2. In **SEO & Tracking → Sitemap & Indexing**, enter the exact public HTTPS base URL, including the subdirectory when applicable. Review the sitemap and page overrides, then enable indexing when the production site is ready. The website name uses the existing General Settings value. Only requests matching the configured production HTTPS host and installation path qualify for indexing.
3. The application routes `/robots.txt` and `/sitemap.xml` to the same PHP feed on hosts that honor the project's existing `.htaccess` file and its rewrite rules. The admin links also open `seo-feed.php?format=robots` and `seo-feed.php?format=sitemap` directly. Hosts that ignore project rewrites serve the static, indexing-disabled fallbacks at the legacy paths. A public subdirectory install shares its origin's root robots policy. Check the policy at the public origin before enabling indexing.
4. In **Analytics & Tracking**, enter only provider IDs and verification tokens, enable the integrations you use, then enable the events you want. Google Ads direct conversions also need the label for each action. Direct GA4 sends `generate_lead` and `contact_click`. Meta Pixel sends `Lead` and `Contact`. Verify Search Console, Bing and Meta domain setup using the configured production homepage.
5. With Tag Manager enabled, the container owns all tracking. Choose its consent categories and use `vip_enquiry_submitted` or `vip_contact_click` as custom-event triggers. Use `form_source` or `contact_method` to distinguish actions. Configure the container’s consent checks and keep automatic form capture, advanced matching, enhanced conversions and tags that collect form values disabled. For direct integrations, disable duplicate automatic form and outbound-click tracking or linked destinations in the provider dashboards.
6. Check the public footer's **Cookie Preferences** control and verify both rejection and acceptance in a dedicated test property before relying on reported conversions. The application sends optional events only from the configured production HTTPS location. It skips optional scripts on pages with unrecognized query strings or fragments. Recognized advertising click IDs are permitted only with marketing consent. If you revise the consent terms, update the consent version in `assets/js/tracking.js` so visitors are asked again.

## Production release checklist

1. In cPanel select a currently supported, patched PHP release, such as PHP 8.4 or 8.5. Enable PDO MySQL, mbstring, Fileinfo and OpenSSL. Keep PHP errors in a private log. PHP 7.2 and 7.3 are legacy compatibility targets. See [PHP supported versions](https://www.php.net/supported-versions.php).
2. Upload application files and hidden `.htaccess` files to the chosen document root or subdirectory. For Git deployment, pull in a private checkout and publish the application files from there. Keep `.git`, backups, database exports and logs outside the public tree. Apache must honor the project rules for rewrite, authorization and directory indexing. See [Apache .htaccess requirements](https://httpd.apache.org/docs/2.4/en/howto/htaccess.html).
3. In phpMyAdmin select the dedicated application database and import `config/database.sql`. Configure `config/database.php` with the application database user and use restrictive permissions appropriate for the account PHP runs as. Create the initial admin account only on a fresh install.
4. Verify that HTTP cannot read `config/database.php`, `config/database.sql`, `config/smtp.key`, `admin/private/`, `includes/` or Git metadata. Confirm admin responses send `Cache-Control: no-store`. Test a nested missing URL and confirm the branded 404 page returns HTTP 404.
5. Set the production HTTPS base URL in Sitemap & Indexing. Confirm standard crawler URLs reach the dynamic feed. If the current host serves static fallbacks, ask the hosting provider to enable the project override rules before enabling indexing. Crawlers use the origin’s root `robots.txt` even when the application is installed in a subdirectory.
6. Confirm PHP can write `config/media/` and initialize the SMTP encryption key in the protected config directory. Complete a test enquiry and check delivery using an authorized test mailbox. Verify consent and configured events against approved analytics properties. Enable indexing and tracking only after approval.

### Updating, backing up and rolling back

Before replacing files, export the selected database and back up the current release, private database configuration, and `config/media/` directory. Store the SMTP key in a separate protected backup. Keep these backups outside HTTP access.

Publish the new files, re-import the repeatable schema against the existing database, then verify login, page edits, enquiries, images, private-path restrictions and crawler responses. Keep the site's configured database, media directory and SMTP key when updating.

If a release needs rollback, restore the previous application files while retaining the current database for compatible additive updates. Before restoring a database snapshot, export the current one and reconcile enquiries, uploads and admin edits made since the backup. Keep the SMTP encryption key paired with its database when restoring to a different installation.
