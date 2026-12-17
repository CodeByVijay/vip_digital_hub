    <?php if ($homepageContent['site_testimonials']): ?>
    <section id="testimonials" class="py-20 lg:py-24 bg-white border-t border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black mb-12" data-reveal> <?= siteCopy($copy, 'heading_1', 'What Our Clients Say') ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($homepageContent['site_testimonials'] as $testimonial): ?>
          <figure class="m-0 rounded-2xl bg-brand-offwhite border border-gray-200 p-6" data-reveal>
            <?php $rating = max(1, min(5, (int) $testimonial['rating'])); ?>
            <p class="text-brand-orange mb-3" role="img" aria-label="<?= $rating ?> out of 5 stars"><?= str_repeat('★', $rating) ?></p>
            <blockquote class="m-0 text-sm text-gray-600 leading-relaxed"><?= nl2br(homepageText($testimonial['quote'])) ?></blockquote>
            <figcaption class="mt-4 text-sm font-bold text-brand-black">
              <?= homepageText($testimonial['client_name']) ?>
              <?php if ($testimonial['client_role'] !== ''): ?>
              <span class="block font-normal text-gray-600"><?= homepageText($testimonial['client_role']) ?></span>
              <?php endif; ?>
            </figcaption>
          </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

