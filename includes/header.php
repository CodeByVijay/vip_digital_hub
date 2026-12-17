<?php
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/tracking.php';
$basePath = $basePath ?? '';
$activeNav = $activeNav ?? '';
$seoRequest = vipSeoRequest();
$seoGlobal = vipSeoSettings();
$seoProduction = vipSeoIsProduction($seoGlobal, $seoRequest);
$seoBase = $seoGlobal['base_url'] ?: $seoRequest['base'];
$seoPage = http_response_code() === 404 ? null : vipSeoPage($seoRequest['route'], $record ?? null);
if ($seoPage && !$seoPage['active']) {
    require dirname(__DIR__) . '/404.php';
    exit;
}
$seoMeta = $seoPage ? vipSeoMetadata($seoPage, $seoGlobal, vipSeoOverrides($seoPage['key']), $seoBase) : [
    'title' => $pageTitle ?? 'Page Not Found', 'description' => $pageDescription ?? '',
    'canonical' => '', 'og_title' => '', 'og_description' => '', 'og_image' => '', 'social_image' => '',
];
if (!$seoPage && http_response_code() !== 404 && $seoRequest['route'] !== '') {
    // Legacy content can still render when the website database is unavailable.
    $seoMeta['canonical'] = vipSeoJoin($seoBase, $seoRequest['route']);
}
$seoIndexing = $seoPage && $seoProduction && $seoGlobal['indexing'] && siteDb();
$seoRobots = $seoIndexing ? $seoMeta['index'] . ', ' . $seoMeta['follow'] : 'noindex, nofollow';
header('X-Robots-Tag: ' . $seoRobots);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
$seoOgImage = vipSeoImageUrl($seoMeta['og_image'], $seoBase);
$seoSocialImage = vipSeoImageUrl($seoMeta['social_image'], $seoBase);
$seoTracking = $seoProduction ? vipTrackingSettings() : ['integrations' => [], 'events' => [], 'labels' => [], 'gtm_scope' => 'both'];

if (!function_exists('vipNavNormalizePath')) {
  function vipNavNormalizePath(string $url, string $installPath = '/', string $currentHost = ''): ?string {
    $url = trim($url);
    if ($url === '' || $url[0] === '#' || preg_match('~^(?:mailto:|tel:|javascript:)~i', $url)) {
      return null;
    }
    if (preg_match('~^https?://~i', $url)) {
      $parts = parse_url($url);
      $host = strtolower($parts['host'] ?? '');
      if ($host === '' || ($currentHost !== '' && $host !== $currentHost)) {
        return null;
      }
      $path = $parts['path'] ?? '/';
      $query = isset($parts['query']) ? '?' . $parts['query'] : '';
      $url = $path . $query;
    }
    $installPrefix = '/' . trim($installPath, '/') . '/';
    if ($installPrefix !== '//' && strpos($url, $installPrefix) === 0) {
      $url = substr($url, strlen($installPrefix));
    } elseif ($installPrefix !== '//' && rtrim($url, '/') === rtrim($installPrefix, '/')) {
      $url = '';
    }
    $url = preg_replace('~^(?:\.\.?/)+~', '', $url);
    $url = ltrim($url, '/');
    $clean = siteCleanPath($url);
    $clean = preg_replace('~[?#].*$~', '', $clean);
    return trim($clean, '/');
  }
}

if (!function_exists('vipNavCurrentPath')) {
  function vipNavCurrentPath(array $seoRequest): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = parse_url($uri, PHP_URL_PATH);
    $query = parse_url($uri, PHP_URL_QUERY);
    if (is_string($path) && $path !== '') {
      $installPrefix = '/' . trim((string) ($seoRequest['path'] ?? '/'), '/') . '/';
      if ($installPrefix !== '//' && strpos($path, $installPrefix) === 0) {
        $rel = substr($path, strlen($installPrefix));
      } elseif ($installPrefix !== '//' && rtrim($path, '/') === rtrim($installPrefix, '/')) {
        $rel = '';
      } else {
        $rel = ltrim($path, '/');
      }
      $combined = ltrim($rel, '/') . (is_string($query) && $query !== '' ? '?' . $query : '');
      return vipNavNormalizePath($combined, $seoRequest['path'] ?? '/') ?? '';
    }
    return vipNavNormalizePath((string) ($seoRequest['route'] ?? ''), $seoRequest['path'] ?? '/') ?? '';
  }
}

if (!function_exists('vipNavState')) {
  function vipNavState(string $url, string $currentPath, string $installPath = '/', string $currentHost = '', array $children = []): array {
    $linkPath = vipNavNormalizePath($url, $installPath, $currentHost);
    $exact = $linkPath !== null && $linkPath === $currentPath;
    $active = $exact;
    if (!$active && $linkPath !== null && $linkPath !== '' && strpos($currentPath, $linkPath . '/') === 0) {
      $active = true;
    }
    if (!$active && $children) {
      foreach ($children as $child) {
        $childPath = vipNavNormalizePath((string) ($child['url'] ?? ''), $installPath, $currentHost);
        if ($childPath !== null && ($childPath === $currentPath || ($childPath !== '' && strpos($currentPath, $childPath . '/') === 0))) {
          $active = true;
          break;
        }
      }
    }
    return ['exact' => $exact, 'active' => $active];
  }
}

if (!function_exists('vipNavFallbackAttrs')) {
  function vipNavFallbackAttrs(string $url, string $currentPath, string $installPath, string $currentHost, string $baseClass, string $activeClass = 'text-brand-orange', string $inactiveClass = 'hover:text-brand-orange transition-colors', bool $exactOnly = false): string {
    $state = vipNavState($url, $currentPath, $installPath, $currentHost);
    $isHighlighted = $exactOnly ? $state['exact'] : $state['active'];
    $class = trim($baseClass . ' ' . ($isHighlighted ? $activeClass : $inactiveClass));
    return 'class="' . siteEscape($class) . '"' . ($state['exact'] ? ' aria-current="page"' : '');
  }
}

$vipNavInstallPath = $seoRequest['path'] ?? '/';
$vipNavHost = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$vipNavCurrent = vipNavCurrentPath($seoRequest);

if (!function_exists('navClass')) {
  function navClass($key, $activeNav) {
    return $key === $activeNav ? 'text-brand-orange' : 'hover:text-brand-orange transition-colors';
  }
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
  <title><?= siteEscape($seoMeta['title']) ?></title>
  <meta name="description" content="<?= siteEscape($seoMeta['description']) ?>">
  <meta name="robots" content="<?= siteEscape($seoRobots) ?>">
  <?php if ($seoMeta['canonical'] !== ''): ?>
    <link rel="canonical" href="<?= siteEscape($seoMeta['canonical']) ?>">
  <?php endif; ?>
  <?php if ($seoPage): ?>
    <meta property="og:type" content="<?= $seoPage['kind'] === 'post' ? 'article' : 'website' ?>">
    <meta property="og:site_name" content="<?= siteEscape(siteSetting('company_name')) ?>">
    <meta property="og:title" content="<?= siteEscape($seoMeta['og_title']) ?>">
    <meta property="og:description" content="<?= siteEscape($seoMeta['og_description']) ?>">
    <meta property="og:url" content="<?= siteEscape($seoMeta['canonical']) ?>">
    <?php if ($seoOgImage !== ''): ?><meta property="og:image" content="<?= siteEscape($seoOgImage) ?>"><?php endif; ?>
    <meta name="twitter:card" content="<?= $seoSocialImage !== '' ? 'summary_large_image' : 'summary' ?>">
    <meta name="twitter:title" content="<?= siteEscape($seoMeta['og_title']) ?>">
    <meta name="twitter:description" content="<?= siteEscape($seoMeta['og_description']) ?>">
    <?php if ($seoSocialImage !== ''): ?><meta name="twitter:image" content="<?= siteEscape($seoSocialImage) ?>"><?php endif; ?>
    <?php if (siteSetting('company_name') !== ''): ?>
      <script type="application/ld+json"><?= json_encode(vipSeoSchema($seoPage, $seoMeta, $seoBase, $seoFaqs ?? []),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>
  <?php endif; ?>
  <?php if ($seoPage && $seoPage['key'] === 'index.php'): ?>
    <?php foreach (['google_verify' => 'google-site-verification', 'bing_verify' => 'msvalidate.01', 'meta_verify' => 'facebook-domain-verification'] as $integration => $tag): ?>
      <?php if ($token = vipTrackingId($seoTracking, $integration)): ?>
        <meta name="<?= $tag ?>" content="<?= siteEscape($token) ?>">
      <?php endif; ?>
    <?php endforeach; ?>
  <?php endif; ?>

  <link rel="icon" href="<?= siteEscape(siteImage(siteSetting('favicon','assets/images/logos/company-logo.jpg'),$basePath)) ?>">

  <!-- Local Stylesheets (Zero CDN, Automatic filemtime Cache Busting) -->
  <link rel="stylesheet" href="<?php echo assetUrl('assets/css/fonts.css', $basePath); ?>">
  <link rel="stylesheet" href="<?php echo assetUrl('assets/css/tailwind.min.css', $basePath); ?>">
  <link rel="stylesheet" href="<?php echo assetUrl('assets/css/style.css', $basePath); ?>">
  <link rel="stylesheet" href="<?= assetUrl('assets/css/cookie-consent.css', $basePath) ?>">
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
        <a href="<?= siteEscape(siteUrl('index.php', $basePath)) ?>" class="flex items-center gap-2.5 sm:gap-3.5 group shrink-0" aria-label="<?= siteEscape(siteSetting('company_name', 'VIP Digital Hub')) ?> Home">
          <img src="<?php echo siteEscape(siteImage(siteSetting('logo','assets/images/logos/company-logo.jpg'), $basePath)); ?>" alt="" width="46" height="46" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full object-contain p-0.5 bg-white border-2 border-brand-orange shadow-md shrink-0">
          <span class="font-display font-bold text-base sm:text-xl lg:text-2xl tracking-tight text-white whitespace-nowrap">
            <?= siteEscape(siteSetting('brand_wordmark','VipDigital')) ?><span class="text-brand-gradient"><?= siteEscape(siteSetting('brand_suffix','Hub')) ?></span>
          </span>
        </a>

        <nav class="hidden lg:flex items-center gap-8" aria-label="Primary Navigation">
          <?php if (siteDb()): $mobileNav = false; include __DIR__ . '/header-links.php'; else: ?>
          <a href="<?= siteEscape(siteUrl('index.php', $basePath)) ?>" <?= vipNavFallbackAttrs('index.php', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'text-sm font-medium') ?>>Home</a>
          <a href="<?php echo $basePath; ?>about" <?= vipNavFallbackAttrs('about', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'text-sm font-medium') ?>>About Us</a>

          <!-- Services Mega Menu -->
          <?php $servicesNavState = vipNavState('services', $vipNavCurrent, $vipNavInstallPath, $vipNavHost); ?>
          <div class="relative mega-menu-trigger">
            <button type="button" class="inline-flex items-center gap-1.5 text-sm font-medium <?= $servicesNavState['active'] ? 'text-brand-orange' : 'hover:text-brand-orange transition-colors' ?> py-2" aria-expanded="false" aria-controls="services-mega-menu">
              <span>Services</span>
              <i data-lucide="chevron-down" class="w-4 h-4"></i>
            </button>
            <div id="services-mega-menu" class="mega-menu-panel absolute left-1/2 transform -translate-x-1/2 top-full pt-3" style="width: 760px; max-width: 92vw;">
              <div class="bg-brand-charcoal text-white rounded-2xl border border-gray-800 shadow-2xl p-6 grid grid-cols-3 gap-6">
                <div>
                  <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">01 / Growth &amp; Ads</p>
                  <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $basePath; ?>services/performance-marketing" <?= vipNavFallbackAttrs('services/performance-marketing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Performance Marketing</a></li>
                    <li><a href="<?php echo $basePath; ?>services/meta-ads" <?= vipNavFallbackAttrs('services/meta-ads', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Meta Ads (FB &amp; IG)</a></li>
                    <li><a href="<?php echo $basePath; ?>services/google-ads" <?= vipNavFallbackAttrs('services/google-ads', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Google Ads</a></li>
                    <li><a href="<?php echo $basePath; ?>services/seo" <?= vipNavFallbackAttrs('services/seo', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Search Engine Optimization</a></li>
                    <li><a href="<?php echo $basePath; ?>services/lead-generation" <?= vipNavFallbackAttrs('services/lead-generation', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Lead Generation</a></li>
                  </ul>
                </div>
                <div>
                  <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">02 / Social &amp; Creative</p>
                  <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $basePath; ?>services/social-media-marketing" <?= vipNavFallbackAttrs('services/social-media-marketing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Social Media Marketing</a></li>
                    <li><a href="<?php echo $basePath; ?>services/branding" <?= vipNavFallbackAttrs('services/branding', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Branding &amp; Identity</a></li>
                    <li><a href="<?php echo $basePath; ?>services/graphic-designing" <?= vipNavFallbackAttrs('services/graphic-designing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Graphic Designing</a></li>
                  </ul>
                  <div class="mt-5 pt-4 border-t border-gray-800">
                    <a href="<?php echo $basePath; ?>services" <?= vipNavFallbackAttrs('services', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'inline-flex items-center gap-2 text-xs font-display font-semibold text-brand-orange hover:underline', '', '', true) ?>>
                      View All 13 Services <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                  </div>
                </div>
                <div>
                  <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">03 / Web &amp; App</p>
                  <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo $basePath; ?>services/website-designing" <?= vipNavFallbackAttrs('services/website-designing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Website Designing</a></li>
                    <li><a href="<?php echo $basePath; ?>services/web-development" <?= vipNavFallbackAttrs('services/web-development', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Web Development</a></li>
                    <li><a href="<?php echo $basePath; ?>services/ecommerce-development" <?= vipNavFallbackAttrs('services/ecommerce-development', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>E-commerce Development</a></li>
                    <li><a href="<?php echo $basePath; ?>services/android-app-development" <?= vipNavFallbackAttrs('services/android-app-development', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Android App Development</a></li>
                    <li><a href="<?php echo $basePath; ?>services/website-maintenance" <?= vipNavFallbackAttrs('services/website-maintenance', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', 'text-gray-300 hover:text-white', true) ?>>Website Maintenance</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <a href="<?php echo $basePath; ?>industries" <?= vipNavFallbackAttrs('industries', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'text-sm font-medium') ?>>Industries</a>
          <a href="<?php echo $basePath; ?>portfolio" <?= vipNavFallbackAttrs('portfolio', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'text-sm font-medium') ?>>Our Work</a>
          <a href="<?php echo $basePath; ?>blog" <?= vipNavFallbackAttrs('blog', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'text-sm font-medium') ?>>Insights</a>
          <a href="<?php echo $basePath; ?>contact" <?= vipNavFallbackAttrs('contact', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'text-sm font-medium') ?>>Contact Us</a>
                  <?php endif; ?>
        </nav>

        <div class="flex items-center gap-3 shrink-0">
          <a href="<?= siteEscape(siteUrl(siteSetting('header_button_url','consultation.php'),$basePath)) ?>" class="header-desktop-cta hidden lg:inline-flex btn-primary py-3 px-6 text-sm shadow-brand-glow">
            <span><?= siteEscape(siteSetting('header_button',"Let's Talk")) ?></span>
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
  <div id="mobile-drawer" class="fixed inset-0 z-50 bg-brand-black text-white hidden flex-col p-6 overflow-hidden" aria-hidden="true" role="dialog" aria-label="Mobile Navigation">
    <div class="flex items-center justify-between flex-shrink-0">
      <a href="<?= siteEscape(siteUrl('index.php', $basePath)) ?>" class="flex items-center gap-3"><img src="<?php echo siteEscape(siteImage(siteSetting('logo','assets/images/logos/company-logo.jpg'), $basePath)); ?>" alt="" width="38" height="38" class="w-9 h-9 rounded-full object-contain p-0.5 bg-white"><span class="font-display font-bold text-lg"><?= siteEscape(siteSetting('brand_wordmark','VipDigital')) ?><span class="text-brand-gradient"><?= siteEscape(siteSetting('brand_suffix','Hub')) ?></span></span></a>
      <button id="mobile-menu-close" type="button" class="w-11 h-11 rounded-full border border-gray-700 flex items-center justify-center hover:border-brand-orange" aria-label="Close navigation menu">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <nav class="flex-1 min-h-0 overflow-y-auto my-8 space-y-4" aria-label="Mobile Navigation">
          <?php if (siteDb()): $mobileNav = true; include __DIR__ . '/header-links.php'; else: ?>
      <a href="<?= siteEscape(siteUrl('index.php', $basePath)) ?>" <?= vipNavFallbackAttrs('index.php', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>Home</a>
      <a href="<?php echo $basePath; ?>about" <?= vipNavFallbackAttrs('about', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>About Us</a>
      <div>
        <button id="mobile-services-toggle" type="button" class="w-full flex items-center justify-between font-display text-2xl font-semibold <?= $servicesNavState['active'] ? 'text-brand-orange' : 'hover:text-brand-orange' ?>" aria-expanded="false">
          <span>Services</span>
          <i data-lucide="chevron-down" class="w-5 h-5"></i>
        </button>
        <div id="mobile-services-list" class="hidden mt-3 pl-4 border-l border-gray-800 space-y-2 text-sm text-gray-300">
          <a href="<?php echo $basePath; ?>services" <?= vipNavFallbackAttrs('services', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1 text-brand-orange font-semibold', '', '', true) ?>>All Services Overview</a>
          <a href="<?php echo $basePath; ?>services/performance-marketing" <?= vipNavFallbackAttrs('services/performance-marketing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Performance Marketing</a>
          <a href="<?php echo $basePath; ?>services/meta-ads" <?= vipNavFallbackAttrs('services/meta-ads', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Meta Ads</a>
          <a href="<?php echo $basePath; ?>services/google-ads" <?= vipNavFallbackAttrs('services/google-ads', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Google Ads</a>
          <a href="<?php echo $basePath; ?>services/seo" <?= vipNavFallbackAttrs('services/seo', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>SEO</a>
          <a href="<?php echo $basePath; ?>services/social-media-marketing" <?= vipNavFallbackAttrs('services/social-media-marketing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Social Media Marketing</a>
          <a href="<?php echo $basePath; ?>services/lead-generation" <?= vipNavFallbackAttrs('services/lead-generation', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Lead Generation</a>
          <a href="<?php echo $basePath; ?>services/website-designing" <?= vipNavFallbackAttrs('services/website-designing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Website Designing</a>
          <a href="<?php echo $basePath; ?>services/web-development" <?= vipNavFallbackAttrs('services/web-development', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Web Development</a>
          <a href="<?php echo $basePath; ?>services/ecommerce-development" <?= vipNavFallbackAttrs('services/ecommerce-development', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>E-commerce Development</a>
          <a href="<?php echo $basePath; ?>services/android-app-development" <?= vipNavFallbackAttrs('services/android-app-development', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Android App Development</a>
          <a href="<?php echo $basePath; ?>services/graphic-designing" <?= vipNavFallbackAttrs('services/graphic-designing', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Graphic Designing</a>
          <a href="<?php echo $basePath; ?>services/branding" <?= vipNavFallbackAttrs('services/branding', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Branding &amp; Identity</a>
          <a href="<?php echo $basePath; ?>services/website-maintenance" <?= vipNavFallbackAttrs('services/website-maintenance', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block py-1', 'text-brand-orange font-semibold', '', true) ?>>Website Maintenance</a>
        </div>
      </div>
      <a href="<?php echo $basePath; ?>industries" <?= vipNavFallbackAttrs('industries', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>Industries</a>
      <a href="<?php echo $basePath; ?>portfolio" <?= vipNavFallbackAttrs('portfolio', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>Our Work</a>
      <a href="<?php echo $basePath; ?>case-studies" <?= vipNavFallbackAttrs('case-studies', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>Case Studies</a>
      <a href="<?php echo $basePath; ?>blog" <?= vipNavFallbackAttrs('blog', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>Insights</a>
      <a href="<?php echo $basePath; ?>contact" <?= vipNavFallbackAttrs('contact', $vipNavCurrent, $vipNavInstallPath, $vipNavHost, 'block font-display text-2xl font-semibold', 'text-brand-orange', 'hover:text-brand-orange') ?>>Contact Us</a>
              <?php endif; ?>
        </nav>

    <div class="pt-6 border-t border-gray-800 space-y-4 flex-shrink-0">
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="<?php echo $basePath; ?>consultation" class="btn-primary w-full justify-center">Book Free Consultation</a>
        <a href="<?php echo $basePath; ?>start-project" class="btn-outline-light w-full justify-center">Start a Project</a>
      </div>
      <div class="text-xs text-gray-400 flex flex-wrap gap-4">
        <a href="tel:<?= siteEscape(preg_replace('/[^+0-9]/','',siteSetting('phone','+91 7000153244'))) ?>"><?= siteEscape(siteSetting('phone','+91 7000153244')) ?></a>
        <a href="mailto:<?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?>"><?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?></a>
      </div>
    </div>
  </div>

  <main id="main-content">
