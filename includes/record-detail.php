<?php

require_once __DIR__ . '/site-data.php';
$basePath = '../';
$slug = $_GET['slug'] ?? $legacySlug ?? '';
$record = null;
if (is_string($slug) && preg_match('/^[a-z0-9-]{1,140}$/D', $slug)) {
    foreach (siteRecords($recordKind) as $candidate) {
        if ($candidate['slug'] === $slug || $candidate['legacy_slug'] === $slug) {
            $record = $candidate;
            break;
        }
    }
}
$listingDirs = ['service'=>'services','industry'=>'industries','project'=>'portfolio','study'=>'case-studies','post'=>'blog'];
$listingUrl = $basePath . ($listingDirs[$recordKind] ?? '');
if (!$record) {
    http_response_code(404);
    $pageTitle = 'Page Not Found';
    include __DIR__ . '/header.php';
    ?>
    <section class="bg-brand-black text-white pt-32 pb-24">
      <div class="max-w-5xl mx-auto px-4"><h1 class="font-display text-4xl font-bold">Page Not Found</h1>
      <a class="btn-primary mt-6" href="<?= siteEscape($listingUrl) ?>">Back to the listing</a></div>
    </section>
    <?php
    include __DIR__ . '/footer.php';
    return;
}

if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
    && preg_match('~/(?:detail|project-details|case-study-details|blog-details)\.php\b~i', $_SERVER['REQUEST_URI'] ?? '')) {
    $target = siteRecordUrl($record, $basePath);
    $extraQuery = $_GET;
    unset($extraQuery['slug']);
    if ($extraQuery) {
        $target .= '?' . http_build_query($extraQuery);
    }
    header('Location: ' . $target, true, 301);
    exit;
}

$labels = ['service'=>'Services','industry'=>'Industries','project'=>'Portfolio','study'=>'Case Studies','post'=>'Insights'];
$pageTitle = $record['title'] . ' — ' . siteSetting('company_name', 'VIP Digital Hub');
$pageDescription = $record['excerpt'];
$activeNav = ['service'=>'services','industry'=>'industries','project'=>'portfolio','study'=>'','post'=>'blog'][$recordKind];
$detailCopy = json_decode($record['extra'] ?? '', true) ?: [];
$template = __DIR__ . '/details/' . $recordKind . '-' . $record['legacy_slug'] . '.php';
$hasTemplate = $record['legacy_slug'] && is_file($template);
include __DIR__ . '/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="<?= siteEscape($basePath) ?>" class="hover:text-white">Home</a> / <a href="<?= siteEscape($listingUrl) ?>" class="hover:text-white"><?= siteEscape($labels[$recordKind]) ?></a> / <span class="text-white"><?= siteEscape($record['title']) ?></span></nav>
    <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteEscape($recordKind === 'project' ? ($record['is_concept'] ? 'Concept Showcase' : 'Client Project') : $labels[$recordKind]) ?></p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteEscape($record['title']) ?></h1>
    <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed"><?= siteCopy($detailCopy, 'intro', $record['excerpt']) ?></p>
  </div>
</section>
<?php if ($hasTemplate): ?>
    <?php include $template; ?>
<?php endif; ?>
<?php if (!$hasTemplate || $record['body'] !== $record['excerpt'] || $record['image'] && !in_array($recordKind, ['project','post'], true) || $record['url'] || $record['screenshots'] || $record['related_id']): ?>
<section data-reveal class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <?php if ($record['image'] && (!$hasTemplate || !in_array($recordKind, ['project','post'], true))): ?>
          <img src="<?= siteEscape(siteImage($record['image'], $basePath)) ?>" alt="<?= siteEscape($record['title']) ?>" class="w-full rounded-3xl border border-gray-200" loading="lazy">
        <?php endif; ?>
        <?php if (!$hasTemplate || $record['body'] !== $record['excerpt']): ?><p class="text-gray-700 leading-relaxed"><?= nl2br(siteEscape($record['body'])) ?></p><?php endif; ?>
        <?php foreach (json_decode($record['screenshots'] ?? '', true) ?: [] as $screenshot): ?>
          <img src="<?= siteEscape(siteImage($screenshot, $basePath)) ?>" alt="<?= siteEscape($record['title']) ?> screenshot" class="w-full rounded-3xl border border-gray-200" loading="lazy">
        <?php endforeach; ?>
        <?php if ($record['url']): ?><a class="btn-outline-dark" href="<?= siteEscape(siteUrl($record['url'], $basePath)) ?>" target="_blank" rel="noopener noreferrer">Visit Website</a><?php endif; ?>
        <?php if ($recordKind === 'study' && $record['related_id']): ?>
          <?php foreach (siteRecords('project') as $project): ?>
            <?php if ((int)$project['id'] === (int)$record['related_id']): ?><a class="btn-outline-dark" href="<?= siteEscape(siteRecordUrl($project, $basePath)) ?>"><?= siteEscape($project['title']) ?></a><?php endif; ?>
          <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
