<?php
$basePath = '';
$pageTitle = 'Free Consultation — VIP Digital Hub';
$pageDescription = 'Book a free 1-on-1 digital growth strategy consultation with VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/consultation.php';
$activeNav = '';
require_once __DIR__ . '/includes/site-data.php';
$copy = sitePage('static-consultation')['fields'];
require_once __DIR__ . '/includes/enquiries.php';
$form = vipEnquiryForm('consultation', $copy);
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="hover:text-white"><?= siteCopy($copy, 'button_1', 'Home') ?></a> / <span class="text-white"><?= siteCopy($copy, 'text_1', 'Free Consultation') ?></span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteCopy($copy, 'copy_1', 'Free Strategy Consultation') ?></p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteCopy($copy, 'heading_1', 'Book a 1-on-1 Digital Growth Consultation.') ?></h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed"><?= siteCopy($copy, 'copy_2', 'Get actionable recommendations on your website UX, paid ads, SEO, and conversion strategy—tailored to your business and market.') ?></p>
      </div>
    </section>
    <section class="py-12 pb-24 sm:py-16 lg:py-20 bg-brand-offwhite">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="post" id="enquiry-form" data-validate-form class="bg-white p-8 sm:p-10 rounded-3xl border border-gray-200 shadow-xl space-y-5" novalidate>
              <?= vipFormMarkup($form) ?>
          <h2 class="font-display text-2xl font-bold"><?= siteCopy($copy, 'heading_2', 'Request Your Consultation') ?></h2>
          <p class="text-sm text-gray-600"><?= siteCopy($copy, 'copy_3', 'Share your website and goals. We review every request manually and reply within one business day.') ?></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div><label for="con-name" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_1', 'Full Name *') ?></label><input id="con-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input" maxlength="120" value="<?= vipFormValue($form, 'full_name') ?>"><?= vipFormError($form, 'full_name') ?></div>
            <div><label for="con-biz" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_2', 'Business Name *') ?></label><input id="con-biz" name="business_name" type="text" required placeholder="Company or brand name" class="vip-input" maxlength="160" value="<?= vipFormValue($form, 'business_name') ?>"><?= vipFormError($form, 'business_name') ?></div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div><label for="con-email" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_3', 'Email *') ?></label><input id="con-email" name="email" type="email" required placeholder="you@company.com" class="vip-input" maxlength="254" value="<?= vipFormValue($form, 'email') ?>"><?= vipFormError($form, 'email') ?></div>
            <div>
              <label for="con-phone" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_4', 'Phone / WhatsApp *') ?></label>
              <div class="phone-field-group">
                <div class="phone-code-wrap">
                  <select name="country_code" aria-label="Country code" data-custom-select data-phone-select="true" data-searchable="true"><?= sitePhoneOptions($form['options']['selects']['country_code'], $basePath, $form['values']['country_code'] ?? null) ?></select>
                </div>
                <input id="con-phone" name="phone" type="tel" required placeholder="Phone number" class="vip-input" maxlength="40" value="<?= vipFormValue($form, 'phone') ?>">
              </div>
              <?= vipFormError($form, 'country_code') ?>
              <?= vipFormError($form, 'phone') ?>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div><label for="con-url" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_5', 'Website URL') ?></label><input id="con-url" name="website_url" type="url" placeholder="https://yourbusiness.com" class="vip-input" maxlength="500" value="<?= vipFormValue($form, 'website_url') ?>"><?= vipFormError($form, 'website_url') ?></div>
            <div>
              <label for="con-service" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_6', 'Interested Service *') ?></label>
              <select id="con-service" name="service" required data-custom-select data-searchable="true" data-placeholder="Select a service..."><?= siteFormOptions($form['options']['selects']['service'], $form['values']['service'] ?? null) ?></select>
              <?= vipFormError($form, 'service') ?>
            </div>
          </div>
          <div><label for="con-notes" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_7', 'What would you like to improve?') ?></label><textarea id="con-notes" name="requirements" rows="4" placeholder="Tell us about your goals, target audience, and timeline..." class="vip-textarea" maxlength="5000"><?= vipFormValue($form, 'requirements') ?></textarea><?= vipFormError($form, 'requirements') ?></div>
          <button type="submit" class="btn-primary w-full justify-center"><?= siteCopy($copy, 'button_2', 'Request Consultation') ?></button>
        </form>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
