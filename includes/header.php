<?php
$basePath = isset($basePath) ? $basePath : '';
$pageTitle = isset($pageTitle) ? $pageTitle : 'VIP Digital Hub — Global Digital Marketing, Creative & Technology Agency';
$pageDescription = isset($pageDescription) ? $pageDescription : 'VIP Digital Hub is an India-based digital marketing, creative, and technology agency.';
$canonicalUrl = isset($canonicalUrl) ? $canonicalUrl : 'https://vipdigitalhub.com/';
$activeNav = isset($activeNav) ? $activeNav : '';

function navClass($key, $activeNav) {
  return $key === $activeNav ? 'text-brand-orange' : 'hover:text-brand-orange transition-colors';
}

if (!function_exists('assetUrl')) {
  function assetUrl($path, $basePath = '') {
    $cleanPath = ltrim($path, '/');
    $fullFile = dirname(__DIR__) . '/' . $cleanPath;
    $ver = file_exists($fullFile) ? filemtime($fullFile) : '1';
    return $basePath . $cleanPath . '?v=' . $ver;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:image" content="<?php echo assetUrl('assets/images/logos/company-logo.jpg', $basePath); ?>">

  <link rel="icon" type="image/jpeg" href="<?php echo assetUrl('assets/images/logos/company-logo.jpg', $basePath); ?>">

  <!-- Local Stylesheets (Zero CDN, Automatic filemtime Cache Busting) -->
  <link rel="stylesheet" href="<?php echo assetUrl('assets/css/fonts.css', $basePath); ?>">
  <link rel="stylesheet" href="<?php echo assetUrl('assets/css/tailwind.min.css', $basePath); ?>">
  <link rel="stylesheet" href="<?php echo assetUrl('assets/css/style.css', $basePath); ?>">
  <?php if (!empty($extraHead)) { echo $extraHead; } ?>
</head>
<body class="bg-white text-brand-black">

  <!-- Scroll Progress Indicator -->
  <div id="scroll-progress" aria-hidden="true"></div>

  <!-- Skip to Main Content -->
  <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-brand-orange focus:text-white focus:px-4 focus:py-2 focus:rounded-full focus:font-semibold">
    Skip to main content
  </a>

  <!-- Site Header & Navigation -->
  <header id="site-header" class="site-header fixed top-0 inset-x-0 z-50 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 lg:h-20">
        <a href="<?php echo $basePath; ?>index.php" class="flex items-center gap-2.5 sm:gap-3.5 group shrink-0" aria-label="VIP Digital Hub Home">
          <img src="<?php echo assetUrl('assets/images/logos/company-logo.jpg', $basePath); ?>" alt="VIP Digital Hub Logo" width="46" height="46" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full object-cover bg-white border-2 border-brand-orange shadow-md shrink-0">
          <span class="font-display font-bold text-base sm:text-xl lg:text-2xl tracking-tight text-white whitespace-nowrap">
            VipDigital<span class="text-brand-gradient">Hub</span>
          </span>
        </a>

        <nav class="hidden lg:flex items-center gap-8" aria-label="Primary Navigation">
          <a href="<?php echo $basePath; ?>index.php" class="text-sm font-medium <?php echo navClass('home', $activeNav); ?>">Home</a>
          <a href="<?php echo $basePath; ?>about.php" class="text-sm font-medium <?php echo navClass('about', $activeNav); ?>">About Us</a>

          <!-- Services Mega Menu -->
          <div class="relative mega-menu-trigger">
            <button type="button" class="inline-flex items-center gap-1.5 text-sm font-medium <?php echo navClass('services', $activeNav); ?> py-2" aria-expanded="false" aria-controls="services-mega-menu">
              <span>Services</span>
              <i data-lucide="chevron-down" class="w-4 h-4"></i>
            </button>
            <div id="services-mega-menu" class="mega-menu-panel absolute left-1/2 transform -translate-x-1/2 top-full pt-3" style="width: 760px; max-width: 92vw;">
              <div class="bg-brand-charcoal text-white rounded-2xl border border-gray-800 shadow-2xl p-6 grid grid-cols-3 gap-6">
                <div>
                  <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">01 / Growth &amp; Ads</p>
                  <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $basePath; ?>services/performance-marketing.php" class="block py-1 text-gray-300 hover:text-white">Performance Marketing</a></li>
                    <li><a href="<?php echo $basePath; ?>services/meta-ads.php" class="block py-1 text-gray-300 hover:text-white">Meta Ads (FB &amp; IG)</a></li>
                    <li><a href="<?php echo $basePath; ?>services/google-ads.php" class="block py-1 text-gray-300 hover:text-white">Google Ads</a></li>
                    <li><a href="<?php echo $basePath; ?>services/seo.php" class="block py-1 text-gray-300 hover:text-white">Search Engine Optimization</a></li>
                    <li><a href="<?php echo $basePath; ?>services/lead-generation.php" class="block py-1 text-gray-300 hover:text-white">Lead Generation</a></li>
                  </ul>
                </div>
                <div>
                  <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">02 / Social &amp; Creative</p>
                  <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $basePath; ?>services/social-media-marketing.php" class="block py-1 text-gray-300 hover:text-white">Social Media Marketing</a></li>
                    <li><a href="<?php echo $basePath; ?>services/branding.php" class="block py-1 text-gray-300 hover:text-white">Branding &amp; Identity</a></li>
                    <li><a href="<?php echo $basePath; ?>services/graphic-designing.php" class="block py-1 text-gray-300 hover:text-white">Graphic Designing</a></li>
                  </ul>
                  <div class="mt-5 pt-4 border-t border-gray-800">
                    <a href="<?php echo $basePath; ?>services/index.php" class="inline-flex items-center gap-2 text-xs font-display font-semibold text-brand-orange hover:underline">
                      View All 13 Services <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                  </div>
                </div>
                <div>
                  <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">03 / Web &amp; App</p>
                  <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $basePath; ?>services/website-designing.php" class="block py-1 text-gray-300 hover:text-white">Website Designing</a></li>
                    <li><a href="<?php echo $basePath; ?>services/web-development.php" class="block py-1 text-gray-300 hover:text-white">Web Development</a></li>
                    <li><a href="<?php echo $basePath; ?>services/ecommerce-development.php" class="block py-1 text-gray-300 hover:text-white">E-commerce Development</a></li>
                    <li><a href="<?php echo $basePath; ?>services/android-app-development.php" class="block py-1 text-gray-300 hover:text-white">Android App Development</a></li>
                    <li><a href="<?php echo $basePath; ?>services/website-maintenance.php" class="block py-1 text-gray-300 hover:text-white">Website Maintenance</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <a href="<?php echo $basePath; ?>industries/index.php" class="text-sm font-medium <?php echo navClass('industries', $activeNav); ?>">Industries</a>
          <a href="<?php echo $basePath; ?>portfolio/index.php" class="text-sm font-medium <?php echo navClass('portfolio', $activeNav); ?>">Our Work</a>
          <a href="<?php echo $basePath; ?>blog/index.php" class="text-sm font-medium <?php echo navClass('blog', $activeNav); ?>">Insights</a>
          <a href="<?php echo $basePath; ?>contact.php" class="text-sm font-medium <?php echo navClass('contact', $activeNav); ?>">Contact Us</a>
        </nav>

        <div class="flex items-center gap-3 shrink-0">
          <a href="<?php echo $basePath; ?>consultation.php" class="header-desktop-cta hidden lg:inline-flex btn-primary py-3 px-6 text-sm shadow-brand-glow">
            <span>Let's Talk</span>
            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
          </a>
          <button id="mobile-menu-open" type="button" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-full border border-gray-600 hover:border-brand-orange transition-colors" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobile-drawer">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div id="mobile-drawer" class="fixed inset-0 z-50 bg-brand-black text-white hidden flex-col justify-between p-6 overflow-y-auto" aria-hidden="true" role="dialog" aria-label="Mobile Navigation">
    <div class="flex items-center justify-between">
      <a href="<?php echo $basePath; ?>index.php" class="flex items-center gap-3"><img src="<?php echo assetUrl('assets/images/logos/company-logo.jpg', $basePath); ?>" alt="VIP Digital Hub" width="38" height="38" class="w-9 h-9 rounded-full object-cover bg-white"><span class="font-display font-bold text-lg">VipDigital<span class="text-brand-gradient">Hub</span></span></a>
      <button id="mobile-menu-close" type="button" class="w-11 h-11 rounded-full border border-gray-700 flex items-center justify-center hover:border-brand-orange" aria-label="Close navigation menu">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <nav class="my-8 space-y-4" aria-label="Mobile Navigation">
      <a href="<?php echo $basePath; ?>index.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">Home</a>
      <a href="<?php echo $basePath; ?>about.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">About Us</a>
      <div>
        <button id="mobile-services-toggle" type="button" class="w-full flex items-center justify-between font-display text-2xl font-semibold hover:text-brand-orange" aria-expanded="false">
          <span>Services</span>
          <i data-lucide="chevron-down" class="w-5 h-5"></i>
        </button>
        <div id="mobile-services-list" class="hidden mt-3 pl-4 border-l border-gray-800 space-y-2 text-sm text-gray-300">
          <a href="<?php echo $basePath; ?>services/index.php" class="block py-1 text-brand-orange font-semibold">All Services Overview</a>
          <a href="<?php echo $basePath; ?>services/performance-marketing.php" class="block py-1">Performance Marketing</a>
          <a href="<?php echo $basePath; ?>services/meta-ads.php" class="block py-1">Meta Ads</a>
          <a href="<?php echo $basePath; ?>services/google-ads.php" class="block py-1">Google Ads</a>
          <a href="<?php echo $basePath; ?>services/seo.php" class="block py-1">SEO</a>
          <a href="<?php echo $basePath; ?>services/social-media-marketing.php" class="block py-1">Social Media Marketing</a>
          <a href="<?php echo $basePath; ?>services/lead-generation.php" class="block py-1">Lead Generation</a>
          <a href="<?php echo $basePath; ?>services/website-designing.php" class="block py-1">Website Designing</a>
          <a href="<?php echo $basePath; ?>services/web-development.php" class="block py-1">Web Development</a>
          <a href="<?php echo $basePath; ?>services/ecommerce-development.php" class="block py-1">E-commerce Development</a>
          <a href="<?php echo $basePath; ?>services/android-app-development.php" class="block py-1">Android App Development</a>
          <a href="<?php echo $basePath; ?>services/graphic-designing.php" class="block py-1">Graphic Designing</a>
          <a href="<?php echo $basePath; ?>services/branding.php" class="block py-1">Branding &amp; Identity</a>
          <a href="<?php echo $basePath; ?>services/website-maintenance.php" class="block py-1">Website Maintenance</a>
        </div>
      </div>
      <a href="<?php echo $basePath; ?>industries/index.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">Industries</a>
      <a href="<?php echo $basePath; ?>portfolio/index.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">Our Work</a>
      <a href="<?php echo $basePath; ?>case-studies/index.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">Case Studies</a>
      <a href="<?php echo $basePath; ?>blog/index.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">Insights</a>
      <a href="<?php echo $basePath; ?>contact.php" class="block font-display text-2xl font-semibold hover:text-brand-orange">Contact Us</a>
    </nav>

    <div class="pt-6 border-t border-gray-800 space-y-4">
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="<?php echo $basePath; ?>consultation.php" class="btn-primary w-full justify-center">Book Free Consultation</a>
        <a href="<?php echo $basePath; ?>start-project.php" class="btn-outline-light w-full justify-center">Start a Project</a>
      </div>
      <div class="text-xs text-gray-400 flex flex-wrap gap-4">
        <a href="tel:+917000153244">+91 7000153244</a>
        <a href="mailto:vipdigitalhub@gmail.com">vipdigitalhub@gmail.com</a>
      </div>
    </div>
  </div>

  <main id="main-content">
