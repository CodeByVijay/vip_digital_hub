<?php
require_once __DIR__ . '/../includes/site-data.php';
if (siteDb() || isset($_GET['slug'])) {
    $recordKind = 'industry';
    $legacySlug = 'startups-b2b';
    require __DIR__ . '/../includes/record-detail.php';
    return;
}
$basePath = '../';
$pageTitle = 'Startups & B2B Services Digital Marketing & Web Solutions — VIP Digital Hub';
$pageDescription = 'Launch strong digital products, establish credibility, and capture high-value leads.';
$canonicalUrl = 'https://vipdigitalhub.com/industries/startups-b2b.php';
$activeNav = 'industries';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../index.php" class="hover:text-white">Home</a> / <a href="index.php" class="hover:text-white">Industries</a> / <span class="text-white">Startups & B2B Services</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Industry / Startups & B2B Services</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Digital Solutions for Startups & B2B Services.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Launch strong digital products, establish credibility, and capture high-value leads.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <h2 class="font-display text-3xl font-bold">How We Help Startups & B2B Services Businesses Grow</h2>
        <ul class="grid grid-cols-1 md:grid-cols-3 gap-5"><li class="p-5 rounded-2xl bg-brand-offwhite border border-gray-200 flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-brand-orange shrink-0"></i><span class="font-medium">Brand identity & launch websites</span></li><li class="p-5 rounded-2xl bg-brand-offwhite border border-gray-200 flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-brand-orange shrink-0"></i><span class="font-medium">Custom web & Android MVP development</span></li><li class="p-5 rounded-2xl bg-brand-offwhite border border-gray-200 flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-brand-orange shrink-0"></i><span class="font-medium">B2B lead generation & LinkedIn/Google funnels</span></li></ul>
        <div class="pt-4 flex flex-wrap gap-4">
          <a href="../consultation.php" class="btn-primary">Book Industry Consultation</a>
          <a href="../start-project.php" class="btn-outline-dark">Start a Project</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
