    <!-- Section 19: Insights & Resources (Digital Publication Layout) -->
    <section class="py-16 lg:py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2"><?= siteCopy($copy, 'copy_1', '14 / Insights & Resources') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_1', 'Practical Playbooks for Digital Growth.') ?></h2>
          </div>
          <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'blog/index.php', $basePath)) ?>" class="btn-outline-dark text-sm py-2.5 px-5 shrink-0">Explore All Insights <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
<?php if (siteDb()): ?>
          <?php $posts = siteRecords('post','home'); $featured = array_shift($posts); ?>
          <?php if ($featured): $postCopy = json_decode($featured['extra'] ?? '',true) ?: []; $featuredImage = ($postCopy['home_image'] ?? '') ?: $featured['image']; ?>
          <article class="lg:col-span-7 agency-card rounded-3xl overflow-hidden border border-gray-200 bg-brand-offwhite flex flex-col justify-between" data-reveal>
            <?php if ($featuredImage): ?><div class="portfolio-img-wrap"><img src="<?= siteEscape(siteImage($featuredImage,$basePath)) ?>" alt="" class="w-full h-64 sm:h-72 object-cover" loading="lazy"></div><?php endif; ?>
            <div class="p-7 sm:p-8 space-y-3">
              <span class="inline-block px-3 py-1 rounded-full bg-white border border-gray-200 font-mono text-xs uppercase text-brand-orange">Featured &middot; <?= siteEscape($featured['category_title'] ?? $featured['category']) ?></span>
              <h3 class="font-display text-2xl sm:text-3xl font-bold leading-snug text-brand-black"><?= siteEscape(($postCopy['home_title'] ?? '') ?: $featured['title']) ?></h3>
              <p class="text-sm text-gray-600 leading-relaxed"><?= siteEscape(($postCopy['home_excerpt'] ?? '') ?: $featured['excerpt']) ?></p>
              <a class="editorial-link text-xs font-display font-semibold text-brand-orange" href="<?= siteEscape(siteRecordUrl($featured,$basePath)) ?>">Read Full Article <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
            </div>
          </article>
          <?php endif; ?>
          <div class="lg:col-span-5 flex flex-col justify-between divide-y divide-gray-200 border-y border-gray-200" data-reveal>
          <?php foreach ($posts as $post): $postCopy = json_decode($post['extra'] ?? '',true) ?: []; ?>
            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange"><?= siteEscape($post['category_title'] ?? $post['category']) ?></span>
              <h3 class="font-display text-xl font-bold text-brand-black"><?= siteEscape(($postCopy['home_title'] ?? '') ?: $post['title']) ?></h3>
              <p class="text-xs text-gray-600 leading-relaxed"><?= siteEscape(($postCopy['home_excerpt'] ?? '') ?: $post['excerpt']) ?></p>
              <a class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max" href="<?= siteEscape(siteRecordUrl($post,$basePath)) ?>">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>
          <?php endforeach; ?>
          </div>
<?php else: ?>
          <!-- Featured Publication Article -->
          <article class="lg:col-span-7 agency-card rounded-3xl overflow-hidden border border-gray-200 bg-brand-offwhite flex flex-col justify-between" data-reveal>
            <div class="portfolio-img-wrap">
              <img src="<?= siteEscape(siteImage($copy['image_1'] ?? 'assets/images/portfolio-realestate.webp', $basePath)) ?>" alt="Meta Ads Creative Strategy Guide" width="1152" height="864" loading="lazy" class="w-full h-64 sm:h-72 object-cover">
            </div>
            <div class="p-7 sm:p-8 space-y-3">
              <span class="inline-block px-3 py-1 rounded-full bg-white border border-gray-200 font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_1', 'Featured · Performance Marketing') ?></span>
              <h3 class="font-display text-2xl sm:text-3xl font-bold leading-snug text-brand-black"><?= siteCopy($copy, 'heading_2', 'Why Creative Strategy Is the Real Lever in Meta Ads Today') ?></h3>
              <p class="text-sm text-gray-600 leading-relaxed"><?= siteCopy($copy, 'copy_2', 'Audience targeting has become increasingly automated. Learn how modern brands structure 3-angle creative testing to lower customer acquisition costs.') ?></p>
              <div class="pt-2">
                <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'blog/blog-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-orange">Read Full Article <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
              </div>
            </div>
          </article>

          <!-- Supporting Compact Editorial List -->
          <div class="lg:col-span-5 flex flex-col justify-between divide-y divide-gray-200 border-y border-gray-200" data-reveal>
            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_2', 'SEO & Organic Growth') ?></span>
              <h3 class="font-display text-xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_3', 'Technical SEO Foundations Every Business Website Needs') ?></h3>
              <p class="text-xs text-gray-600 leading-relaxed"><?= siteCopy($copy, 'copy_3', 'Crawlability, Core Web Vitals, and schema fundamentals that support sustainable search visibility.') ?></p>
              <a href="<?= siteEscape(siteUrl($copy['link_3'] ?? 'blog/blog-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>

            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_3', 'Web Design & UX') ?></span>
              <h3 class="font-display text-xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_4', 'What Separates a Brochure Site From a Conversion Engine') ?></h3>
              <p class="text-xs text-gray-600 leading-relaxed"><?= siteCopy($copy, 'copy_4', 'How visual hierarchy, clarity, and frictionless CTAs turn visitors into qualified enquiries.') ?></p>
              <a href="<?= siteEscape(siteUrl($copy['link_4'] ?? 'blog/blog-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>

            <article class="py-5 flex flex-col justify-between gap-2">
              <span class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'text_4', 'Paid Media Strategy') ?></span>
              <h3 class="font-display text-xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_5', 'Google Ads vs. Meta Ads: Allocating Your Marketing Budget') ?></h3>
              <p class="text-xs text-gray-600 leading-relaxed"><?= siteCopy($copy, 'copy_5', 'When to capture existing demand on Google Search vs. generating demand on Instagram and Facebook.') ?></p>
              <a href="<?= siteEscape(siteUrl($copy['link_5'] ?? 'blog/blog-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black mt-1 w-max">Read Guide <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-brand-orange"></i></a>
            </article>
          </div>
<?php endif; ?>
        </div>
      </div>
    </section>
