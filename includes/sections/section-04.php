    <!-- Section 04: Who We Are (Editorial Asymmetric Split) -->
    <section class="py-20 lg:py-28 bg-white bg-editorial-grid-light">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div class="lg:col-span-5 space-y-4" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', '01 / Who We Are') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-brand-black">
              <?= siteCopy($copy, 'heading_1', 'Strategy, Creativity & Code Under One Roof.') ?>
            </h2>
            <p class="text-sm text-gray-500 pt-2"><?= siteCopy($copy, 'copy_2', 'Headquartered in Bhopal, India · Serving India & Global Markets') ?></p>
          </div>
          <div class="lg:col-span-7 space-y-6" data-reveal>
            <p class="text-lg text-gray-800 leading-relaxed">
              <strong><?= siteCopy($copy, 'text_1', 'VIP Digital Hub') ?></strong> <?= siteCopy($copy, 'copy_3', 'is a full-service digital marketing, creative, and technology agency partnering with growth-focused businesses across India and international markets.') ?>
            </p>
            <p class="text-base text-gray-600 leading-relaxed">
              <?= siteCopy($copy, 'copy_4', 'Too many businesses struggle with disconnected vendors—one freelancer for ads, another for design, and a separate developer for the website. We unify brand positioning, high-converting web engineering, and performance media so every investment works together toward qualified enquiries.') ?>
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-4 border-t border-gray-200">
              <div class="pt-4">
                <p class="font-mono text-xs text-brand-orange mb-1">01</p>
                <p class="font-display font-bold text-base text-brand-black"><?= siteCopy($copy, 'copy_5', 'Strategy First') ?></p>
                <p class="text-sm text-gray-600 mt-1"><?= siteCopy($copy, 'copy_6', 'Audience research, offer clarity, and funnel mapping before execution.') ?></p>
              </div>
              <div class="pt-4">
                <p class="font-mono text-xs text-brand-orange mb-1">02</p>
                <p class="font-display font-bold text-base text-brand-black"><?= siteCopy($copy, 'copy_7', 'Creative Craft') ?></p>
                <p class="text-sm text-gray-600 mt-1"><?= siteCopy($copy, 'copy_8', 'Distinctive visual identities and scroll-stopping ad creatives.') ?></p>
              </div>
              <div class="pt-4">
                <p class="font-mono text-xs text-brand-orange mb-1">03</p>
                <p class="font-display font-bold text-base text-brand-black"><?= siteCopy($copy, 'copy_9', 'Clean Technology') ?></p>
                <p class="text-sm text-gray-600 mt-1"><?= siteCopy($copy, 'copy_10', 'Fast, responsive websites, e-commerce stores, and Android apps.') ?></p>
              </div>
            </div>
            <div class="pt-2">
              <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'about.php', $basePath)) ?>" class="btn-outline-dark">
                <span><?= siteCopy($copy, 'text_2', 'Discover Our Story & Approach') ?></span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
