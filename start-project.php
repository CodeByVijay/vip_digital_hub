<?php
$basePath = '';
$pageTitle = 'Start a Project — VIP Digital Hub';
$pageDescription = 'Build your digital marketing, website, or mobile app project brief with VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/start-project.php';
$activeNav = '';
require_once __DIR__ . '/includes/site-data.php';
$copy = sitePage('static-start-project')['fields'];
require_once __DIR__ . '/includes/enquiries.php';
$form = vipEnquiryForm('project', $copy);
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-24 pb-10 sm:pt-32 sm:pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-4 sm:mb-6"><a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'index.php', $basePath)) ?>" class="hover:text-white"><?= siteCopy($copy, 'button_1', 'Home') ?></a> / <span class="text-white"><?= siteCopy($copy, 'text_1', 'Start a Project') ?></span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2 sm:mb-3"><?= siteCopy($copy, 'copy_1', 'Start a Project') ?></p>
        <h1 class="font-display text-2xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl"><?= siteCopy($copy, 'heading_1', 'Build Your Project Brief in 4 Quick Steps.') ?></h1>
        <p class="text-sm sm:text-lg text-gray-300 max-w-2xl mt-4 sm:mt-5 leading-relaxed"><?= siteCopy($copy, 'copy_2', 'Select your required services, industry, target country, and preferred budget currency (INR, USD, GBP, AED).') ?></p>
      </div>
    </section>
    <section class="py-10 pb-28 sm:py-16 sm:pb-24 lg:py-20 bg-brand-offwhite">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <noscript><style>#project-wizard [data-wizard-step] { display: block; margin-bottom: 1.5rem; } #project-wizard [data-wizard-next], #project-wizard [data-wizard-prev] { display: none; }</style></noscript>
        <div id="project-wizard" class="bg-white p-4 sm:p-10 rounded-2xl sm:rounded-3xl border border-gray-200 shadow-xl">
          <!-- Step Indicators -->
          <div class="wizard-step-indicators grid grid-cols-2 sm:grid-cols-4 gap-2 mb-6 sm:mb-8">
            <div data-step-indicator="1" class="text-center px-2 py-2 rounded-xl sm:rounded-full border text-xs font-display font-semibold bg-brand-orange text-white border-brand-orange">01 Services</div>
            <div data-step-indicator="2" class="text-center px-2 py-2 rounded-xl sm:rounded-full border text-xs font-display font-semibold bg-white text-gray-500 border-gray-200">02 Market</div>
            <div data-step-indicator="3" class="text-center px-2 py-2 rounded-xl sm:rounded-full border text-xs font-display font-semibold bg-white text-gray-500 border-gray-200">03 Budget</div>
            <div data-step-indicator="4" class="text-center px-2 py-2 rounded-xl sm:rounded-full border text-xs font-display font-semibold bg-white text-gray-500 border-gray-200">04 Contact</div>
          </div>

          <form method="post" id="enquiry-form" data-validate-form novalidate>
              <?= vipFormMarkup($form) ?>
            <!-- Step 1 -->
            <div data-wizard-step="1" class="space-y-4 sm:space-y-5">
              <h2 class="font-display text-xl sm:text-2xl font-bold"><?= siteCopy($copy, 'heading_2', 'Which services do you need?') ?></h2>
              <?php if ($form['options']['services']): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3 text-sm">
                  <?php foreach ($form['options']['services'] as $serviceId => $serviceTitle): ?>
                    <?php $serviceValue = (string) $serviceId; ?>
                    <label class="flex items-center gap-3 p-3 sm:p-3.5 rounded-xl border border-gray-200 cursor-pointer min-w-0"><input type="checkbox" name="services[]" value="<?= siteEscape($serviceValue) ?>"<?= in_array($serviceValue, $form['values']['services'] ?? [], true) ? ' checked' : '' ?> class="accent-brand-orange flex-shrink-0"><span class="leading-snug break-words"><?= siteEscape($serviceTitle) ?></span></label>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="text-sm text-gray-500">No services are currently available. Continue to the next step to share your project requirements.</p>
              <?php endif; ?>
              <?= vipFormError($form, 'services') ?>
              <div class="flex justify-end pt-3"><button type="button" data-wizard-next class="btn-primary w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_2', 'Next Step') ?></button></div>
            </div>

            <!-- Step 2 -->
            <div data-wizard-step="2" class="hidden space-y-4 sm:space-y-5">
              <h2 class="font-display text-xl sm:text-2xl font-bold"><?= siteCopy($copy, 'heading_3', 'Industry & Target Country') ?></h2>
              <div>
                <label for="wiz-ind" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_1', 'Business Industry') ?></label>
                <select id="wiz-ind" name="industry" required data-custom-select data-searchable="true" data-placeholder="Select Business Industry"><?= siteFormOptions($form['options']['selects']['industry'], $form['values']['industry'] ?? null) ?></select>
                <?= vipFormError($form, 'industry') ?>
              </div>
              <div>
                <label for="wiz-country" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_2', 'Primary Target Country') ?></label>
                <select id="wiz-country" name="target_country" required data-custom-select data-searchable="true" data-placeholder="Select Target Country"><?= siteFormOptions($form['options']['selects']['target_country'], $form['values']['target_country'] ?? null) ?></select>
                <?= vipFormError($form, 'target_country') ?>
              </div>
              <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-3">
                <button type="button" data-wizard-prev class="btn-outline-dark w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_3', 'Back') ?></button>
                <button type="button" data-wizard-next class="btn-primary w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_4', 'Next Step') ?></button>
              </div>
            </div>

            <!-- Step 3 -->
            <div data-wizard-step="3" class="hidden space-y-4 sm:space-y-5">
              <h2 class="font-display text-xl sm:text-2xl font-bold"><?= siteCopy($copy, 'heading_4', 'Preferred Currency & Budget') ?></h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label for="wizard-currency" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_3', 'Currency') ?></label>
                  <select id="wizard-currency" name="currency" required data-custom-select><?= siteFormOptions($form['options']['selects']['currency'], $form['values']['currency'] ?? null) ?></select>
                  <?= vipFormError($form, 'currency') ?>
                </div>
                <div>
                  <label for="wizard-budget" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_4', 'Estimated Budget Range') ?></label>
                  <?php $budgetOptions = $form['options']['budgets']; ?>
                  <select id="wizard-budget" name="budget_range" required data-initial-budget="<?= vipFormValue($form, 'budget_range') ?>" data-custom-select data-placeholder="Select Budget Range">
                    <?php foreach ($budgetOptions as $currencyCode => $options): ?>
                      <optgroup label="<?= $currencyCode ?>">
                        <?= siteFormOptions($options, ($form['values']['currency'] ?? 'INR') === $currencyCode ? ($form['values']['budget_range'] ?? null) : null) ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                  <?= vipFormError($form, 'budget_range') ?>
                  <?php foreach ($budgetOptions as $currencyCode => $options): ?>
                    <template data-budget-currency="<?= $currencyCode ?>"><?= siteFormOptions($options) ?></template>
                  <?php endforeach; ?>
                </div>
              </div>
              <div>
                <label for="wiz-brief" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_5', 'Project Requirements') ?></label>
                <textarea id="wiz-brief" name="requirements" rows="3" placeholder="Share your goals, timeline, and any reference links..." class="vip-textarea" maxlength="5000"><?= vipFormValue($form, 'requirements') ?></textarea><?= vipFormError($form, 'requirements') ?>
              </div>
              <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-3">
                <button type="button" data-wizard-prev class="btn-outline-dark w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_5', 'Back') ?></button>
                <button type="button" data-wizard-next class="btn-primary w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_6', 'Next Step') ?></button>
              </div>
            </div>

            <!-- Step 4 -->
            <div data-wizard-step="4" class="hidden space-y-4 sm:space-y-5">
              <h2 class="font-display text-xl sm:text-2xl font-bold"><?= siteCopy($copy, 'heading_5', 'Your Contact Details') ?></h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label for="wiz-name" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_6', 'Full Name *') ?></label><input id="wiz-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input" maxlength="120" value="<?= vipFormValue($form, 'full_name') ?>"><?= vipFormError($form, 'full_name') ?></div>
                <div><label for="wiz-email" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_7', 'Email *') ?></label><input id="wiz-email" name="email" type="email" required placeholder="you@company.com" class="vip-input" maxlength="254" value="<?= vipFormValue($form, 'email') ?>"><?= vipFormError($form, 'email') ?></div>
              </div>
              <div>
                <label for="wiz-phone" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_8', 'Phone / WhatsApp *') ?></label>
                <div class="phone-field-group">
                  <div class="phone-code-wrap">
                    <select name="country_code" aria-label="Country code" data-custom-select data-phone-select="true" data-searchable="true"><?= sitePhoneOptions($form['options']['selects']['country_code'], $basePath, $form['values']['country_code'] ?? null) ?></select>
                  </div>
                  <input id="wiz-phone" name="phone" type="tel" required placeholder="Phone number" class="vip-input" maxlength="40" value="<?= vipFormValue($form, 'phone') ?>">
                </div>
                <?= vipFormError($form, 'country_code') ?>
                <?= vipFormError($form, 'phone') ?>
              </div>
              <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-3">
                <button type="button" data-wizard-prev class="btn-outline-dark w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_7', 'Back') ?></button>
                <button type="submit" class="btn-primary w-full sm:w-auto justify-center"><?= siteCopy($copy, 'button_8', 'Submit Project Brief') ?></button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
