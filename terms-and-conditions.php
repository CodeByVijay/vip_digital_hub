<?php
$basePath = '';
$pageTitle = 'Terms & Conditions — VIP Digital Hub';
$pageDescription = 'Terms and Conditions for VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/terms-and-conditions.php';
$activeNav = '';
require_once __DIR__ . '/includes/site-data.php';
$copy = sitePage('static-terms-and-conditions')['fields'];
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="hover:text-white"><?= siteCopy($copy, 'button_1', 'Home') ?></a> / <span class="text-white"><?= siteCopy($copy, 'text_1', 'Terms & Conditions') ?></span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteCopy($copy, 'copy_1', 'Legal') ?></p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteCopy($copy, 'heading_1', 'Terms & Conditions') ?></h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed"><?= siteCopy($copy, 'copy_2', 'General terms governing use of the VIP Digital Hub website and service engagements.') ?></p>
      </div>
    </section>
    <section class="py-16 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 text-gray-700 leading-relaxed text-sm">
        <p><?= siteCopy($copy, 'copy_3', 'All content, brand marks, and showcase concepts on this website belong to') ?> <strong><?= siteCopy($copy, 'text_2', 'VIP Digital Hub') ?></strong> <?= siteCopy($copy, 'copy_4', 'unless otherwise stated. Concept showcases and interactive budget calculators are provided for planning and demonstration purposes only and do not constitute guaranteed campaign outcomes.') ?></p>
        <p><?= siteCopy($copy, 'copy_5', 'Project deliverables, timelines, and payment schedules are governed by individual written proposals agreed upon prior to project kickoff.') ?></p>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
