    <!-- Section 07: Social Media & Creative Studio (Bespoke Creative Mockup Grid) -->
    <section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left: Creative Social Post Mockup Composition -->
          <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4" data-reveal>
            <div class="rounded-2xl bg-brand-black text-white p-5 flex flex-col justify-between min-h-[160px] sm:min-h-[220px] border border-gray-800">
              <div class="flex items-center justify-between">
                <span class="font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_1', 'REELS / 9:16') ?></span>
                <i data-lucide="instagram" class="w-4 h-4 text-gray-400"></i>
              </div>
              <div>
                <p class="font-display text-xl font-bold leading-snug"><?= siteCopy($copy, 'copy_1', 'Hook-First Motion & Ad Creatives') ?></p>
                <p class="text-xs text-gray-400 mt-1.5"><?= siteCopy($copy, 'copy_2', 'Engineered for thumb-stop attention in the first 2 seconds.') ?></p>
              </div>
            </div>
            <div class="rounded-2xl overflow-hidden border border-gray-200 bg-brand-offwhite">
              <img src="<?= siteEscape(siteImage($copy['image_1'] ?? 'assets/images/portfolio-ecommerce.webp', $basePath)) ?>" alt="Social Media Product Creative Mockup" width="1152" height="864" loading="lazy" class="w-full h-44 object-cover">
              <div class="p-3.5 text-xs font-display font-semibold">D2C Carousel &amp; Catalog Ads</div>
            </div>
            <div class="rounded-2xl overflow-hidden border border-gray-200 bg-brand-offwhite">
              <img src="<?= siteEscape(siteImage($copy['image_2'] ?? 'assets/images/portfolio-realestate.webp', $basePath)) ?>" alt="Brand Campaign Creative Mockup" width="1152" height="864" loading="lazy" class="w-full h-44 object-cover">
              <div class="p-3.5 text-xs font-display font-semibold">Editorial Brand Storytelling</div>
            </div>
            <div class="rounded-2xl bg-brand-gradient text-white p-5 flex flex-col justify-between min-h-[160px] sm:min-h-[220px]">
              <div class="flex items-center justify-between">
                <span class="font-mono text-xs uppercase"><?= siteCopy($copy, 'text_2', 'BRAND SYSTEM') ?></span>
                <i data-lucide="sparkles" class="w-4 h-4"></i>
              </div>
              <div>
                <p class="font-display text-xl font-bold leading-snug"><?= siteCopy($copy, 'copy_3', 'Visual Identity & Typography') ?></p>
                <p class="text-xs text-white/85 mt-1.5"><?= siteCopy($copy, 'copy_4', 'Cohesive templates for Instagram, LinkedIn, and Meta Ads.') ?></p>
              </div>
            </div>
          </div>

          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_5', '04 / Social Media & Creative Studio') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              <?= siteCopy($copy, 'heading_1', 'Scroll-Stopping Creatives Engineered for Brand Recall.') ?>
            </h2>
            <p class="text-gray-600 leading-relaxed">
              <?= siteCopy($copy, 'copy_6', 'Your audience decides in under two seconds whether to keep scrolling or engage. Our creative studio pairs strategic messaging with sharp graphic design, motion concepts, and platform-native formats for Instagram, Facebook, and LinkedIn.') ?>
            </p>
            <div class="grid grid-cols-2 gap-4 pt-2 text-sm">
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteCopy($copy, 'text_3', 'Content Strategy & Calendars') ?></span></div>
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteCopy($copy, 'text_4', 'Ad Creative Systems') ?></span></div>
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteCopy($copy, 'text_5', 'Brand Communication') ?></span></div>
              <div class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteCopy($copy, 'text_6', 'Graphic & Visual Design') ?></span></div>
            </div>
            <div class="pt-2 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-4">
              <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'services/social-media-marketing.php', $basePath)) ?>" class="btn-primary w-full sm:w-auto">Explore Social Studio</a>
              <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'services/branding.php', $basePath)) ?>" class="btn-outline-dark w-full sm:w-auto">Branding Services</a>
            </div>
          </div>
        </div>
      </div>
    </section>
