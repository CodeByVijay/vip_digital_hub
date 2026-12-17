<?php
http_response_code(404);
require_once __DIR__ . '/includes/seo.php';
$basePath = vipSeoRequest()['path'];
$missingRoute = $_SERVER['REDIRECT_VIP_MISSING_ROUTE'] ?? '';
$requestPath = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
if ($missingRoute !== '' && substr($requestPath, -strlen($missingRoute)) === $missingRoute) {
    $mount = substr($requestPath, 0, -strlen($missingRoute));
    if (preg_match('~^/(?:[a-zA-Z0-9_-]+/)*$~D', $mount)) {
        $basePath = $mount;
    }
}
$pageTitle = '404 Page Not Found — VIP Digital Hub';
$pageDescription = 'The requested page could not be found on VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/404.php';
$activeNav = '';
require_once __DIR__ . '/includes/site-data.php';
$copy = sitePage('static-404')['fields'];
include __DIR__ . '/includes/header.php';
?>
<section class="min-h-screen bg-brand-black text-white flex items-center justify-center py-32 px-4 text-center bg-editorial-grid">
      <div class="max-w-xl space-y-6">
        <p class="font-mono text-sm uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', 'Error 404') ?></p>
        <h1 class="font-display text-5xl sm:text-6xl font-bold"><?= siteCopy($copy, 'heading_1', 'Page Not Found.') ?></h1>
        <p class="text-gray-400"><?= siteCopy($copy, 'copy_2', 'The page you are looking for may have moved or does not exist. Let\'s get you back on track.') ?></p>
        <div class="flex flex-wrap justify-center gap-4 pt-2">
          <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="btn-primary">Back to Home</a>
          <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'services/index.php', $basePath)) ?>" class="btn-outline-light">Explore Services</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
