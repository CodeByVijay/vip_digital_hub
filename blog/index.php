<?php
$basePath = '../';
$pageTitle = 'Insights & Blog — VIP Digital Hub';
$pageDescription = 'Read original digital marketing, SEO, and web development guides from VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/blog/index.php';
$activeNav = 'blog';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../" class="hover:text-white">Home</a> / <span class="text-white">Blog</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Insights & Resources</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Practical Playbooks for Digital Growth.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Original articles on Meta Ads, Google Ads, technical SEO, and conversion-focused web engineering.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
<?php if (siteDb()): ?>
          <?php $listingKind = 'post'; require __DIR__ . '/../includes/record-list.php'; ?>
        <?php else: ?>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200"><img src="<?php echo assetUrl('assets/images/studio-showcase.webp', $basePath); ?>" alt="Meta Ads Creative" class="w-full h-48 object-cover" width="1280" height="720" loading="lazy"><div class="p-6"><span class="font-mono text-xs text-brand-orange uppercase">Performance Marketing</span><h2 class="font-display text-xl font-bold mt-2">Why Creative Strategy Is the Real Lever in Meta Ads Today</h2><p class="text-sm text-gray-600 mt-2">How structured 3-angle creative testing lowers acquisition costs.</p><a href="../blog/meta-ads-creative" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">Read Article <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div></article>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200"><img src="<?php echo assetUrl('assets/images/web-app-showcase.webp', $basePath); ?>" alt="Technical SEO" class="w-full h-48 object-cover" width="1280" height="720" loading="lazy"><div class="p-6"><span class="font-mono text-xs text-brand-orange uppercase">SEO &amp; Organic Growth</span><h2 class="font-display text-xl font-bold mt-2">Technical SEO Foundations Every Business Website Needs</h2><p class="text-sm text-gray-600 mt-2">Crawlability, Core Web Vitals, and schema fundamentals for long-term visibility.</p><a href="../blog/technical-seo" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">Read Article <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div></article>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200"><img src="<?php echo assetUrl('assets/images/portfolio-ecommerce.webp', $basePath); ?>" alt="Conversion Websites" class="w-full h-48 object-cover" width="1152" height="864" loading="lazy"><div class="p-6"><span class="font-mono text-xs text-brand-orange uppercase">Web Design &amp; UX</span><h2 class="font-display text-xl font-bold mt-2">What Separates a Brochure Site From a Conversion Engine</h2><p class="text-sm text-gray-600 mt-2">Visual hierarchy, speed, and frictionless CTAs that turn visitors into enquiries.</p><a href="../blog/conversion-websites" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">Read Article <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div></article>
        <?php endif; ?>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
