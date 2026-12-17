<?php
$basePath = '';
$pageTitle = 'About Us — VIP Digital Hub';
$pageDescription = 'Learn about VIP Digital Hub, an India-based digital marketing, creative, and technology agency serving Indian and international businesses.';
$canonicalUrl = 'https://vipdigitalhub.com/about.php';
$activeNav = 'about';
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href=\"index.php\" class="hover:text-white">Home</a> / <span class="text-white">About Us</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">About Us</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">An India-Based Agency Built for Global Ambition.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">VIP Digital Hub unites strategy, creative craft, performance marketing, and clean web/Android engineering under one accountable roof.</p>
      </div>
    </section>
    <section class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-5">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Our Philosophy</p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">Clarity Over Hype. Execution Over Promises.</h2>
          <p class="text-gray-700 leading-relaxed">Headquartered in Bhopal, Madhya Pradesh, India, VIP Digital Hub partners with businesses across India and international markets including the USA, UK, UAE, Canada, and Australia.</p>
          <p class="text-gray-600 leading-relaxed">We believe great digital work requires alignment between brand storytelling, conversion-focused UX, and measurable acquisition. Instead of splitting your growth across disconnected vendors, our team handles strategy, design, development, and paid/organic marketing cohesively.</p>
          <div class="pt-2 flex flex-wrap gap-4">
            <a href=\"consultation.php\" class="btn-primary">Book Strategy Call</a>
            <a href=\"services/index.php\" class="btn-outline-dark">Explore Services</a>
          </div>
        </div>
        <div class="lg:col-span-6">
          <img src="<?php echo assetUrl('assets/images/web-app-showcase.webp', $basePath); ?>" alt="VIP Digital Hub Engineering and Design" width="1280" height="720" class="w-full rounded-3xl border border-gray-200 shadow-xl">
        </div>
      </div>
    </section>
    <section class="py-20 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-7 rounded-2xl bg-white border border-gray-200"><h3 class="font-display text-xl font-bold">Strategy First</h3><p class="text-sm text-gray-600 mt-2">Every engagement starts with market research, offer clarity, and clear KPIs.</p></div>
        <div class="p-7 rounded-2xl bg-white border border-gray-200"><h3 class="font-display text-xl font-bold">Zero-Bloat Engineering</h3><p class="text-sm text-gray-600 mt-2">Fast, maintainable websites and apps built on clean, standards-compliant code.</p></div>
        <div class="p-7 rounded-2xl bg-white border border-gray-200"><h3 class="font-display text-xl font-bold">Transparent Reporting</h3><p class="text-sm text-gray-600 mt-2">Honest communication, clear milestones, and verifiable analytics—never vanity numbers.</p></div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
