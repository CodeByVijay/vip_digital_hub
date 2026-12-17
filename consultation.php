<?php
$basePath = '';
$pageTitle = 'Free Consultation — VIP Digital Hub';
$pageDescription = 'Book a free 1-on-1 digital growth strategy consultation with VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/consultation.php';
$activeNav = '';
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href=\"index.php\" class="hover:text-white">Home</a> / <span class="text-white">Free Consultation</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Free Strategy Consultation</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Book a 1-on-1 Digital Growth Consultation.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Get actionable recommendations on your website UX, paid ads, SEO, and conversion strategy—tailored to your business and market.</p>
      </div>
    </section>
    <section class="py-20 bg-brand-offwhite">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form data-validate-form class="bg-white p-8 sm:p-10 rounded-3xl border border-gray-200 shadow-xl space-y-5" novalidate>
          <h2 class="font-display text-2xl font-bold">Request Your Consultation</h2>
          <p class="text-sm text-gray-600">Share your website and goals. We review every request manually and reply within one business day.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div><label for="con-name" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Full Name *</label><input id="con-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
            <div><label for="con-biz" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Business Name *</label><input id="con-biz" name="business_name" type="text" required placeholder="Company or brand name" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div><label for="con-email" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Email *</label><input id="con-email" name="email" type="email" required placeholder="you@company.com" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
            <div>
              <label for="con-phone" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Phone / WhatsApp *</label>
              <div class="phone-field-group">
                <div class="phone-code-wrap">
                  <select name="country_code" aria-label="Country code" data-custom-select data-searchable="true">
                    <option value="+91" data-flag="<?php echo assetUrl('assets/images/flags/in.svg', $basePath); ?>" data-search="india +91 in" selected>+91 India</option>
                    <option value="+1" data-flag="<?php echo assetUrl('assets/images/flags/us.svg', $basePath); ?>" data-search="united states usa +1 us">+1 USA</option>
                    <option value="+44" data-flag="<?php echo assetUrl('assets/images/flags/gb.svg', $basePath); ?>" data-search="united kingdom uk +44 gb">+44 UK</option>
                    <option value="+971" data-flag="<?php echo assetUrl('assets/images/flags/ae.svg', $basePath); ?>" data-search="uae dubai +971 ae">+971 UAE</option>
                    <option value="+1-CA" data-flag="<?php echo assetUrl('assets/images/flags/ca.svg', $basePath); ?>" data-search="canada +1 ca">+1 Canada</option>
                    <option value="+61" data-flag="<?php echo assetUrl('assets/images/flags/au.svg', $basePath); ?>" data-search="australia +61 au">+61 Australia</option>
                    <option value="+65" data-flag="<?php echo assetUrl('assets/images/flags/sg.svg', $basePath); ?>" data-search="singapore +65 sg">+65 Singapore</option>
                    <option value="+49" data-flag="<?php echo assetUrl('assets/images/flags/de.svg', $basePath); ?>" data-search="germany +49 de">+49 Germany</option>
                  </select>
                </div>
                <input id="con-phone" name="phone" type="tel" required placeholder="7000153244" class="vip-input">
              </div>
              <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div><label for="con-url" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Website URL</label><input id="con-url" name="website_url" type="url" placeholder="https://yourbusiness.com" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
            <div>
              <label for="con-service" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Interested Service *</label>
              <select id="con-service" name="service" required data-custom-select data-searchable="true" data-placeholder="Select a service...">
                <option value="">Select a service...</option>
                <option value="Performance Marketing">Performance Marketing</option>
                <option value="Meta Ads">Meta Ads (Facebook &amp; Instagram)</option>
                <option value="Google Ads">Google Ads</option>
                <option value="SEO">Search Engine Optimization (SEO)</option>
                <option value="Social Media Marketing">Social Media Marketing</option>
                <option value="Lead Generation">Lead Generation</option>
                <option value="Website Designing">Website Designing</option>
                <option value="Web Development">Web Development</option>
                <option value="E-commerce Development">E-commerce Development</option>
                <option value="Android App Development">Android App Development</option>
                <option value="Graphic Designing">Graphic Designing</option>
                <option value="Branding">Branding &amp; Creative Services</option>
                <option value="Website Maintenance">Website Maintenance</option>
              </select>
              <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
            </div>
          </div>
          <div><label for="con-notes" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">What would you like to improve?</label><textarea id="con-notes" name="requirements" rows="4" placeholder="Tell us about your goals, target audience, and timeline..." class="vip-textarea"></textarea></div>
          <div data-form-status class="hidden p-4 rounded-xl border text-xs leading-relaxed"></div>
          <button type="submit" class="btn-primary w-full justify-center">Request Consultation</button>
        </form>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
