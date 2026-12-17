<?php $team = siteRecords('team'); if ($team): ?>
<section id="team" class="py-20 lg:py-24 bg-brand-offwhite border-t border-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="font-display text-3xl sm:text-4xl font-bold mb-12" data-reveal><?= siteCopy($copy,'heading_1','Meet Our Team') ?></h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($team as $member): $social = json_decode($member['extra'] ?? '',true) ?: []; ?>
      <article class="agency-card rounded-3xl overflow-hidden bg-white border border-gray-200" data-reveal>
        <?php if ($member['image']): ?><img src="<?= siteEscape(siteImage($member['image'],$basePath)) ?>" alt="<?= siteEscape($member['title']) ?>" class="w-full h-64 object-cover" loading="lazy"><?php endif; ?>
        <div class="p-6 space-y-2">
          <h3 class="font-display text-xl font-bold"><?= siteEscape($member['title']) ?></h3>
          <p class="text-sm text-brand-orange"><?= siteEscape($member['category']) ?></p>
          <p class="text-sm text-gray-600"><?= nl2br(siteEscape($member['body'] ?: $member['excerpt'])) ?></p>
          <?php foreach (['linkedin','instagram','facebook'] as $network): if (!empty($social['social_' . $network])): ?>
          <a href="<?= siteEscape($social['social_' . $network]) ?>" class="inline-flex p-2" target="_blank" rel="noopener noreferrer" aria-label="<?= ucfirst($network) ?>"><i data-lucide="<?= $network ?>" class="w-4 h-4"></i></a>
          <?php endif; endforeach; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
