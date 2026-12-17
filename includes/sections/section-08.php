    <!-- Section 08: SEO & Organic Growth (SERP Preview + Technical Pillars) -->
    <section class="py-20 lg:py-28 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', '05 / SEO & Organic Growth') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              <?= siteCopy($copy, 'heading_1', 'Earn Sustainable Visibility When Buyers Search With Intent.') ?>
            </h2>
            <p class="text-gray-600 leading-relaxed">
              <?= siteCopy($copy, 'copy_2', 'Paid ads stop the moment you pause spend. Search Engine Optimization builds durable digital equity. We focus on clean technical architecture, search-intent content, and local/international visibility—without making unrealistic ranking guarantees.') ?>
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 text-xs font-medium">
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200"><?= siteCopy($copy, 'text_1', 'Local SEO') ?></span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200"><?= siteCopy($copy, 'text_2', 'Technical SEO') ?></span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200"><?= siteCopy($copy, 'text_3', 'On-Page SEO') ?></span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200"><?= siteCopy($copy, 'text_4', 'Keyword Research') ?></span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200"><?= siteCopy($copy, 'text_5', 'International SEO') ?></span>
              <span class="px-3.5 py-2.5 rounded-xl bg-white border border-gray-200"><?= siteCopy($copy, 'text_6', 'E-commerce SEO') ?></span>
            </div>
            <div class="pt-2">
              <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'services/seo.php', $basePath)) ?>" class="btn-outline-dark">Explore SEO Strategy <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            </div>
          </div>

          <div class="lg:col-span-6" data-reveal>
            <div id="seo-demo" data-continuous-section class="rounded-3xl bg-brand-black text-white p-6 sm:p-8 border border-gray-800 shadow-xl space-y-5">
              <!-- Realistic Search Bar -->
              <div class="flex items-center gap-3 px-4 py-3 rounded-full bg-brand-charcoal border border-gray-700 text-xs min-w-0">
                <i data-lucide="search" class="w-4 h-4 text-brand-orange shrink-0"></i>
                <span id="seo-typed-query" class="font-mono text-gray-200 truncate min-w-0 flex-1"><?= siteCopy($copy, 'text_7', 'digital marketing agency for global growth') ?></span>
                <span class="w-0.5 h-4 bg-brand-orange animate-pulse shrink-0"></span>
              </div>

              <!-- Search Result Preview Mockup with Scan Beam -->
              <div class="seo-serp-card p-4 rounded-2xl bg-white text-brand-black space-y-1.5">
                <div class="seo-scan-beam" aria-hidden="true"></div>
                <div class="flex items-center justify-between text-xs text-gray-500 relative z-10">
                  <span class="inline-flex items-center gap-1.5"><i data-lucide="globe" class="w-3.5 h-3.5 text-brand-orange"></i> <?= siteCopy($copy, 'text_8', 'https://yourbusiness.com › services') ?></span>
                  <span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_9', 'Illustrative SERP') ?></span>
                </div>
                <p class="font-display font-bold text-base text-blue-700 relative z-10"><?= siteCopy($copy, 'copy_3', 'Structured Service Pages Built for Search Intent') ?></p>
                <p class="text-xs text-gray-600 relative z-10"><?= siteCopy($copy, 'copy_4', 'Clean semantic HTML, fast mobile Core Web Vitals, and schema markup that help search engines index your core offerings.') ?></p>
              </div>

              <div class="space-y-3">
                <div class="seo-pillar is-active p-4 rounded-2xl bg-brand-charcoal border border-gray-800 flex items-start gap-3">
                  <span class="font-mono text-xs text-brand-orange mt-0.5">01</span>
                  <div><p class="font-display font-semibold text-sm"><?= siteCopy($copy, 'copy_5', 'Crawlability & Core Web Vitals') ?></p><p class="text-xs text-gray-400 mt-0.5"><?= siteCopy($copy, 'copy_6', 'Semantic HTML, clean URLs, XML sitemaps, and fast mobile LCP.') ?></p></div>
                </div>
                <div class="seo-pillar p-4 rounded-2xl bg-brand-charcoal border border-gray-800 flex items-start gap-3">
                  <span class="font-mono text-xs text-brand-orange mt-0.5">02</span>
                  <div><p class="font-display font-semibold text-sm"><?= siteCopy($copy, 'copy_7', 'Commercial & Local Intent Mapping') ?></p><p class="text-xs text-gray-400 mt-0.5"><?= siteCopy($copy, 'copy_8', 'Dedicated service and location pages aligned with real buyer queries.') ?></p></div>
                </div>
                <div class="seo-pillar p-4 rounded-2xl bg-brand-charcoal border border-gray-800 flex items-start gap-3">
                  <span class="font-mono text-xs text-brand-orange mt-0.5">03</span>
                  <div><p class="font-display font-semibold text-sm"><?= siteCopy($copy, 'copy_9', 'Structured Data & Authority') ?></p><p class="text-xs text-gray-400 mt-0.5"><?= siteCopy($copy, 'copy_10', 'Schema.org markup, internal linking, and helpful editorial resources.') ?></p></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
