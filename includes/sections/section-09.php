    <!-- Section 09: Web & App Development + Interactive Before/After UI Showcase -->
    <section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', '06 / Web & App Engineering') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              <?= siteCopy($copy, 'heading_1', 'Websites, E-Commerce & Android Apps Built for Speed & Conversion.') ?>
            </h2>
            <p class="text-gray-600 leading-relaxed">
              <?= siteCopy($copy, 'copy_2', 'Your website is your 24/7 global flagship. We design and engineer responsive business websites, custom web applications, Shopify/WooCommerce stores, and native Android apps with clean code and zero bloat.') ?>
            </p>
            <ul class="space-y-2.5 text-sm text-gray-700">
              <li class="flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span><span><?= siteCopy($copy, 'text_1', 'Responsive desktop, tablet, and mobile interfaces') ?></span></li>
              <li class="flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span><span><?= siteCopy($copy, 'text_2', 'Custom web applications & CMS-ready architecture') ?></span></li>
              <li class="flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span><span><?= siteCopy($copy, 'text_3', 'Android app development & ongoing maintenance') ?></span></li>
            </ul>
            <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 pt-2">
              <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'services/web-development.php', $basePath)) ?>" class="btn-primary w-full sm:w-auto">Web Development</a>
              <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'services/android-app-development.php', $basePath)) ?>" class="btn-outline-dark w-full sm:w-auto">Android Apps</a>
            </div>
          </div>

          <div class="lg:col-span-6 space-y-4" data-reveal>
            <div class="rounded-3xl overflow-hidden border border-gray-200 shadow-xl bg-brand-charcoal">
              <img src="<?= siteEscape(siteImage($copy['image_1'] ?? 'assets/images/web-app-showcase.webp', $basePath)) ?>" alt="Responsive Web and Android App Mockups" width="1280" height="720" loading="lazy" class="w-full h-auto object-cover">
            </div>
            <div class="ba-slider rounded-2xl border border-gray-200 min-h-[190px] sm:h-44 bg-gray-100" aria-label="Interactive UI Transformation Comparison">
              <div class="absolute inset-0 p-6 flex flex-col justify-center bg-gray-200 text-gray-700">
                <span class="font-mono text-xs uppercase text-gray-500"><?= siteCopy($copy, 'text_4', 'Before: Generic Cluttered Layout') ?></span>
                <p class="font-display font-bold text-lg mt-1"><?= siteCopy($copy, 'copy_3', 'Slow, Template-Bound Pages') ?></p>
                <p class="text-xs text-gray-600 mt-1 max-w-sm"><?= siteCopy($copy, 'copy_4', 'Weak hierarchy, unclear CTAs, and generic stock sections that fail to differentiate your brand.') ?></p>
              </div>
              <div class="ba-after p-6 flex flex-col justify-center bg-brand-black text-white">
                <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_5', 'After: Custom Agency Architecture') ?></span>
                <p class="font-display font-bold text-lg mt-1"><?= siteCopy($copy, 'copy_5', 'Conversion-Focused Digital Flagship') ?></p>
                <p class="text-xs text-gray-300 mt-1 max-w-sm"><?= siteCopy($copy, 'copy_6', 'Editorial typography, fast local assets, and clear enquiry pathways built for global buyers.') ?></p>
              </div>
              <div class="ba-handle">
                <div class="w-8 h-8 rounded-full bg-brand-orange text-white flex items-center justify-center shadow-lg -ml-4 mt-16">
                  <i data-lucide="move-horizontal" class="w-4 h-4"></i>
                </div>
              </div>
            </div>
            <p class="text-xs text-gray-500 text-center"><?= siteCopy($copy, 'copy_7', 'Drag the orange divider to compare a generic layout vs. custom conversion architecture (Illustrative concept).') ?></p>
          </div>
        </div>
      </div>
    </section>
