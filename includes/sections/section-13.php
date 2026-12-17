    <!-- Section 13: Case Studies (Editorial Business Transformation Stories) -->
    <section id="case-study-section" data-continuous-section class="py-16 lg:py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div class="max-w-2xl" data-reveal>
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2"><?= siteCopy($copy, 'copy_1', '10 / Strategic Case Studies') ?></p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_1', 'How Strategy, Creative & Media Work Together.') ?></h2>
          <p class="text-sm text-gray-500 mt-2"><?= siteCopy($copy, 'copy_2', 'Illustrative strategy frameworks showing real-world customer journeys (no fabricated client metrics).') ?></p>
        </div>

<?php if (siteDb()): foreach (siteRecords('study','home') as $study): $studyCopy = json_decode($study['extra'] ?? '',true) ?: []; ?>
<?php if ($study['legacy_slug'] === 'd2c-scale'): ?>
        <!-- Story 01: D2C E-commerce Growth Story -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center" data-reveal>
          <div class="lg:col-span-5 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-offwhite border border-gray-200 font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_1', 'D2C E-commerce · Illustrative Framework') ?></span>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-brand-black leading-snug"><?= siteEscape(($studyCopy['home_title'] ?? '') ?: $study['title']) ?></h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_2', 'The Challenge:') ?></strong> <?= siteCopy($copy, 'copy_3', 'Growing online brands often lose buyers when paid ads send cold visitors to slow, cluttered homepages.') ?>
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_3', 'Our Approach:') ?></strong> <?= siteCopy($copy, 'copy_4', 'Pair scroll-stopping Meta Reels with clean mobile product pages and gentle retargeting so every step from discovery to checkout feels effortless.') ?>
            </p>
            <a href="<?= siteEscape(siteRecordUrl($study,$basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-orange pt-1">Read D2C Growth Story <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>

          <!-- Animated D2C Visual Customer Journey -->
          <div class="lg:col-span-7 rounded-3xl bg-brand-offwhite border border-gray-200 p-6 sm:p-8">
            <div data-story-track class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 relative z-10">
              <div class="story-node is-active p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="instagram" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_5', 'Social Ad') ?></p>
                <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_6', 'Product hook in feed') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="smartphone" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_7', 'Storefront') ?></p>
                <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_8', 'Fast mobile selection') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="repeat" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_9', 'Retargeting') ?></p>
                <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_10', 'Reminder & trust proof') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-black text-white border border-brand-black space-y-2">
                <i data-lucide="shopping-bag" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_11', 'Checkout') ?></p>
                <p class="text-xs text-gray-300"><?= siteCopy($copy, 'copy_12', 'Smooth order flow') ?></p>
              </div>
            </div>
            <svg viewBox="0 0 600 40" class="w-full h-10 mt-3" aria-hidden="true">
              <path d="M24,20 C160,6 440,34 576,20" fill="none" stroke="#D8D6D0" stroke-width="2" stroke-dasharray="5 5"/>
              <path d="M24,20 C160,6 440,34 576,20" fill="none" stroke="#F9760C" stroke-width="2" stroke-dasharray="5 5" opacity="0.75"/>
              <circle r="4.5" fill="#F9760C"><animateMotion dur="3.4s" repeatCount="indefinite" path="M24,20 C160,6 440,34 576,20"/></circle>
            </svg>
          </div>
        </div>

<?php elseif ($study['legacy_slug'] === 'qualified-lead-architecture'): ?>
        <!-- Story 02: High-Ticket Lead Generation Story (Reversed Rhythm) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center pt-6 border-t border-gray-200" data-reveal>
          <!-- Animated Lead Generation Visual Journey -->
          <div class="lg:col-span-7 order-2 lg:order-1 rounded-3xl bg-brand-black text-white border border-gray-800 p-6 sm:p-8">
            <div data-story-track class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
              <div class="story-node is-active p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="search" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_13', 'Intent Search') ?></p>
                <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_14', 'Active buyer queries') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="layout" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_15', 'Landing Page') ?></p>
                <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_16', 'Clear sector proof') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="filter" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_17', 'Qualification') ?></p>
                <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_18', 'Budget & scope fit') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-gradient text-white border border-brand-orange space-y-2">
                <i data-lucide="calendar" class="w-5 h-5 text-white"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_19', 'Consultation') ?></p>
                <p class="text-xs text-white/90"><?= siteCopy($copy, 'copy_20', 'Sales-ready call') ?></p>
              </div>
            </div>
            <svg viewBox="0 0 600 40" class="w-full h-10 mt-3" aria-hidden="true">
              <path d="M24,22 Q300,4 576,22" fill="none" stroke="#2D2D32" stroke-width="2" stroke-dasharray="5 5"/>
              <path d="M24,22 Q300,4 576,22" fill="none" stroke="#FF7900" stroke-width="2" stroke-dasharray="5 5" opacity="0.8"/>
              <circle r="4.5" fill="#FF7900"><animateMotion dur="3.1s" repeatCount="indefinite" path="M24,22 Q300,4 576,22"/></circle>
            </svg>
          </div>

          <div class="lg:col-span-5 order-1 lg:order-2 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-offwhite border border-gray-200 font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_4', 'High-Ticket Services · Illustrative Framework') ?></span>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-brand-black leading-snug"><?= siteEscape(($studyCopy['home_title'] ?? '') ?: $study['title']) ?></h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_5', 'The Challenge:') ?></strong> <?= siteCopy($copy, 'copy_21', 'Real estate, healthcare, and B2B teams waste hours calling low-intent leads from generic contact forms.') ?>
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_6', 'Our Approach:') ?></strong> <?= siteCopy($copy, 'copy_22', 'Combine commercial-intent Google Search with focused landing pages and multi-step qualification so your team speaks with ready buyers.') ?>
            </p>
            <a href="<?= siteEscape(siteRecordUrl($study,$basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-orange pt-1">Read Lead Gen Story <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>
        </div>
<?php else: ?>
        <article data-reveal class="p-8 rounded-3xl bg-brand-offwhite border border-gray-200 space-y-4">
          <?php if ($study['image']): ?><img src="<?= siteEscape(siteImage($study['image'],$basePath)) ?>" alt="" class="rounded-2xl" loading="lazy"><?php endif; ?>
          <?php if ($study['is_concept']): ?><p class="font-mono text-xs text-brand-orange">Illustrative Framework</p><?php endif; ?>
          <h3 class="font-display text-2xl font-bold"><?= siteEscape(($studyCopy['home_title'] ?? '') ?: $study['title']) ?></h3>
          <p class="text-sm text-gray-600"><?= siteEscape(($studyCopy['home_excerpt'] ?? '') ?: $study['excerpt']) ?></p>
          <a class="editorial-link text-xs font-bold" href="<?= siteEscape(siteRecordUrl($study,$basePath)) ?>">Read Case Study</a>
        </article>
<?php endif; endforeach; else: ?>
        <!-- Story 01: D2C E-commerce Growth Story -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center" data-reveal>
          <div class="lg:col-span-5 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-offwhite border border-gray-200 font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_1', 'D2C E-commerce · Illustrative Framework') ?></span>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-brand-black leading-snug"><?= siteCopy($copy, 'heading_2', 'Turning Social Discovery Into Seamless Online Orders.') ?></h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_2', 'The Challenge:') ?></strong> <?= siteCopy($copy, 'copy_3', 'Growing online brands often lose buyers when paid ads send cold visitors to slow, cluttered homepages.') ?>
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_3', 'Our Approach:') ?></strong> <?= siteCopy($copy, 'copy_4', 'Pair scroll-stopping Meta Reels with clean mobile product pages and gentle retargeting so every step from discovery to checkout feels effortless.') ?>
            </p>
            <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'case-studies/case-study-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-orange pt-1">Read D2C Growth Story <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>

          <!-- Animated D2C Visual Customer Journey -->
          <div class="lg:col-span-7 rounded-3xl bg-brand-offwhite border border-gray-200 p-6 sm:p-8">
            <div data-story-track class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 relative z-10">
              <div class="story-node is-active p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="instagram" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_5', 'Social Ad') ?></p>
                <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_6', 'Product hook in feed') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="smartphone" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_7', 'Storefront') ?></p>
                <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_8', 'Fast mobile selection') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-white border border-gray-200 space-y-2">
                <i data-lucide="repeat" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_9', 'Retargeting') ?></p>
                <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_10', 'Reminder & trust proof') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-black text-white border border-brand-black space-y-2">
                <i data-lucide="shopping-bag" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_11', 'Checkout') ?></p>
                <p class="text-xs text-gray-300"><?= siteCopy($copy, 'copy_12', 'Smooth order flow') ?></p>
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
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_13', 'Intent Search') ?></p>
                <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_14', 'Active buyer queries') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="layout" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_15', 'Landing Page') ?></p>
                <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_16', 'Clear sector proof') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-charcoal border border-gray-800 space-y-2">
                <i data-lucide="filter" class="w-5 h-5 text-brand-orange"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_17', 'Qualification') ?></p>
                <p class="text-xs text-gray-400"><?= siteCopy($copy, 'copy_18', 'Budget & scope fit') ?></p>
              </div>
              <div class="story-node p-4 rounded-2xl bg-brand-gradient text-white border border-brand-orange space-y-2">
                <i data-lucide="calendar" class="w-5 h-5 text-white"></i>
                <p class="font-display font-bold text-xs sm:text-sm"><?= siteCopy($copy, 'copy_19', 'Consultation') ?></p>
                <p class="text-xs text-white/90"><?= siteCopy($copy, 'copy_20', 'Sales-ready call') ?></p>
              </div>
            </div>
            <svg viewBox="0 0 600 40" class="w-full h-10 mt-3" aria-hidden="true">
              <path d="M24,22 Q300,4 576,22" fill="none" stroke="#2D2D32" stroke-width="2" stroke-dasharray="5 5"/>
              <path d="M24,22 Q300,4 576,22" fill="none" stroke="#FF7900" stroke-width="2" stroke-dasharray="5 5" opacity="0.8"/>
              <circle r="4.5" fill="#FF7900"><animateMotion dur="3.1s" repeatCount="indefinite" path="M24,22 Q300,4 576,22"/></circle>
            </svg>
          </div>

          <div class="lg:col-span-5 order-1 lg:order-2 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-offwhite border border-gray-200 font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_4', 'High-Ticket Services · Illustrative Framework') ?></span>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-brand-black leading-snug"><?= siteCopy($copy, 'heading_3', 'Filtering Noise Into Qualified Sales Conversations.') ?></h3>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_5', 'The Challenge:') ?></strong> <?= siteCopy($copy, 'copy_21', 'Real estate, healthcare, and B2B teams waste hours calling low-intent leads from generic contact forms.') ?>
            </p>
            <p class="text-sm text-gray-600 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_6', 'Our Approach:') ?></strong> <?= siteCopy($copy, 'copy_22', 'Combine commercial-intent Google Search with focused landing pages and multi-step qualification so your team speaks with ready buyers.') ?>
            </p>
            <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'case-studies/case-study-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-orange pt-1">Read Lead Gen Story <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>
        </div>
<?php endif; ?>
      </div>
    </section>
