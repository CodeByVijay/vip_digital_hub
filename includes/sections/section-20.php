    <?php if ($homepageContent['site_faqs']): ?>
    <!-- Section 20: Frequently Asked Questions -->
    <section id="faq" class="py-20 lg:py-24 bg-brand-offwhite border-t border-gray-200">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-reveal>
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"> <?= siteCopy($copy, 'kicker_1', '15 / Frequently Asked Questions') ?></p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"> <?= siteCopy($copy, 'heading_1', 'Clear Answers Before We Begin.') ?></h2>
        </div>

        <div class="space-y-4" data-faq-group>
          <?php foreach ($homepageContent['site_faqs'] as $position => $faq): ?>
          <?php $openFaq = $position === 0; $faqId = 'faq-' . ($position + 1); ?>
          <div class="faq-item<?= $openFaq ? ' is-active' : '' ?> rounded-2xl bg-white border border-gray-200 overflow-hidden">
            <button type="button" data-faq-btn aria-expanded="<?= $openFaq ? 'true' : 'false' ?>" aria-controls="<?= $faqId ?>" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-display font-bold text-base text-brand-black cursor-pointer">
              <span><?= homepageText($faq['question']) ?></span>
              <span class="faq-icon" aria-hidden="true"></span>
            </button>
            <div id="<?= $faqId ?>" data-faq-panel class="px-6 pb-5 text-sm text-gray-600 leading-relaxed"<?= $openFaq ? '' : ' style="display: none;"' ?>>
              <?= nl2br(homepageText($faq['answer'])) ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
