<?php
require_once __DIR__ . '/../includes/site-data.php';
if (siteDb() || isset($_GET['slug'])) {
    $recordKind = 'industry';
    $legacySlug = 'ecommerce-retail';
    require __DIR__ . '/../includes/record-detail.php';
    return;
}
$basePath = '../';
$pageTitle = 'E-commerce & Retail Digital Marketing & Web Solutions — VIP Digital Hub';
$pageDescription = 'Scale online orders and repeat purchases with fast storefronts and performance creatives.';
$canonicalUrl = 'https://vipdigitalhub.com/industries/ecommerce-retail.php';
$activeNav = 'industries';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../index.php" class="hover:text-white">Home</a> / <a href="index.php" class="hover:text-white">Industries</a> / <span class="text-white">E-commerce & Retail</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Industry / E-commerce & Retail</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Digital Solutions for E-commerce & Retail.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Scale online orders and repeat purchases with fast storefronts and performance creatives.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <h2 class="font-display text-3xl font-bold">How We Help E-commerce & Retail Businesses Grow</h2>
        <ul class="grid grid-cols-1 md:grid-cols-3 gap-5"><li class="p-5 rounded-2xl bg-brand-offwhite border border-gray-200 flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-brand-orange shrink-0"></i><span class="font-medium">Shopify & WooCommerce store engineering</span></li><li class="p-5 rounded-2xl bg-brand-offwhite border border-gray-200 flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-brand-orange shrink-0"></i><span class="font-medium">Meta catalog & Google Shopping campaigns</span></li><li class="p-5 rounded-2xl bg-brand-offwhite border border-gray-200 flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-brand-orange shrink-0"></i><span class="font-medium">Mobile checkout & retention UX</span></li></ul>
        <div class="pt-4 flex flex-wrap gap-4">
          <a href="../consultation.php" class="btn-primary">Book Industry Consultation</a>
          <a href="../start-project.php" class="btn-outline-dark">Start a Project</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
