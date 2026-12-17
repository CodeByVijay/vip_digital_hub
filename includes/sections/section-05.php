    <!-- Section 05: Our Core Services (Compact 4-Category Explorer) -->
    <section class="py-14 lg:py-20 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2"><?= siteCopy($copy, 'copy_1', '02 / Our Core Services') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_1', 'Explore Capabilities by Growth Goal.') ?></h2>
          </div>
          <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'services/index.php', $basePath)) ?>" class="btn-outline-dark text-sm py-2.5 px-5 shrink-0">Explore All 13 Services <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Left: 4 Category Tabs -->
          <div class="lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3" role="tablist" aria-label="Service Categories">
            <button type="button" data-svc-tab="marketing" role="tab" aria-selected="true" class="svc-tab-btn is-active">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_1', '01 / 5 Services') ?></span><i data-lucide="target" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1"><?= siteCopy($copy, 'copy_2', 'Digital Marketing') ?></p>
              <p class="text-xs opacity-75 mt-0.5"><?= siteCopy($copy, 'copy_3', 'Meta Ads, Google Ads, Social & Lead Gen') ?></p>
            </button>
            <button type="button" data-svc-tab="seo" role="tab" aria-selected="false" class="svc-tab-btn">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_2', '02 / Organic') ?></span><i data-lucide="trending-up" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1"><?= siteCopy($copy, 'copy_4', 'SEO & Organic Growth') ?></p>
              <p class="text-xs opacity-75 mt-0.5"><?= siteCopy($copy, 'copy_5', 'Technical, Local & International Search') ?></p>
            </button>
            <button type="button" data-svc-tab="web" role="tab" aria-selected="false" class="svc-tab-btn">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_3', '03 / 5 Services') ?></span><i data-lucide="code-2" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1"><?= siteCopy($copy, 'copy_6', 'Web & App Development') ?></p>
              <p class="text-xs opacity-75 mt-0.5"><?= siteCopy($copy, 'copy_7', 'Websites, E-commerce, Android & Care') ?></p>
            </button>
            <button type="button" data-svc-tab="creative" role="tab" aria-selected="false" class="svc-tab-btn">
              <div class="flex items-center justify-between"><span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_4', '04 / 2 Services') ?></span><i data-lucide="sparkles" class="w-4 h-4 text-brand-orange"></i></div>
              <p class="font-display font-bold text-base mt-1"><?= siteCopy($copy, 'copy_8', 'Creative & Branding') ?></p>
              <p class="text-xs opacity-75 mt-0.5"><?= siteCopy($copy, 'copy_9', 'Brand Identity & Graphic Design') ?></p>
            </button>
          </div>

          <!-- Right: Stable-Height Interactive Category Stage -->
          <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200 p-5 sm:p-8 shadow-sm min-h-0 lg:min-h-[340px]">
            <!-- Panel 1: Digital Marketing -->
            <div data-svc-panel="marketing" class="svc-panel grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_5', 'Paid Acquisition & Social Growth') ?></span>
                <h3 class="font-display text-2xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_2', 'Capture Demand & Generate Qualified Enquiries.') ?></h3>
                <p class="text-sm text-gray-600"><?= siteCopy($copy, 'copy_10', 'Full-funnel Meta Ads, high-intent Google Search campaigns, and social storytelling aligned with clear conversion tracking.') ?></p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs font-display font-semibold">
<?php if (siteDb()): ?>
                  <?php foreach (siteRecords('service','home') as $service): if ($service['category'] !== 'marketing') { continue; } ?>
                    <a href="<?= siteEscape(siteRecordUrl($service,$basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span class="inline-flex items-center gap-2"><?php if ($service['icon']): ?><i data-lucide="<?= siteEscape($service['icon']) ?>" class="w-4 h-4 text-brand-orange"></i><?php endif; ?><?= siteEscape($service['title']) ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <?php endforeach; ?>
<?php else: ?>
                  <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'services/social-media-marketing.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_6', 'Social Media Marketing') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_3'] ?? 'services/meta-ads.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_7', 'Meta Ads (FB & IG)') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_4'] ?? 'services/google-ads.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_8', 'Google Ads') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_5'] ?? 'services/performance-marketing.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_9', 'Performance Marketing') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_6'] ?? 'services/lead-generation.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200 sm:col-span-2"><span><?= siteCopy($copy, 'text_10', 'Lead Generation Funnels') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
<?php endif; ?>
                </div>
              </div>
              <div class="md:col-span-5 rounded-2xl bg-brand-black text-white p-5 space-y-3 border border-gray-800">
                <div class="flex items-center justify-between text-xs"><span class="font-mono text-brand-orange"><?= siteCopy($copy, 'text_11', 'Campaign Funnel') ?></span><i data-lucide="filter" class="w-4 h-4 text-brand-orange"></i></div>
                <div class="space-y-2 text-xs">
                  <div class="p-2.5 rounded-xl bg-brand-charcoal border border-gray-800 flex justify-between"><span><?= siteCopy($copy, 'text_12', '01. Prospecting') ?></span><span class="text-brand-orange font-mono"><?= siteCopy($copy, 'text_13', 'Meta / Reels') ?></span></div>
                  <div class="p-2.5 rounded-xl bg-brand-charcoal border border-gray-800 flex justify-between"><span><?= siteCopy($copy, 'text_14', '02. Search Intent') ?></span><span class="text-brand-orange font-mono"><?= siteCopy($copy, 'text_15', 'Google Ads') ?></span></div>
                  <div class="p-2.5 rounded-xl bg-brand-charcoal border border-gray-800 flex justify-between"><span><?= siteCopy($copy, 'text_16', '03. Conversion') ?></span><span class="text-brand-orange font-mono"><?= siteCopy($copy, 'text_17', 'Lead Funnel') ?></span></div>
                </div>
              </div>
            </div>

            <!-- Panel 2: SEO -->
            <div data-svc-panel="seo" class="svc-panel hidden grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_18', 'Organic Search Visibility') ?></span>
                <h3 class="font-display text-2xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_3', 'Compounding Traffic From High-Intent Searches.') ?></h3>
                <p class="text-sm text-gray-600"><?= siteCopy($copy, 'copy_11', 'Clean technical SEO, Core Web Vitals optimization, local map visibility, and commercial keyword architecture built for long-term equity.') ?></p>
                <div class="pt-1 text-xs font-display font-semibold">
<?php if (siteDb()): ?>
                  <?php foreach (siteRecords('service','home') as $service): if ($service['category'] !== 'seo') { continue; } ?>
                    <a href="<?= siteEscape(siteRecordUrl($service,$basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span class="inline-flex items-center gap-2"><?php if ($service['icon']): ?><i data-lucide="<?= siteEscape($service['icon']) ?>" class="w-4 h-4 text-brand-orange"></i><?php endif; ?><?= siteEscape($service['title']) ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <?php endforeach; ?>
<?php else: ?>
                  <a href="<?= siteEscape(siteUrl($copy['link_7'] ?? 'services/seo.php', $basePath)) ?>" class="svc-link-row inline-flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_19', 'Search Engine Optimization (Local, Technical & Global)') ?></span><i data-lucide="arrow-right" class="w-4 h-4 text-brand-orange"></i></a>
<?php endif; ?>
                </div>
              </div>
              <div class="md:col-span-5 rounded-2xl bg-brand-black text-white p-5 space-y-3 border border-gray-800">
                <div class="flex items-center gap-2 px-3 py-2 rounded-full bg-brand-charcoal border border-gray-700 text-xs"><i data-lucide="search" class="w-3.5 h-3.5 text-brand-orange"></i><span class="font-mono text-gray-300 truncate"><?= siteCopy($copy, 'text_20', 'best service near me') ?></span></div>
                <div class="p-3 rounded-xl bg-white text-brand-black text-xs space-y-1">
                  <p class="font-display font-bold text-blue-700"><?= siteCopy($copy, 'copy_12', 'Structured Service Page') ?></p>
                  <p class="text-gray-600"><?= siteCopy($copy, 'copy_13', 'Schema.org + fast mobile speed + clear local intent.') ?></p>
                </div>
              </div>
            </div>

            <!-- Panel 3: Web & App Development -->
            <div data-svc-panel="web" class="svc-panel hidden grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_21', 'Engineering & Product') ?></span>
                <h3 class="font-display text-2xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_4', 'Fast Websites, Online Stores & Android Apps.') ?></h3>
                <p class="text-sm text-gray-600"><?= siteCopy($copy, 'copy_14', 'Custom UI/UX, responsive web development, Shopify/WooCommerce stores, Android apps, and ongoing technical maintenance.') ?></p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs font-display font-semibold">
<?php if (siteDb()): ?>
                  <?php foreach (siteRecords('service','home') as $service): if ($service['category'] !== 'web') { continue; } ?>
                    <a href="<?= siteEscape(siteRecordUrl($service,$basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span class="inline-flex items-center gap-2"><?php if ($service['icon']): ?><i data-lucide="<?= siteEscape($service['icon']) ?>" class="w-4 h-4 text-brand-orange"></i><?php endif; ?><?= siteEscape($service['title']) ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <?php endforeach; ?>
<?php else: ?>
                  <a href="<?= siteEscape(siteUrl($copy['link_8'] ?? 'services/website-designing.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_22', 'Website Designing') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_9'] ?? 'services/web-development.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_23', 'Web Development') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_10'] ?? 'services/ecommerce-development.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_24', 'E-commerce Development') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_11'] ?? 'services/android-app-development.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_25', 'Android App Development') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_12'] ?? 'services/website-maintenance.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200 sm:col-span-2"><span><?= siteCopy($copy, 'text_26', 'Website Maintenance & Support') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
<?php endif; ?>
                </div>
              </div>
              <div class="md:col-span-5">
                <img src="<?= siteEscape(siteImage($copy['image_1'] ?? 'assets/images/web-app-showcase.webp', $basePath)) ?>" alt="Web and Android App Engineering" width="1280" height="720" loading="lazy" class="w-full h-48 object-cover rounded-2xl border border-gray-200">
              </div>
            </div>

            <!-- Panel 4: Creative & Branding -->
            <div data-svc-panel="creative" class="svc-panel hidden grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-7 space-y-4">
                <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_27', 'Identity & Visual Design') ?></span>
                <h3 class="font-display text-2xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_5', 'Distinctive Brand Systems That Command Trust.') ?></h3>
                <p class="text-sm text-gray-600"><?= siteCopy($copy, 'copy_15', 'Cohesive typography, color systems, pitch decks, packaging, and campaign graphics that separate you from generic competitors.') ?></p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs font-display font-semibold">
<?php if (siteDb()): ?>
                  <?php foreach (siteRecords('service','home') as $service): if ($service['category'] !== 'creative') { continue; } ?>
                    <a href="<?= siteEscape(siteRecordUrl($service,$basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span class="inline-flex items-center gap-2"><?php if ($service['icon']): ?><i data-lucide="<?= siteEscape($service['icon']) ?>" class="w-4 h-4 text-brand-orange"></i><?php endif; ?><?= siteEscape($service['title']) ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <?php endforeach; ?>
<?php else: ?>
                  <a href="<?= siteEscape(siteUrl($copy['link_13'] ?? 'services/branding.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_28', 'Branding & Creative Services') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
                  <a href="<?= siteEscape(siteUrl($copy['link_14'] ?? 'services/graphic-designing.php', $basePath)) ?>" class="svc-link-row flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-gray-200"><span><?= siteCopy($copy, 'text_29', 'Graphic Designing') ?></span><i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
<?php endif; ?>
                </div>
              </div>
              <div class="md:col-span-5 rounded-2xl bg-brand-black text-white p-5 space-y-4 border border-gray-800">
                <div class="flex items-baseline justify-between"><span class="font-display text-4xl font-bold text-white"><?= siteCopy($copy, 'text_30', 'Aa') ?></span><span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_31', 'Identity System') ?></span></div>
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
