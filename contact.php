<?php
$basePath = '';
$pageTitle = 'Contact Us — VIP Digital Hub';
$pageDescription = 'Contact VIP Digital Hub in Bhopal, India via phone (+91 7000153244), WhatsApp, or email (vipdigitalhub@gmail.com).';
$canonicalUrl = 'https://vipdigitalhub.com/contact.php';
$activeNav = 'contact';
require_once __DIR__ . '/includes/site-data.php';
$copy = sitePage('static-contact')['fields'];
require_once __DIR__ . '/includes/enquiries.php';
$form = vipEnquiryForm('contact', $copy);
$pageDescription = 'Contact ' . siteSetting('company_name','VIP Digital Hub') . ' in '
    . siteSetting('location','Bhopal, India') . ' by phone or email.';
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="hover:text-white"><?= siteCopy($copy, 'button_1', 'Home') ?></a> / <span class="text-white"><?= siteCopy($copy, 'text_1', 'Contact Us') ?></span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3"><?= siteCopy($copy, 'copy_1', 'Contact Us') ?></p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteCopy($copy, 'heading_1', 'Let\'s Discuss Your Digital Growth Goals.') ?></h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed"><?= siteCopy($copy, 'copy_2', 'Reach our Bhopal studio by phone, WhatsApp, email, or the enquiry form below. We work with businesses across India and globally.') ?></p>
      </div>
    </section>
    <section class="py-12 pb-24 sm:py-16 lg:py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-5 space-y-6">
          <div class="p-7 rounded-3xl bg-brand-black text-white space-y-5">
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_3', 'Direct Channels') ?></p>
            <a href="tel:<?= siteEscape(preg_replace('/[^+0-9]/','',siteSetting('phone','+91 7000153244'))) ?>" class="flex items-start gap-3 text-sm hover:text-brand-orange"><i data-lucide="phone" class="vip-contact-icon w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteEscape(siteSetting('phone','+91 7000153244')) ?></span></a>
            <a href="mailto:<?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?>" class="flex items-start gap-3 text-sm hover:text-brand-orange"><i data-lucide="mail" class="vip-contact-icon w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?></span></a>
            <div class="flex items-start gap-3 text-sm text-gray-300"><i data-lucide="map-pin" class="vip-contact-icon w-4 h-4 text-brand-orange shrink-0"></i><span><?= siteEscape(siteSetting('address','Front of Petrol Pump, House No. 2, Shravan Kanta, NZM Bypass Road, Estate, Bhopal, Madhya Pradesh 462021, India')) ?></span></div>
            <?php
            $waContact = siteSetting('whatsapp','https://wa.me/917000153244');
            $hasWaContact = $waContact !== '' && siteValidUrl($waContact);
            $activeContactSocials = [];
            foreach (['facebook'=>['Facebook','https://www.facebook.com/vipdigitalhub/'],'instagram'=>['Instagram','https://www.instagram.com/vipdigitalhub/'],'linkedin'=>['LinkedIn',''],'youtube'=>['YouTube','']] as $net => [$lbl, $def]) {
                $sUrl = siteSetting($net, $def);
                if ($sUrl !== '' && siteValidUrl($sUrl)) {
                    $activeContactSocials[$net] = [$lbl, $sUrl];
                }
            }
            if ($hasWaContact || $activeContactSocials): ?>
            <div class="pt-3 flex flex-col items-start sm:flex-row sm:flex-wrap sm:items-center gap-3">
              <?php if ($hasWaContact): ?>
              <a href="<?= siteEscape($waContact) ?>" target="_blank" rel="noopener noreferrer" class="btn-primary w-full sm:w-auto justify-center text-xs py-2.5 px-5 inline-flex items-center gap-2"><?= siteSocialIcon('whatsapp', 'w-4 h-4') ?><span><?= siteCopy($copy, 'button_2', 'Chat on WhatsApp') ?></span></a>
              <?php endif; ?>
              <?php if ($activeContactSocials): ?>
              <div class="flex flex-wrap items-center gap-3">
                <?php foreach ($activeContactSocials as $net => [$lbl, $sUrl]): ?>
                  <a href="<?= siteEscape($sUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= siteEscape($lbl) ?>" class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center shrink-0 hover:border-brand-orange transition-colors"><?= siteSocialIcon($net, 'w-4 h-4', true) ?></a>
                <?php endforeach; ?>
              </div>
              <?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
        <div class="lg:col-span-7">
          <form method="post" id="enquiry-form" data-validate-form class="bg-white p-8 rounded-3xl border border-gray-200 shadow-lg space-y-5" novalidate>
              <?= vipFormMarkup($form) ?>
            <h2 class="font-display text-2xl font-bold"><?= siteCopy($copy, 'heading_2', 'Send Us a Message') ?></h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label for="c-name" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_1', 'Name *') ?></label><input id="c-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input" maxlength="120" value="<?= vipFormValue($form, 'full_name') ?>"><?= vipFormError($form, 'full_name') ?></div>
              <div><label for="c-email" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_2', 'Email *') ?></label><input id="c-email" name="email" type="email" required placeholder="you@company.com" class="vip-input" maxlength="254" value="<?= vipFormValue($form, 'email') ?>"><?= vipFormError($form, 'email') ?></div>
            </div>
            <div>
              <label for="c-phone" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_3', 'Phone / WhatsApp *') ?></label>
              <div class="phone-field-group">
                <div class="phone-code-wrap">
                  <select name="country_code" aria-label="Country code" data-custom-select data-phone-select="true" data-searchable="true"><?= sitePhoneOptions($form['options']['selects']['country_code'], $basePath, $form['values']['country_code'] ?? null) ?></select>
                </div>
                <input id="c-phone" name="phone" type="tel" required placeholder="Phone number" class="vip-input" maxlength="40" value="<?= vipFormValue($form, 'phone') ?>">
              </div>
              <?= vipFormError($form, 'country_code') ?>
              <?= vipFormError($form, 'phone') ?>
            </div>
            <div><label for="c-msg" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_4', 'Message *') ?></label><textarea id="c-msg" name="message" rows="4" required placeholder="How can we help your business?" class="vip-textarea" maxlength="5000"><?= vipFormValue($form, 'message') ?></textarea><?= vipFormError($form, 'message') ?></div>
            <button type="submit" class="btn-primary w-full justify-center"><?= siteCopy($copy, 'button_3', 'Send Message') ?></button>
          </form>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
