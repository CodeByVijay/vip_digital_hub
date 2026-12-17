# VIP Digital Hub — Core PHP Frontend Website (Phase 1)

A clean, zero-CDN, **Core PHP** website (Plain HTML5, Custom CSS, Ready-to-Use Local Tailwind CSS, Plain JavaScript & Local jQuery) for **VIP Digital Hub**, designed for direct Apache/cPanel hosting and future Phase 2 MySQL + Admin Panel integration.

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
- `robots.txt` & `sitemap.xml` — Staging `Disallow: /` configuration and PHP URL sitemap

## How Each Page Works (Core PHP)

Every page defines simple variables before including `includes/header.php`:

```php
<?php
$basePath = ''; // '' for root pages, '../' for nested pages
$pageTitle = 'Page Title — VIP Digital Hub';
$pageDescription = 'Unique meta description.';
$canonicalUrl = 'https://vipdigitalhub.com/about.php';
$activeNav = 'about'; // home | about | services | industries | portfolio | blog | contact
include __DIR__ . '/includes/header.php';
?>
<!-- Page-specific semantic HTML -->
<?php include __DIR__ . '/includes/footer.php'; ?>
```

## Local Development & Production Hosting

- **Localhost (Apache / XAMPP / LAMP):** Place the folder in `/var/www/html/vip/` and open `http://localhost/vip/` directly. No Node.js, npm, Composer, or build steps are required.
- **Production (cPanel / Shared Hosting):** Upload the contents of this directory to `public_html/`. Before going live, update `robots.txt` to allow indexing and remove `<meta name="robots" content="noindex, nofollow">` from `includes/header.php`.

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

## Phase 2 MySQL & Admin Panel Recommendations

1. Connect `consultation.php`, `contact.php`, and `start-project.php` forms to a MySQL `enquiries` table with CSRF protection and server-side validation.
2. Add a Core PHP Admin Panel to manage Services, Portfolio, Case Studies, Blogs, FAQs, Testimonials, Team, and SEO metadata dynamically.
