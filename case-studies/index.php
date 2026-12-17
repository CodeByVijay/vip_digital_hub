<?php
$basePath = '../';
$pageTitle = 'Case Studies — VIP Digital Hub';
$pageDescription = 'Explore VIP Digital Hub illustrative strategy frameworks for D2C and B2B growth.';
$canonicalUrl = 'https://vipdigitalhub.com/case-studies/index.php';
$activeNav = '';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../" class="hover:text-white">Home</a> / <span class="text-white">Case Studies</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Case Studies</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Strategy Frameworks & Execution Blueprints.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Illustrative strategy frameworks showing how we diagnose challenges, structure campaigns, and optimize conversions.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
<?php if (siteDb()): ?>
          <?php $listingKind = 'study'; require __DIR__ . '/../includes/record-list.php'; ?>
        <?php else: ?>
        <div class="p-8 rounded-3xl bg-white border border-gray-200 space-y-4">
          <span class="font-mono text-xs uppercase text-brand-orange">Illustrative Framework &middot; E-Commerce</span>
          <h2 class="font-display text-2xl font-bold">Full-Funnel Meta &amp; Google Ads Structure for D2C Scale</h2>
          <p class="text-sm text-gray-600">Separating cold discovery, creative testing, and high-intent retargeting to reduce wasted ad spend.</p>
          <a href="../case-studies/d2c-scale" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange">Read Blueprint <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
        </div>
        <div class="p-8 rounded-3xl bg-white border border-gray-200 space-y-4">
          <span class="font-mono text-xs uppercase text-brand-orange">Illustrative Framework &middot; High-Ticket Lead Gen</span>
          <h2 class="font-display text-2xl font-bold">Qualified Lead Architecture for Real Estate &amp; B2B</h2>
          <p class="text-sm text-gray-600">Intent-segmented search campaigns paired with multi-step qualification forms and WhatsApp routing.</p>
          <a href="../case-studies/qualified-lead-architecture" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange">Read Blueprint <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
        </div>
        <?php endif; ?>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
