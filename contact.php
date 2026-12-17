<?php
$basePath = '';
$pageTitle = 'Contact Us — VIP Digital Hub';
$pageDescription = 'Contact VIP Digital Hub in Bhopal, India via phone (+91 7000153244), WhatsApp, or email (vipdigitalhub@gmail.com).';
$canonicalUrl = 'https://vipdigitalhub.com/contact.php';
$activeNav = 'contact';
include __DIR__ . '/includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href=\"index.php\" class="hover:text-white">Home</a> / <span class="text-white">Contact Us</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Contact Us</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Let's Discuss Your Digital Growth Goals.</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Reach our Bhopal studio by phone, WhatsApp, email, or the enquiry form below. We work with businesses across India and globally.</p>
      </div>
    </section>
    <section class="py-20 bg-brand-offwhite">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-5 space-y-6">
          <div class="p-7 rounded-3xl bg-brand-black text-white space-y-5">
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Direct Channels</p>
            <a href="tel:+917000153244" class="flex items-start gap-3 text-sm hover:text-brand-orange"><i data-lucide="phone" class="w-4 h-4 text-brand-orange mt-0.5"></i><span>+91 7000153244</span></a>
            <a href="mailto:vipdigitalhub@gmail.com" class="flex items-start gap-3 text-sm hover:text-brand-orange"><i data-lucide="mail" class="w-4 h-4 text-brand-orange mt-0.5"></i><span>vipdigitalhub@gmail.com</span></a>
            <div class="flex items-start gap-3 text-sm text-gray-300"><i data-lucide="map-pin" class="w-4 h-4 text-brand-orange mt-0.5 shrink-0"></i><span>Front of Petrol Pump, House No. 2, Shravan Kanta, NZM Bypass Road, Estate, Bhopal, Madhya Pradesh 462021, India</span></div>
            <div class="pt-3 flex gap-3">
              <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" class="btn-primary text-xs py-2.5 px-5">Chat on WhatsApp</a>
            </div>
          </div>
        </div>
        <div class="lg:col-span-7">
          <form data-validate-form class="bg-white p-8 rounded-3xl border border-gray-200 shadow-lg space-y-5" novalidate>
            <h2 class="font-display text-2xl font-bold">Send Us a Message</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label for="c-name" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Name *</label><input id="c-name" name="full_name" type="text" required placeholder="Your full name" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
              <div><label for="c-email" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Email *</label><input id="c-email" name="email" type="email" required placeholder="you@company.com" class="vip-input"><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
            </div>
            <div>
              <label for="c-phone" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Phone / WhatsApp *</label>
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
                <input id="c-phone" name="phone" type="tel" required placeholder="7000153244" class="vip-input">
              </div>
              <p data-error-msg class="hidden text-xs text-red-600 mt-1"></p>
            </div>
            <div><label for="c-msg" class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Message *</label><textarea id="c-msg" name="message" rows="4" required placeholder="How can we help your business?" class="vip-textarea"></textarea><p data-error-msg class="hidden text-xs text-red-600 mt-1"></p></div>
            <div data-form-status class="hidden p-4 rounded-xl border text-xs leading-relaxed"></div>
            <button type="submit" class="btn-primary w-full justify-center">Send Message</button>
          </form>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
