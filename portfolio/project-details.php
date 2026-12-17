<?php
require_once __DIR__ . '/../includes/site-data.php';
if (siteDb() || isset($_GET['slug'])) {
    $recordKind = 'project';
    $legacySlug = 'atelier-direct';
    require __DIR__ . '/../includes/record-detail.php';
    return;
}
$basePath = '../';
$pageTitle = 'Project Details — VIP Digital Hub';
$pageDescription = 'Detailed breakdown of VIP Digital Hub digital design and engineering showcase.';
$canonicalUrl = 'https://vipdigitalhub.com/portfolio/project-details.php';
$activeNav = 'portfolio';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../index.php" class="hover:text-white">Home</a> / <a href="index.php" class="hover:text-white">Portfolio</a> / <span class="text-white">Project Details</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Concept Showcase</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Atelier Direct — Luxury D2C Storefront</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">A conversion-focused e-commerce storefront and packaging system built for urban Indian and international shoppers.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <img src="<?php echo assetUrl('assets/images/portfolio-ecommerce.webp', $basePath); ?>" alt="Atelier Direct Storefront" class="w-full rounded-3xl border border-gray-200 shadow-xl" width="1152" height="864" loading="lazy">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="md:col-span-2 space-y-4">
            <h2 class="font-display text-2xl font-bold">Architecture &amp; Direction</h2>
            <p class="text-gray-700 leading-relaxed">Created as a flagship studio concept demonstrating how high-margin D2C brands can pair calm editorial storytelling with a distraction-free mobile checkout flow.</p>
          </div>
          <div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200 space-y-3">
            <p class="font-mono text-xs uppercase text-brand-orange">Deliverables</p>
            <ul class="text-sm space-y-2 text-gray-700"><li>Brand Identity System</li><li>UI/UX Architecture</li><li>Responsive Storefront</li><li>Meta Pixel Event Setup</li></ul>
            <a href="../start-project.php" class="btn-primary w-full justify-center text-xs py-2.5 mt-4">Start Similar Project</a>
          </div>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
