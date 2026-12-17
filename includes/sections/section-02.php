    <!-- Section 02: High-Impact Agency Hero (75-85vh Balanced Desktop Composition) -->
    <section id="hero-section" data-continuous-section class="hero-ambient hero-section-sizing relative text-white pt-24 pb-10 lg:pt-28 lg:pb-14 overflow-hidden">
      <div class="hero-container w-full relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <!-- Left Editorial Column -->
          <div class="lg:col-span-6 space-y-5">
            <div class="hero-eyebrow inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full border border-brand-orange/40 bg-brand-charcoal text-xs font-mono uppercase tracking-widest text-brand-orange">
              <span class="w-2 h-2 rounded-full bg-brand-orange"></span>
              <span><?= siteCopy($copy, 'text_1', 'YOUR DIGITAL GROWTH PARTNER') ?></span>
            </div>

            <h1 class="hero-headline font-display font-bold text-white">
              <span class="block"><span class="hero-line block"><?= siteCopy($copy, 'text_2', 'Build Your Brand.') ?></span></span>
              <span class="block"><span class="hero-line block"><?= siteCopy($copy, 'text_3', 'Grow Your Business.') ?></span></span>
              <span class="block"><span class="hero-line block text-brand-gradient"><?= siteCopy($copy, 'text_4', 'Go Beyond Borders.') ?></span></span>
            </h1>

            <p class="hero-desc text-base sm:text-lg text-gray-300 max-w-xl leading-relaxed">
              <?= siteCopy($copy, 'copy_1', 'From high-performing Meta & Google Ads to SEO, social media, branding and powerful digital experiences — we turn your business ambitions into digital growth.') ?>
            </p>

            <div class="hero-ctas flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
              <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'consultation.php', $basePath)) ?>" class="btn-primary">
                <span><?= siteCopy($copy, 'text_5', 'Get a Free Strategy Call') ?></span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
              </a>
              <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'services/index.php', $basePath)) ?>" class="btn-outline-light">
                <span><?= siteCopy($copy, 'text_6', 'Explore Our Services') ?></span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </a>
            </div>

            <!-- 4 Visible Service Pillars -->
            <div class="pt-5 border-t border-gray-800 grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">01</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5"><?= siteCopy($copy, 'copy_2', 'Meta & Google Ads') ?></p>
              </div>
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">02</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5"><?= siteCopy($copy, 'copy_3', 'SEO & Organic') ?></p>
              </div>
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">03</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5"><?= siteCopy($copy, 'copy_4', 'Social & Branding') ?></p>
              </div>
              <div class="hero-pillar">
                <span class="font-mono text-xs text-brand-orange">04</span>
                <p class="font-display text-sm font-semibold text-white mt-0.5"><?= siteCopy($copy, 'copy_5', 'Web & Android') ?></p>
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
                    <button type="button" data-hero-tab="brand" role="tab" aria-selected="true" class="hero-tab-btn is-active"><?= siteCopy($copy, 'button_1', 'Brand') ?></button>
                    <button type="button" data-hero-tab="ads" role="tab" aria-selected="false" class="hero-tab-btn"><?= siteCopy($copy, 'button_2', 'Ads') ?></button>
                    <button type="button" data-hero-tab="seo" role="tab" aria-selected="false" class="hero-tab-btn"><?= siteCopy($copy, 'button_3', 'SEO') ?></button>
                    <button type="button" data-hero-tab="web" role="tab" aria-selected="false" class="hero-tab-btn"><?= siteCopy($copy, 'button_4', 'Web') ?></button>
                  </div>
                  <span class="font-mono text-xs text-brand-orange hidden sm:inline"><?= siteCopy($copy, 'text_7', 'VIP Studio') ?></span>
                </div>
                <div class="relative overflow-hidden">
                  <img id="hero-stage-img" src="<?= siteEscape(siteImage($copy['image_1'] ?? 'assets/images/studio-showcase.webp', $basePath)) ?>" alt="VIP Digital Hub Creative Branding, Social Media, and Web Development Showcase" width="1280" height="720" class="w-full h-56 sm:h-64 object-cover transition-opacity duration-300">
                  <div class="hero-sheen-bar" aria-hidden="true"></div>
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                  <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-3">
                    <span id="hero-stage-title" class="font-display text-sm font-semibold text-white"><?= siteCopy($copy, 'text_8', 'Branding · Websites · Campaigns') ?></span>
                    <span id="hero-stage-badge" class="px-3 py-1 rounded-full bg-brand-gradient text-white font-mono text-xs shrink-0"><?= siteCopy($copy, 'text_9', 'Full-Service') ?></span>
                  </div>
                </div>
              </div>

              <!-- Bottom Cards: Social/Meta Creatives + SEO/Google Growth (Zero Overlap, Equal Height) -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5 items-stretch">
                <!-- Social Media & Meta Ads Creative Card -->
                <div class="hero-creative-card hero-float-slow rounded-2xl bg-brand-charcoal border border-gray-700 p-4 shadow-xl flex items-center gap-3.5 h-full">
                  <img src="<?= siteEscape(siteImage($copy['image_2'] ?? 'assets/images/portfolio-ecommerce.webp', $basePath)) ?>" alt="Social Media and Meta Ads Creative Preview" width="1152" height="864" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-gray-700">
                  <div>
                    <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_10', 'Social & Meta Ads') ?></span>
                    <p class="font-display text-sm font-bold text-white mt-0.5"><?= siteCopy($copy, 'copy_6', 'Scroll-Stopping Creatives') ?></p>
                    <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_7', 'Reels, Carousels & Funnels') ?></p>
                  </div>
                </div>

                <!-- Google Ads, SEO & Business Growth Card -->
                <div class="hero-creative-card hero-float-delayed rounded-2xl bg-brand-black border border-gray-700 p-4 shadow-xl flex items-center justify-between gap-3 h-full">
                  <div>
                    <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_11', 'Google Ads & SEO') ?></span>
                    <p class="font-display text-sm font-bold text-white mt-0.5"><?= siteCopy($copy, 'copy_8', 'Search & Lead Growth') ?></p>
                    <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_9', 'High-Intent Acquisition') ?></p>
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
