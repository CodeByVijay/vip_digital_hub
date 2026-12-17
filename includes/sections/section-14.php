    <?php if ($homepageContent['site_why_choose_us']): ?>
    <!-- Section 14: Why Choose VIP Digital Hub (Continuously Animated SVG Icons) -->
    <section id="why-choose-section" data-continuous-section class="py-20 lg:py-24 bg-brand-black text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12" data-reveal>
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"> <?= siteCopy($copy, 'kicker_1', '11 / Why Choose Us') ?></p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold"> <?= siteCopy($copy, 'heading_1', 'Built on Clarity, Craft & Accountability.') ?></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">
          <?php foreach ($homepageContent['site_why_choose_us'] as $position => $item): ?>
          <div class="why-item border-t border-gray-800 pt-6" data-reveal>
            <div class="flex items-center justify-between mb-3">
              <span class="font-mono text-xs text-brand-orange"><?= sprintf('%02d', $position + 1) ?></span>
              <?php switch ($item['icon_name']):
                default: ?>
                  <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9" opacity="0.45"/><circle cx="12" cy="12" r="5" opacity="0.75"/><circle cx="12" cy="12" r="2" fill="currentColor" class="why-anim-target"/></svg>
                  <?php break;
                case 'code': ?>
                  <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6" class="why-anim-code-r"/><polyline points="8 6 2 12 8 18" class="why-anim-code-l"/></svg>
                  <?php break;
                case 'check-circle-2': ?>
                  <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3" opacity="0.5"/><path d="M8 12.5l2.5 2.5L16 9" class="why-anim-draw"/></svg>
                  <?php break;
                case 'message-circle': ?>
                  <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" opacity="0.7"/><circle cx="9" cy="10" r="1" fill="currentColor" class="why-anim-dot-1"/><circle cx="12" cy="10" r="1" fill="currentColor" class="why-anim-dot-2"/><circle cx="15" cy="10" r="1" fill="currentColor" class="why-anim-dot-3"/></svg>
                  <?php break;
                case 'activity': ?>
                  <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12" class="why-anim-draw"/></svg>
                  <?php break;
                case 'trending-up': ?>
                  <svg class="w-7 h-7 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18" class="why-anim-draw"/><circle cx="21" cy="7" r="2" fill="currentColor" class="why-anim-target"/></svg>
                  <?php break;
              endswitch; ?>
            </div>
            <h3 class="font-display text-lg font-bold text-white"><?= homepageText($item['title']) ?></h3>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed"><?= homepageText($item['description']) ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
