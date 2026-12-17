
    <section data-reveal class="py-20 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <?php if ($record['image'] !== ''): ?><img src="<?= siteEscape(siteImage($record['image'], $basePath)) ?>" alt="<?= siteEscape($record['title']) ?>" class="w-full rounded-3xl border border-gray-200" loading="lazy"><?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="md:col-span-2 space-y-4">
            <h2 class="font-display text-2xl font-bold"><?= siteCopy($detailCopy, 'detail_1', 'Architecture & Direction') ?></h2>
            <p class="text-gray-700 leading-relaxed"><?= siteCopy($detailCopy, 'detail_2', 'Created as a flagship studio concept demonstrating how high-margin D2C brands can pair calm editorial storytelling with a distraction-free mobile checkout flow.') ?></p>
          </div>
          <div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200 space-y-3">
            <p class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($detailCopy, 'detail_3', 'Deliverables') ?></p>
            <ul class="text-sm space-y-2 text-gray-700"><li><?= siteCopy($detailCopy, 'detail_4', 'Brand Identity System') ?></li><li><?= siteCopy($detailCopy, 'detail_5', 'UI/UX Architecture') ?></li><li><?= siteCopy($detailCopy, 'detail_6', 'Responsive Storefront') ?></li><li><?= siteCopy($detailCopy, 'detail_7', 'Meta Pixel Event Setup') ?></li></ul>
            <a href="../start-project.php" class="btn-primary w-full justify-center text-xs py-2.5 mt-4">Start Similar Project</a>
          </div>
        </div>
      </div>
    </section>

