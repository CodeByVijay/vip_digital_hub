<?php
require_once __DIR__ . '/../includes/site-data.php';
if (siteDb() || isset($_GET['slug'])) {
    $recordKind = 'service';
    $legacySlug = 'branding';
    require __DIR__ . '/../includes/record-detail.php';
    return;
}
$basePath = '../';
$pageTitle = 'Branding & Creative Services — VIP Digital Hub';
$pageDescription = 'Branding & Creative Services services by VIP Digital Hub. Cohesive Brand Identities Built to Stand Out in Crowded Markets.';
$canonicalUrl = 'https://vipdigitalhub.com/services/branding.php';
$activeNav = 'services';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../" class="hover:text-white">Home</a> / <a href="../services" class="hover:text-white">Services</a> / <span class="text-white">Branding & Creative Services</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Service / Branding & Creative Services</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Branding & Creative Services</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Cohesive Brand Identities Built to Stand Out in Crowded Markets.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-white">
      <!-- Service Visual Identity -->

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
        <div class="rounded-3xl bg-brand-black text-white p-6 sm:p-8 border border-gray-800 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
          <div class="md:col-span-6 space-y-2"><span class="font-mono text-xs uppercase text-brand-orange">Identity System</span><h2 class="font-display text-2xl font-bold">Cohesive Color, Type &amp; Voice</h2><p class="text-sm text-gray-300">Memorable visual systems that unify your website, social feeds, packaging, and paid campaigns.</p></div>
          <div class="md:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs font-mono">
            <div class="p-3 sm:p-4 rounded-2xl bg-brand-orange text-white font-bold break-all">#F9760C</div>
            <div class="p-3 sm:p-4 rounded-2xl bg-brand-red text-white font-bold break-all">#E4110C</div>
            <div class="p-3 sm:p-4 rounded-2xl bg-brand-charcoal border border-gray-700 text-white font-bold break-all">#080808</div>
            <div class="p-3 sm:p-4 rounded-2xl bg-white text-brand-black font-bold break-all">#FFFFFF</div>
          </div>
        </div>
      </div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-7 space-y-6">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Overview</p>
          <h2 class="font-display text-3xl font-bold text-brand-black">What Is Branding & Creative Services?</h2>
          <p class="text-gray-700 leading-relaxed text-lg">We craft memorable visual identities, typography systems, and brand messaging frameworks that give your business a distinct voice.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
            <div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200 space-y-3">
              <h3 class="font-display font-bold text-lg text-brand-black">Common Challenges</h3>
              <ul class="space-y-2.5 text-sm text-gray-700"><li class="flex items-start gap-2.5"><i data-lucide="alert-circle" class="w-4 h-4 text-brand-red mt-1 shrink-0"></i><span>Looking identical to local competitors</span></li><li class="flex items-start gap-2.5"><i data-lucide="alert-circle" class="w-4 h-4 text-brand-red mt-1 shrink-0"></i><span>No clear brand guidelines for teams</span></li><li class="flex items-start gap-2.5"><i data-lucide="alert-circle" class="w-4 h-4 text-brand-red mt-1 shrink-0"></i><span>Messaging that fails to explain your value</span></li></ul>
            </div>
            <div class="p-6 rounded-2xl bg-brand-black text-white space-y-3">
              <h3 class="font-display font-bold text-lg text-white">Our Solution</h3>
              <ul class="space-y-2.5 text-sm text-gray-300"><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Visual identity systems & brand guidelines</span></li><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Brand positioning & messaging clarity</span></li><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Typography, color & creative direction</span></li><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Launch assets for web and social</span></li></ul>
            </div>
          </div>
        </div>
        <div class="lg:col-span-5 space-y-6">
          <div class="p-7 rounded-3xl bg-brand-offwhite border border-gray-200 space-y-5">
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Key Business Benefits</p>
            <div class="space-y-3"><div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><p class="font-display font-bold text-base text-brand-black">Higher perceived brand value</p></div><div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><p class="font-display font-bold text-base text-brand-black">Faster creative production with clear rules</p></div><div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><p class="font-display font-bold text-base text-brand-black">Consistent impression globally</p></div></div>
            <div class="pt-2">
              <p class="font-mono text-xs uppercase tracking-widest text-gray-500 mb-3">Platforms &amp; Tools</p>
              <div class="flex flex-wrap gap-2"><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">Brand Guidelines</span><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">Visual Identity</span><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">Creative Direction</span></div>
            </div>
            <a href="../consultation" class="btn-primary w-full justify-center">Request Branding & Creative Services Proposal</a>
          </div>
        </div>
      </div>
    </section>
    <section class="py-16 bg-brand-offwhite border-y border-gray-200">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-brand-black">Working Process</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
          <div class="p-4 rounded-xl bg-white border border-gray-200"><span class="font-mono text-xs text-brand-orange">01</span><p class="font-display font-bold mt-1">Audit &amp; Discovery</p></div>
          <div class="p-4 rounded-xl bg-white border border-gray-200"><span class="font-mono text-xs text-brand-orange">02</span><p class="font-display font-bold mt-1">Strategy &amp; Scope</p></div>
          <div class="p-4 rounded-xl bg-white border border-gray-200"><span class="font-mono text-xs text-brand-orange">03</span><p class="font-display font-bold mt-1">Build &amp; Launch</p></div>
          <div class="p-4 rounded-xl bg-white border border-gray-200"><span class="font-mono text-xs text-brand-orange">04</span><p class="font-display font-bold mt-1">Optimize &amp; Scale</p></div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-gray-200 mt-6">
          <h3 class="font-display font-bold text-lg text-brand-black">Can you refresh our existing brand without changing our logo?</h3>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Yes. We can preserve your existing logo while elevating your typography, color hierarchy, photography direction, and digital presence.</p>
        </div>
      </div>
    </section>
    <section class="py-20 bg-brand-black text-white text-center">
      <div class="max-w-3xl mx-auto px-4 space-y-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold">Ready to Get Started With Branding & Creative Services?</h2>
        <div class="flex flex-wrap justify-center gap-4">
          <a href="../start-project" class="btn-primary">Start a Project</a>
          <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" class="btn-outline-light">WhatsApp Us</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
