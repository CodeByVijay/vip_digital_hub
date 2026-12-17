<?php
$basePath = '../';
$pageTitle = 'Services — VIP Digital Hub';
$pageDescription = 'Explore 13 digital marketing, creative design, web development, e-commerce, and Android app services by VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/services/index.php';
$activeNav = 'services';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../" class="hover:text-white">Home</a> / <span class="text-white">Services</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Our Services</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">13 Integrated Services Under One Roof.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">From performance marketing and SEO to custom web development and Android apps, every service is structured to drive measurable business growth.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php if (siteDb()): ?>
          <?php $listingKind = 'service'; require __DIR__ . '/../includes/record-list.php'; ?>
        <?php else: ?>
        <a href="../services/social-media-marketing" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">01</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Social Media Marketing</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Build Brand Recall & Engaged Communities Across Social Channels.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/meta-ads" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">02</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Meta Ads (Facebook & Instagram)</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Full-Funnel Paid Social Campaigns Engineered for Qualified Leads & Sales.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/google-ads" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">03</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Google Ads</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Capture High-Intent Buyers Actively Searching for What You Offer.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/seo" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">04</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Search Engine Optimization (SEO)</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Build Durable Organic Visibility Without Relying Solely on Paid Ads.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/performance-marketing" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">05</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Performance Marketing</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Data-Backed Multi-Channel Acquisition Focused on Real ROI.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/lead-generation" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">06</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Lead Generation</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Turn Ad Clicks Into Sales-Ready Enquiries and Booked Calls.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/website-designing" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">07</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Website Designing</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Editorial UI/UX Design That Positions Your Brand as an Industry Leader.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/web-development" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">08</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Web Development</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Fast, Secure, Responsive Websites & Custom Web Applications.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/ecommerce-development" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">09</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">E-commerce Development</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">High-Converting Online Storefronts Built for Seamless Checkout.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/android-app-development" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">10</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Android App Development</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Custom Android Applications Built for Reliability & Everyday Usability.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/graphic-designing" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">11</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Graphic Designing</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Sharp Visual Communication for Campaigns, Social Media & Print.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/branding" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">12</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Branding & Creative Services</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Cohesive Brand Identities Built to Stand Out in Crowded Markets.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <a href="../services/website-maintenance" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <span class="font-mono text-xs text-brand-orange">13</span>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black">Website Maintenance</h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Proactive Security, Speed Monitoring & Ongoing Technical Support.</p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5">Explore Service <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
        <?php endif; ?>
      </div>
    </section>
    <section class="py-20 bg-brand-black text-white text-center">
      <div class="max-w-3xl mx-auto px-4 space-y-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold">Not Sure Which Service Fits Your Stage?</h2>
        <p class="text-gray-300">Book a free 1-on-1 strategy consultation and we will recommend a practical roadmap tailored to your goals.</p>
        <div class="flex flex-wrap justify-center gap-4">
          <a href="../consultation" class="btn-primary">Book Free Consultation</a>
          <a href="../start-project" class="btn-outline-light">Build Your Project</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
