
    <article class="py-20 bg-white">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <?php if ($record['image'] !== ''): ?><img src="<?= siteEscape(siteImage($record['image'], $basePath)) ?>" alt="<?= siteEscape($record['title']) ?>" class="w-full rounded-3xl border border-gray-200" loading="lazy"><?php endif; ?>
        <div class="space-y-4"><h2 class="font-display text-2xl font-bold"><?= siteCopy($detailCopy, 'detail_1', '1. The Shift From Micro-Targeting to Creative-Led Discovery') ?></h2><p class="text-gray-700 leading-relaxed"><?= siteCopy($detailCopy, 'detail_2', 'Meta\'s delivery algorithms rely heavily on creative engagement signals. Instead of splitting budgets across dozens of narrow interest ad sets, high-performing accounts consolidate campaigns and let distinct creative angles find the right buyers.') ?></p></div>
        <div class="space-y-4"><h2 class="font-display text-2xl font-bold"><?= siteCopy($detailCopy, 'detail_3', '2. The 3-Angle Testing Matrix') ?></h2><p class="text-gray-700 leading-relaxed"><?= siteCopy($detailCopy, 'detail_4', 'Structure at least three concepts before launch: Problem-Agitation-Solution for cold audiences, Visual Demonstration for consideration, and Objection-Handling with clear offers for retargeting.') ?></p></div>
        <div class="space-y-4"><h2 class="font-display text-2xl font-bold"><?= siteCopy($detailCopy, 'detail_5', '3. Aligning the Ad Promise With the Landing Page') ?></h2><p class="text-gray-700 leading-relaxed"><?= siteCopy($detailCopy, 'detail_6', 'Ensure your landing page headline, visual tone, and primary CTA directly mirror the promise made in the ad.') ?></p></div>
        <div class="p-7 rounded-2xl bg-brand-offwhite border border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div><p class="font-display font-bold text-lg"><?= siteCopy($detailCopy, 'detail_7', 'Want help scaling your Meta Ads?') ?></p><p class="text-sm text-gray-600"><?= siteCopy($detailCopy, 'detail_8', 'Book a free consultation with our performance team.') ?></p></div>
          <a href="../consultation.php" class="btn-primary shrink-0">Book Call</a>
        </div>
      </div>
    </article>

