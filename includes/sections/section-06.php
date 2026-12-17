    <!-- Section 06: Performance Marketing & Interactive Budget Calculator -->
    <section class="py-20 lg:py-28 bg-brand-black text-white bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div class="lg:col-span-6 space-y-6" data-reveal>
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'copy_1', '03 / Performance Marketing') ?></p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight">
              <?= siteCopy($copy, 'heading_1', 'Every Rupee & Dollar Tracked Toward Real Business Outcomes.') ?>
            </h2>
            <p class="text-gray-300 leading-relaxed">
              <?= siteCopy($copy, 'copy_2', 'We build structured Meta Ads and Google Ads ecosystems combining precise audience targeting, retargeting sequences, conversion tracking (GA4 & CAPI), and continuous bid optimization.') ?>
            </p>

            <!-- Campaign Dashboard Illustration (Explicitly Labeled Demonstration Data) -->
            <div id="perf-allocation-card" class="rounded-2xl bg-brand-charcoal border border-gray-800 p-6 space-y-5">
              <div class="flex items-center justify-between border-b border-gray-800 pb-3">
                <span class="font-display font-semibold text-sm"><?= siteCopy($copy, 'text_1', 'Full-Funnel Media Allocation') ?></span>
                <span class="px-2.5 py-1 rounded-full bg-gray-900 border border-gray-700 font-mono text-xs text-brand-orange"><?= siteCopy($copy, 'text_2', 'Demonstration Data') ?></span>
              </div>

              <div class="space-y-4">
                <div>
                  <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-200 font-medium"><?= siteCopy($copy, 'text_3', 'Google Search (High-Intent Capture)') ?></span>
                    <span class="font-mono text-brand-orange font-semibold"><span data-counter-idx="0">42%</span> <?= siteCopy($copy, 'text_4', 'Budget Share') ?></span>
                  </div>
                  <div class="perf-bar-track">
                    <div class="perf-bar-fill" data-bar-target="42" style="width: 42%;"><span class="perf-bar-sheen" aria-hidden="true"></span></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-200 font-medium"><?= siteCopy($copy, 'text_5', 'Meta Prospecting & Video Hooks') ?></span>
                    <span class="font-mono text-brand-orange font-semibold"><span data-counter-idx="1">38%</span> <?= siteCopy($copy, 'text_6', 'Budget Share') ?></span>
                  </div>
                  <div class="perf-bar-track">
                    <div class="perf-bar-fill" data-bar-target="38" style="width: 38%;"><span class="perf-bar-sheen" aria-hidden="true"></span></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-gray-200 font-medium"><?= siteCopy($copy, 'text_7', 'Dynamic Retargeting & Lead Nurture') ?></span>
                    <span class="font-mono text-brand-orange font-semibold"><span data-counter-idx="2">20%</span> <?= siteCopy($copy, 'text_8', 'Budget Share') ?></span>
                  </div>
                  <div class="perf-bar-track">
                    <div class="perf-bar-fill" data-bar-target="20" style="width: 20%;"><span class="perf-bar-sheen" aria-hidden="true"></span></div>
                  </div>
                </div>
              </div>
              <p class="text-xs text-gray-500"><?= siteCopy($copy, 'copy_3', 'Illustrative dashboard layout showing typical full-funnel budget allocation—not actual client results.') ?></p>
            </div>
          </div>

          <div class="lg:col-span-6" data-reveal>
            <div class="rounded-3xl bg-white text-brand-black p-7 sm:p-9 shadow-2xl">
              <div class="flex items-center justify-between mb-4">
                <span class="font-mono text-xs uppercase tracking-widest text-brand-orange"><?= siteCopy($copy, 'text_9', 'Interactive Tool') ?></span>
                <span class="text-xs font-medium text-gray-500"><?= siteCopy($copy, 'text_10', 'Transparent Formula') ?></span>
              </div>
              <h3 class="font-display text-2xl font-bold text-brand-black"><?= siteCopy($copy, 'heading_2', 'Marketing Budget & Lead Estimator') ?></h3>
              <p class="text-sm text-gray-600 mt-1 mb-6"><?= siteCopy($copy, 'copy_4', 'Adjust your monthly ad budget, currency, and target cost per lead (CPL) to model potential enquiry volume.') ?></p>

              <form id="budget-calc-form" class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label for="calc-currency" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_1', 'Currency') ?></label>
                    <select id="calc-currency" name="currency" data-custom-select class="w-full">
                      <option value="INR" selected><?= siteCopy($copy, 'option_1', 'INR (₹) — Indian Rupee') ?></option>
                      <option value="USD"><?= siteCopy($copy, 'option_2', 'USD ($) — US Dollar') ?></option>
                      <option value="GBP"><?= siteCopy($copy, 'option_3', 'GBP (£) — British Pound') ?></option>
                      <option value="AED"><?= siteCopy($copy, 'option_4', 'AED (د.إ) — UAE Dirham') ?></option>
                    </select>
                  </div>
                  <div>
                    <label for="calc-budget" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_2', 'Monthly Ad Budget (') ?><span id="calc-budget-display">₹50,000</span>)</label>
                    <input id="calc-budget" name="budget" type="number" min="100" step="500" value="50000" class="vip-input font-medium">
                  </div>
                </div>

                <div>
                  <label for="calc-cpl" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5"><?= siteCopy($copy, 'label_3', 'Estimated Cost Per Lead (') ?><span id="calc-cpl-display">₹500</span>)</label>
                  <input id="calc-cpl" name="target_cpl" type="number" min="1" step="10" value="500" class="vip-input font-medium">
                </div>

                <div class="p-5 rounded-2xl bg-brand-black text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <div>
                    <p class="font-mono text-xs uppercase text-brand-orange"><?= siteCopy($copy, 'copy_5', 'Estimated Monthly Leads') ?></p>
                    <p id="calc-leads-output" class="font-display text-4xl font-bold mt-1">100</p>
                    <p id="calc-range-output" class="text-xs text-gray-400 mt-1"><?= siteCopy($copy, 'copy_6', '80 – 120 leads/mo (estimate)') ?></p>
                  </div>
                  <a href="<?= siteEscape(siteUrl($copy['link_1'] ?? 'consultation.php', $basePath)) ?>" class="btn-primary text-xs py-2.5 px-5 shrink-0">Discuss Strategy</a>
                </div>
                <p class="text-xs text-gray-500 leading-relaxed">
                  <strong><?= siteCopy($copy, 'text_11', 'Formula:') ?></strong> <?= siteCopy($copy, 'copy_7', 'Estimated Leads = Monthly Budget ÷ Target CPL (±20% variance range). Results are planning estimates only, not guaranteed performance.') ?>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
