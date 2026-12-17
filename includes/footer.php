<?php
$basePath = isset($basePath) ? $basePath : '';
?>
  </main>

  <!-- Premium Footer -->
  <footer class="bg-brand-black text-white pt-16 lg:pt-20 pb-24 lg:pb-10 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-16 border-b border-gray-800">
        <div class="lg:col-span-4 space-y-5">
          <a href="<?php echo $basePath; ?>index.php" class="inline-flex items-center gap-3">
            <img src="<?php echo assetUrl('assets/images/logos/company-logo.jpg', $basePath); ?>" alt="VIP Digital Hub" width="44" height="44" class="w-11 h-11 rounded-full object-cover bg-white border-2 border-brand-orange">
            <span class="font-display font-bold text-2xl tracking-tight">VipDigital<span class="text-brand-gradient">Hub</span></span>
          </a>
          <p class="text-sm text-gray-300 leading-relaxed max-w-sm">
            An India-based digital marketing, creative, and technology agency partnering with ambitious businesses in India and worldwide.
          </p>
          <div class="flex items-center gap-3 pt-1">
            <a href="https://www.facebook.com/vipdigitalhub/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-300 hover:text-white hover:border-brand-orange transition-colors">
              <i data-lucide="facebook" class="w-4 h-4"></i>
            </a>
            <a href="https://www.instagram.com/vipdigitalhub/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-300 hover:text-white hover:border-brand-orange transition-colors">
              <i data-lucide="instagram" class="w-4 h-4"></i>
            </a>
            <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-300 hover:text-white hover:border-brand-orange transition-colors">
              <i data-lucide="message-circle" class="w-4 h-4"></i>
            </a>
          </div>
        </div>

        <div class="lg:col-span-3">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-5">Core Services</p>
          <ul class="space-y-2.5 text-sm text-gray-300">
            <li><a href="<?php echo $basePath; ?>services/performance-marketing.php" class="hover:text-brand-orange transition-colors">Performance Marketing</a></li>
            <li><a href="<?php echo $basePath; ?>services/meta-ads.php" class="hover:text-brand-orange transition-colors">Meta Ads &amp; Social Media</a></li>
            <li><a href="<?php echo $basePath; ?>services/google-ads.php" class="hover:text-brand-orange transition-colors">Google Ads &amp; Lead Gen</a></li>
            <li><a href="<?php echo $basePath; ?>services/seo.php" class="hover:text-brand-orange transition-colors">Search Engine Optimization</a></li>
            <li><a href="<?php echo $basePath; ?>services/web-development.php" class="hover:text-brand-orange transition-colors">Website &amp; Web App Dev</a></li>
            <li><a href="<?php echo $basePath; ?>services/ecommerce-development.php" class="hover:text-brand-orange transition-colors">E-commerce &amp; Android Apps</a></li>
            <li><a href="<?php echo $basePath; ?>services/branding.php" class="hover:text-brand-orange transition-colors">Branding &amp; Graphic Design</a></li>
          </ul>
        </div>

        <div class="lg:col-span-2">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-5">Explore</p>
          <ul class="space-y-2.5 text-sm text-gray-300">
            <li><a href="<?php echo $basePath; ?>about.php" class="hover:text-brand-orange transition-colors">About Us</a></li>
            <li><a href="<?php echo $basePath; ?>industries/index.php" class="hover:text-brand-orange transition-colors">Industries</a></li>
            <li><a href="<?php echo $basePath; ?>portfolio/index.php" class="hover:text-brand-orange transition-colors">Our Work</a></li>
            <li><a href="<?php echo $basePath; ?>case-studies/index.php" class="hover:text-brand-orange transition-colors">Case Studies</a></li>
            <li><a href="<?php echo $basePath; ?>blog/index.php" class="hover:text-brand-orange transition-colors">Insights &amp; Blog</a></li>
            <li><a href="<?php echo $basePath; ?>consultation.php" class="hover:text-brand-orange transition-colors">Free Consultation</a></li>
            <li><a href="<?php echo $basePath; ?>start-project.php" class="hover:text-brand-orange transition-colors">Start a Project</a></li>
          </ul>
        </div>

        <div class="lg:col-span-3 space-y-4">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-5">Verified Contact</p>
          <div class="space-y-3 text-sm text-gray-300">
            <a href="tel:+917000153244" class="flex items-start gap-3 hover:text-white">
              <i data-lucide="phone" class="w-4 h-4 text-brand-orange shrink-0 mt-0.5"></i>
              <span>+91 7000153244</span>
            </a>
            <a href="mailto:vipdigitalhub@gmail.com" class="flex items-start gap-3 hover:text-white">
              <i data-lucide="mail" class="w-4 h-4 text-brand-orange shrink-0 mt-0.5"></i>
              <span>vipdigitalhub@gmail.com</span>
            </a>
            <div class="flex items-start gap-3">
              <i data-lucide="map-pin" class="w-4 h-4 text-brand-orange shrink-0 mt-0.5"></i>
              <span class="leading-relaxed">Front of Petrol Pump, House No. 2, Shravan Kanta, NZM Bypass Road, Estate, Bhopal, Madhya Pradesh 462021, India</span>
            </div>
          </div>
        </div>
      </div>

      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
        <p>&copy; <span id="current-year"><?php echo date('Y'); ?></span> VIP Digital Hub. All rights reserved.</p>
        <div class="flex flex-wrap items-center gap-6">
          <a href="<?php echo $basePath; ?>privacy-policy.php" class="hover:text-white">Privacy Policy</a>
          <a href="<?php echo $basePath; ?>terms-and-conditions.php" class="hover:text-white">Terms &amp; Conditions</a>
          <a href="<?php echo $basePath; ?>contact.php" class="hover:text-white">Contact</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating Contact Options (Compact Mobile + Safe Area Insets, Desktop Unchanged) -->
  <div class="floating-cta-stack fixed z-40 flex flex-col items-end gap-2 lg:gap-2.5">
    <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="cta-wa-btn flex items-center justify-center gap-2.5 bg-brand-charcoal text-white border border-gray-700 hover:border-brand-orange w-11 h-11 lg:w-auto lg:h-auto lg:px-4 lg:py-2.5 rounded-full shadow-xl relative">
      <span class="absolute -top-0.5 -right-0.5 lg:static flex h-2.5 w-2.5 shrink-0">
        <span class="wa-dot-ring absolute inset-0 rounded-full bg-green-400"></span>
        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400"></span>
      </span>
      <span class="text-xs font-display font-semibold hidden lg:inline">WhatsApp</span>
      <i data-lucide="message-circle" class="cta-wa-icon w-5 h-5 lg:w-4 lg:h-4 text-brand-orange"></i>
    </a>
    <a href="<?php echo $basePath; ?>consultation.php" aria-label="Book Strategy Call" class="cta-consult-btn relative flex items-center gap-1.5 lg:gap-2 bg-brand-gradient text-white px-3.5 py-2 lg:px-4 lg:py-2.5 rounded-full shadow-brand-glow">
      <span class="absolute inset-0 rounded-full overflow-hidden pointer-events-none" aria-hidden="true"><span class="cta-sheen"></span></span>
      <i data-lucide="calendar" class="cta-cal-icon w-4 h-4 relative z-10"></i>
      <span class="text-xs font-display font-semibold relative z-10"><span class="hidden sm:inline">Free </span>Consultation</span>
    </a>
  </div>

  <!-- Local Vendor & App Scripts (Zero CDN, Automatic filemtime Cache Busting) -->
  <script src="<?php echo assetUrl('assets/js/vendor/jquery.min.js', $basePath); ?>" defer></script>
  <script src="<?php echo assetUrl('assets/js/vendor/gsap.min.js', $basePath); ?>" defer></script>
  <script src="<?php echo assetUrl('assets/js/vendor/lucide.min.js', $basePath); ?>" defer></script>
  <script src="<?php echo assetUrl('assets/js/main.js', $basePath); ?>" defer></script>
</body>
</html>
