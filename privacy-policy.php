<?php
$basePath = '';
$pageTitle = 'Privacy Policy — VIP Digital Hub';
$pageDescription = 'Privacy Policy for VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/privacy-policy.php';
$activeNav = '';
require_once __DIR__ . '/includes/site-data.php';
$copy = sitePage('static-privacy-policy')['fields'];
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="hover:text-white"><?= siteCopy($copy, 'button_1', 'Home') ?></a> / <span class="text-white"><?= siteCopy($copy, 'text_1', 'Privacy Policy') ?></span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteCopy($copy, 'copy_1', 'Legal') ?></p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteCopy($copy, 'heading_1', 'Privacy Policy') ?></h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed"><?= siteCopy($copy, 'copy_2', 'How VIP Digital Hub handles enquiries and website visitor information.') ?></p>
      </div>
    </section>
    <section class="py-16 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 text-gray-700 leading-relaxed text-sm">
        <p><strong><?= siteCopy($copy, 'text_2', 'VIP Digital Hub') ?></strong> <?= siteCopy($copy, 'copy_3', 'respects your privacy. Information submitted through our consultation, contact, or project brief forms (such as your name, business name, email address, phone number, and project requirements) is used solely to respond to your enquiry and discuss potential services.') ?></p>
        <p><?= siteCopy($copy, 'copy_4', 'We do not sell or rent personal contact details to third parties. For privacy requests or data removal, contact us at') ?> <a href="mailto:<?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?>" class="text-brand-orange underline"><?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?></a> <?= siteCopy($copy, 'copy_5', 'or call') ?> <a href="tel:<?= siteEscape(preg_replace('/[^+0-9]/','',siteSetting('phone','+91 7000153244'))) ?>" class="text-brand-orange underline"><?= siteEscape(siteSetting('phone','+91 7000153244')) ?></a>.</p>
        <h2 class="font-display text-2xl font-bold text-brand-black">Cookies and optional tracking</h2>
        <p>Essential cookies help keep our forms and website secure. Your browser stores your cookie preferences. When optional integrations are enabled, analytics tools measure site use with your analytics permission, and marketing tools measure advertising and conversions with your marketing permission.</p>
        <p>We may use Google Analytics, Google Tag Manager, Google Ads and Meta Pixel when configured. Measurement may include pages viewed, successful enquiry types and clicks on contact options. With marketing permission, providers may use advertising click identifiers to measure conversions. Enquiry form contents and contact details are kept out of those tracking events.</p>
        <p>Use <button type="button" data-cookie-preferences class="text-brand-orange underline">Cookie Preferences</button> to change or withdraw your choices. Withdrawing stops future optional tracking on this site and removes supported site cookies where your browser permits it.</p>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
