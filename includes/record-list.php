<?php foreach (siteRecords($listingKind, 'listing') as $position => $record): ?>
    <?php $url = siteEscape(siteRecordUrl($record, $basePath)); ?>
    <?php if (in_array($listingKind, ['service','industry'], true)): ?>
        <a href="<?= $url ?>" class="agency-card block p-7 rounded-2xl bg-white border border-gray-200 hover:border-brand-orange">
          <?php if ($listingKind === 'service'): ?><span class="font-mono text-xs text-brand-orange"><?= sprintf('%02d', $position + 1) ?></span><?php endif; ?>
          <?php if ($record['icon']): ?><i data-lucide="<?= siteEscape($record['icon']) ?>" class="w-5 h-5 text-brand-orange"></i><?php endif; ?>
          <?php if ($record['image']): ?><img src="<?= siteEscape(siteImage($record['image'], $basePath)) ?>" alt="" class="rounded-xl mb-4" loading="lazy"><?php endif; ?>
          <h2 class="font-display text-xl font-bold mt-2 text-brand-black"><?= siteEscape($record['title']) ?></h2>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed"><?= siteEscape($record['excerpt']) ?></p>
          <span class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-5"><?= $listingKind === 'service' ? 'Explore Service' : 'Explore Solutions' ?> <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
        </a>
    <?php else: ?>
        <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200">
          <?php if ($record['image']): ?><img src="<?= siteEscape(siteImage($record['image'], $basePath)) ?>" alt="<?= siteEscape($record['title']) ?>" class="w-full <?= $listingKind === 'post' ? 'h-48' : 'h-64' ?> object-cover" loading="lazy"><?php endif; ?>
          <div class="<?= $listingKind === 'study' ? 'p-8 space-y-4' : 'p-7' ?>">
            <span class="font-mono text-xs text-brand-orange uppercase"><?php if ($listingKind === 'project'): ?><?= $record['is_concept'] ? 'Concept Showcase' : 'Client Project' ?> &middot; <?php elseif ($listingKind === 'study' && $record['is_concept']): ?>Illustrative Framework &middot; <?php endif; ?><?= siteEscape($record['category_title'] ?? $record['category']) ?></span>
            <h2 class="font-display text-2xl font-bold mt-2"><?= siteEscape($record['title']) ?></h2>
            <p class="text-sm text-gray-600 mt-2"><?= siteEscape($record['excerpt']) ?></p>
            <a href="<?= $url ?>" class="inline-flex items-center gap-1.5 text-xs font-display font-semibold text-brand-orange mt-4"><?= ['project'=>'View Project Details','study'=>'Read Blueprint','post'=>'Read Article'][$listingKind] ?> <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
          </div>
        </article>
    <?php endif; ?>
<?php endforeach; ?>
