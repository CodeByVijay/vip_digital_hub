    <!-- Section 03: Platforms & Technologies Marquee -->
    <section class="py-8 bg-brand-charcoal text-white border-y border-gray-800" aria-label="Platforms and Technologies">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <p class="font-mono text-xs uppercase tracking-widest text-gray-400"><?= siteCopy($copy, 'copy_1', 'Platforms & Technologies We Work With') ?></p>
        <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_2', 'Tools integrated into our marketing & engineering workflows') ?></p>
      </div>
      <div class="marquee-wrapper py-2">
        <div class="marquee-track items-center gap-12 text-sm font-display font-semibold text-gray-300">
<?php if (siteDb()): ?>
          <?php $platforms = siteRecords('platform'); foreach (array_merge($platforms,$platforms) as $platform): ?>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="<?= siteEscape($platform['icon']) ?>" class="w-4 h-4 text-brand-orange"></i> <?= siteEscape($platform['title']) ?></span>
          <?php endforeach; ?>
<?php else: ?>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="search" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_1', 'Google Ads') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="layers" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_2', 'Meta Business Suite') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="facebook" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_3', 'Facebook Ads') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="instagram" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_4', 'Instagram') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="bar-chart-2" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_5', 'Google Analytics 4') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="globe" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_6', 'WordPress') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="shopping-bag" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_7', 'Shopify') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="smartphone" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_8', 'Android Studio') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="search" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_9', 'Google Ads') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="layers" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_10', 'Meta Business Suite') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="facebook" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_11', 'Facebook Ads') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="instagram" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_12', 'Instagram') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="bar-chart-2" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_13', 'Google Analytics 4') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="globe" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_14', 'WordPress') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="shopping-bag" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_15', 'Shopify') ?></span>
          <span class="inline-flex items-center gap-2.5 px-4"><i data-lucide="smartphone" class="w-4 h-4 text-brand-orange"></i> <?= siteCopy($copy, 'text_16', 'Android Studio') ?></span>
<?php endif; ?>
        </div>
      </div>
    </section>
