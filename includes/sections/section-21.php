    <!-- Section 21: Final Conversion Section -->
    <section class="py-24 bg-brand-black text-white relative overflow-hidden">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-7 relative z-10" data-reveal>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', 'Ready to Scale?') ?></p>
        <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
          <?= siteCopy($copy, 'heading_1', 'Let\'s Build Something') ?> <span class="text-brand-gradient"><?= siteCopy($copy, 'text_1', 'Extraordinary.') ?></span>
        </h2>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mx-auto">
          <?= siteCopy($copy, 'copy_2', 'Tell us about your business goals, timeline, and target market. Whether you need high-intent leads, a custom website, or a complete brand refresh, we are ready to help.') ?>
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
          <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'consultation.php', $basePath)) ?>" class="btn-primary w-full sm:w-auto">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            <span><?= siteCopy($copy, 'text_2', 'Book a Strategy Call') ?></span>
          </a>
          <?php $waCta = siteSetting('whatsapp','https://wa.me/917000153244'); if ($waCta !== '' && siteValidUrl($waCta)): ?>
          <a href="<?= siteEscape($waCta) ?>" target="_blank" rel="noopener noreferrer" class="btn-outline-light w-full sm:w-auto">
            <?= siteSocialIcon('whatsapp', 'w-4 h-4 text-brand-orange') ?>
            <span><?= siteCopy($copy, 'text_3', 'WhatsApp Us') ?></span>
          </a>
          <?php endif; ?>
          <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'start-project.php', $basePath)) ?>" class="btn-outline-light w-full sm:w-auto">
            <span><?= siteCopy($copy, 'text_4', 'Start a Project') ?></span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>
      </div>
    </section>
