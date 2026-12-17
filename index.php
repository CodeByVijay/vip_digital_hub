<?php
$basePath = '';
$pageTitle = 'VIP Digital Hub — Global Digital Marketing, Creative & Technology Agency';
$pageDescription = 'From high-performing Meta & Google Ads to SEO, social media, branding and powerful digital experiences — VIP Digital Hub turns your business ambitions into digital growth.';
$canonicalUrl = 'https://vipdigitalhub.com/';
$activeNav = 'home';
require __DIR__ . '/includes/homepage-content.php';
require_once __DIR__ . '/includes/site-data.php';
require_once __DIR__ . '/includes/enquiries.php';
$auditPage = sitePage('home-section-18');
if ($auditPage['is_active']) {
    $form = vipEnquiryForm('audit', $auditPage['fields']);
}

$seoFaqs = sitePage('home-section-20')['is_active'] ? $homepageContent['site_faqs'] : [];
include __DIR__ . '/includes/header.php';
?>
<?php if (!sitePage('home-section-02')['is_active']): ?>
  <h1 class="sr-only"><?= siteEscape(siteSetting('company_name', 'VIP Digital Hub')) ?></h1>
<?php endif; ?>
<?php
$homeSections = [
    'section-02' => 20,
    'section-03' => 30,
    'section-04' => 40,
    'section-05' => 50,
    'section-06' => 60,
    'section-07' => 70,
    'section-08' => 80,
    'section-09' => 90,
    'section-10' => 100,
    'section-11' => 110,
    'section-12' => 120,
    'section-13' => 130,
    'section-14' => 140,
    'section-15' => 150,
    'section-18' => 180,
    'section-19' => 190,
    'team' => 170,
    'testimonials' => 195,
    'section-20' => 200,
    'section-21' => 210,
];
foreach ($homeSections as $section => $defaultOrder) {
    $homeSections[$section] = sitePage('home-' . $section)['sort_order'] ?: $defaultOrder;
}
asort($homeSections, SORT_NUMERIC);
foreach ($homeSections as $section => $order) {
    $page = sitePage('home-' . $section);
    if ($page['is_active']) {
        $copy = $page['fields'];
        include __DIR__ . '/includes/sections/' . $section . '.php';
        include __DIR__ . '/includes/home-links.php';
    }
}
?>

<?php include __DIR__ . '/includes/footer.php'; ?>
