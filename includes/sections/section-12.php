    <!-- Section 12: Selected Work & Portfolio (Asymmetric Editorial Gallery) -->
    <section id="portfolio-section" data-continuous-section class="py-16 lg:py-24 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-reveal>
          <div>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-2"><?= siteCopy($copy, 'copy_1', '09 / Selected Work') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_1', 'Editorial Portfolio & Concept Showcases.') ?></h2>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <button type="button" data-portfolio-filter="all" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-brand-black text-white border-brand-black transition-colors"><?= siteCopy($copy, 'button_1', 'All') ?></button>
            <button type="button" data-portfolio-filter="web" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-transparent text-brand-black border-gray-300 transition-colors"><?= siteCopy($copy, 'button_2', 'Web & Apps') ?></button>
            <button type="button" data-portfolio-filter="branding" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-transparent text-brand-black border-gray-300 transition-colors"><?= siteCopy($copy, 'button_3', 'Branding') ?></button>
            <button type="button" data-portfolio-filter="social" class="px-4 py-2 rounded-full text-xs font-display font-semibold border bg-transparent text-brand-black border-gray-300 transition-colors"><?= siteCopy($copy, 'button_4', 'Social & Ads') ?></button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
<?php if (siteDb()): ?>
          <?php $projects = array_slice(siteRecords('project','home'),0,max(1,min(50,(int)siteSetting('portfolio_limit','4')))); ?>
          <?php foreach ($projects as $position => $project): ?>
            <?php $wide = $position % 4 === 0 || $position % 4 === 3;
            $projectUrl = siteEscape(siteRecordUrl($project,$basePath));
            $projectCopy = json_decode($project['extra'] ?? '',true) ?: [];
            $projectCategory = !empty($projectCopy['home_label'])
                ? preg_replace('~^\d+ / | *· *(Concept Showcase|Client Project)$~u','',$projectCopy['home_label'])
                : $project['category'];
            $filter = $project['slug'] === 'solis-pavilion' ? 'branding' : ($project['slug'] === 'veloce' ? 'social' : (stripos($project['category'],'branding') !== false ? 'branding' : (stripos($project['category'],'social') !== false ? 'social' : 'web'))); ?>
            <article data-portfolio-item="<?= $filter ?>" class="gallery-card <?= $wide ? 'lg:col-span-7' : 'lg:col-span-5' ?> space-y-4">
              <?php if ($project['image']): ?>
                <a href="<?= $projectUrl ?>" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
                   <img src="<?= siteEscape(siteImage($project['image'],$basePath)) ?>" alt="<?= siteEscape($project['title']) ?>" width="1152" height="864" loading="lazy" class="gallery-img <?= $position === 0 ? 'gallery-featured-img' : '' ?> w-full <?= $position % 4 < 2 ? 'h-72 sm:h-96' : 'h-64 sm:h-80' ?> object-cover">
                </a>
              <?php endif; ?>
              <div class="flex <?= $position === 0 ? 'flex-col sm:flex-row sm:items-end' : 'items-end' ?> justify-between gap-3 px-1">
                <div>
                  <p class="font-mono text-xs text-brand-orange uppercase"><?= sprintf('%02d',$position+1) ?> / <?= siteEscape($projectCategory) ?> &middot; <?= $project['is_concept'] ? 'Concept Showcase' : 'Client Project' ?></p>
                  <h3 class="font-display <?= $wide ? 'text-2xl' : 'text-xl' ?> font-bold text-brand-black mt-1"><?= siteEscape(($projectCopy['home_title'] ?? '') ?: $project['title']) ?></h3>
                  <?php if ($wide): ?><p class="text-sm text-gray-600 mt-1"><?= siteEscape(($projectCopy['home_excerpt'] ?? '') ?: $project['excerpt']) ?></p><?php endif; ?>
                </div>
                <a href="<?= $projectUrl ?>" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0"><?= $position === 0 ? 'View Project' : 'Explore' ?> <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
              </div>
            </article>
          <?php endforeach; ?>
<?php else: ?>
          <!-- 01 Featured Wide Project -->
          <article data-portfolio-item="web" class="gallery-card lg:col-span-7 space-y-4">
            <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="<?= siteEscape(siteImage($copy['image_1'] ?? 'assets/images/portfolio-ecommerce.webp', $basePath)) ?>" alt="Atelier Direct — Luxury D2C Storefront Concept" width="1152" height="864" loading="lazy" class="gallery-img gallery-featured-img w-full h-72 sm:h-96 object-cover">
            </a>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase"><?= siteCopy($copy, 'copy_2', '01 / E-Commerce & Branding · Concept Showcase') ?></p>
                <h3 class="font-display text-2xl font-bold text-brand-black mt-1"><?= siteCopy($copy, 'heading_2', 'Atelier Direct — Luxury D2C Storefront') ?></h3>
                <p class="text-sm text-gray-600 mt-1"><?= siteCopy($copy, 'copy_3', 'Conversion-focused storefront and packaging identity built for mobile checkout clarity.') ?></p>
              </div>
              <a href="<?= siteEscape(siteUrl($copy['link_2'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">View Project <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>

          <!-- 02 Supporting Project -->
          <article data-portfolio-item="branding" class="gallery-card lg:col-span-5 space-y-4">
            <a href="<?= siteEscape(siteUrl($copy['link_3'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="<?= siteEscape(siteImage($copy['image_2'] ?? 'assets/images/portfolio-realestate.webp', $basePath)) ?>" alt="Solis Pavilion — Property Discovery Portal Concept" width="1152" height="864" loading="lazy" class="gallery-img w-full h-72 sm:h-96 object-cover">
            </a>
            <div class="flex items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase"><?= siteCopy($copy, 'copy_4', '02 / Real Estate & Lead Gen · Concept Showcase') ?></p>
                <h3 class="font-display text-xl font-bold text-brand-black mt-1"><?= siteCopy($copy, 'heading_3', 'Solis Pavilion — Property Portal') ?></h3>
              </div>
              <a href="<?= siteEscape(siteUrl($copy['link_4'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">Explore <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>

          <!-- 03 Supporting Project -->
          <article data-portfolio-item="web" class="gallery-card lg:col-span-5 space-y-4">
            <a href="<?= siteEscape(siteUrl($copy['link_5'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="<?= siteEscape(siteImage($copy['image_3'] ?? 'assets/images/web-app-showcase.webp', $basePath)) ?>" alt="Nexus — Cross-Device Web and Android Ecosystem Concept" width="1280" height="720" loading="lazy" class="gallery-img w-full h-64 sm:h-80 object-cover">
            </a>
            <div class="flex items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase"><?= siteCopy($copy, 'copy_5', '03 / Web & Android App · Concept Showcase') ?></p>
                <h3 class="font-display text-xl font-bold text-brand-black mt-1"><?= siteCopy($copy, 'heading_4', 'Nexus — Business Ecosystem') ?></h3>
              </div>
              <a href="<?= siteEscape(siteUrl($copy['link_6'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">Explore <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>

          <!-- 04 Supporting Wide Project -->
          <article data-portfolio-item="social" class="gallery-card lg:col-span-7 space-y-4">
            <a href="<?= siteEscape(siteUrl($copy['link_7'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="block rounded-3xl overflow-hidden bg-white shadow-sm">
              <img src="<?= siteEscape(siteImage($copy['image_4'] ?? 'assets/images/studio-showcase.webp', $basePath)) ?>" alt="Veloce — Modular Social Creative System Concept" width="1280" height="720" loading="lazy" class="gallery-img w-full h-64 sm:h-80 object-cover">
            </a>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 px-1">
              <div>
                <p class="font-mono text-xs text-brand-orange uppercase"><?= siteCopy($copy, 'copy_6', '04 / Social Media & Ads · Concept Showcase') ?></p>
                <h3 class="font-display text-2xl font-bold text-brand-black mt-1"><?= siteCopy($copy, 'heading_5', 'Veloce — Modular Social Creative System') ?></h3>
                <p class="text-sm text-gray-600 mt-1"><?= siteCopy($copy, 'copy_7', 'High-contrast Instagram and Meta ad creative grids engineered for rapid hook testing.') ?></p>
              </div>
              <a href="<?= siteEscape(siteUrl($copy['link_8'] ?? 'portfolio/project-details.php', $basePath)) ?>" class="editorial-link text-xs font-display font-semibold text-brand-black shrink-0">View Project <i data-lucide="arrow-up-right" class="w-4 h-4 text-brand-orange"></i></a>
            </div>
          </article>
<?php endif; ?>
        </div>

        <div class="mt-10 text-center">
          <a href="<?= siteEscape(siteUrl($copy['link_9'] ?? 'portfolio/index.php', $basePath)) ?>" class="btn-outline-dark">Explore All Projects <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
      </div>
    </section>
