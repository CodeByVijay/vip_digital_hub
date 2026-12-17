<?php
require_once __DIR__ . '/../includes/site-data.php';
if (siteDb() || isset($_GET['slug'])) {
    $recordKind = 'study';
    $legacySlug = 'd2c-scale';
    require __DIR__ . '/../includes/record-detail.php';
    return;
}
$basePath = '../';
$pageTitle = 'Case Study Blueprint — VIP Digital Hub';
$pageDescription = 'Detailed strategy framework from VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/case-studies/case-study-details.php';
$activeNav = '';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../index.php" class="hover:text-white">Home</a> / <a href="index.php" class="hover:text-white">Case Studies</a> / <span class="text-white">Blueprint</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Illustrative Strategy Framework</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Full-Funnel Meta & Google Ads Structure for D2C Scale.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">A structured blueprint for lowering acquisition friction across paid social and search.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><h2 class="font-display text-xl font-bold">1. Business Challenge</h2><p class="text-sm text-gray-700 mt-2">Rising acquisition costs when relying on a single ad format or sending cold traffic to unoptimized homepages.</p></div>
        <div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><h2 class="font-display text-xl font-bold">2. Objective &amp; Strategy</h2><p class="text-sm text-gray-700 mt-2">Separate cold discovery, middle-funnel education, and retargeting while auditing GA4 and Meta Conversions API attribution.</p></div>
        <div class="p-6 rounded-2xl bg-brand-black text-white"><h2 class="font-display text-xl font-bold">3. Expected Outcome</h2><p class="text-sm text-gray-300 mt-2">Cleaner click-to-checkout continuity, transparent weekly reporting, and structured creative learnings.</p></div>
        <a href="../consultation.php" class="btn-primary">Discuss This Framework for Your Brand</a>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
