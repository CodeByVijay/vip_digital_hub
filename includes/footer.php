<?php
$basePath = isset($basePath) ? $basePath : '';
?>
  </main>

  <!-- Premium Footer -->
  <footer class="bg-brand-black text-white pt-12 pb-20 sm:pt-16 lg:pt-20 lg:pb-10 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 sm:gap-12 sm:pb-16 border-b border-gray-800">
        <div class="lg:col-span-4 space-y-5">
          <a href="<?= siteEscape(siteUrl('index.php', $basePath)) ?>" class="inline-flex items-center gap-3">
            <img src="<?php echo siteEscape(siteImage(siteSetting('logo','assets/images/logos/company-logo.jpg'), $basePath)); ?>" alt="VIP Digital Hub" width="44" height="44" class="w-11 h-11 rounded-full object-contain p-0.5 bg-white border-2 border-brand-orange">
            <span class="font-display font-bold text-2xl tracking-tight"><?= siteEscape(siteSetting('brand_wordmark','VipDigital')) ?><span class="text-brand-gradient"><?= siteEscape(siteSetting('brand_suffix','Hub')) ?></span></span>
          </a>
          <p class="text-sm text-gray-300 leading-relaxed max-w-sm">
            <?= siteEscape(siteSetting('company_description','An India-based digital marketing, creative, and technology agency partnering with ambitious businesses in India and worldwide.')) ?>
          </p>
          <?php
          $footerSocials = [
              'facebook' => ['Facebook', 'https://www.facebook.com/vipdigitalhub/'],
              'instagram' => ['Instagram', 'https://www.instagram.com/vipdigitalhub/'],
              'whatsapp' => ['WhatsApp', 'https://wa.me/917000153244'],
              'linkedin' => ['LinkedIn', ''],
              'youtube' => ['YouTube', ''],
          ];
          $activeFooterSocials = [];
          foreach ($footerSocials as $network => [$label, $fallback]) {
              $url = siteSetting($network, $fallback);
              if ($url !== '' && siteValidUrl($url)) {
                  $activeFooterSocials[$network] = [$label, $url];
              }
          }
          if ($activeFooterSocials): ?>
          <div class="flex flex-wrap items-center gap-3 pt-1">
            <?php foreach ($activeFooterSocials as $network => [$label, $url]): ?>
            <a href="<?= siteEscape($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= siteEscape($label) ?>" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center shrink-0 hover:border-brand-orange transition-colors">
              <?= siteSocialIcon($network, 'w-4 h-4', true) ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <div class="lg:col-span-3">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-5"><?= siteEscape(siteSetting('footer_services','Core Services')) ?></p>
          <ul class="space-y-2.5 text-sm text-gray-300">
            <?php if (siteDb()): foreach(siteLinks('footer-services') as $link): ?><li><a <?= siteLinkAttributes($link,$basePath) ?> class="hover:text-brand-orange transition-colors"><?= siteEscape($link['label']) ?></a></li><?php endforeach; else: ?><li><a href="<?php echo $basePath; ?>services/performance-marketing" class="hover:text-brand-orange transition-colors">Performance Marketing</a></li>
            <li><a href="<?php echo $basePath; ?>services/meta-ads" class="hover:text-brand-orange transition-colors">Meta Ads &amp; Social Media</a></li>
            <li><a href="<?php echo $basePath; ?>services/google-ads" class="hover:text-brand-orange transition-colors">Google Ads &amp; Lead Gen</a></li>
            <li><a href="<?php echo $basePath; ?>services/seo" class="hover:text-brand-orange transition-colors">Search Engine Optimization</a></li>
            <li><a href="<?php echo $basePath; ?>services/web-development" class="hover:text-brand-orange transition-colors">Website &amp; Web App Dev</a></li>
            <li><a href="<?php echo $basePath; ?>services/ecommerce-development" class="hover:text-brand-orange transition-colors">E-commerce &amp; Android Apps</a></li>
            <li><a href="<?php echo $basePath; ?>services/branding" class="hover:text-brand-orange transition-colors">Branding &amp; Graphic Design</a></li>
          <?php endif; ?>
          </ul>
        </div>

        <div class="lg:col-span-2">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-5"><?= siteEscape(siteSetting('footer_explore','Explore')) ?></p>
          <ul class="space-y-2.5 text-sm text-gray-300">
            <?php if (siteDb()): foreach(siteLinks('footer-explore') as $link): ?><li><a <?= siteLinkAttributes($link,$basePath) ?> class="hover:text-brand-orange transition-colors"><?= siteEscape($link['label']) ?></a></li><?php endforeach; else: ?><li><a href="<?php echo $basePath; ?>about" class="hover:text-brand-orange transition-colors">About Us</a></li>
            <li><a href="<?php echo $basePath; ?>industries" class="hover:text-brand-orange transition-colors">Industries</a></li>
            <li><a href="<?php echo $basePath; ?>portfolio" class="hover:text-brand-orange transition-colors">Our Work</a></li>
            <li><a href="<?php echo $basePath; ?>case-studies" class="hover:text-brand-orange transition-colors">Case Studies</a></li>
            <li><a href="<?php echo $basePath; ?>blog" class="hover:text-brand-orange transition-colors">Insights &amp; Blog</a></li>
            <li><a href="<?php echo $basePath; ?>consultation" class="hover:text-brand-orange transition-colors">Free Consultation</a></li>
            <li><a href="<?php echo $basePath; ?>start-project" class="hover:text-brand-orange transition-colors">Start a Project</a></li>
          <?php endif; ?>
          </ul>
        </div>

        <div class="lg:col-span-3 space-y-4">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-5"><?= siteEscape(siteSetting('footer_contact','Contact Us')) ?></p>
          <div class="space-y-3 text-sm text-gray-300">
            <a href="tel:<?= siteEscape(preg_replace('/[^+0-9]/','',siteSetting('phone','+91 7000153244'))) ?>" class="flex items-start gap-3 hover:text-white">
              <i data-lucide="phone" class="vip-contact-icon w-4 h-4 text-brand-orange shrink-0"></i>
              <span><?= siteEscape(siteSetting('phone','+91 7000153244')) ?></span>
            </a>
            <a href="mailto:<?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?>" class="flex items-start gap-3 hover:text-white">
              <i data-lucide="mail" class="vip-contact-icon w-4 h-4 text-brand-orange shrink-0"></i>
              <span><?= siteEscape(siteSetting('email','vipdigitalhub@gmail.com')) ?></span>
            </a>
            <div class="flex items-start gap-3">
              <i data-lucide="map-pin" class="vip-contact-icon w-4 h-4 text-brand-orange shrink-0"></i>
              <span class="leading-relaxed"><?= siteEscape(siteSetting('address','Front of Petrol Pump, House No. 2, Shravan Kanta, NZM Bypass Road, Estate, Bhopal, Madhya Pradesh 462021, India')) ?></span>
            </div>
          </div>
        </div>
      </div>

      <div class="pt-6 sm:pt-8 flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-4 text-xs text-gray-500">
        <p class="text-center sm:text-left">&copy; <span id="current-year"><?php echo date('Y'); ?></span> <?= siteEscape(siteSetting('footer_copyright','VIP Digital Hub. All rights reserved.')) ?></p>
        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-x-4 gap-y-2 sm:gap-6">
          <?php if (siteDb()): foreach(siteLinks('footer-legal') as $link): ?><a <?= siteLinkAttributes($link,$basePath) ?> class="hover:text-white"><?= siteEscape($link['label']) ?></a><?php endforeach; else: ?>
          <a href="<?php echo $basePath; ?>privacy-policy" class="hover:text-white">Privacy Policy</a>
          <a href="<?php echo $basePath; ?>terms-and-conditions" class="hover:text-white">Terms &amp; Conditions</a>
          <a href="<?php echo $basePath; ?>contact" class="hover:text-white">Contact</a>
          <?php endif; ?>
          <button type="button" class="hover:text-white" data-cookie-preferences>Cookie Preferences</button>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating Contact Options (Compact Mobile + Safe Area Insets, Desktop Unchanged) -->
  <div class="floating-cta-stack fixed z-40 flex flex-col items-end gap-2 lg:gap-2.5">
    <?php $waUrl = siteSetting('whatsapp','https://wa.me/917000153244'); if ($waUrl !== '' && siteValidUrl($waUrl)): ?>
    <a href="<?= siteEscape($waUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="cta-wa-btn flex items-center justify-center gap-2.5 bg-brand-charcoal text-white border border-gray-700 hover:border-brand-orange w-11 h-11 lg:w-auto lg:h-auto lg:px-4 lg:py-2.5 rounded-full shadow-xl relative">
      <span class="absolute -top-0.5 -right-0.5 lg:static flex h-2.5 w-2.5 shrink-0">
        <span class="wa-dot-ring absolute inset-0 rounded-full bg-green-400"></span>
        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400"></span>
      </span>
      <span class="text-xs font-display font-semibold hidden lg:inline">WhatsApp</span>
      <span class="inline-flex items-center justify-center w-6 h-6 lg:w-5 lg:h-5 rounded-full text-white shrink-0" style="background-color:#25D366">
        <?= siteSocialIcon('whatsapp', 'w-3.5 h-3.5') ?>
      </span>
    </a>
    <?php endif; ?>
    <a href="<?php echo $basePath; ?>consultation" aria-label="Book Strategy Call" class="cta-consult-btn relative flex items-center gap-1.5 lg:gap-2 bg-brand-gradient text-white px-3.5 py-2 lg:px-4 lg:py-2.5 rounded-full shadow-brand-glow">
      <span class="absolute inset-0 rounded-full overflow-hidden pointer-events-none" aria-hidden="true"><span class="cta-sheen"></span></span>
      <i data-lucide="calendar" class="cta-cal-icon w-4 h-4 relative z-10"></i>
      <span class="text-xs font-display font-semibold relative z-10"><span class="hidden sm:inline">Free </span>Consultation</span>
    </a>
  </div>

  <?php include __DIR__ . '/cookie-consent.php'; ?>
  <script src="<?= assetUrl('assets/js/tracking.js', $basePath) ?>" defer></script>

  <!-- Local Vendor & App Scripts (Zero CDN, Automatic filemtime Cache Busting) -->
  <script src="<?php echo assetUrl('assets/js/vendor/jquery.min.js', $basePath); ?>" defer></script>
  <script src="<?php echo assetUrl('assets/js/vendor/gsap.min.js', $basePath); ?>" defer></script>
  <script src="<?php echo assetUrl('assets/js/vendor/lucide.min.js', $basePath); ?>" defer></script>
  <script src="<?php echo assetUrl('assets/js/main.js', $basePath); ?>" defer></script>
</body>
</html>
