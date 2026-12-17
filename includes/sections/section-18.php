    <!-- Section 18: Free Digital Growth Audit & Consultation -->
    <section id="growth-audit" class="py-20 lg:py-28 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div class="lg:col-span-5 space-y-5" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', '13 / Free Strategy Consultation') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black leading-tight">
              <?= siteCopy($copy, 'heading_1', 'Turn Your Digital Presence Into a Predictable Growth Engine.') ?>
            </h2>
            <p class="text-gray-600 leading-relaxed">
              <?= siteCopy($copy, 'copy_2', 'Share your website and goals. Our team will personally review your current online presence and walk you through practical next steps on a 1-on-1 strategy call—no automated spam reports.') ?>
            </p>
            <div class="space-y-3 pt-2 text-sm text-gray-700">
              <div class="flex items-start gap-3"><i data-lucide="check" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span><?= siteCopy($copy, 'text_1', 'Website UX, mobile speed & conversion review') ?></span></div>
              <div class="flex items-start gap-3"><i data-lucide="check" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span><?= siteCopy($copy, 'text_2', 'Meta Ads & Google Ads opportunity assessment') ?></span></div>
              <div class="flex items-start gap-3"><i data-lucide="check" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span><?= siteCopy($copy, 'text_3', 'Technical SEO & local visibility check') ?></span></div>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-gray-200 text-xs text-gray-600 space-y-1">
              <p class="font-display font-bold text-brand-black"><?= siteCopy($copy, 'copy_3', 'What happens next?') ?></p>
              <p><?= siteCopy($copy, 'copy_4', '1. Manual review within 1 business day · 2. Focused 20-minute strategy call · 3. Clear scope with zero obligation.') ?></p>
            </div>
          </div>

          <div class="lg:col-span-7" data-reveal>
            <form method="post" id="enquiry-form" data-validate-form class="bg-white p-7 sm:p-9 rounded-3xl border border-gray-200 shadow-xl space-y-5" novalidate>
              <?= vipFormMarkup($form) ?>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label for="audit-name" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_1', 'Full Name *') ?></label>
                  <input id="audit-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input" maxlength="120" value="<?= vipFormValue($form, 'full_name') ?>">
                  <?= vipFormError($form, 'full_name') ?>
                </div>
                <div>
                  <label for="audit-business" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_2', 'Business Name *') ?></label>
                  <input id="audit-business" name="business_name" type="text" required placeholder="Company or brand name" class="vip-input" maxlength="160" value="<?= vipFormValue($form, 'business_name') ?>">
                  <?= vipFormError($form, 'business_name') ?>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label for="audit-url" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_3', 'Website URL') ?></label>
                  <input id="audit-url" name="website_url" type="url" placeholder="https://yourbusiness.com" class="vip-input" maxlength="500" value="<?= vipFormValue($form, 'website_url') ?>">
                  <?= vipFormError($form, 'website_url') ?>
                </div>
                <div>
                  <label for="audit-email" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_4', 'Email Address *') ?></label>
                  <input id="audit-email" name="email" type="email" required placeholder="you@company.com" class="vip-input" maxlength="254" value="<?= vipFormValue($form, 'email') ?>">
                  <?= vipFormError($form, 'email') ?>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label for="audit-phone" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_5', 'Phone / WhatsApp *') ?></label>
                  <div class="phone-field-group">
                    <div class="phone-code-wrap">
                      <select name="country_code" aria-label="Country code" data-custom-select data-phone-select="true" data-searchable="true"><?= sitePhoneOptions($form['options']['selects']['country_code'], $basePath, $form['values']['country_code'] ?? null) ?></select>
                    </div>
                    <input id="audit-phone" name="phone" type="tel" required placeholder="Phone number" class="vip-input" maxlength="40" value="<?= vipFormValue($form, 'phone') ?>">
                  </div>
                  <?= vipFormError($form, 'country_code') ?>
                  <?= vipFormError($form, 'phone') ?>
                </div>
                <div>
                  <label for="audit-service" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_6', 'Interested Service *') ?></label>
                  <select id="audit-service" name="service" required data-custom-select data-searchable="true" data-placeholder="Select a service..."><?= siteFormOptions($form['options']['selects']['service'], $form['values']['service'] ?? null) ?></select>
                  <?= vipFormError($form, 'service') ?>
                </div>
              </div>

              <div>
                <label for="audit-notes" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_7', 'Business Requirements') ?></label>
                <textarea id="audit-notes" name="requirements" rows="3" placeholder="Tell us about your goals, target market, and timeline..." class="vip-textarea" maxlength="5000"><?= vipFormValue($form, 'requirements') ?></textarea><?= vipFormError($form, 'requirements') ?>
              </div>

              <button type="submit" class="btn-primary w-full justify-center">
                <span><?= siteCopy($copy, 'text_4', 'Request Free Consultation') ?></span>
                <i data-lucide="send" class="w-4 h-4"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
