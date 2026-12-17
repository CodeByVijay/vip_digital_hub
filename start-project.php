<?php
$basePath = '';
$pageTitle = 'Start a Project — VIP Digital Hub';
$pageDescription = 'Build your digital marketing, website, or mobile app project brief with VIP Digital Hub.';
$canonicalUrl = 'https://vipdigitalhub.com/start-project.php';
$activeNav = '';
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href=\"index.php\" class="hover:text-white">Home</a> / <span class="text-white">Start a Project</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Start a Project</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Build Your Project Brief in 4 Quick Steps.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Select your required services, industry, target country, and preferred budget currency (INR, USD, GBP, AED).</p>
      </div>
    </section>
    <section class="py-20 bg-brand-offwhite">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="project-wizard" class="bg-white p-8 sm:p-10 rounded-3xl border border-gray-200 shadow-xl">
          <!-- Step Indicators -->
          <div class="grid grid-cols-4 gap-2 mb-8">
            <div data-step-indicator="1" class="text-center py-2 rounded-full border text-xs font-display font-semibold bg-brand-orange text-white border-brand-orange">01 Services</div>
            <div data-step-indicator="2" class="text-center py-2 rounded-full border text-xs font-display font-semibold bg-white text-gray-500 border-gray-200">02 Market</div>
            <div data-step-indicator="3" class="text-center py-2 rounded-full border text-xs font-display font-semibold bg-white text-gray-500 border-gray-200">03 Budget</div>
            <div data-step-indicator="4" class="text-center py-2 rounded-full border text-xs font-display font-semibold bg-white text-gray-500 border-gray-200">04 Contact</div>
          </div>

          <form data-validate-form novalidate>
            <!-- Step 1 -->
            <div data-wizard-step="1" class="space-y-5">
              <h2 class="font-display text-2xl font-bold">Which services do you need?</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer"><input type="checkbox" class="accent-brand-orange"><span>Performance Marketing / Ads</span></label>
                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer"><input type="checkbox" class="accent-brand-orange"><span>Social Media Marketing</span></label>
                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer"><input type="checkbox" class="accent-brand-orange"><span>Search Engine Optimization</span></label>
                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer"><input type="checkbox" class="accent-brand-orange"><span>Website Design &amp; Dev</span></label>
                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer"><input type="checkbox" class="accent-brand-orange"><span>E-commerce Development</span></label>
                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 cursor-pointer"><input type="checkbox" class="accent-brand-orange"><span>Android App / Branding</span></label>
              </div>
              <div class="flex justify-end pt-3"><button type="button" data-wizard-next class="btn-primary">Next Step</button></div>
            </div>

            <!-- Step 2 -->
            <div data-wizard-step="2" class="hidden space-y-5">
              <h2 class="font-display text-2xl font-bold">Industry &amp; Target Country</h2>
              <div>
                <label for="wiz-ind" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Business Industry</label>
                <select id="wiz-ind" name="industry" data-custom-select data-searchable="true">
                  <option value="Real Estate">Real Estate</option><option value="Healthcare">Healthcare</option><option value="E-commerce &amp; Retail">E-commerce &amp; Retail</option><option value="Education">Education</option><option value="Hospitality">Hospitality</option><option value="Startups &amp; B2B">Startups &amp; B2B</option><option value="Manufacturing / Local Business">Manufacturing / Local Business</option>
                </select>
              </div>
              <div>
                <label for="wiz-country" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Primary Target Country</label>
                <select id="wiz-country" name="target_country" data-custom-select data-searchable="true">
                  <option value="India" data-flag="<?php echo assetUrl('assets/images/flags/in.svg', $basePath); ?>" selected>India</option>
                  <option value="United States (USA)" data-flag="<?php echo assetUrl('assets/images/flags/us.svg', $basePath); ?>">United States (USA)</option>
                  <option value="United Kingdom (UK)" data-flag="<?php echo assetUrl('assets/images/flags/gb.svg', $basePath); ?>">United Kingdom (UK)</option>
                  <option value="United Arab Emirates (UAE)" data-flag="<?php echo assetUrl('assets/images/flags/ae.svg', $basePath); ?>">United Arab Emirates (UAE)</option>
                  <option value="Canada" data-flag="<?php echo assetUrl('assets/images/flags/ca.svg', $basePath); ?>">Canada</option>
                  <option value="Australia" data-flag="<?php echo assetUrl('assets/images/flags/au.svg', $basePath); ?>">Australia</option>
                  <option value="Global / Multiple Markets">Global / Multiple Markets</option>
                </select>
              </div>
              <div class="flex justify-between pt-3">
                <button type="button" data-wizard-prev class="btn-outline-dark">Back</button>
                <button type="button" data-wizard-next class="btn-primary">Next Step</button>
              </div>
            </div>

            <!-- Step 3 -->
            <div data-wizard-step="3" class="hidden space-y-5">
              <h2 class="font-display text-2xl font-bold">Preferred Currency &amp; Budget</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label for="wizard-currency" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Currency</label>
                  <select id="wizard-currency" name="currency" data-custom-select>
                    <option value="INR">INR (₹)</option><option value="USD">USD ($)</option><option value="GBP">GBP (£)</option><option value="AED">AED (د.إ)</option>
                  </select>
                </div>
                <div>
                  <label for="wizard-budget" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Estimated Budget Range</label>
                  <select id="wizard-budget" name="budget_range" data-custom-select>
                    <option value="₹25,000 – ₹50,000">₹25,000 – ₹50,000</option><option value="₹50,000 – ₹1,50,000">₹50,000 – ₹1,50,000</option><option value="₹1,50,000 – ₹5,00,000">₹1,50,000 – ₹5,00,000</option><option value="₹5,00,000+">₹5,00,000+</option>
                  </select>
                </div>
              </div>
              <div>
                <label for="wiz-brief" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Project Requirements</label>
                <textarea id="wiz-brief" name="requirements" rows="3" placeholder="Share your goals, timeline, and any reference links..." class="vip-textarea"></textarea>
              </div>
              <div class="flex justify-between pt-3">
                <button type="button" data-wizard-prev class="btn-outline-dark">Back</button>
                <button type="button" data-wizard-next class="btn-primary">Next Step</button>
              </div>
            </div>

            <!-- Step 4 -->
            <div data-wizard-step="4" class="hidden space-y-5">
              <h2 class="font-display text-2xl font-bold">Your Contact Details</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label for="wiz-name" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Full Name *</label><input id="wiz-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
                <div><label for="wiz-email" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Email *</label><input id="wiz-email" name="email" type="email" required placeholder="you@company.com" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
              </div>
              <div>
                <label for="wiz-phone" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Phone / WhatsApp *</label>
                <div class="phone-field-group">
                  <div class="phone-code-wrap">
                    <select name="country_code" aria-label="Country code" data-custom-select data-searchable="true">
                      <option value="+91" data-flag="<?php echo assetUrl('assets/images/flags/in.svg', $basePath); ?>" data-search="india +91 in" selected>+91 India</option>
                      <option value="+1" data-flag="<?php echo assetUrl('assets/images/flags/us.svg', $basePath); ?>" data-search="united states usa +1 us">+1 USA</option>
                      <option value="+44" data-flag="<?php echo assetUrl('assets/images/flags/gb.svg', $basePath); ?>" data-search="united kingdom uk +44 gb">+44 UK</option>
                      <option value="+971" data-flag="<?php echo assetUrl('assets/images/flags/ae.svg', $basePath); ?>" data-search="uae dubai +971 ae">+971 UAE</option>
                      <option value="+1-CA" data-flag="<?php echo assetUrl('assets/images/flags/ca.svg', $basePath); ?>" data-search="canada +1 ca">+1 Canada</option>
                      <option value="+61" data-flag="<?php echo assetUrl('assets/images/flags/au.svg', $basePath); ?>" data-search="australia +61 au">+61 Australia</option>
                    </select>
                  </div>
                  <input id="wiz-phone" name="phone" type="tel" required placeholder="7000153244" class="vip-input">
                </div>
                <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
              </div>
              <div data-form-status class="hidden p-4 rounded-xl border text-xs leading-relaxed"></div>
              <div class="flex justify-between pt-3">
                <button type="button" data-wizard-prev class="btn-outline-dark">Back</button>
                <button type="submit" class="btn-primary">Submit Project Brief</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
