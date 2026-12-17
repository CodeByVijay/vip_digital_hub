<?php
$navLinks = siteLinks('header');
$navChildren = [];
foreach ($navLinks as $navLink) {
    if ($navLink['parent_id']) { $navChildren[(int)$navLink['parent_id']][] = $navLink; }
}
foreach ($navLinks as $navLink):
    if ($navLink['parent_id'] || (!$mobileNav && $navLink['menu_group'] === 'mobile-only')) { continue; }
    $children = $navChildren[(int)$navLink['id']] ?? [];
    $navState = vipNavState((string) $navLink['url'], $vipNavCurrent, $vipNavInstallPath, $vipNavHost, $children);
    $navCss = $mobileNav
        ? 'block font-display text-2xl font-semibold ' . ($navState['active'] ? 'text-brand-orange' : 'hover:text-brand-orange')
        : 'text-sm font-medium ' . ($navState['active'] ? 'text-brand-orange' : 'hover:text-brand-orange transition-colors');
    $isServices = siteLinkUsesMegaMenu($navLink);
    $panelId = ($mobileNav ? 'mobile-nav-' : 'desktop-nav-') . (int)$navLink['id'];
?>
    <?php if (!$children): ?>
      <a <?= siteLinkAttributes($navLink,$basePath) ?> class="<?= $navCss ?>"<?= $navState['exact'] ? ' aria-current="page"' : '' ?>><?= siteEscape($navLink['label']) ?></a>
    <?php elseif ($mobileNav): ?>
      <details>
        <summary class="flex items-center justify-between font-display text-2xl font-semibold <?= $navState['active'] ? 'text-brand-orange' : 'hover:text-brand-orange' ?> cursor-pointer"><?= siteEscape($navLink['label']) ?> <i data-lucide="chevron-down" class="w-5 h-5"></i></summary>
        <div class="mt-3 pl-4 border-l border-gray-800 space-y-2 text-sm text-gray-300">
          <a <?= siteLinkAttributes($navLink,$basePath) ?> class="block py-1 text-brand-orange font-semibold"<?= $navState['exact'] ? ' aria-current="page"' : '' ?>><?= $isServices ? 'All Services Overview' : siteEscape($navLink['label']) ?></a>
          <?php foreach ($children as $child):
              $childState = vipNavState((string) $child['url'], $vipNavCurrent, $vipNavInstallPath, $vipNavHost);
          ?><a <?= siteLinkAttributes($child,$basePath) ?> class="block py-1 <?= $childState['active'] ? 'text-brand-orange font-semibold' : '' ?>"<?= $childState['exact'] ? ' aria-current="page"' : '' ?>><?= siteEscape($child['label']) ?></a><?php endforeach; ?>
        </div>
      </details>
    <?php else: ?>
      <div class="relative mega-menu-trigger">
        <button type="button" class="inline-flex items-center gap-1.5 text-sm font-medium <?= $navState['active'] ? 'text-brand-orange' : 'hover:text-brand-orange transition-colors' ?> py-2" aria-expanded="false" aria-controls="<?= $panelId ?>"><?= siteEscape($navLink['label']) ?> <i data-lucide="chevron-down" class="w-4 h-4"></i></button>
        <div id="<?= $panelId ?>" class="mega-menu-panel absolute left-1/2 transform -translate-x-1/2 top-full pt-3" style="width:<?= $isServices ? '760px' : '250px' ?>;max-width:92vw">
          <div class="bg-brand-charcoal text-white rounded-2xl border border-gray-800 shadow-2xl p-6 <?= $isServices ? 'grid grid-cols-3 gap-6' : '' ?>">
            <?php $columns = $isServices ? ['growth'=>'01 / Growth & Ads','creative'=>'02 / Social & Creative','web'=>'03 / Web & App'] : [''=>'']; ?>
            <?php foreach ($columns as $group => $heading): ?>
                <div>
                  <?php if ($heading): ?><p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteEscape($heading) ?></p><?php endif; ?>
                  <ul class="space-y-2 text-sm">
                    <?php foreach ($children as $child):
                        $childGroup = isset($columns[$child['menu_group']]) ? $child['menu_group'] : 'growth';
                        if ($isServices && $childGroup !== $group) { continue; }
                        $childState = vipNavState((string) $child['url'], $vipNavCurrent, $vipNavInstallPath, $vipNavHost);
                    ?>
                       <li><a <?= siteLinkAttributes($child,$basePath) ?> class="block py-1 <?= $childState['active'] ? 'text-brand-orange font-semibold' : 'text-gray-300 hover:text-white' ?>"<?= $childState['exact'] ? ' aria-current="page"' : '' ?>><?= siteEscape($child['label']) ?></a></li>
                    <?php endforeach; ?>
                  </ul>
                  <?php if (!$isServices || $group === 'creative'): ?><a <?= siteLinkAttributes($navLink,$basePath) ?> class="inline-flex items-center gap-2 text-xs font-display font-semibold text-brand-orange hover:underline mt-4"<?= $navState['exact'] ? ' aria-current="page"' : '' ?>><?= $isServices ? 'View All Services' : siteEscape($navLink['label']) ?> <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a><?php endif; ?>
                </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
<?php endforeach; ?>
