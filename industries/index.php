<?php
$basePath = '../';
$pageTitle = 'Industries We Serve — VIP Digital Hub';
$pageDescription = 'Explore digital marketing and web solutions across Real Estate, Healthcare, E-commerce, Education, Hospitality, and Startups.';
$canonicalUrl = 'https://vipdigitalhub.com/industries/index.php';
$activeNav = 'industries';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../" class="hover:text-white">Home</a> / <span class="text-white">Industries</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Industries</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Digital Growth Tailored to Your Sector.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">We adapt our marketing funnels, creative direction, and technology stack to the buying behavior of your industry.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php if (siteDb()): ?>
          <?php $listingKind = 'industry'; require __DIR__ . '/../includes/record-list.php'; ?>
        <?php else: ?>
        <a href="../industries/real-estate" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <h2 class="font-display text-2xl font-bold text-brand-black">Real Estate</h2>
          <p class="text-sm text-gray-600 mt-2">Generate qualified site visits and buyer enquiries for residential and commercial projects.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Solutions <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../industries/healthcare" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <h2 class="font-display text-2xl font-bold text-brand-black">Healthcare & Clinics</h2>
          <p class="text-sm text-gray-600 mt-2">Build patient trust and drive appointment bookings for clinics, hospitals, and specialists.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Solutions <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../industries/ecommerce-retail" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <h2 class="font-display text-2xl font-bold text-brand-black">E-commerce & Retail</h2>
          <p class="text-sm text-gray-600 mt-2">Scale online orders and repeat purchases with fast storefronts and performance creatives.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Solutions <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../industries/education" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <h2 class="font-display text-2xl font-bold text-brand-black">Education & EdTech</h2>
          <p class="text-sm text-gray-600 mt-2">Increase student admissions, webinar registrations, and course enquiries.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Solutions <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../industries/hospitality" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <h2 class="font-display text-2xl font-bold text-brand-black">Restaurants & Hospitality</h2>
          <p class="text-sm text-gray-600 mt-2">Drive direct table reservations, room bookings, and local footfall.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Solutions <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../industries/startups-b2b" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <h2 class="font-display text-2xl font-bold text-brand-black">Startups & B2B Services</h2>
          <p class="text-sm text-gray-600 mt-2">Launch strong digital products, establish credibility, and capture high-value leads.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Solutions <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <?php endif; ?>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
