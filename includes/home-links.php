<?php $sectionLinks = siteLinks('home-' . $section); ?>
<?php if ($sectionLinks): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap gap-3">
  <?php foreach ($sectionLinks as $sectionLink): ?><a <?= siteLinkAttributes($sectionLink,$basePath) ?> class="btn-outline-dark"><?= siteEscape($sectionLink['label']) ?></a><?php endforeach; ?>
</div>
<?php endif; ?>
