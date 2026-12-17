    <?php if ($homepageContent['site_working_process']): ?>
    <!-- Section 15: Our Working Process (Animated Connected Journey) -->
    <section class="py-20 lg:py-28 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14" data-reveal>
          <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"> <?= siteCopy($copy, 'kicker_1', '12 / Our Working Process') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?php if (count($homepageContent['site_working_process']) === 7): ?><?= siteCopy($copy, 'heading_1', 'Seven Disciplined Steps From Discovery to Scale.') ?><?php else: ?>From Discovery to Scale.<?php endif; ?></h2>
          </div>
          <p class="text-sm text-gray-600 max-w-sm"> <?= siteCopy($copy, 'copy_1', 'Clear milestones at every stage so you always know what is being built, tested, and optimized.') ?></p>
        </div>

        <div id="process-timeline" data-continuous-section class="process-timeline relative pl-6 lg:pl-0">
          <!-- Mobile Vertical Connector -->
          <div class="lg:hidden absolute top-4 bottom-4 left-2 w-0.5 bg-brand-orange/40" aria-hidden="true"></div>
          <!-- Desktop Horizontal Track & Animated Fill -->
          <div class="hidden lg:block absolute top-9 left-6 right-6 h-0.5 bg-gray-200 overflow-hidden" aria-hidden="true">
            <div class="process-line-fill w-full h-full bg-brand-gradient"></div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-4 relative z-10">
            <?php foreach ($homepageContent['site_working_process'] as $position => $step): ?>
            <?php $lastStep = $position === count($homepageContent['site_working_process']) - 1; ?>
            <div class="process-step p-5 rounded-2xl <?= $lastStep ? 'bg-brand-gradient text-white border border-brand-orange shadow-brand-glow' : 'bg-brand-offwhite border border-gray-200' ?>"><span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-black <?= $lastStep ? 'text-white' : 'text-brand-orange' ?> font-mono text-xs font-bold mb-3"><?= homepageText($step['step_number']) ?></span><h3 class="font-display font-bold text-base"><?= homepageText($step['title']) ?></h3><p class="text-xs <?= $lastStep ? 'text-white/90' : 'text-gray-600' ?> mt-1.5"><?= homepageText($step['description']) ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>
