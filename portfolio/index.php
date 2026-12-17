<?php
$basePath = '../';
$pageTitle = 'Portfolio — VIP Digital Hub';
$pageDescription = 'Explore VIP Digital Hub design, web, e-commerce, and creative concept showcases.';
$canonicalUrl = 'https://vipdigitalhub.com/portfolio/index.php';
$activeNav = 'portfolio';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../" class="hover:text-white">Home</a> / <span class="text-white">Portfolio</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Our Work</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Selected Design & Digital Showcases.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Explore concept architectures and digital showcases across e-commerce, real estate, web apps, and social creative systems.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
<?php if (siteDb()): ?>
          <?php $listingKind = 'project'; require __DIR__ . '/../includes/record-list.php'; ?>
        <?php else: ?>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200">
          <img src="<?php echo assetUrl('assets/images/portfolio-ecommerce.webp', $basePath); ?>" alt="Atelier Direct Storefront" class="w-full h-64 object-cover" width="1152" height="864" loading="lazy">
          <div class="p-7"><span class="font-mono text-xs text-brand-orange uppercase">Concept Showcase &middot; E-Commerce</span><h2 class="font-display text-2xl font-bold mt-2">Atelier Direct — Luxury D2C Storefront</h2><p class="text-sm text-gray-600 mt-2">Conversion-focused storefront architecture designed for mobile checkout speed.</p><a href="../portfolio/atelier-direct" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">View Project Details <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div>
        </article>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200">
          <img src="<?php echo assetUrl('assets/images/portfolio-realestate.webp', $basePath); ?>" alt="Solis Pavilion Portal" class="w-full h-64 object-cover" width="1152" height="864" loading="lazy">
          <div class="p-7"><span class="font-mono text-xs text-brand-orange uppercase">Concept Showcase &middot; Real Estate</span><h2 class="font-display text-2xl font-bold mt-2">Solis Pavilion — Property Portal</h2><p class="text-sm text-gray-600 mt-2">Editorial digital flagship and buyer qualification funnel for residential projects.</p><a href="../portfolio/solis-pavilion" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">View Project Details <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div>
        </article>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200">
          <img src="<?php echo assetUrl('assets/images/web-app-showcase.webp', $basePath); ?>" alt="Nexus Web & Android Ecosystem" class="w-full h-64 object-cover" width="1280" height="720" loading="lazy">
          <div class="p-7"><span class="font-mono text-xs text-brand-orange uppercase">Concept Showcase &middot; Web &amp; App</span><h2 class="font-display text-2xl font-bold mt-2">Nexus — Cross-Device Ecosystem</h2><p class="text-sm text-gray-600 mt-2">Unified responsive web platform and companion Android app UI.</p><a href="../portfolio/nexus" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">View Project Details <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div>
        </article>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200">
          <img src="<?php echo assetUrl('assets/images/studio-showcase.webp', $basePath); ?>" alt="Veloce Social Creative System" class="w-full h-64 object-cover" width="1280" height="720" loading="lazy">
          <div class="p-7"><span class="font-mono text-xs text-brand-orange uppercase">Concept Showcase &middot; Social &amp; Ads</span><h2 class="font-display text-2xl font-bold mt-2">Veloce — Social Creative System</h2><p class="text-sm text-gray-600 mt-2">Modular Instagram and Meta ad creative grid built for rapid A/B testing.</p><a href="../portfolio/veloce" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4">View Project Details <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a></div>
        </article>
        <?php endif; ?>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
