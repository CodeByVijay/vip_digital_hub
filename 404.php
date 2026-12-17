<?php
$basePath = '';
$pageTitle = '404 Page Not Found — VIP Digital Hub';
$pageDescription = 'The requested page could not be found on VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/404.php';
$activeNav = '';
include __DIR__ . '/includes/header.php';
?>
<section class="min-h-screen bg-brand-black text-white flex items-center justify-center py-32 px-4 text-center bg-editorial-grid">
      <div class="max-w-xl space-y-6">
        <p class="font-mono text-sm uppercase tracking-widest text-brand-orange">Error 404</p>
        <h1 class="font-display text-5xl sm:text-6xl font-bold">Page Not Found.</h1>
        <p class="text-gray-400">The page you are looking for may have moved or does not exist. Let's get you back on track.</p>
        <div class="flex flex-wrap justify-center gap-4 pt-2">
          <a href=\"index.php\" class="btn-primary">Back to Home</a>
          <a href=\"services/index.php\" class="btn-outline-light">Explore Services</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
