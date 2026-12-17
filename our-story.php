<?php
$basePath = '';
require_once __DIR__ . '/includes/site-data.php';
require_once __DIR__ . '/includes/story-helpers.php';

$storyPage = sitePage('static-our-story');
$copy = $storyPage['fields'];
$displayName = trim((string) ($copy['text_1'] ?? 'Our Story')) ?: 'Our Story';
$pageTitle = $displayName . ' — ' . siteSetting('company_name', 'VIP Digital Hub');
$pageDescription = trim((string) ($copy['copy_2'] ?? ''));
$activeNav = '';
include __DIR__ . '/includes/header.php';

$sections = vipStorySections(true);
$bandIndex = 0;

$renderVideo = function (array $section) use ($basePath): string {
    $type = $section['video_type'] ?? '';
    $val = (string) ($section['video_value'] ?? '');
    if ($type === 'mp4' && preg_match('/^[a-f0-9]{32}\.mp4$/D', $val)) {
        $src = siteEscape($basePath . 'video.php?id=' . (int) $section['id']);
        return '<video controls preload="metadata" playsinline class="w-full rounded-3xl border border-gray-200 shadow-xl bg-black">'
            . '<source src="' . $src . '" type="video/mp4">'
            . '</video>';
    }
    if ($type === 'url') {
        $embed = vipStoryVideoEmbed($val);
        if ($embed !== '') {
            $title = siteEscape(($section['heading'] ?? '') !== '' ? $section['heading'] : 'Our Story Video');
            return '<div class="aspect-video w-full overflow-hidden rounded-3xl border border-gray-200 shadow-xl bg-black">'
                . '<iframe src="' . siteEscape($embed) . '" title="' . $title . '" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="w-full h-full border-0"></iframe>'
                . '</div>';
        }
    }
    return '';
};
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6">
      <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="hover:text-white"><?= siteCopy($copy, 'button_1', 'Home') ?></a>
      / <span class="text-white"><?= siteEscape($displayName) ?></span>
    </nav>
    <?php if (trim((string) ($copy['copy_1'] ?? $displayName)) !== ''): ?>
      <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteEscape(trim((string) ($copy['copy_1'] ?? $displayName))) ?></p>
    <?php endif; ?>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteEscape(trim((string) ($copy['heading_1'] ?? $displayName)) ?: $displayName) ?></h1>
    <?php if ($pageDescription !== ''): ?>
      <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed"><?= siteEscape($pageDescription) ?></p>
    <?php endif; ?>
  </div>
</section>

<?php foreach ($sections as $section):
    $type = $section['section_type'] ?? 'text';
    $heading = trim((string) ($section['heading'] ?? ''));
    $paragraphs = vipStoryParagraphs((string) ($section['body'] ?? ''));
    $imagePath = trim((string) ($section['image'] ?? ''));
    $imageUrl = $imagePath !== '' ? siteImage($imagePath, $basePath) : '';
    $imageAlt = trim((string) ($section['image_alt'] ?? '')) ?: $heading;
    $imageLeft = ($section['image_align'] ?? 'right') === 'left';
    $videoHtml = ($type === 'video' || $type === 'text_video') ? $renderVideo($section) : '';

    $hasText = $heading !== '' || !empty($paragraphs);
    $hasImage = $imageUrl !== '';
    $hasVideo = $videoHtml !== '';

    if ($type === 'text' && !$hasText) { continue; }
    if ($type === 'image' && !$hasImage) { continue; }
    if ($type === 'video' && !$hasVideo) { continue; }
    if ($type === 'text_image' && (!$hasText && !$hasImage)) { continue; }
    if ($type === 'text_video' && (!$hasText && !$hasVideo)) { continue; }

    $bgClass = ($bandIndex % 2 === 0) ? 'bg-white' : 'bg-brand-offwhite border-y border-gray-200';
    $bandIndex++;
?>
<section class="py-16 lg:py-20 <?= $bgClass ?>">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
    <?php if ($type === 'text'): ?>
      <div class="max-w-4xl space-y-5">
        <?php if ($heading !== ''): ?>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteEscape($heading) ?></h2>
        <?php endif; ?>
        <?php foreach ($paragraphs as $p): ?>
          <p class="text-gray-700 leading-relaxed"><?= nl2br(siteEscape($p)) ?></p>
        <?php endforeach; ?>
      </div>

    <?php elseif ($type === 'image'): ?>
      <div class="max-w-5xl mx-auto space-y-5">
        <?php if ($heading !== ''): ?>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteEscape($heading) ?></h2>
        <?php endif; ?>
        <img src="<?= siteEscape($imageUrl) ?>" alt="<?= siteEscape($imageAlt) ?>" class="w-full rounded-3xl border border-gray-200 shadow-xl object-cover" loading="lazy">
      </div>

    <?php elseif ($type === 'video'): ?>
      <div class="max-w-5xl mx-auto space-y-5">
        <?php if ($heading !== ''): ?>
          <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteEscape($heading) ?></h2>
        <?php endif; ?>
        <?= $videoHtml ?>
      </div>

    <?php elseif ($type === 'text_image'): ?>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <?php if ($hasText): ?>
          <div class="<?= $hasImage ? 'lg:col-span-6' : 'lg:col-span-12 max-w-4xl' ?> space-y-5 <?= $imageLeft && $hasImage ? 'lg:order-2' : '' ?>">
            <?php if ($heading !== ''): ?>
              <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteEscape($heading) ?></h2>
            <?php endif; ?>
            <?php foreach ($paragraphs as $p): ?>
              <p class="text-gray-700 leading-relaxed"><?= nl2br(siteEscape($p)) ?></p>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ($hasImage): ?>
          <div class="<?= $hasText ? 'lg:col-span-6' : 'lg:col-span-12 max-w-5xl mx-auto' ?> <?= $imageLeft && $hasText ? 'lg:order-1' : '' ?>">
            <img src="<?= siteEscape($imageUrl) ?>" alt="<?= siteEscape($imageAlt) ?>" class="w-full rounded-3xl border border-gray-200 shadow-xl object-cover" loading="lazy">
          </div>
        <?php endif; ?>
      </div>

    <?php elseif ($type === 'text_video'): ?>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <?php if ($hasText): ?>
          <div class="<?= $hasVideo ? 'lg:col-span-6' : 'lg:col-span-12 max-w-4xl' ?> space-y-5">
            <?php if ($heading !== ''): ?>
              <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteEscape($heading) ?></h2>
            <?php endif; ?>
            <?php foreach ($paragraphs as $p): ?>
              <p class="text-gray-700 leading-relaxed"><?= nl2br(siteEscape($p)) ?></p>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ($hasVideo): ?>
          <div class="<?= $hasText ? 'lg:col-span-6' : 'lg:col-span-12 max-w-5xl mx-auto' ?>">
            <?= $videoHtml ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
