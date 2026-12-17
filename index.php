<?php
$basePath = '';
$pageTitle = 'VIP Digital Hub — Global Digital Marketing, Creative & Technology Agency';
$pageDescription = 'From high-performing Meta & Google Ads to SEO, social media, branding and powerful digital experiences — VIP Digital Hub turns your business ambitions into digital growth.';
$canonicalUrl = 'https://vipdigitalhub.com/';
$activeNav = 'home';
$extraHead = <<<'HTML'
<script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "VIP Digital Hub",
    "url": "https://vipdigitalhub.com",
    "logo": "https://vipdigitalhub.com/assets/images/logos/company-logo.jpg",
    "telephone": "+91-7000153244",
    "email": "vipdigitalhub@gmail.com",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Front of Petrol Pump, House No. 2, Shravan Kanta, NZM Bypass Road, Estate",
      "addressLocality": "Bhopal",
      "addressRegion": "Madhya Pradesh",
      "postalCode": "462021",
      "addressCountry": "IN"
    },
    "sameAs": [
      "https://www.facebook.com/vipdigitalhub/",
      "https://www.instagram.com/vipdigitalhub/"
    ]
  }
  </script>
HTML;
include __DIR__ . '/includes/header.php';
?>
    <!-- Section 02: High-Impact Agency Hero (75-85vh Balanced Desktop Composition) -->
    <section id="hero-section" data-continuous-section class="hero-ambient hero-section-sizing relative text-white pt-24 pb-10 lg:pt-28 lg:pb-14 overflow-hidden">
      <div class="hero-container w-full relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <!-- Left Editorial Column -->
          <div class="lg:col-span-6 space-y-5">
            <div class="hero-eyebrow inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full border border-brand-orange/40 bg-brand-charcoal text-xs font-mono uppercase tracking-widest text-brand-orange">
              <span class="w-2 h-2 rounded-full bg-brand-orange"></span>
              <span>YOUR DIGITAL GROWTH PARTNER</span>
            </div>

            <h1 class="hero-headline font-display font-bold text-white">
              <span class="block"><span class="hero-line block">Build Your Brand.</span></span>
              <span class="block"><span class="hero-line block">Grow Your Business.</span></span>
              <span class="block"><span class="hero-line block text-brand-gradient">Go Beyond Borders.</span></span>
            </h1>

            <p class="hero-desc text-base sm:text-lg text-gray-300 max-w-xl leading-relaxed">
              From high-performing Meta &amp; Google Ads to SEO, social media, branding and powerful digital experiences — we turn your business ambitions into digital growth.
            </p>

            <div class="hero-ctas flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
              <a href="consultation.php" class="btn-primary">
                <span>Get a Free Strategy Call</span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
              </a>
              <a href="services/index.php" class="btn-outline-light">
                <span>Explore Our Services</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </a>
            </div>

            <!-- 4 Visible Service Pillars -->
            <div class="pt-5 border-t border-gray-800 grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">01</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5">Meta &amp; Google Ads</p>
              </div>
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">02</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5">SEO &amp; Organic</p>
              </div>
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">03</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5">Social &amp; Branding</p>
              </div>
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">04</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5">Web &amp; Android</p>
              </div>
            </div>
          </div>

          <!-- Right Layered Creative & Digital Marketing Stage -->
          <div class="lg:col-span-6 hero-visual">
            <div class="relative py-2 lg:pl-4">
              <!-- Main Creative Studio & Interactive Discipline Stage -->
              <div class="hero-creative-card relative rounded-3xl overflow-hidden border border-gray-800 bg-brand-charcoal shadow-2xl">
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 bg-brand-surface border-b border-gray-800">
                  <div class="flex items-center gap-1.5" role="tablist" aria-label="Agency Disciplines">
                    <button type="button" data-hero-tab="brand" role="tab" aria-selected="true" class="hero-tab-btn is-active">Brand</button>
                    <button type="button" data-hero-tab="ads" role="tab" aria-selected="false" class="hero-tab-btn">Ads</button>
                    <button type="button" data-hero-tab="seo" role="tab" aria-selected="false" class="hero-tab-btn">SEO</button>
                    <button type="button" data-hero-tab="web" role="tab" aria-selected="false" class="hero-tab-btn">Web</button>
                  </div>
                  <span class="font-mono text-xs text-brand-orange hidden sm:inline">VIP Studio</span>
                </div>
                <div class="relative overflow-hidden">
                  <img id="hero-stage-img" src="<?php echo assetUrl('assets/images/studio-showcase.webp', $basePath); ?>" alt="VIP Digital Hub Creative Branding, Social Media, and Web Development Showcase" width="1280" height="720" class="w-full h-56 sm:h-64 object-cover transition-opacity duration-300">
                  <div class="hero-sheen-bar" aria-hidden="true"></div>
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                  <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-3">
                    <span id="hero-stage-title" class="font-display text-sm font-semibold text-white">Branding &middot; Websites &middot; Campaigns</span>
                    <span id="hero-stage-badge" class="px-3 py-1 rounded-full bg-brand-gradient text-white font-mono text-xs shrink-0">Full-Service</span>
                  </div>
                </div>
              </div>

              <!-- Bottom Cards: Social/Meta Creatives + SEO/Google Growth (Zero Overlap, Equal Height) -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5 items-stretch">
                <!-- Social Media & Meta Ads Creative Card -->
                <div class="hero-creative-card hero-float-slow rounded-2xl bg-brand-charcoal border border-gray-700 p-4 shadow-xl flex items-center gap-3.5 h-full">
                  <img src="<?php echo assetUrl('assets/images/portfolio-ecommerce.webp', $basePath); ?>" alt="Social Media and Meta Ads Creative Preview" width="1152" height="864" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-gray-700">
                  <div>
                    <span class="font-mono text-xs uppercase text-brand-orange">Social &amp; Meta Ads</span>
                    <p class="font-display text-sm font-bold text-white mt-0.5">Scroll-Stopping Creatives</p>
                    <p class="text-xs text-gray-400">Reels, Carousels &amp; Funnels</p>
                  </div>
                </div>

                <!-- Google Ads, SEO & Business Growth Card -->
                <div class="hero-creative-card hero-float-delayed rounded-2xl bg-brand-black border border-gray-700 p-4 shadow-xl flex items-center justify-between gap-3 h-full">
                  <div>
                    <span class="font-mono text-xs uppercase text-brand-orange">Google Ads &amp; SEO</span>
                    <p class="font-display text-sm font-bold text-white mt-0.5">Search &amp; Lead Growth</p>
                    <p class="text-xs text-gray-400">High-Intent Acquisition</p>
                  </div>
                  <svg viewBox="0 0 96 48" class="w-20 h-11 shrink-0" aria-hidden="true">
                    <defs>
                      <linearGradient id="heroCurve" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#F9760C"/>
                        <stop offset="100%" stop-color="#E4110C"/>
                      </linearGradient>
                    </defs>
                    <!-- Subtle persistent base curve -->
                    <path d="M4 42 C24 38, 38 28, 56 22 C72 16, 82 10, 92 4" fill="none" stroke="rgba(249, 118, 12, 0.25)" stroke-width="2.5" stroke-linecap="round"/>
                    <!-- Continuous drawing curve -->
                    <path class="hero-curve-path" d="M4 42 C24 38, 38 28, 56 22 C72 16, 82 10, 92 4" fill="none" stroke="url(#heroCurve)" stroke-width="3" stroke-linecap="round"/>
                    <!-- Travelling glowing dot -->
                    <circle r="3.2" fill="#FF7900">
                      <animateMotion dur="4s" repeatCount="indefinite" path="M4 42 C24 38, 38 28, 56 22 C72 16, 82 10, 92 4"/>
                    </circle>
                    <!-- Final growth point + pulse -->
                    <circle cx="92" cy="4" r="5" fill="none" stroke="#F9760C" stroke-width="1.2" class="hero-peak-pulse"/>
                    <circle cx="92" cy="4" r="3" fill="#F9760C"/>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 03: Platforms & Technologies Marquee -->
    <section class="py-8 bg-brand-charcoal text-white border-y border-gray-800" aria-label="Platforms and Technologies">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <p class="font-mono text-xs uppercase tracking-widest text-gray-400">Platforms &amp; Technologies We Work With</p>
        <p class="text-xs text-gray-500">Tools integrated into our marketing &amp; engineering workflows</p>
      </div>
      <div class="marquee-wrapper py-2">
        <div class="marquee-track items-center gap-12 text-sm font-display font-semibold text-gray-300">
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="search" class="w-4 h-4 text-brand-orange"></i> Google Ads</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="layers" class="w-4 h-4 text-brand-orange"></i> Meta Business Suite</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="facebook" class="w-4 h-4 text-brand-orange"></i> Facebook Ads</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="instagram" class="w-4 h-4 text-brand-orange"></i> Instagram</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="bar-chart-2" class="w-4 h-4 text-brand-orange"></i> Google Analytics 4</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="globe" class="w-4 h-4 text-brand-orange"></i> WordPress</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="shopping-bag" class="w-4 h-4 text-brand-orange"></i> Shopify</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="smartphone" class="w-4 h-4 text-brand-orange"></i> Android Studio</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="search" class="w-4 h-4 text-brand-orange"></i> Google Ads</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="layers" class="w-4 h-4 text-brand-orange"></i> Meta Business Suite</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="facebook" class="w-4 h-4 text-brand-orange"></i> Facebook Ads</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="instagram" class="w-4 h-4 text-brand-orange"></i> Instagram</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="bar-chart-2" class="w-4 h-4 text-brand-orange"></i> Google Analytics 4</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="globe" class="w-4 h-4 text-brand-orange"></i> WordPress</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="shopping-bag" class="w-4 h-4 text-brand-orange"></i> Shopify</span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="smartphone" class="w-4 h-4 text-brand-orange"></i> Android Studio</span>
        </div>
      </div>
    </section>

    <!-- Section 04: Who We Are (Editorial Asymmetric Split) -->
    <section class="py-20 lg:py-28 bg-white bg-editorial-grid-light">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div class="lg:col-span-5 space-y-4" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">01 / Who We Are</p>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-brand-black">
              Strategy, Creativity &amp; Code Under One Roof.
            </h2>
            <p class="text-sm text-gray-500 pt-2">Headquartered in Bhopal, India &middot; Serving India &amp; Global Markets</p>
          </div>
          <div class="lg:col-span-7 space-y-6" data-reveal>
            <p class="text-lg text-gray-800 leading-relaxed">
              <strong>VIP Digital Hub</strong> is a full-service digital marketing, creative, and technology agency partnering with growth-focused businesses across India and international markets.
            </p>
            <p class="text-base text-gray-600 leading-relaxed">
              Too many businesses struggle with disconnected vendors—one freelancer for ads, another for design, and a separate developer for the website. We unify brand positioning, high-converting web engineering, and performance media so every investment works together toward qualified enquiries.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-4 border-t border-gray-200">
              <div class="pt-4">
                <p class="font-mono text-xs text-brand-orange mb-1">01</p>
                <p class="font-display font-bold text-base text-brand-black">Strategy First</p>
                <p class="text-sm text-gray-600 mt-1">Audience research, offer clarity, and funnel mapping before execution.</p>
              </div>
              <div class="pt-4">
                <p class="font-mono text-xs text-brand-orange mb-1">02</p>
                <p class="font-display font-bold text-base text-brand-black">Creative Craft</p>
                <p class="text-sm text-gray-600 mt-1">Distinctive visual identities and scroll-stopping ad creatives.</p>
              </div>
              <div class="pt-4">
                <p class="font-mono text-xs text-brand-orange mb-1">03</p>
                <p class="font-display font-bold text-base text-brand-black">Clean Technology</p>
                <p class="text-sm text-gray-600 mt-1">Fast, responsive websites, e-commerce stores, and Android apps.</p>
              </div>
            </div>
            <div class="pt-2">
              <a href="about.php" class="btn-outline-dark">
                <span>Discover Our Story &amp; Approach</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 05: Our Core Services (Compact 4-Category Explorer) -->
    <section class="py-14 lg:py-20 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2">02 / Our Core Services</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">Explore Capabilities by Growth Goal.</h2>
          </div>
          <a href="services/index.php" class="btn-outline-dark text-sm py-2.5 px-5 shrink-0">Explore All 13 Services <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Left: 4 Category Tabs -->
          <div class="lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3" role="tablist" aria-label="Service Categories">
            <button type="button" data-svc-tab="marketing" role="tab" aria-selected="true" class="svc-tab-btn is-active">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange">01 / 5 Services</span><i data-lucide="target" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1">Digital Marketing</p>
              <p class="text-xs opacity-75 mt-0.5">Meta Ads, Google Ads, Social &amp; Lead Gen</p>
            </button>
            <button type="button" data-svc-tab="seo" role="tab" aria-selected="false" class="svc-tab-btn">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange">02 / Organic</span><i data-lucide="trending-up" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1">SEO &amp; Organic Growth</p>
              <p class="text-xs opacity-75 mt-0.5">Technical, Local &amp; International Search</p>
            </button>
            <button type="button" data-svc-tab="web" role="tab" aria-selected="false" class="svc-tab-btn">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange">03 / 5 Services</span><i data-lucide="code-2" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1">Web &amp; App Development</p>
              <p class="text-xs opacity-75 mt-0.5">Websites, E-commerce, Android &amp; Care</p>
            </button>
            <button type="button" data-svc-tab="creative" role="tab" aria-selected="false" class="svc-tab-btn">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange">04 / 2 Services</span><i data-lucide="sparkles" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1">Creative &amp; Branding</p>
              <p class="text-xs opacity-75 mt-0.5">Brand Identity &amp; Graphic Design</p>
            </button>
          </div>

          <!-- Right: Stable-Height Interactive Category Stage -->
          <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200 p-5 sm:p-8 shadow-sm min-h-0 lg:min-h-[340px]">
            <!-- Panel 1: Digital Marketing -->
            <div data-svc-panel="marketing" class="svc-panel grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange">Paid Acquisition &amp; Social Growth</span>
                <h3 class="font-display text-2xl font-bold text-brand-black">Capture Demand &amp; Generate Qualified Enquiries.</h3>
                <p class="text-sm text-gray-600">Full-funnel Meta Ads, high-intent Google Search campaigns, and social storytelling aligned with clear conversion tracking.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs font-display font-semibold">
                  <a href="services/social-media-marketing.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Social Media Marketing</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/meta-ads.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Meta Ads (FB &amp; IG)</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/google-ads.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Google Ads</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/performance-marketing.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Performance Marketing</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/lead-generation.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200 sm:col-span-2"><span>Lead Generation Funnels</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                </div>
              </div>
              <div class="md:col-span-5 rounded-2xl bg-brand-black text-white p-5 space-y-3 border border-gray-800">
                <div class="flex items-center justify-between text-xs"><span class="font-mono text-brand-orange">Campaign Funnel</span><i data-lucide="filter" class="w-4 h-4 text-brand-orange"></i></div>
                <div class="space-y-2 text-xs">
                  <div class="p-2.5 rounded-xl bg-brand-charcoal border border-gray-800 flex justify-between"><span>01. Prospecting</span><span class="text-brand-orange font-mono">Meta / Reels</span></div>
                  <div class="p-2.5 rounded-xl bg-brand-charcoal border border-gray-800 flex justify-between"><span>02. Search Intent</span><span class="text-brand-orange font-mono">Google Ads</span></div>
                  <div class="p-2.5 rounded-xl bg-brand-charcoal border border-gray-800 flex justify-between"><span>03. Conversion</span><span class="text-brand-orange font-mono">Lead Funnel</span></div>
                </div>
              </div>
            </div>

            <!-- Panel 2: SEO -->
            <div data-svc-panel="seo" class="svc-panel hidden grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange">Organic Search Visibility</span>
                <h3 class="font-display text-2xl font-bold text-brand-black">Compounding Traffic From High-Intent Searches.</h3>
                <p class="text-sm text-gray-600">Clean technical SEO, Core Web Vitals optimization, local map visibility, and commercial keyword architecture built for long-term equity.</p>
                <div class="pt-1 text-xs font-display font-semibold">
                  <a href="services/seo.php" class="svc-link-row inline-flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200"><span>Search Engine Optimization (Local, Technical &amp; Global)</span><i data-lucide="arrow-right" class="w-4 h-4 text-brand-orange"></i></a>
                </div>
              </div>
              <div class="md:col-span-5 rounded-2xl bg-brand-black text-white p-5 space-y-3 border border-gray-800">
                <div class="flex items-center gap-2 px-3 py-2 rounded-full bg-brand-charcoal border border-gray-700 text-xs"><i data-lucide="search" class="w-3.5 h-3.5 text-brand-orange"></i><span class="font-mono text-gray-300 truncate">best service near me</span></div>
                <div class="p-3 rounded-xl bg-white text-brand-black text-xs space-y-1">
                  <p class="font-display font-bold text-blue-700">Structured Service Page</p>
                  <p class="text-gray-600">Schema.org + fast mobile speed + clear local intent.</p>
                </div>
              </div>
            </div>

            <!-- Panel 3: Web & App Development -->
            <div data-svc-panel="web" class="svc-panel hidden grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange">Engineering &amp; Product</span>
                <h3 class="font-display text-2xl font-bold text-brand-black">Fast Websites, Online Stores &amp; Android Apps.</h3>
                <p class="text-sm text-gray-600">Custom UI/UX, responsive web development, Shopify/WooCommerce stores, Android apps, and ongoing technical maintenance.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs font-display font-semibold">
                  <a href="services/website-designing.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Website Designing</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/web-development.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Web Development</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/ecommerce-development.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>E-commerce Development</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/android-app-development.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Android App Development</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/website-maintenance.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200 sm:col-span-2"><span>Website Maintenance &amp; Support</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                </div>
              </div>
              <div class="md:col-span-5">
                <img src="<?php echo assetUrl('assets/images/web-app-showcase.webp', $basePath); ?>" alt="Web and Android App Engineering" width="1280" height="720" loading="lazy" class="w-full h-48 object-cover rounded-2xl border border-gray-200">
              </div>
            </div>

            <!-- Panel 4: Creative & Branding -->
            <div data-svc-panel="creative" class="svc-panel hidden grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange">Identity &amp; Visual Design</span>
                <h3 class="font-display text-2xl font-bold text-brand-black">Distinctive Brand Systems That Command Trust.</h3>
                <p class="text-sm text-gray-600">Cohesive typography, color systems, pitch decks, packaging, and campaign graphics that separate you from generic competitors.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs font-display font-semibold">
                  <a href="services/branding.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Branding &amp; Creative Services</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="services/graphic-designing.php" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span>Graphic Designing</span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                </div>
              </div>
              <div class="md:col-span-5 rounded-2xl bg-brand-black text-white p-5 space-y-4 border border-gray-800">
                <div class="flex items-baseline justify-between"><span class="font-display text-4xl font-bold text-white">Aa</span><span class="font-mono text-xs text-brand-orange">Identity System</span></div>
                <div class="grid grid-cols-4 gap-2 text-center font-mono text-xs">
                  <div class="py-3 rounded-lg bg-brand-orange text-white">#F9760C</div>
                  <div class="py-3 rounded-lg bg-brand-red text-white">#E4110C</div>
                  <div class="py-3 rounded-lg bg-brand-charcoal border border-gray-700">#080808</div>
                  <div class="py-3 rounded-lg bg-white text-brand-black">#FFFFFF</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 06: Performance Marketing & Interactive Budget Calculator -->
    <section class="py-20 lg:py-28 bg-brand-black text-white bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">03 / Performance Marketing</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight">
              Every Rupee &amp; Dollar Tracked Toward Real Business Outcomes.
            </h2>
            <p class="text-gray-300 leading-relaxed">
              We build structured Meta Ads and Google Ads ecosystems combining precise audience targeting, retargeting sequences, conversion tracking (GA4 &amp; CAPI), and continuous bid optimization.
            </p>

            <!-- Campaign Dashboard Illustration (Explicitly Labeled Demonstration Data) -->
            <div id="perf-allocation-card" class="rounded-2xl bg-brand-charcoal border border-gray-800 p-6 space-y-5">
              <div class="flex items-center justify-between border-b border-gray-800 pb-3">
                <span class="font-display font-semibold text-sm">Full-Funnel Media Allocation</span>
                <span class="px-2.5 py-1 rounded-full bg-gray-900 border border-gray-700 font-mono text-xs text-brand-orange">Demonstration Data</span>
              </div>

              <div class="space-y-4">
                <div>
                  <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-200 font-medium">Google Search (High-Intent Capture)</span>
                    <span class="font-mono text-brand-orange font-semibold"><span data-counter-idx="0">42%</span> Budget Share</span>
                  </div>
                  <div class="perf-bar-track">
                    <div class="perf-bar-fill" data-bar-target="42" style="width: 42%;"><span class="perf-bar-sheen" aria-hidden="true"></span></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-200 font-medium">Meta Prospecting &amp; Video Hooks</span>
                    <span class="font-mono text-brand-orange font-semibold"><span data-counter-idx="1">38%</span> Budget Share</span>
                  </div>
                  <div class="perf-bar-track">
                    <div class="perf-bar-fill" data-bar-target="38" style="width: 38%;"><span class="perf-bar-sheen" aria-hidden="true"></span></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-200 font-medium">Dynamic Retargeting &amp; Lead Nurture</span>
                    <span class="font-mono text-brand-orange font-semibold"><span data-counter-idx="2">20%</span> Budget Share</span>
                  </div>
                  <div class="perf-bar-track">
                    <div class="perf-bar-fill" data-bar-target="20" style="width: 20%;"><span class="perf-bar-sheen" aria-hidden="true"></span></div>
                  </div>
                </div>
              </div>
              <p class="text-xs text-gray-500">Illustrative dashboard layout showing typical full-funnel budget allocation—not actual client results.</p>
            </div>
          </div>

          <div class="lg:col-span-6" data-reveal>
            <div class="rounded-3xl bg-white text-brand-black p-7 sm:p-9 shadow-2xl">
              <div class="flex items-center justify-between mb-4">
                <span class="font-mono text-xs uppercase tracking-widest text-brand-orange">Interactive Tool</span>
                <span class="text-xs font-medium text-gray-500">Transparent Formula</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-brand-black">Marketing Budget &amp; Lead Estimator</h3>
              <p class="text-sm text-gray-600 mt-1 mb-6">Adjust your monthly ad budget, currency, and target cost per lead (CPL) to model potential enquiry volume.</p>

              <form id="budget-calc-form" class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label for="calc-currency" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Currency</label>
                    <select id="calc-currency" name="currency" data-custom-select class="w-full">
                      <option value="INR" selected>INR (₹) — Indian Rupee</option>
                      <option value="USD">USD ($) — US Dollar</option>
                      <option value="GBP">GBP (£) — British Pound</option>
                      <option value="AED">AED (د.إ) — UAE Dirham</option>
                    </select>
                  </div>
                  <div>
                    <label for="calc-budget" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Monthly Ad Budget (<span id="calc-budget-display">₹50,000</span>)</label>
                    <input id="calc-budget" name="budget" type="number" min="100" step="500" value="50000" class="vip-input font-medium">
                  </div>
                </div>

                <div>
                  <label for="calc-cpl" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Estimated Cost Per Lead (<span id="calc-cpl-display">₹500</span>)</label>
                  <input id="calc-cpl" name="target_cpl" type="number" min="1" step="10" value="500" class="vip-input font-medium">
                </div>

                <div class="p-5 rounded-2xl bg-brand-black text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <div>
                    <p class="font-mono text-xs uppercase text-brand-orange">Estimated Monthly Leads</p>
                    <p id="calc-leads-output" class="font-display text-4xl font-bold mt-1">100</p>
                    <p id="calc-range-output" class="text-xs text-gray-400 mt-1">80 – 120 leads/mo (estimate)</p>
                  </div>
                  <a href="consultation.php" class="btn-primary text-xs py-2.5 px-5 shrink-0">Discuss Strategy</a>
                </div>
                <p class="text-xs text-gray-500 leading-relaxed">
                  <strong>Formula:</strong> Estimated Leads = Monthly Budget &divide; Target CPL (&plusmn;20% variance range). Results are planning estimates only, not guaranteed performance.
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 07: Social Media & Creative Studio (Bespoke Creative Mockup Grid) -->
    <section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left: Creative Social Post Mockup Composition -->
          <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4" data-reveal>
            <div class="rounded-2xl bg-brand-black text-white p-5 flex flex-col justify-between min-h-[160px] sm:min-h-[220px] border border-gray-800">
              <div class="flex items-center justify-between">
                <span class="font-mono text-xs text-brand-orange">REELS / 9:16</span>
                <i data-lucide="instagram" class="w-4 h-4 text-gray-400"></i>
              </div>
              <div>
                <p class="font-display text-xl font-bold leading-snug">Hook-First Motion &amp; Ad Creatives</p>
                <p class="text-xs text-gray-400 mt-1.5">Engineered for thumb-stop attention in the first 2 seconds.</p>
              </div>
            </div>
            <div class="rounded-2xl overflow-hidden border border-gray-200 bg-brand-offwhite">
              <img src="<?php echo assetUrl('assets/images/portfolio-ecommerce.webp', $basePath); ?>" alt="Social Media Product Creative Mockup" width="1152" height="864" loading="lazy" class="w-full h-44 object-cover">
              <div class="p-3.5 text-xs font-display font-semibold">D2C Carousel &amp; Catalog Ads</div>
            </div>
            <div class="rounded-2xl overflow-hidden border border-gray-200 bg-brand-offwhite">
              <img src="<?php echo assetUrl('assets/images/portfolio-realestate.webp', $basePath); ?>" alt="Brand Campaign Creative Mockup" width="1152" height="864" loading="lazy" class="w-full h-44 object-cover">
              <div class="p-3.5 text-xs font-display font-semibold">Editorial Brand Storytelling</div>
            </div>
            <div class="rounded-2xl bg-brand-gradient text-white p-5 flex flex-col justify-between min-h-[160px] sm:min-h-[220px]">
              <div class="flex items-center justify-between">
                <span class="font-mono text-xs uppercase">BRAND SYSTEM</span>
                <i data-lucide="sparkles" class="w-4 h-4"></i>
              </div>
              <div>
                <p class="font-display text-xl font-bold leading-snug">Visual Identity &amp; Typography</p>
                <p class="text-xs text-white/85 mt-1.5">Cohesive templates for Instagram, LinkedIn, and Meta Ads.</p>
              </div>
            </div>
          </div>

          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">04 / Social Media &amp; Creative Studio</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              Scroll-Stopping Creatives Engineered for Brand Recall.
            </h2>
            <p class="text-gray-600 leading-relaxed">
              Your audience decides in under two seconds whether to keep scrolling or engage. Our creative studio pairs strategic messaging with sharp graphic design, motion concepts, and platform-native formats for Instagram, Facebook, and LinkedIn.
            </p>
            <div class="grid grid-cols-2 gap-4 pt-2 text-sm">
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span>Content Strategy &amp; Calendars</span></div>
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span>Ad Creative Systems</span></div>
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span>Brand Communication</span></div>
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span>Graphic &amp; Visual Design</span></div>
            </div>
            <div class="pt-2 flex flex-wrap gap-4">
              <a href="services/social-media-marketing.php" class="btn-primary">Explore Social Studio</a>
              <a href="services/branding.php" class="btn-outline-dark">Branding Services</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 08: SEO & Organic Growth (SERP Preview + Technical Pillars) -->
    <section class="py-20 lg:py-28 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">05 / SEO &amp; Organic Growth</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              Earn Sustainable Visibility When Buyers Search With Intent.
            </h2>
            <p class="text-gray-600 leading-relaxed">
              Paid ads stop the moment you pause spend. Search Engine Optimization builds durable digital equity. We focus on clean technical architecture, search-intent content, and local/international visibility—without making unrealistic ranking guarantees.
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 text-xs font-medium">
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200">Local SEO</span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200">Technical SEO</span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200">On-Page SEO</span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200">Keyword Research</span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200">International SEO</span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200">E-commerce SEO</span>
            </div>
            <div class="pt-2">
              <a href="services/seo.php" class="btn-outline-dark">Explore SEO Strategy <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            </div>
          </div>

          <div class="lg:col-span-6" data-reveal>
            <div id="seo-demo" data-continuous-section class="rounded-3xl bg-brand-black text-white p-6 sm:p-8 border border-gray-800 shadow-xl space-y-5">
              <!-- Realistic Search Bar -->
              <div class="flex items-center gap-3 px-4 py-3 rounded-full bg-brand-charcoal border border-gray-700 text-xs min-w-0">
                <i data-lucide="search" class="w-4 h-4 text-brand-orange shrink-0"></i>
                <span id="seo-typed-query" class="font-mono text-gray-200 truncate min-w-0 flex-1">digital marketing agency for global growth</span>
                <span class="w-0.5 h-4 bg-brand-orange animate-pulse shrink-0"></span>
              </div>

              <!-- Search Result Preview Mockup with Scan Beam -->
              <div class="seo-serp-card p-4 rounded-2xl bg-white text-brand-black space-y-1.5">
                <div class="seo-scan-beam" aria-hidden="true"></div>
                <div class="flex items-center justify-between text-xs text-gray-500 relative z-10">
                  <span class="inline-flex items-center gap-1.5"><i data-lucide="globe" class="w-3.5 h-3.5 text-brand-orange"></i> https://yourbusiness.com &rsaquo; services</span>
                  <span class="font-mono text-xs text-brand-orange">Illustrative SERP</span>
                </div>
                <p class="font-display font-bold text-base text-blue-700 relative z-10">Structured Service Pages Built for Search Intent</p>
                <p class="text-xs text-gray-600 relative z-10">Clean semantic HTML, fast mobile Core Web Vitals, and schema markup that help search engines index your core offerings.</p>
              </div>

              <div class="space-y-3">
                <div class="seo-pillar is-active p-4 rounded-2xl bg-brand-charcoal border border-gray-800 flex items-start gap-3">
                  <span class="font-mono text-xs text-brand-orange mt-0.5">01</span>
                  <div><p class="font-display font-semibold text-sm">Crawlability &amp; Core Web Vitals</p><p class="text-xs text-gray-400 mt-0.5">Semantic HTML, clean URLs, XML sitemaps, and fast mobile LCP.</p></div>
                </div>
                <div class="seo-pillar p-4 rounded-2xl bg-brand-charcoal border border-gray-800 flex items-start gap-3">
                  <span class="font-mono text-xs text-brand-orange mt-0.5">02</span>
                  <div><p class="font-display font-semibold text-sm">Commercial &amp; Local Intent Mapping</p><p class="text-xs text-gray-400 mt-0.5">Dedicated service and location pages aligned with real buyer queries.</p></div>
                </div>
                <div class="seo-pillar p-4 rounded-2xl bg-brand-charcoal border border-gray-800 flex items-start gap-3">
                  <span class="font-mono text-xs text-brand-orange mt-0.5">03</span>
                  <div><p class="font-display font-semibold text-sm">Structured Data &amp; Authority</p><p class="text-xs text-gray-400 mt-0.5">Schema.org markup, internal linking, and helpful editorial resources.</p></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 09: Web & App Development + Interactive Before/After UI Showcase -->
    <section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">06 / Web &amp; App Engineering</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              Websites, E-Commerce &amp; Android Apps Built for Speed &amp; Conversion.
            </h2>
            <p class="text-gray-600 leading-relaxed">
              Your website is your 24/7 global flagship. We design and engineer responsive business websites, custom web applications, Shopify/WooCommerce stores, and native Android apps with clean code and zero bloat.
            </p>
            <ul class="space-y-2.5 text-sm text-gray-700">
              <li class="flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span><span>Responsive desktop, tablet, and mobile interfaces</span></li>
              <li class="flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span><span>Custom web applications &amp; CMS-ready architecture</span></li>
              <li class="flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span><span>Android app development &amp; ongoing maintenance</span></li>
            </ul>
            <div class="flex flex-wrap gap-3 pt-2">
              <a href="services/web-development.php" class="btn-primary">Web Development</a>
              <a href="services/android-app-development.php" class="btn-outline-dark">Android Apps</a>
            </div>
          </div>

          <div class="lg:col-span-6 space-y-4" data-reveal>
            <div class="rounded-3xl overflow-hidden border border-gray-200 shadow-xl bg-brand-charcoal">
              <img src="<?php echo assetUrl('assets/images/web-app-showcase.webp', $basePath); ?>" alt="Responsive Web and Android App Mockups" width="1280" height="720" loading="lazy" class="w-full h-auto object-cover">
            </div>
            <div class="ba-slider rounded-2xl border border-gray-200 min-h-[190px] sm:h-44 bg-gray-100" aria-label="Interactive UI Transformation Comparison">
              <div class="absolute inset-0 p-6 flex flex-col justify-center bg-gray-200 text-gray-700">
                <span class="font-mono text-xs uppercase text-gray-500">Before: Generic Cluttered Layout</span>
                <p class="font-display font-bold text-lg mt-1">Slow, Template-Bound Pages</p>
                <p class="text-xs text-gray-600 mt-1 max-w-sm">Weak hierarchy, unclear CTAs, and generic stock sections that fail to differentiate your brand.</p>
              </div>
              <div class="ba-after p-6 flex flex-col justify-center bg-brand-black text-white">
                <span class="font-mono text-xs uppercase text-brand-orange">After: Custom Agency Architecture</span>
                <p class="font-display font-bold text-lg mt-1">Conversion-Focused Digital Flagship</p>
                <p class="text-xs text-gray-300 mt-1 max-w-sm">Editorial typography, fast local assets, and clear enquiry pathways built for global buyers.</p>
              </div>
              <div class="ba-handle">
                <div class="w-8 h-8 rounded-full bg-brand-orange text-white flex items-center justify-center shadow-lg -ml-4 mt-16">
                  <i data-lucide="move-horizontal" class="w-4 h-4"></i>
                </div>
              </div>
            </div>
            <p class="text-xs text-gray-500 text-center">Drag the orange divider to compare a generic layout vs. custom conversion architecture (Illustrative concept).</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 10: Industries We Serve -->
    <section class="py-20 lg:py-28 bg-brand-black text-white bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">07 / Industries We Serve</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold">Tailored Digital Solutions Across Core Sectors.</h2>
          </div>
          <a href="industries/index.php" class="btn-outline-light text-sm py-2.5 px-5">Explore All Industries</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
          <a href="industries/real-estate.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="building-2" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Real Estate</p><p class="text-xs text-gray-400 mt-1.5">Property portals, Meta &amp; Google lead funnels, site-visit booking.</p></div></a>
          <a href="industries/healthcare.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="heart-pulse" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Healthcare</p><p class="text-xs text-gray-400 mt-1.5">Local SEO, patient appointment funnels, trust-driven websites.</p></div></a>
          <a href="industries/ecommerce-retail.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="shopping-bag" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">E-commerce &amp; Retail</p><p class="text-xs text-gray-400 mt-1.5">High-converting storefronts, catalog ads, retention flows.</p></div></a>
          <a href="industries/education.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="graduation-cap" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Education</p><p class="text-xs text-gray-400 mt-1.5">Student admission campaigns, course portals, webinar funnels.</p></div></a>
          <a href="industries/hospitality.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="utensils" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Hospitality</p><p class="text-xs text-gray-400 mt-1.5">Direct booking UX, local discovery, visual social storytelling.</p></div></a>
          <a href="industries/startups-b2b.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="rocket" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Startups</p><p class="text-xs text-gray-400 mt-1.5">Brand launchpads, MVP web &amp; Android apps, early traction.</p></div></a>
          <a href="industries/index.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="factory" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Manufacturing</p><p class="text-xs text-gray-400 mt-1.5">B2B product catalogs, export-ready websites, trade enquiries.</p></div></a>
          <a href="industries/index.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="briefcase" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Professional Services</p><p class="text-xs text-gray-400 mt-1.5">Authority positioning, consultation booking, search visibility.</p></div></a>
          <a href="industries/index.php" class="industry-card p-5 rounded-2xl bg-brand-charcoal border border-gray-800 flex flex-col justify-between sm:col-span-2" data-reveal><div class="flex items-center justify-between mb-3"><i data-lucide="map-pin" class="industry-icon w-5 h-5 text-brand-orange"></i><i data-lucide="arrow-up-right" class="industry-arrow w-4 h-4 text-brand-orange"></i></div><div><p class="font-display font-bold text-base">Local &amp; Regional Businesses</p><p class="text-xs text-gray-400 mt-1.5">Google Business Profile optimization, hyper-local ads, and mobile-first websites.</p></div></a>
        </div>
      </div>
    </section>

    <!-- Section 11: Global Reach (Dotted SVG World Map + Interactive Target Markets) -->
    <section id="global-map-section" data-continuous-section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-4 space-y-5" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">08 / Global Reach</p>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-brand-black leading-tight">
              Based in India. <span class="text-brand-gradient">Built for the World.</span>
            </h2>
            <p class="text-gray-600 leading-relaxed">
              From our headquarters in <strong>Bhopal, India</strong>, we collaborate remotely with businesses across Indian metros and target international markets including the <strong>USA, UK, UAE, Canada, and Australia</strong>.
            </p>
            <p class="text-xs text-gray-500">Select or hover a target market below to highlight its connection route from India HQ:</p>
            <div class="grid grid-cols-2 gap-2.5 text-xs font-display font-semibold">
              <button type="button" data-market="all" class="map-badge is-active px-3 py-2.5 rounded-xl bg-brand-offwhite border border-gray-200 text-left flex items-center justify-between"><span>India (HQ)</span><span class="w-2 h-2 rounded-full bg-brand-red"></span></button>
              <button type="button" data-market="usa" class="map-badge px-3 py-2.5 rounded-xl bg-brand-offwhite border border-gray-200 text-left flex items-center justify-between"><span>United States</span><span class="w-2 h-2 rounded-full bg-brand-orange"></span></button>
              <button type="button" data-market="uk" class="map-badge px-3 py-2.5 rounded-xl bg-brand-offwhite border border-gray-200 text-left flex items-center justify-between"><span>United Kingdom</span><span class="w-2 h-2 rounded-full bg-brand-orange"></span></button>
              <button type="button" data-market="uae" class="map-badge px-3 py-2.5 rounded-xl bg-brand-offwhite border border-gray-200 text-left flex items-center justify-between"><span>UAE</span><span class="w-2 h-2 rounded-full bg-brand-orange"></span></button>
              <button type="button" data-market="canada" class="map-badge px-3 py-2.5 rounded-xl bg-brand-offwhite border border-gray-200 text-left flex items-center justify-between"><span>Canada</span><span class="w-2 h-2 rounded-full bg-brand-orange"></span></button>
              <button type="button" data-market="australia" class="map-badge px-3 py-2.5 rounded-xl bg-brand-offwhite border border-gray-200 text-left flex items-center justify-between"><span>Australia</span><span class="w-2 h-2 rounded-full bg-brand-orange"></span></button>
            </div>
            <p class="text-xs text-gray-500">International locations represent remote delivery target markets, not physical offices.</p>
          </div>
          <div class="lg:col-span-8" data-reveal>
            <div class="rounded-3xl bg-brand-black text-white p-5 sm:p-7 border border-gray-800 shadow-2xl">
              <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <span class="font-mono text-xs uppercase text-brand-orange">Global Connectivity &amp; Target Markets</span>
                <span class="text-xs text-gray-400">Hub: Bhopal, India &rarr; Remote Worldwide</span>
              </div>
              <svg id="global-world-svg" viewBox="0 0 900 430" class="w-full h-auto" role="img" aria-label="Dotted world map showing connectivity from Bhopal, India HQ to target markets in USA, Canada, UK, UAE, and Australia">
                <rect width="900" height="430" fill="#0B0B0D" rx="16" />
                <!-- Dotted Continents -->
                <g fill="#2A2A30">
                  <circle cx="40" cy="60" r="2"/> <circle cx="40" cy="70" r="2"/> <circle cx="50" cy="60" r="2"/> <circle cx="50" cy="70" r="2"/> <circle cx="60" cy="60" r="2"/> <circle cx="60" cy="70" r="2"/> <circle cx="70" cy="60" r="2"/> <circle cx="70" cy="70" r="2"/> <circle cx="80" cy="60" r="2"/> <circle cx="80" cy="70" r="2"/> <circle cx="90" cy="60" r="2"/> <circle cx="90" cy="70" r="2"/> <circle cx="100" cy="60" r="2"/> <circle cx="100" cy="70" r="2"/> <circle cx="100" cy="80" r="2"/> <circle cx="110" cy="50" r="2"/> <circle cx="110" cy="60" r="2"/> <circle cx="110" cy="70" r="2"/> <circle cx="110" cy="80" r="2"/> <circle cx="120" cy="50" r="2"/> <circle cx="120" cy="60" r="2"/> <circle cx="120" cy="70" r="2"/> <circle cx="120" cy="80" r="2"/> <circle cx="130" cy="50" r="2"/> <circle cx="130" cy="60" r="2"/> <circle cx="130" cy="70" r="2"/> <circle cx="130" cy="80" r="2"/> <circle cx="130" cy="90" r="2"/> <circle cx="140" cy="50" r="2"/> <circle cx="140" cy="60" r="2"/> <circle cx="140" cy="70" r="2"/> <circle cx="140" cy="80" r="2"/> <circle cx="140" cy="90" r="2"/> <circle cx="140" cy="100" r="2"/> <circle cx="140" cy="110" r="2"/> <circle cx="150" cy="50" r="2"/> <circle cx="150" cy="60" r="2"/> <circle cx="150" cy="70" r="2"/> <circle cx="150" cy="80" r="2"/> <circle cx="150" cy="90" r="2"/> <circle cx="150" cy="100" r="2"/> <circle cx="150" cy="110" r="2"/> <circle cx="150" cy="120" r="2"/> <circle cx="150" cy="130" r="2"/> <circle cx="160" cy="50" r="2"/> <circle cx="160" cy="60" r="2"/> <circle cx="160" cy="70" r="2"/> <circle cx="160" cy="80" r="2"/> <circle cx="160" cy="90" r="2"/> <circle cx="160" cy="100" r="2"/> <circle cx="160" cy="110" r="2"/> <circle cx="160" cy="120" r="2"/> <circle cx="160" cy="130" r="2"/> <circle cx="160" cy="140" r="2"/> <circle cx="170" cy="50" r="2"/> <circle cx="170" cy="60" r="2"/> <circle cx="170" cy="70" r="2"/> <circle cx="170" cy="80" r="2"/> <circle cx="170" cy="90" r="2"/> <circle cx="170" cy="100" r="2"/> <circle cx="170" cy="110" r="2"/> <circle cx="170" cy="120" r="2"/> <circle cx="170" cy="130" r="2"/> <circle cx="170" cy="140" r="2"/> <circle cx="170" cy="150" r="2"/> <circle cx="180" cy="50" r="2"/> <circle cx="180" cy="60" r="2"/> <circle cx="180" cy="70" r="2"/> <circle cx="180" cy="80" r="2"/> <circle cx="180" cy="90" r="2"/> <circle cx="180" cy="100" r="2"/> <circle cx="180" cy="110" r="2"/> <circle cx="180" cy="120" r="2"/> <circle cx="180" cy="130" r="2"/> <circle cx="180" cy="140" r="2"/> <circle cx="180" cy="150" r="2"/> <circle cx="180" cy="160" r="2"/> <circle cx="190" cy="50" r="2"/> <circle cx="190" cy="60" r="2"/> <circle cx="190" cy="70" r="2"/> <circle cx="190" cy="80" r="2"/> <circle cx="190" cy="90" r="2"/> <circle cx="190" cy="100" r="2"/> <circle cx="190" cy="110" r="2"/> <circle cx="190" cy="120" r="2"/> <circle cx="190" cy="130" r="2"/> <circle cx="190" cy="140" r="2"/> <circle cx="190" cy="150" r="2"/> <circle cx="190" cy="160" r="2"/> <circle cx="190" cy="170" r="2"/> <circle cx="200" cy="50" r="2"/> <circle cx="200" cy="60" r="2"/> <circle cx="200" cy="70" r="2"/> <circle cx="200" cy="80" r="2"/> <circle cx="200" cy="90" r="2"/> <circle cx="200" cy="100" r="2"/> <circle cx="200" cy="110" r="2"/> <circle cx="200" cy="120" r="2"/> <circle cx="200" cy="130" r="2"/> <circle cx="200" cy="140" r="2"/> <circle cx="200" cy="150" r="2"/> <circle cx="200" cy="160" r="2"/> <circle cx="200" cy="170" r="2"/> <circle cx="210" cy="50" r="2"/> <circle cx="210" cy="60" r="2"/> <circle cx="210" cy="70" r="2"/> <circle cx="210" cy="80" r="2"/> <circle cx="210" cy="90" r="2"/> <circle cx="210" cy="100" r="2"/> <circle cx="210" cy="110" r="2"/> <circle cx="210" cy="120" r="2"/> <circle cx="210" cy="130" r="2"/> <circle cx="210" cy="140" r="2"/> <circle cx="210" cy="150" r="2"/> <circle cx="210" cy="160" r="2"/> <circle cx="210" cy="170" r="2"/> <circle cx="220" cy="60" r="2"/> <circle cx="220" cy="70" r="2"/> <circle cx="220" cy="80" r="2"/> <circle cx="220" cy="90" r="2"/> <circle cx="220" cy="100" r="2"/> <circle cx="220" cy="110" r="2"/> <circle cx="220" cy="120" r="2"/> <circle cx="220" cy="130" r="2"/> <circle cx="220" cy="140" r="2"/> <circle cx="220" cy="150" r="2"/> <circle cx="220" cy="160" r="2"/> <circle cx="220" cy="170" r="2"/> <circle cx="230" cy="60" r="2"/> <circle cx="230" cy="70" r="2"/> <circle cx="230" cy="80" r="2"/> <circle cx="230" cy="90" r="2"/> <circle cx="230" cy="100" r="2"/> <circle cx="230" cy="110" r="2"/> <circle cx="230" cy="120" r="2"/> <circle cx="230" cy="130" r="2"/> <circle cx="230" cy="140" r="2"/> <circle cx="230" cy="150" r="2"/> <circle cx="230" cy="160" r="2"/> <circle cx="230" cy="170" r="2"/> <circle cx="230" cy="190" r="2"/> <circle cx="240" cy="60" r="2"/> <circle cx="240" cy="70" r="2"/> <circle cx="240" cy="80" r="2"/> <circle cx="240" cy="90" r="2"/> <circle cx="240" cy="100" r="2"/> <circle cx="240" cy="110" r="2"/> <circle cx="240" cy="120" r="2"/> <circle cx="240" cy="130" r="2"/> <circle cx="240" cy="140" r="2"/> <circle cx="240" cy="150" r="2"/> <circle cx="240" cy="160" r="2"/> <circle cx="240" cy="190" r="2"/> <circle cx="240" cy="200" r="2"/> <circle cx="250" cy="60" r="2"/> <circle cx="250" cy="70" r="2"/> <circle cx="250" cy="80" r="2"/> <circle cx="250" cy="90" r="2"/> <circle cx="250" cy="100" r="2"/> <circle cx="250" cy="110" r="2"/> <circle cx="250" cy="120" r="2"/> <circle cx="250" cy="130" r="2"/> <circle cx="250" cy="140" r="2"/> <circle cx="250" cy="150" r="2"/> <circle cx="250" cy="200" r="2"/> <circle cx="250" cy="230" r="2"/> <circle cx="250" cy="240" r="2"/> <circle cx="260" cy="70" r="2"/> <circle cx="260" cy="80" r="2"/> <circle cx="260" cy="90" r="2"/> <circle cx="260" cy="100" r="2"/> <circle cx="260" cy="110" r="2"/> <circle cx="260" cy="120" r="2"/> <circle cx="260" cy="130" r="2"/> <circle cx="260" cy="200" r="2"/> <circle cx="260" cy="210" r="2"/> <circle cx="260" cy="220" r="2"/> <circle cx="260" cy="230" r="2"/> <circle cx="260" cy="240" r="2"/> <circle cx="260" cy="250" r="2"/> <circle cx="270" cy="70" r="2"/> <circle cx="270" cy="80" r="2"/> <circle cx="270" cy="90" r="2"/> <circle cx="270" cy="100" r="2"/> <circle cx="270" cy="110" r="2"/> <circle cx="270" cy="120" r="2"/> <circle cx="270" cy="200" r="2"/> <circle cx="270" cy="210" r="2"/> <circle cx="270" cy="220" r="2"/> <circle cx="270" cy="230" r="2"/> <circle cx="270" cy="240" r="2"/> <circle cx="270" cy="250" r="2"/> <circle cx="270" cy="260" r="2"/> <circle cx="270" cy="300" r="2"/> <circle cx="270" cy="310" r="2"/> <circle cx="270" cy="320" r="2"/> <circle cx="270" cy="330" r="2"/> <circle cx="270" cy="340" r="2"/> <circle cx="270" cy="350" r="2"/> <circle cx="280" cy="80" r="2"/> <circle cx="280" cy="90" r="2"/> <circle cx="280" cy="100" r="2"/> <circle cx="280" cy="110" r="2"/> <circle cx="280" cy="200" r="2"/> <circle cx="280" cy="210" r="2"/> <circle cx="280" cy="220" r="2"/> <circle cx="280" cy="230" r="2"/> <circle cx="280" cy="240" r="2"/> <circle cx="280" cy="250" r="2"/> <circle cx="280" cy="260" r="2"/> <circle cx="280" cy="270" r="2"/> <circle cx="280" cy="280" r="2"/> <circle cx="280" cy="290" r="2"/> <circle cx="280" cy="300" r="2"/> <circle cx="280" cy="310" r="2"/> <circle cx="280" cy="320" r="2"/> <circle cx="280" cy="330" r="2"/> <circle cx="280" cy="340" r="2"/> <circle cx="280" cy="350" r="2"/> <circle cx="290" cy="40" r="2"/> <circle cx="290" cy="80" r="2"/> <circle cx="290" cy="90" r="2"/> <circle cx="290" cy="100" r="2"/> <circle cx="290" cy="110" r="2"/> <circle cx="290" cy="210" r="2"/> <circle cx="290" cy="220" r="2"/> <circle cx="290" cy="230" r="2"/> <circle cx="290" cy="240" r="2"/> <circle cx="290" cy="250" r="2"/> <circle cx="290" cy="260" r="2"/> <circle cx="290" cy="270" r="2"/> <circle cx="290" cy="280" r="2"/> <circle cx="290" cy="290" r="2"/> <circle cx="290" cy="300" r="2"/> <circle cx="290" cy="310" r="2"/> <circle cx="290" cy="320" r="2"/> <circle cx="290" cy="330" r="2"/> <circle cx="300" cy="30" r="2"/> <circle cx="300" cy="40" r="2"/> <circle cx="300" cy="50" r="2"/> <circle cx="300" cy="90" r="2"/> <circle cx="300" cy="100" r="2"/> <circle cx="300" cy="110" r="2"/> <circle cx="300" cy="210" r="2"/> <circle cx="300" cy="220" r="2"/> <circle cx="300" cy="230" r="2"/> <circle cx="300" cy="240" r="2"/> <circle cx="300" cy="250" r="2"/> <circle cx="300" cy="260" r="2"/> <circle cx="300" cy="270" r="2"/> <circle cx="300" cy="280" r="2"/> <circle cx="300" cy="290" r="2"/> <circle cx="300" cy="300" r="2"/> <circle cx="300" cy="310" r="2"/> <circle cx="300" cy="320" r="2"/> <circle cx="310" cy="30" r="2"/> <circle cx="310" cy="40" r="2"/> <circle cx="310" cy="50" r="2"/> <circle cx="310" cy="60" r="2"/> <circle cx="310" cy="70" r="2"/> <circle cx="310" cy="100" r="2"/> <circle cx="310" cy="220" r="2"/> <circle cx="310" cy="230" r="2"/> <circle cx="310" cy="240" r="2"/> <circle cx="310" cy="250" r="2"/> <circle cx="310" cy="260" r="2"/> <circle cx="310" cy="270" r="2"/> <circle cx="310" cy="280" r="2"/> <circle cx="310" cy="290" r="2"/> <circle cx="310" cy="300" r="2"/> <circle cx="310" cy="310" r="2"/> <circle cx="320" cy="30" r="2"/> <circle cx="320" cy="40" r="2"/> <circle cx="320" cy="50" r="2"/> <circle cx="320" cy="60" r="2"/> <circle cx="320" cy="70" r="2"/> <circle cx="320" cy="220" r="2"/> <circle cx="320" cy="230" r="2"/> <circle cx="320" cy="240" r="2"/> <circle cx="320" cy="250" r="2"/> <circle cx="320" cy="260" r="2"/> <circle cx="320" cy="270" r="2"/> <circle cx="320" cy="280" r="2"/> <circle cx="320" cy="290" r="2"/> <circle cx="320" cy="300" r="2"/> <circle cx="330" cy="20" r="2"/> <circle cx="330" cy="30" r="2"/> <circle cx="330" cy="40" r="2"/> <circle cx="330" cy="50" r="2"/> <circle cx="330" cy="60" r="2"/> <circle cx="330" cy="70" r="2"/> <circle cx="330" cy="230" r="2"/> <circle cx="330" cy="240" r="2"/> <circle cx="330" cy="250" r="2"/> <circle cx="330" cy="260" r="2"/> <circle cx="330" cy="270" r="2"/> <circle cx="330" cy="280" r="2"/> <circle cx="330" cy="290" r="2"/> <circle cx="340" cy="20" r="2"/> <circle cx="340" cy="30" r="2"/> <circle cx="340" cy="40" r="2"/> <circle cx="340" cy="50" r="2"/> <circle cx="340" cy="60" r="2"/> <circle cx="340" cy="70" r="2"/> <circle cx="340" cy="230" r="2"/> <circle cx="340" cy="240" r="2"/> <circle cx="340" cy="250" r="2"/> <circle cx="340" cy="260" r="2"/> <circle cx="340" cy="270" r="2"/> <circle cx="340" cy="280" r="2"/> <circle cx="350" cy="20" r="2"/> <circle cx="350" cy="30" r="2"/> <circle cx="350" cy="40" r="2"/> <circle cx="350" cy="50" r="2"/> <circle cx="350" cy="60" r="2"/> <circle cx="350" cy="70" r="2"/> <circle cx="350" cy="240" r="2"/> <circle cx="350" cy="250" r="2"/> <circle cx="350" cy="260" r="2"/> <circle cx="350" cy="270" r="2"/> <circle cx="360" cy="20" r="2"/> <circle cx="360" cy="30" r="2"/> <circle cx="360" cy="40" r="2"/> <circle cx="360" cy="50" r="2"/> <circle cx="360" cy="60" r="2"/> <circle cx="360" cy="240" r="2"/> <circle cx="370" cy="20" r="2"/> <circle cx="370" cy="30" r="2"/> <circle cx="370" cy="40" r="2"/> <circle cx="370" cy="50" r="2"/> <circle cx="370" cy="60" r="2"/> <circle cx="380" cy="20" r="2"/> <circle cx="380" cy="30" r="2"/> <circle cx="380" cy="40" r="2"/> <circle cx="380" cy="50" r="2"/> <circle cx="390" cy="20" r="2"/> <circle cx="390" cy="30" r="2"/> <circle cx="390" cy="40" r="2"/> <circle cx="390" cy="50" r="2"/> <circle cx="410" cy="180" r="2"/> <circle cx="410" cy="190" r="2"/> <circle cx="420" cy="160" r="2"/> <circle cx="420" cy="170" r="2"/> <circle cx="420" cy="180" r="2"/> <circle cx="420" cy="190" r="2"/> <circle cx="420" cy="200" r="2"/> <circle cx="430" cy="90" r="2"/> <circle cx="430" cy="120" r="2"/> <circle cx="430" cy="130" r="2"/> <circle cx="430" cy="150" r="2"/> <circle cx="430" cy="160" r="2"/> <circle cx="430" cy="170" r="2"/> <circle cx="430" cy="180" r="2"/> <circle cx="430" cy="190" r="2"/> <circle cx="430" cy="200" r="2"/> <circle cx="430" cy="210" r="2"/> <circle cx="440" cy="80" r="2"/> <circle cx="440" cy="90" r="2"/> <circle cx="440" cy="120" r="2"/> <circle cx="440" cy="130" r="2"/> <circle cx="440" cy="140" r="2"/> <circle cx="440" cy="150" r="2"/> <circle cx="440" cy="160" r="2"/> <circle cx="440" cy="170" r="2"/> <circle cx="440" cy="180" r="2"/> <circle cx="440" cy="190" r="2"/> <circle cx="440" cy="200" r="2"/> <circle cx="440" cy="210" r="2"/> <circle cx="450" cy="90" r="2"/> <circle cx="450" cy="110" r="2"/> <circle cx="450" cy="120" r="2"/> <circle cx="450" cy="140" r="2"/> <circle cx="450" cy="150" r="2"/> <circle cx="450" cy="160" r="2"/> <circle cx="450" cy="170" r="2"/> <circle cx="450" cy="180" r="2"/> <circle cx="450" cy="190" r="2"/> <circle cx="450" cy="200" r="2"/> <circle cx="450" cy="210" r="2"/> <circle cx="460" cy="100" r="2"/> <circle cx="460" cy="110" r="2"/> <circle cx="460" cy="140" r="2"/> <circle cx="460" cy="150" r="2"/> <circle cx="460" cy="160" r="2"/> <circle cx="460" cy="170" r="2"/> <circle cx="460" cy="180" r="2"/> <circle cx="460" cy="190" r="2"/> <circle cx="460" cy="200" r="2"/> <circle cx="460" cy="210" r="2"/> <circle cx="470" cy="70" r="2"/> <circle cx="470" cy="80" r="2"/> <circle cx="470" cy="100" r="2"/> <circle cx="470" cy="110" r="2"/> <circle cx="470" cy="140" r="2"/> <circle cx="470" cy="150" r="2"/> <circle cx="470" cy="160" r="2"/> <circle cx="470" cy="170" r="2"/> <circle cx="470" cy="180" r="2"/> <circle cx="470" cy="190" r="2"/> <circle cx="470" cy="200" r="2"/> <circle cx="470" cy="210" r="2"/> <circle cx="480" cy="70" r="2"/> <circle cx="480" cy="80" r="2"/> <circle cx="480" cy="90" r="2"/> <circle cx="480" cy="100" r="2"/> <circle cx="480" cy="110" r="2"/> <circle cx="480" cy="140" r="2"/> <circle cx="480" cy="150" r="2"/> <circle cx="480" cy="160" r="2"/> <circle cx="480" cy="170" r="2"/> <circle cx="480" cy="180" r="2"/> <circle cx="480" cy="190" r="2"/> <circle cx="480" cy="200" r="2"/> <circle cx="480" cy="210" r="2"/> <circle cx="480" cy="220" r="2"/> <circle cx="480" cy="230" r="2"/> <circle cx="490" cy="60" r="2"/> <circle cx="490" cy="70" r="2"/> <circle cx="490" cy="80" r="2"/> <circle cx="490" cy="90" r="2"/> <circle cx="490" cy="100" r="2"/> <circle cx="490" cy="110" r="2"/> <circle cx="490" cy="120" r="2"/> <circle cx="490" cy="140" r="2"/> <circle cx="490" cy="150" r="2"/> <circle cx="490" cy="160" r="2"/> <circle cx="490" cy="170" r="2"/> <circle cx="490" cy="180" r="2"/> <circle cx="490" cy="190" r="2"/> <circle cx="490" cy="200" r="2"/> <circle cx="490" cy="210" r="2"/> <circle cx="490" cy="220" r="2"/> <circle cx="490" cy="230" r="2"/> <circle cx="490" cy="240" r="2"/> <circle cx="490" cy="250" r="2"/> <circle cx="490" cy="260" r="2"/> <circle cx="490" cy="270" r="2"/> <circle cx="490" cy="280" r="2"/> <circle cx="490" cy="290" r="2"/> <circle cx="500" cy="60" r="2"/> <circle cx="500" cy="70" r="2"/> <circle cx="500" cy="80" r="2"/> <circle cx="500" cy="90" r="2"/> <circle cx="500" cy="100" r="2"/> <circle cx="500" cy="110" r="2"/> <circle cx="500" cy="120" r="2"/> <circle cx="500" cy="150" r="2"/> <circle cx="500" cy="160" r="2"/> <circle cx="500" cy="170" r="2"/> <circle cx="500" cy="180" r="2"/> <circle cx="500" cy="190" r="2"/> <circle cx="500" cy="200" r="2"/> <circle cx="500" cy="210" r="2"/> <circle cx="500" cy="220" r="2"/> <circle cx="500" cy="230" r="2"/> <circle cx="500" cy="240" r="2"/> <circle cx="500" cy="250" r="2"/> <circle cx="500" cy="260" r="2"/> <circle cx="500" cy="270" r="2"/> <circle cx="500" cy="280" r="2"/> <circle cx="500" cy="290" r="2"/> <circle cx="500" cy="300" r="2"/> <circle cx="500" cy="310" r="2"/> <circle cx="510" cy="60" r="2"/> <circle cx="510" cy="70" r="2"/> <circle cx="510" cy="80" r="2"/> <circle cx="510" cy="90" r="2"/> <circle cx="510" cy="100" r="2"/> <circle cx="510" cy="110" r="2"/> <circle cx="510" cy="120" r="2"/> <circle cx="510" cy="150" r="2"/> <circle cx="510" cy="160" r="2"/> <circle cx="510" cy="170" r="2"/> <circle cx="510" cy="180" r="2"/> <circle cx="510" cy="190" r="2"/> <circle cx="510" cy="200" r="2"/> <circle cx="510" cy="210" r="2"/> <circle cx="510" cy="220" r="2"/> <circle cx="510" cy="230" r="2"/> <circle cx="510" cy="240" r="2"/> <circle cx="510" cy="250" r="2"/> <circle cx="510" cy="260" r="2"/> <circle cx="510" cy="270" r="2"/> <circle cx="510" cy="280" r="2"/> <circle cx="510" cy="290" r="2"/> <circle cx="510" cy="300" r="2"/> <circle cx="520" cy="60" r="2"/> <circle cx="520" cy="70" r="2"/> <circle cx="520" cy="80" r="2"/> <circle cx="520" cy="90" r="2"/> <circle cx="520" cy="100" r="2"/> <circle cx="520" cy="110" r="2"/> <circle cx="520" cy="150" r="2"/> <circle cx="520" cy="160" r="2"/> <circle cx="520" cy="170" r="2"/> <circle cx="520" cy="180" r="2"/> <circle cx="520" cy="190" r="2"/> <circle cx="520" cy="200" r="2"/> <circle cx="520" cy="210" r="2"/> <circle cx="520" cy="220" r="2"/> <circle cx="520" cy="230" r="2"/> <circle cx="520" cy="240" r="2"/> <circle cx="520" cy="250" r="2"/> <circle cx="520" cy="260" r="2"/> <circle cx="520" cy="270" r="2"/> <circle cx="520" cy="280" r="2"/> <circle cx="520" cy="290" r="2"/> <circle cx="530" cy="60" r="2"/> <circle cx="530" cy="70" r="2"/> <circle cx="530" cy="80" r="2"/> <circle cx="530" cy="90" r="2"/> <circle cx="530" cy="100" r="2"/> <circle cx="530" cy="150" r="2"/> <circle cx="530" cy="160" r="2"/> <circle cx="530" cy="170" r="2"/> <circle cx="530" cy="180" r="2"/> <circle cx="530" cy="190" r="2"/> <circle cx="530" cy="200" r="2"/> <circle cx="530" cy="210" r="2"/> <circle cx="530" cy="220" r="2"/> <circle cx="530" cy="230" r="2"/> <circle cx="530" cy="240" r="2"/> <circle cx="530" cy="250" r="2"/> <circle cx="530" cy="260" r="2"/> <circle cx="530" cy="270" r="2"/> <circle cx="530" cy="280" r="2"/> <circle cx="530" cy="290" r="2"/> <circle cx="540" cy="60" r="2"/> <circle cx="540" cy="70" r="2"/> <circle cx="540" cy="80" r="2"/> <circle cx="540" cy="90" r="2"/> <circle cx="540" cy="130" r="2"/> <circle cx="540" cy="140" r="2"/> <circle cx="540" cy="150" r="2"/> <circle cx="540" cy="170" r="2"/> <circle cx="540" cy="180" r="2"/> <circle cx="540" cy="190" r="2"/> <circle cx="540" cy="200" r="2"/> <circle cx="540" cy="210" r="2"/> <circle cx="540" cy="220" r="2"/> <circle cx="540" cy="230" r="2"/> <circle cx="540" cy="240" r="2"/> <circle cx="540" cy="250" r="2"/> <circle cx="540" cy="260" r="2"/> <circle cx="540" cy="270" r="2"/> <circle cx="540" cy="280" r="2"/> <circle cx="550" cy="130" r="2"/> <circle cx="550" cy="140" r="2"/> <circle cx="550" cy="150" r="2"/> <circle cx="550" cy="160" r="2"/> <circle cx="550" cy="170" r="2"/> <circle cx="550" cy="190" r="2"/> <circle cx="550" cy="200" r="2"/> <circle cx="550" cy="210" r="2"/> <circle cx="550" cy="220" r="2"/> <circle cx="550" cy="230" r="2"/> <circle cx="550" cy="240" r="2"/> <circle cx="550" cy="250" r="2"/> <circle cx="550" cy="260" r="2"/> <circle cx="560" cy="130" r="2"/> <circle cx="560" cy="140" r="2"/> <circle cx="560" cy="150" r="2"/> <circle cx="560" cy="160" r="2"/> <circle cx="560" cy="170" r="2"/> <circle cx="560" cy="180" r="2"/> <circle cx="560" cy="190" r="2"/> <circle cx="560" cy="200" r="2"/> <circle cx="560" cy="210" r="2"/> <circle cx="570" cy="130" r="2"/> <circle cx="570" cy="140" r="2"/> <circle cx="570" cy="150" r="2"/> <circle cx="570" cy="200" r="2"/> <circle cx="570" cy="260" r="2"/> <circle cx="570" cy="270" r="2"/> <circle cx="580" cy="130" r="2"/> <circle cx="580" cy="140" r="2"/> <circle cx="580" cy="150" r="2"/> <circle cx="580" cy="160" r="2"/> <circle cx="590" cy="110" r="2"/> <circle cx="590" cy="120" r="2"/> <circle cx="590" cy="130" r="2"/> <circle cx="590" cy="140" r="2"/> <circle cx="590" cy="150" r="2"/> <circle cx="590" cy="160" r="2"/> <circle cx="600" cy="90" r="2"/> <circle cx="600" cy="100" r="2"/> <circle cx="600" cy="110" r="2"/> <circle cx="600" cy="120" r="2"/> <circle cx="600" cy="130" r="2"/> <circle cx="600" cy="140" r="2"/> <circle cx="600" cy="150" r="2"/> <circle cx="600" cy="160" r="2"/> <circle cx="610" cy="80" r="2"/> <circle cx="610" cy="90" r="2"/> <circle cx="610" cy="100" r="2"/> <circle cx="610" cy="110" r="2"/> <circle cx="610" cy="120" r="2"/> <circle cx="610" cy="130" r="2"/> <circle cx="610" cy="140" r="2"/> <circle cx="610" cy="150" r="2"/> <circle cx="610" cy="160" r="2"/> <circle cx="620" cy="80" r="2"/> <circle cx="620" cy="90" r="2"/> <circle cx="620" cy="100" r="2"/> <circle cx="620" cy="110" r="2"/> <circle cx="620" cy="120" r="2"/> <circle cx="620" cy="130" r="2"/> <circle cx="620" cy="140" r="2"/> <circle cx="620" cy="150" r="2"/> <circle cx="620" cy="160" r="2"/> <circle cx="630" cy="70" r="2"/> <circle cx="630" cy="80" r="2"/> <circle cx="630" cy="90" r="2"/> <circle cx="630" cy="100" r="2"/> <circle cx="630" cy="110" r="2"/> <circle cx="630" cy="120" r="2"/> <circle cx="630" cy="130" r="2"/> <circle cx="630" cy="140" r="2"/> <circle cx="630" cy="150" r="2"/> <circle cx="630" cy="160" r="2"/> <circle cx="630" cy="170" r="2"/> <circle cx="640" cy="60" r="2"/> <circle cx="640" cy="70" r="2"/> <circle cx="640" cy="80" r="2"/> <circle cx="640" cy="90" r="2"/> <circle cx="640" cy="100" r="2"/> <circle cx="640" cy="110" r="2"/> <circle cx="640" cy="120" r="2"/> <circle cx="640" cy="130" r="2"/> <circle cx="640" cy="140" r="2"/> <circle cx="640" cy="150" r="2"/> <circle cx="640" cy="160" r="2"/> <circle cx="640" cy="170" r="2"/> <circle cx="640" cy="180" r="2"/> <circle cx="640" cy="190" r="2"/> <circle cx="650" cy="60" r="2"/> <circle cx="650" cy="70" r="2"/> <circle cx="650" cy="80" r="2"/> <circle cx="650" cy="90" r="2"/> <circle cx="650" cy="100" r="2"/> <circle cx="650" cy="110" r="2"/> <circle cx="650" cy="120" r="2"/> <circle cx="650" cy="130" r="2"/> <circle cx="650" cy="140" r="2"/> <circle cx="650" cy="150" r="2"/> <circle cx="650" cy="160" r="2"/> <circle cx="650" cy="170" r="2"/> <circle cx="650" cy="180" r="2"/> <circle cx="650" cy="190" r="2"/> <circle cx="660" cy="50" r="2"/> <circle cx="660" cy="60" r="2"/> <circle cx="660" cy="70" r="2"/> <circle cx="660" cy="80" r="2"/> <circle cx="660" cy="90" r="2"/> <circle cx="660" cy="100" r="2"/> <circle cx="660" cy="110" r="2"/> <circle cx="660" cy="120" r="2"/> <circle cx="660" cy="130" r="2"/> <circle cx="660" cy="140" r="2"/> <circle cx="660" cy="150" r="2"/> <circle cx="660" cy="160" r="2"/> <circle cx="660" cy="170" r="2"/> <circle cx="660" cy="180" r="2"/> <circle cx="670" cy="50" r="2"/> <circle cx="670" cy="60" r="2"/> <circle cx="670" cy="70" r="2"/> <circle cx="670" cy="80" r="2"/> <circle cx="670" cy="90" r="2"/> <circle cx="670" cy="100" r="2"/> <circle cx="670" cy="110" r="2"/> <circle cx="670" cy="120" r="2"/> <circle cx="670" cy="130" r="2"/> <circle cx="670" cy="140" r="2"/> <circle cx="670" cy="150" r="2"/> <circle cx="670" cy="160" r="2"/> <circle cx="670" cy="170" r="2"/> <circle cx="680" cy="50" r="2"/> <circle cx="680" cy="60" r="2"/> <circle cx="680" cy="70" r="2"/> <circle cx="680" cy="80" r="2"/> <circle cx="680" cy="90" r="2"/> <circle cx="680" cy="100" r="2"/> <circle cx="680" cy="110" r="2"/> <circle cx="680" cy="120" r="2"/> <circle cx="680" cy="130" r="2"/> <circle cx="680" cy="140" r="2"/> <circle cx="680" cy="150" r="2"/> <circle cx="680" cy="160" r="2"/> <circle cx="680" cy="170" r="2"/> <circle cx="690" cy="50" r="2"/> <circle cx="690" cy="60" r="2"/> <circle cx="690" cy="70" r="2"/> <circle cx="690" cy="80" r="2"/> <circle cx="690" cy="90" r="2"/> <circle cx="690" cy="100" r="2"/> <circle cx="690" cy="110" r="2"/> <circle cx="690" cy="120" r="2"/> <circle cx="690" cy="130" r="2"/> <circle cx="690" cy="140" r="2"/> <circle cx="690" cy="150" r="2"/> <circle cx="690" cy="160" r="2"/> <circle cx="690" cy="170" r="2"/> <circle cx="690" cy="180" r="2"/> <circle cx="700" cy="50" r="2"/> <circle cx="700" cy="60" r="2"/> <circle cx="700" cy="70" r="2"/> <circle cx="700" cy="80" r="2"/> <circle cx="700" cy="90" r="2"/> <circle cx="700" cy="100" r="2"/> <circle cx="700" cy="110" r="2"/> <circle cx="700" cy="120" r="2"/> <circle cx="700" cy="130" r="2"/> <circle cx="700" cy="140" r="2"/> <circle cx="700" cy="150" r="2"/> <circle cx="700" cy="160" r="2"/> <circle cx="700" cy="170" r="2"/> <circle cx="700" cy="180" r="2"/> <circle cx="700" cy="190" r="2"/> <circle cx="710" cy="40" r="2"/> <circle cx="710" cy="50" r="2"/> <circle cx="710" cy="60" r="2"/> <circle cx="710" cy="70" r="2"/> <circle cx="710" cy="80" r="2"/> <circle cx="710" cy="90" r="2"/> <circle cx="710" cy="100" r="2"/> <circle cx="710" cy="110" r="2"/> <circle cx="710" cy="120" r="2"/> <circle cx="710" cy="130" r="2"/> <circle cx="710" cy="140" r="2"/> <circle cx="710" cy="150" r="2"/> <circle cx="710" cy="160" r="2"/> <circle cx="710" cy="170" r="2"/> <circle cx="710" cy="180" r="2"/> <circle cx="710" cy="190" r="2"/> <circle cx="710" cy="200" r="2"/> <circle cx="710" cy="230" r="2"/> <circle cx="720" cy="40" r="2"/> <circle cx="720" cy="50" r="2"/> <circle cx="720" cy="60" r="2"/> <circle cx="720" cy="70" r="2"/> <circle cx="720" cy="80" r="2"/> <circle cx="720" cy="90" r="2"/> <circle cx="720" cy="100" r="2"/> <circle cx="720" cy="110" r="2"/> <circle cx="720" cy="120" r="2"/> <circle cx="720" cy="130" r="2"/> <circle cx="720" cy="140" r="2"/> <circle cx="720" cy="150" r="2"/> <circle cx="720" cy="160" r="2"/> <circle cx="720" cy="170" r="2"/> <circle cx="720" cy="180" r="2"/> <circle cx="720" cy="230" r="2"/> <circle cx="720" cy="240" r="2"/> <circle cx="730" cy="40" r="2"/> <circle cx="730" cy="50" r="2"/> <circle cx="730" cy="60" r="2"/> <circle cx="730" cy="70" r="2"/> <circle cx="730" cy="80" r="2"/> <circle cx="730" cy="90" r="2"/> <circle cx="730" cy="100" r="2"/> <circle cx="730" cy="110" r="2"/> <circle cx="730" cy="120" r="2"/> <circle cx="730" cy="130" r="2"/> <circle cx="730" cy="140" r="2"/> <circle cx="730" cy="150" r="2"/> <circle cx="730" cy="160" r="2"/> <circle cx="730" cy="170" r="2"/> <circle cx="730" cy="220" r="2"/> <circle cx="730" cy="230" r="2"/> <circle cx="730" cy="240" r="2"/> <circle cx="740" cy="50" r="2"/> <circle cx="740" cy="60" r="2"/> <circle cx="740" cy="70" r="2"/> <circle cx="740" cy="80" r="2"/> <circle cx="740" cy="90" r="2"/> <circle cx="740" cy="100" r="2"/> <circle cx="740" cy="110" r="2"/> <circle cx="740" cy="120" r="2"/> <circle cx="740" cy="130" r="2"/> <circle cx="740" cy="140" r="2"/> <circle cx="740" cy="150" r="2"/> <circle cx="740" cy="160" r="2"/> <circle cx="740" cy="220" r="2"/> <circle cx="740" cy="230" r="2"/> <circle cx="740" cy="240" r="2"/> <circle cx="740" cy="280" r="2"/> <circle cx="740" cy="290" r="2"/> <circle cx="740" cy="300" r="2"/> <circle cx="750" cy="50" r="2"/> <circle cx="750" cy="60" r="2"/> <circle cx="750" cy="70" r="2"/> <circle cx="750" cy="80" r="2"/> <circle cx="750" cy="90" r="2"/> <circle cx="750" cy="100" r="2"/> <circle cx="750" cy="110" r="2"/> <circle cx="750" cy="120" r="2"/> <circle cx="750" cy="130" r="2"/> <circle cx="750" cy="140" r="2"/> <circle cx="750" cy="150" r="2"/> <circle cx="750" cy="160" r="2"/> <circle cx="750" cy="270" r="2"/> <circle cx="750" cy="280" r="2"/> <circle cx="750" cy="290" r="2"/> <circle cx="750" cy="300" r="2"/> <circle cx="760" cy="50" r="2"/> <circle cx="760" cy="60" r="2"/> <circle cx="760" cy="70" r="2"/> <circle cx="760" cy="80" r="2"/> <circle cx="760" cy="90" r="2"/> <circle cx="760" cy="100" r="2"/> <circle cx="760" cy="110" r="2"/> <circle cx="760" cy="120" r="2"/> <circle cx="760" cy="130" r="2"/> <circle cx="760" cy="270" r="2"/> <circle cx="760" cy="280" r="2"/> <circle cx="760" cy="290" r="2"/> <circle cx="760" cy="300" r="2"/> <circle cx="770" cy="50" r="2"/> <circle cx="770" cy="60" r="2"/> <circle cx="770" cy="70" r="2"/> <circle cx="770" cy="80" r="2"/> <circle cx="770" cy="90" r="2"/> <circle cx="770" cy="100" r="2"/> <circle cx="770" cy="110" r="2"/> <circle cx="770" cy="120" r="2"/> <circle cx="770" cy="130" r="2"/> <circle cx="770" cy="260" r="2"/> <circle cx="770" cy="270" r="2"/> <circle cx="770" cy="280" r="2"/> <circle cx="770" cy="290" r="2"/> <circle cx="770" cy="300" r="2"/> <circle cx="780" cy="50" r="2"/> <circle cx="780" cy="60" r="2"/> <circle cx="780" cy="70" r="2"/> <circle cx="780" cy="80" r="2"/> <circle cx="780" cy="90" r="2"/> <circle cx="780" cy="100" r="2"/> <circle cx="780" cy="110" r="2"/> <circle cx="780" cy="120" r="2"/> <circle cx="780" cy="140" r="2"/> <circle cx="780" cy="260" r="2"/> <circle cx="780" cy="270" r="2"/> <circle cx="780" cy="280" r="2"/> <circle cx="780" cy="290" r="2"/> <circle cx="780" cy="300" r="2"/> <circle cx="790" cy="50" r="2"/> <circle cx="790" cy="60" r="2"/> <circle cx="790" cy="70" r="2"/> <circle cx="790" cy="80" r="2"/> <circle cx="790" cy="90" r="2"/> <circle cx="790" cy="100" r="2"/> <circle cx="790" cy="110" r="2"/> <circle cx="790" cy="260" r="2"/> <circle cx="790" cy="270" r="2"/> <circle cx="790" cy="280" r="2"/> <circle cx="790" cy="290" r="2"/> <circle cx="790" cy="300" r="2"/> <circle cx="790" cy="310" r="2"/> <circle cx="800" cy="50" r="2"/> <circle cx="800" cy="60" r="2"/> <circle cx="800" cy="70" r="2"/> <circle cx="800" cy="80" r="2"/> <circle cx="800" cy="90" r="2"/> <circle cx="800" cy="120" r="2"/> <circle cx="800" cy="260" r="2"/> <circle cx="800" cy="270" r="2"/> <circle cx="800" cy="280" r="2"/> <circle cx="800" cy="290" r="2"/> <circle cx="800" cy="300" r="2"/> <circle cx="800" cy="310" r="2"/> <circle cx="810" cy="60" r="2"/> <circle cx="810" cy="70" r="2"/> <circle cx="810" cy="80" r="2"/> <circle cx="810" cy="270" r="2"/> <circle cx="810" cy="280" r="2"/> <circle cx="810" cy="290" r="2"/> <circle cx="810" cy="300" r="2"/> <circle cx="810" cy="310" r="2"/> <circle cx="820" cy="60" r="2"/> <circle cx="820" cy="70" r="2"/> <circle cx="820" cy="80" r="2"/> <circle cx="820" cy="280" r="2"/> <circle cx="820" cy="290" r="2"/> <circle cx="820" cy="300" r="2"/> <circle cx="820" cy="310" r="2"/> <circle cx="830" cy="60" r="2"/> <circle cx="830" cy="70" r="2"/> <circle cx="830" cy="80" r="2"/> <circle cx="830" cy="290" r="2"/> <circle cx="830" cy="300" r="2"/> <circle cx="840" cy="60" r="2"/> <circle cx="840" cy="70" r="2"/> <circle cx="840" cy="80" r="2"/> <circle cx="850" cy="60" r="2"/> <circle cx="850" cy="70" r="2"/> <circle cx="850" cy="80" r="2"/> <circle cx="860" cy="60" r="2"/> <circle cx="860" cy="70" r="2"/> <circle cx="860" cy="80" r="2"/> <circle cx="870" cy="60" r="2"/> <circle cx="870" cy="70" r="2"/> <circle cx="880" cy="60" r="2"/> <circle cx="880" cy="330" r="2"/>
                </g>

                <!-- Curved Dotted Connection Paths from Bhopal, India (643, 167) -->
                <g fill="none" stroke-linecap="round">
                  <path id="arc-usa" data-market="usa" class="map-arc" d="M643,167 Q420,45 204,125" stroke="#F9760C" stroke-width="1.8" stroke-dasharray="5 5" opacity="0.78"/>
                  <path id="arc-canada" data-market="canada" class="map-arc" d="M643,167 Q410,20 184,85" stroke="#F9760C" stroke-width="1.8" stroke-dasharray="5 5" opacity="0.78"/>
                  <path id="arc-uk" data-market="uk" class="map-arc" d="M643,167 Q545,65 445,90" stroke="#F9760C" stroke-width="1.8" stroke-dasharray="5 5" opacity="0.78"/>
                  <path id="arc-uae" data-market="uae" class="map-arc" d="M643,167 Q615,148 586,164" stroke="#F9760C" stroke-width="1.8" stroke-dasharray="5 5" opacity="0.85"/>
                  <path id="arc-australia" data-market="australia" class="map-arc" d="M643,167 Q730,210 784,288" stroke="#F9760C" stroke-width="1.8" stroke-dasharray="5 5" opacity="0.78"/>
                </g>

                <!-- Travelling Glowing Dots along Paths -->
                <g fill="#FF7900">
                  <circle r="3.5"><animateMotion dur="3.8s" repeatCount="indefinite" path="M643,167 Q420,45 204,125"/></circle>
                  <circle r="3.5"><animateMotion dur="4.2s" begin="0.8s" repeatCount="indefinite" path="M643,167 Q410,20 184,85"/></circle>
                  <circle r="3.5"><animateMotion dur="3.1s" begin="0.4s" repeatCount="indefinite" path="M643,167 Q545,65 445,90"/></circle>
                  <circle r="3"><animateMotion dur="2.2s" begin="0.2s" repeatCount="indefinite" path="M643,167 Q615,148 586,164"/></circle>
                  <circle r="3.5"><animateMotion dur="3.4s" begin="1.1s" repeatCount="indefinite" path="M643,167 Q730,210 784,288"/></circle>
                </g>

                <!-- Destination Markers & Non-Overlapping Labels -->
                <g font-family="Space Grotesk, sans-serif" font-size="12" font-weight="600" fill="#FFFFFF">
                  <!-- India HQ with Radar Rings -->
                  <g data-market="india" class="map-node-group">
                    <circle cx="643" cy="167" r="10" fill="none" stroke="#F9760C" stroke-width="1.5" class="radar-ring"/>
                    <circle cx="643" cy="167" r="10" fill="none" stroke="#E4110C" stroke-width="1.5" class="radar-ring radar-ring-delayed"/>
                    <circle cx="643" cy="167" r="6.5" fill="#E4110C" stroke="#FFFFFF" stroke-width="1.5"/>
                    <rect x="655" y="154" width="84" height="22" rx="11" fill="#161618" stroke="#F9760C" stroke-width="1"/>
                    <text x="665" y="169" fill="#F9760C" font-size="11">INDIA (HQ)</text>
                  </g>

                  <g data-market="usa" class="map-node-group">
                    <circle cx="204" cy="125" r="5" fill="#F9760C" stroke="#FFFFFF" stroke-width="1.2"/>
                    <text x="190" y="146">USA</text>
                  </g>
                  <g data-market="canada" class="map-node-group">
                    <circle cx="184" cy="85" r="5" fill="#F9760C" stroke="#FFFFFF" stroke-width="1.2"/>
                    <text x="158" y="72">CANADA</text>
                  </g>
                  <g data-market="uk" class="map-node-group">
                    <circle cx="445" cy="90" r="5" fill="#F9760C" stroke="#FFFFFF" stroke-width="1.2"/>
                    <text x="435" y="76">UK</text>
                  </g>
                  <g data-market="uae" class="map-node-group">
                    <circle cx="586" cy="164" r="5" fill="#F9760C" stroke="#FFFFFF" stroke-width="1.2"/>
                    <text x="556" y="184">UAE</text>
                  </g>
                  <g data-market="australia" class="map-node-group">
                    <circle cx="784" cy="288" r="5" fill="#F9760C" stroke="#FFFFFF" stroke-width="1.2"/>
                    <text x="748" y="310">AUSTRALIA</text>
                  </g>
                </g>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 12: Selected Work & Portfolio (Asymmetric Editorial Gallery) -->
    <section id="portfolio-section" data-continuous-section class="py-16 lg:py-24 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2">09 / Selected Work</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">Editorial Portfolio &amp; Concept Showcases.</h2>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" data-portfolio-filter="all" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-brand-black text-white border-brand-black transition-colors">All</button>
            <button type="button" data-portfolio-filter="web" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-transparent text-brand-black border-gray-300 transition-colors">Web &amp; Apps</button>
            <button type="button" data-portfolio-filter="branding" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-transparent text-brand-black border-gray-300 transition-colors">Branding</button>
            <button type="button" data-portfolio-filter="social" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-transparent text-brand-black border-gray-300 transition-colors">Social &amp; Ads</button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
          <!-- 01 Featured Wide Project -->
          <article data-portfolio-item="web" class="gallery-card lg:col-span-7 space-y-4">
            <a href="portfolio/project-details.php" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="assets/images/portfolio-ecommerce.webp" alt="Atelier Direct — Luxury D2C Storefront Concept" width="1152" height="864" loading="lazy" class="gallery-img gallery-featured-img w-full h-72 sm:h-96 object-cover">
            </a>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase">01 / E-Commerce &amp; Branding &middot; Concept Showcase</p>
                <h3 class="font-display text-2xl font-bold text-brand-black mt-1">Atelier Direct &mdash; Luxury D2C Storefront</h3>
                <p class="text-sm text-gray-600 mt-1">Conversion-focused storefront and packaging identity built for mobile checkout clarity.</p>
              </div>
              <a href="portfolio/project-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">View Project <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>

          <!-- 02 Supporting Project -->
          <article data-portfolio-item="branding" class="gallery-card lg:col-span-5 space-y-4">
            <a href="portfolio/project-details.php" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="assets/images/portfolio-realestate.webp" alt="Solis Pavilion — Property Discovery Portal Concept" width="1152" height="864" loading="lazy" class="gallery-img w-full h-72 sm:h-96 object-cover">
            </a>
            <div class="flex items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase">02 / Real Estate &amp; Lead Gen &middot; Concept Showcase</p>
                <h3 class="font-display text-xl font-bold text-brand-black mt-1">Solis Pavilion &mdash; Property Portal</h3>
              </div>
              <a href="portfolio/project-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">Explore <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>

          <!-- 03 Supporting Project -->
          <article data-portfolio-item="web" class="gallery-card lg:col-span-5 space-y-4">
            <a href="portfolio/project-details.php" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="assets/images/web-app-showcase.webp" alt="Nexus — Cross-Device Web and Android Ecosystem Concept" width="1280" height="720" loading="lazy" class="gallery-img w-full h-64 sm:h-80 object-cover">
            </a>
            <div class="flex items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase">03 / Web &amp; Android App &middot; Concept Showcase</p>
                <h3 class="font-display text-xl font-bold text-brand-black mt-1">Nexus &mdash; Business Ecosystem</h3>
              </div>
              <a href="portfolio/project-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">Explore <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>

          <!-- 04 Supporting Wide Project -->
          <article data-portfolio-item="social" class="gallery-card lg:col-span-7 space-y-4">
            <a href="portfolio/project-details.php" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="assets/images/studio-showcase.webp" alt="Veloce — Modular Social Creative System Concept" width="1280" height="720" loading="lazy" class="gallery-img w-full h-64 sm:h-80 object-cover">
            </a>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase">04 / Social Media &amp; Ads &middot; Concept Showcase</p>
                <h3 class="font-display text-2xl font-bold text-brand-black mt-1">Veloce &mdash; Modular Social Creative System</h3>
                <p class="text-sm text-gray-600 mt-1">High-contrast Instagram and Meta ad creative grids engineered for rapid hook testing.</p>
              </div>
              <a href="portfolio/project-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">View Project <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>
        </div>

        <div class="mt-10 text-center">
          <a href="portfolio/index.php" class="btn-outline-dark">Explore All Projects <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
      </div>
    </section>

    <!-- Section 13: Case Studies (Editorial Business Transformation Stories) -->
    <section id="case-study-section" data-continuous-section class="py-16 lg:py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div class="max-w-2xl" data-reveal>
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2">10 / Strategic Case Studies</p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">How Strategy, Creative &amp; Media Work Together.</h2>
          <p class="text-sm text-gray-500 mt-2">Illustrative strategy frameworks showing real-world customer journeys (no fabricated client metrics).</p>
        </div>

        <!-- Story 01: D2C E-commerce Growth Story -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center" data-reveal>
          <div class="lg:col-span-5 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-offwhite border border-gray-200 font-mono text-xs text-brand-orange">D2C E-commerce &middot; Illustrative Framework</span>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-brand-black leading-snug">Turning Social Discovery Into Seamless Online Orders.</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong>The Challenge:</strong> Growing online brands often lose buyers when paid ads send cold visitors to slow, cluttered homepages.
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong>Our Approach:</strong> Pair scroll-stopping Meta Reels with clean mobile product pages and gentle retargeting so every step from discovery to checkout feels effortless.
            </p>
            <a href="case-studies/case-study-details.php" class="editorial-link text-xs font-display font-semibold text-brand-orange pt-1">Read D2C Growth Story <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>

          <!-- Animated D2C Visual Customer Journey -->
          <div class="lg:col-span-7 rounded-3xl bg-brand-offwhite border border-gray-200 p-6 sm:p-8">
            <div data-story-track class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 relative z-10">
              <div class="story-node is-active p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="instagram" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Social Ad</p>
                <p class="text-xs text-gray-500">Product hook in feed</p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="smartphone" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Storefront</p>
                <p class="text-xs text-gray-500">Fast mobile selection</p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="repeat" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Retargeting</p>
                <p class="text-xs text-gray-500">Reminder &amp; trust proof</p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-black text-white border border-brand-black space-y-2">
                <i data-lucide="shopping-bag" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Checkout</p>
                <p class="text-xs text-gray-300">Smooth order flow</p>
              </div>
            </div>
            <svg viewBox="0 0 600 40" class="w-full h-10 mt-3" aria-hidden="true">
              <path d="M24,20 C160,6 440,34 576,20" fill="none" stroke="#D8D6D0" stroke-width="2" stroke-dasharray="5 5"/>
              <path d="M24,20 C160,6 440,34 576,20" fill="none" stroke="#F9760C" stroke-width="2" stroke-dasharray="5 5" opacity="0.75"/>
              <circle r="4.5" fill="#F9760C"><animateMotion dur="3.4s" repeatCount="indefinite" path="M24,20 C160,6 440,34 576,20"/></circle>
            </svg>
          </div>
        </div>

        <!-- Story 02: High-Ticket Lead Generation Story (Reversed Rhythm) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center pt-6 border-t border-gray-200" data-reveal>
          <!-- Animated Lead Generation Visual Journey -->
          <div class="lg:col-span-7 order-2 lg:order-1 rounded-3xl bg-brand-black text-white border border-gray-800 p-6 sm:p-8">
            <div data-story-track class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
              <div class="story-node is-active p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="search" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Intent Search</p>
                <p class="text-xs text-gray-400">Active buyer queries</p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="layout" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Landing Page</p>
                <p class="text-xs text-gray-400">Clear sector proof</p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="filter" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Qualification</p>
                <p class="text-xs text-gray-400">Budget &amp; scope fit</p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-gradient text-white border border-brand-orange space-y-2">
                <i data-lucide="calendar" class="w-5 h-5 text-white"></i>
                <p class="font-display font-bold text-xs sm:text-sm">Consultation</p>
                <p class="text-xs text-white/90">Sales-ready call</p>
              </div>
            </div>
            <svg viewBox="0 0 600 40" class="w-full h-10 mt-3" aria-hidden="true">
              <path d="M24,22 Q300,4 576,22" fill="none" stroke="#2D2D32" stroke-width="2" stroke-dasharray="5 5"/>
              <path d="M24,22 Q300,4 576,22" fill="none" stroke="#FF7900" stroke-width="2" stroke-dasharray="5 5" opacity="0.8"/>
              <circle r="4.5" fill="#FF7900"><animateMotion dur="3.1s" repeatCount="indefinite" path="M24,22 Q300,4 576,22"/></circle>
            </svg>
          </div>

          <div class="lg:col-span-5 order-1 lg:order-2 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-offwhite border border-gray-200 font-mono text-xs text-brand-orange">High-Ticket Services &middot; Illustrative Framework</span>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-brand-black leading-snug">Filtering Noise Into Qualified Sales Conversations.</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong>The Challenge:</strong> Real estate, healthcare, and B2B teams waste hours calling low-intent leads from generic contact forms.
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong>Our Approach:</strong> Combine commercial-intent Google Search with focused landing pages and multi-step qualification so your team speaks with ready buyers.
            </p>
            <a href="case-studies/case-study-details.php" class="editorial-link text-xs font-display font-semibold text-brand-orange pt-1">Read Lead Gen Story <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 14: Why Choose VIP Digital Hub (Continuously Animated SVG Icons) -->
    <section id="why-choose-section" data-continuous-section class="py-20 lg:py-24 bg-brand-black text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12" data-reveal>
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">11 / Why Choose Us</p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold">Built on Clarity, Craft &amp; Accountability.</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange">01</span>
              <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9" opacity="0.45"/><circle cx="12" cy="12" r="5" opacity="0.75"/><circle cx="12" cy="12" r="2" fill="currentColor" class="why-anim-target"/></svg>
            </div>
            <h3 class="font-display text-lg font-bold text-white">Business-Focused Strategies</h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">We align every campaign and website build with your revenue model, margins, and sales cycle—not vanity metrics.</p>
          </div>
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange">02</span>
              <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6" class="why-anim-code-r"/><polyline points="8 6 2 12 8 18" class="why-anim-code-l"/></svg>
            </div>
            <h3 class="font-display text-lg font-bold text-white">Creative &amp; Technical Depth</h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">Designers, performance marketers, and web/Android engineers collaborate directly so strategy never gets lost in translation.</p>
          </div>
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange">03</span>
              <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3" opacity="0.5"/><path d="M8 12.5l2.5 2.5L16 9" class="why-anim-draw"/></svg>
            </div>
            <h3 class="font-display text-lg font-bold text-white">Customized Solutions</h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">No cookie-cutter templates. Every funnel, brand system, and website is tailored to your market and audience.</p>
          </div>
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange">04</span>
              <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" opacity="0.7"/><circle cx="9" cy="10" r="1" fill="currentColor" class="why-anim-dot-1"/><circle cx="12" cy="10" r="1" fill="currentColor" class="why-anim-dot-2"/><circle cx="15" cy="10" r="1" fill="currentColor" class="why-anim-dot-3"/></svg>
            </div>
            <h3 class="font-display text-lg font-bold text-white">Transparent Communication</h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">Clear milestones, honest recommendations, and straightforward reporting without hidden jargon.</p>
          </div>
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange">05</span>
              <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12" class="why-anim-draw"/></svg>
            </div>
            <h3 class="font-display text-lg font-bold text-white">Performance-Focused Approach</h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">From Core Web Vitals on your site to cost-per-qualified-lead in your ad accounts, speed and efficiency come first.</p>
          </div>
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange">06</span>
              <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18" class="why-anim-draw"/><circle cx="21" cy="7" r="2" fill="currentColor" class="why-anim-target"/></svg>
            </div>
            <h3 class="font-display text-lg font-bold text-white">Long-Term Growth Mindset</h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">We build scalable digital foundations designed to serve your business well beyond the initial launch.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 15: Our Working Process (Animated Connected Journey) -->
    <section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14" data-reveal>
          <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">12 / Our Working Process</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">Seven Disciplined Steps From Discovery to Scale.</h2>
          </div>
          <p class="text-sm text-gray-600 max-w-sm">Clear milestones at every stage so you always know what is being built, tested, and optimized.</p>
        </div>

        <div id="process-timeline" data-continuous-section class="process-timeline relative pl-6 lg:pl-0">
          <!-- Mobile Vertical Connector -->
          <div class="lg:hidden absolute top-4 bottom-4 left-2 w-0.5 bg-brand-orange/40" aria-hidden="true"></div>
          <!-- Desktop Horizontal Track & Animated Fill -->
          <div class="hidden lg:block absolute top-9 left-6 right-6 h-0.5 bg-gray-200 overflow-hidden" aria-hidden="true">
            <div class="process-line-fill w-full h-full bg-brand-gradient"></div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-4 relative z-10">
            <div class="process-step p-5 rounded-2xl bg-brand-offwhite border border-gray-200"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-brand-orange font-mono text-xs font-bold mb-3">01</span><h3 class="font-display font-bold text-base">Discover</h3><p class="text-xs text-gray-600 mt-1.5">Understand your business model, goals, and constraints.</p></div>
            <div class="process-step p-5 rounded-2xl bg-brand-offwhite border border-gray-200"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-brand-orange font-mono text-xs font-bold mb-3">02</span><h3 class="font-display font-bold text-base">Research</h3><p class="text-xs text-gray-600 mt-1.5">Audit competitors, search intent, and audience behavior.</p></div>
            <div class="process-step p-5 rounded-2xl bg-brand-offwhite border border-gray-200"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-brand-orange font-mono text-xs font-bold mb-3">03</span><h3 class="font-display font-bold text-base">Strategize</h3><p class="text-xs text-gray-600 mt-1.5">Map channels, messaging, and technical architecture.</p></div>
            <div class="process-step p-5 rounded-2xl bg-brand-offwhite border border-gray-200"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-brand-orange font-mono text-xs font-bold mb-3">04</span><h3 class="font-display font-bold text-base">Create</h3><p class="text-xs text-gray-600 mt-1.5">Design high-craft interfaces, brands, and ad creatives.</p></div>
            <div class="process-step p-5 rounded-2xl bg-brand-offwhite border border-gray-200"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-brand-orange font-mono text-xs font-bold mb-3">05</span><h3 class="font-display font-bold text-base">Execute</h3><p class="text-xs text-gray-600 mt-1.5">Launch clean code, tracking pixels, and live campaigns.</p></div>
            <div class="process-step p-5 rounded-2xl bg-brand-offwhite border border-gray-200"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-brand-orange font-mono text-xs font-bold mb-3">06</span><h3 class="font-display font-bold text-base">Optimize</h3><p class="text-xs text-gray-600 mt-1.5">Refine bids, creatives, and conversion paths using data.</p></div>
            <div class="process-step p-5 rounded-2xl bg-brand-gradient text-white border border-brand-orange shadow-brand-glow"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black text-white font-mono text-xs font-bold mb-3">07</span><h3 class="font-display font-bold text-base">Grow</h3><p class="text-xs text-white/90 mt-1.5">Scale winning channels sustainably across markets.</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 18: Free Digital Growth Audit & Consultation -->
    <section id="growth-audit" class="py-20 lg:py-28 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div class="lg:col-span-5 space-y-5" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">13 / Free Strategy Consultation</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              Turn Your Digital Presence Into a Predictable Growth Engine.
            </h2>
            <p class="text-gray-600 leading-relaxed">
              Share your website and goals. Our team will personally review your current online presence and walk you through practical next steps on a 1-on-1 strategy call—no automated spam reports.
            </p>
            <div class="space-y-3 pt-2 text-sm text-gray-700">
              <div class="flex items-start gap-3"><i data-lucide="check" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Website UX, mobile speed &amp; conversion review</span></div>
              <div class="flex items-start gap-3"><i data-lucide="check" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Meta Ads &amp; Google Ads opportunity assessment</span></div>
              <div class="flex items-start gap-3"><i data-lucide="check" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Technical SEO &amp; local visibility check</span></div>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-gray-200 text-xs text-gray-600 space-y-1">
              <p class="font-display font-bold text-brand-black">What happens next?</p>
              <p>1. Manual review within 1 business day &middot; 2. Focused 20-minute strategy call &middot; 3. Clear scope with zero obligation.</p>
            </div>
          </div>

          <div class="lg:col-span-7" data-reveal>
            <form data-validate-form class="bg-white p-7 sm:p-9 rounded-3xl border border-gray-200 shadow-xl space-y-5" novalidate>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label for="audit-name" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Full Name *</label>
                  <input id="audit-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input">
                  <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
                </div>
                <div>
                  <label for="audit-business" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Business Name *</label>
                  <input id="audit-business" name="business_name" type="text" required placeholder="Company or brand name" class="vip-input">
                  <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label for="audit-url" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Website URL</label>
                  <input id="audit-url" name="website_url" type="url" placeholder="https://yourbusiness.com" class="vip-input">
                  <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
                </div>
                <div>
                  <label for="audit-email" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Email Address *</label>
                  <input id="audit-email" name="email" type="email" required placeholder="you@company.com" class="vip-input">
                  <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label for="audit-phone" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Phone / WhatsApp *</label>
                  <div class="phone-field-group">
                    <div class="phone-code-wrap">
                      <select name="country_code" aria-label="Country code" data-custom-select data-searchable="true">
                        <option value="+91" data-flag="<?php echo assetUrl('assets/images/flags/in.svg', $basePath); ?>" data-search="india +91 in" selected>+91 India</option>
                        <option value="+1" data-flag="<?php echo assetUrl('assets/images/flags/us.svg', $basePath); ?>" data-search="united states usa +1 us">+1 USA</option>
                        <option value="+44" data-flag="<?php echo assetUrl('assets/images/flags/gb.svg', $basePath); ?>" data-search="united kingdom uk +44 gb">+44 UK</option>
                        <option value="+971" data-flag="<?php echo assetUrl('assets/images/flags/ae.svg', $basePath); ?>" data-search="uae dubai united arab emirates +971 ae">+971 UAE</option>
                        <option value="+1-CA" data-flag="<?php echo assetUrl('assets/images/flags/ca.svg', $basePath); ?>" data-search="canada +1 ca">+1 Canada</option>
                        <option value="+61" data-flag="<?php echo assetUrl('assets/images/flags/au.svg', $basePath); ?>" data-search="australia +61 au">+61 Australia</option>
                        <option value="+65" data-flag="<?php echo assetUrl('assets/images/flags/sg.svg', $basePath); ?>" data-search="singapore +65 sg">+65 Singapore</option>
                        <option value="+49" data-flag="<?php echo assetUrl('assets/images/flags/de.svg', $basePath); ?>" data-search="germany +49 de">+49 Germany</option>
                      </select>
                    </div>
                    <input id="audit-phone" name="phone" type="tel" required placeholder="7000153244" class="vip-input">
                  </div>
                  <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
                </div>
                <div>
                  <label for="audit-service" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Interested Service *</label>
                  <select id="audit-service" name="service" required data-custom-select data-searchable="true" data-placeholder="Select a service...">
                    <option value="">Select a service...</option>
                    <option value="Performance Marketing">Performance Marketing</option>
                    <option value="Meta Ads">Meta Ads (Facebook &amp; Instagram)</option>
                    <option value="Google Ads">Google Ads</option>
                    <option value="SEO">Search Engine Optimization (SEO)</option>
                    <option value="Social Media Marketing">Social Media Marketing</option>
                    <option value="Lead Generation">Lead Generation</option>
                    <option value="Website Designing">Website Designing</option>
                    <option value="Web Development">Web Development</option>
                    <option value="E-commerce Development">E-commerce Development</option>
                    <option value="Android App Development">Android App Development</option>
                    <option value="Graphic Designing">Graphic Designing</option>
                    <option value="Branding">Branding &amp; Creative Services</option>
                    <option value="Website Maintenance">Website Maintenance</option>
                  </select>
                  <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
                </div>
              </div>

              <div>
                <label for="audit-notes" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Business Requirements</label>
                <textarea id="audit-notes" name="requirements" rows="3" placeholder="Tell us about your goals, target market, and timeline..." class="vip-textarea"></textarea>
              </div>

              <div data-form-status class="hidden p-4 rounded-xl border text-xs leading-relaxed"></div>

              <button type="submit" class="btn-primary w-full justify-center">
                <span>Request Free Consultation</span>
                <i data-lucide="send" class="w-4 h-4"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 19: Insights & Resources (Digital Publication Layout) -->
    <section class="py-16 lg:py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2">14 / Insights &amp; Resources</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">Practical Playbooks for Digital Growth.</h2>
          </div>
          <a href="blog/index.php" class="btn-outline-dark text-sm py-2.5 px-5 shrink-0">Explore All Insights <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
          <!-- Featured Publication Article -->
          <article class="lg:col-span-7 agency-card rounded-3xl overflow-hidden border border-gray-200 bg-brand-offwhite flex flex-col justify-between" data-reveal>
            <div class="portfolio-img-wrap">
              <img src="<?php echo assetUrl('assets/images/portfolio-realestate.webp', $basePath); ?>" alt="Meta Ads Creative Strategy Guide" width="1152" height="864" loading="lazy" class="w-full h-64 sm:h-72 object-cover">
            </div>
            <div class="p-7 sm:p-8 space-y-3">
              <span class="inline-block px-3 py-1 rounded-full bg-white border border-gray-200 font-mono text-xs uppercase text-brand-orange">Featured &middot; Performance Marketing</span>
              <h3 class="font-display text-2xl sm:text-3xl font-bold leading-snug text-brand-black">Why Creative Strategy Is the Real Lever in Meta Ads Today</h3>
              <p class="text-sm text-gray-600 leading-relaxed">Audience targeting has become increasingly automated. Learn how modern brands structure 3-angle creative testing to lower customer acquisition costs.</p>
              <div class="pt-2">
                <a href="blog/blog-details.php" class="editorial-link text-xs font-display font-semibold text-brand-orange">Read Full Article <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
              </div>
            </div>
          </article>

          <!-- Supporting Compact Editorial List -->
          <div class="lg:col-span-5 flex flex-col justify-between divide-y divide-gray-200 border-y border-gray-200" data-reveal>
            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange">SEO &amp; Organic Growth</span>
              <h3 class="font-display text-xl font-bold text-brand-black">Technical SEO Foundations Every Business Website Needs</h3>
              <p class="text-xs text-gray-600 leading-relaxed">Crawlability, Core Web Vitals, and schema fundamentals that support sustainable search visibility.</p>
              <a href="blog/blog-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>

            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange">Web Design &amp; UX</span>
              <h3 class="font-display text-xl font-bold text-brand-black">What Separates a Brochure Site From a Conversion Engine</h3>
              <p class="text-xs text-gray-600 leading-relaxed">How visual hierarchy, clarity, and frictionless CTAs turn visitors into qualified enquiries.</p>
              <a href="blog/blog-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>

            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange">Paid Media Strategy</span>
              <h3 class="font-display text-xl font-bold text-brand-black">Google Ads vs. Meta Ads: Allocating Your Marketing Budget</h3>
              <p class="text-xs text-gray-600 leading-relaxed">When to capture existing demand on Google Search vs. generating demand on Instagram and Facebook.</p>
              <a href="blog/blog-details.php" class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 20: Frequently Asked Questions -->
    <section id="faq" class="py-20 lg:py-24 bg-brand-offwhite border-t border-gray-200">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-reveal>
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">15 / Frequently Asked Questions</p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black">Clear Answers Before We Begin.</h2>
        </div>

        <div class="space-y-4" data-faq-group>
          <div class="faq-item is-active rounded-2xl bg-white border border-gray-200 overflow-hidden">
            <button type="button" data-faq-btn aria-expanded="true" aria-controls="faq-1" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-display font-bold text-base text-brand-black cursor-pointer">
              <span>What services does VIP Digital Hub provide?</span>
              <span class="faq-icon" aria-hidden="true"></span>
            </button>
            <div id="faq-1" data-faq-panel class="px-6 pb-5 text-sm text-gray-600 leading-relaxed">
              We provide Social Media Marketing, Meta Ads, Google Ads, Search Engine Optimization (SEO), Performance Marketing, Lead Generation, Website Designing, Web Development, E-commerce Development, Android App Development, Graphic Designing, Branding, and Website Maintenance.
            </div>
          </div>

          <div class="faq-item rounded-2xl bg-white border border-gray-200 overflow-hidden">
            <button type="button" data-faq-btn aria-expanded="false" aria-controls="faq-2" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-display font-bold text-base text-brand-black cursor-pointer">
              <span>Do you work with international clients outside India?</span>
              <span class="faq-icon" aria-hidden="true"></span>
            </button>
            <div id="faq-2" data-faq-panel class="px-6 pb-5 text-sm text-gray-600 leading-relaxed" style="display: none;">
              Yes. While headquartered in Bhopal, India, we collaborate remotely with businesses across India as well as target markets including the USA, UK, UAE, Canada, and Australia.
            </div>
          </div>

          <div class="faq-item rounded-2xl bg-white border border-gray-200 overflow-hidden">
            <button type="button" data-faq-btn aria-expanded="false" aria-controls="faq-3" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-display font-bold text-base text-brand-black cursor-pointer">
              <span>How are advertising budgets and project timelines determined?</span>
              <span class="faq-icon" aria-hidden="true"></span>
            </button>
            <div id="faq-3" data-faq-panel class="px-6 pb-5 text-sm text-gray-600 leading-relaxed" style="display: none;">
              Budgets and timelines depend on your industry competition, target geography, and project scope. We define clear milestones and realistic budget benchmarks during your initial consultation.
            </div>
          </div>

          <div class="faq-item rounded-2xl bg-white border border-gray-200 overflow-hidden">
            <button type="button" data-faq-btn aria-expanded="false" aria-controls="faq-4" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-display font-bold text-base text-brand-black cursor-pointer">
              <span>Do you guarantee #1 Google rankings through SEO?</span>
              <span class="faq-icon" aria-hidden="true"></span>
            </button>
            <div id="faq-4" data-faq-panel class="px-6 pb-5 text-sm text-gray-600 leading-relaxed" style="display: none;">
              No ethical agency can guarantee specific Google rankings because search algorithms are controlled by Google. We commit to clean technical execution, thorough keyword strategy, quality content, and transparent reporting.
            </div>
          </div>

          <div class="faq-item rounded-2xl bg-white border border-gray-200 overflow-hidden">
            <button type="button" data-faq-btn aria-expanded="false" aria-controls="faq-5" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-display font-bold text-base text-brand-black cursor-pointer">
              <span>Do you provide ongoing support after website launch?</span>
              <span class="faq-icon" aria-hidden="true"></span>
            </button>
            <div id="faq-5" data-faq-panel class="px-6 pb-5 text-sm text-gray-600 leading-relaxed" style="display: none;">
              Yes. We offer ongoing website maintenance, performance monitoring, security updates, and continuous marketing optimization.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 21: Final Conversion Section -->
    <section class="py-24 bg-brand-black text-white relative overflow-hidden">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-7 relative z-10" data-reveal>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Ready to Scale?</p>
        <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
          Let's Build Something <span class="text-brand-gradient">Extraordinary.</span>
        </h2>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mx-auto">
          Tell us about your business goals, timeline, and target market. Whether you need high-intent leads, a custom website, or a complete brand refresh, we are ready to help.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
          <a href="consultation.php" class="btn-primary w-full sm:w-auto">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            <span>Book a Strategy Call</span>
          </a>
          <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" class="btn-outline-light w-full sm:w-auto">
            <i data-lucide="message-circle" class="w-4 h-4 text-brand-orange"></i>
            <span>WhatsApp Us</span>
          </a>
          <a href="start-project.php" class="btn-outline-light w-full sm:w-auto">
            <span>Start a Project</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>
      </div>
    </section>
<?php include __DIR__ . '/includes/footer.php'; ?>
