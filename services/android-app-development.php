<?php
require_once __DIR__ . '/../includes/site-data.php';
if (siteDb() || isset($_GET['slug'])) {
    $recordKind = 'service';
    $legacySlug = 'android-app-development';
    require __DIR__ . '/../includes/record-detail.php';
    return;
}
$basePath = '../';
$pageTitle = 'Android App Development — VIP Digital Hub';
$pageDescription = 'Android App Development services by VIP Digital Hub. Custom Android Applications Built for Reliability & Everyday Usability.';
$canonicalUrl = 'https://vipdigitalhub.com/services/android-app-development.php';
$activeNav = 'services';
include __DIR__ . '/../includes/header.php';
?>
<section class="bg-brand-black text-white pt-32 pb-16 lg:pt-40 lg:pb-24 bg-editorial-grid">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="font-mono text-xs text-gray-400 mb-6"><a href="../index.php" class="hover:text-white">Home</a> / <a href="index.php" class="hover:text-white">Services</a> / <span class="text-white">Android App Development</span></nav>
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange mb-3">Service / Android App Development</p>
        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight max-w-4xl">Android App Development</h1>
        <p class="text-base sm:text-lg text-gray-300 max-w-2xl mt-5 leading-relaxed">Custom Android Applications Built for Reliability & Everyday Usability.</p>
      </div>
    </section>
    <section data-reveal class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-7 space-y-6">
          <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Overview</p>
          <h2 class="font-display text-3xl font-bold text-brand-black">What Is Android App Development?</h2>
          <p class="text-gray-700 leading-relaxed text-lg">We design and develop custom Android mobile apps tailored to customer engagement, bookings, e-commerce, or internal business workflows.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
            <div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200 space-y-3">
              <h3 class="font-display font-bold text-lg text-brand-black">Common Challenges</h3>
              <ul class="space-y-2.5 text-sm text-gray-700"><li class="flex items-start gap-2.5"><i data-lucide="alert-circle" class="w-4 h-4 text-brand-red mt-1 shrink-0"></i><span>Clunky mobile web wrappers with poor UX</span></li><li class="flex items-start gap-2.5"><i data-lucide="alert-circle" class="w-4 h-4 text-brand-red mt-1 shrink-0"></i><span>Crashes across diverse Android screen sizes</span></li><li class="flex items-start gap-2.5"><i data-lucide="alert-circle" class="w-4 h-4 text-brand-red mt-1 shrink-0"></i><span>Lack of clear product roadmap before coding</span></li></ul>
            </div>
            <div class="p-6 rounded-2xl bg-brand-black text-white space-y-3">
              <h3 class="font-display font-bold text-lg text-white">Our Solution</h3>
              <ul class="space-y-2.5 text-sm text-gray-300"><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Native Android UI/UX design & architecture</span></li><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>API integration & secure data handling</span></li><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Multi-device testing across screen sizes</span></li><li class="flex items-start gap-2.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-brand-orange mt-1 shrink-0"></i><span>Play Store launch readiness & support</span></li></ul>
            </div>
          </div>
        </div>
        <div class="lg:col-span-5 space-y-6">
          <div class="p-7 rounded-3xl bg-brand-offwhite border border-gray-200 space-y-5">
            <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Key Business Benefits</p>
            <div class="space-y-3"><div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><p class="font-display font-bold text-base text-brand-black">Direct mobile presence on customer devices</p></div><div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><p class="font-display font-bold text-base text-brand-black">Streamlined service delivery or ordering</p></div><div class="p-6 rounded-2xl bg-brand-offwhite border border-gray-200"><p class="font-display font-bold text-base text-brand-black">Scalable codebase for future features</p></div></div>
            <div class="pt-2">
              <p class="font-mono text-xs uppercase tracking-widest text-gray-500 mb-3">Platforms &amp; Tools</p>
              <div class="flex flex-wrap gap-2"><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">Android Studio</span><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">Kotlin / Java</span><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">REST APIs</span><span class="px-4 py-2 rounded-full bg-white border border-gray-200 text-xs font-semibold">Google Play</span></div>
            </div>
            <a href="../consultation.php" class="btn-primary w-full justify-center">Request Android App Development Proposal</a>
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
          <h3 class="font-display font-bold text-lg text-brand-black">Do you help with publishing the app on Google Play Store?</h3>
          <p class="text-sm text-gray-600 mt-2 leading-relaxed">Yes, we guide you through Play Console setup, store listing assets, and compliance checks for a smooth launch.</p>
        </div>
      </div>
    </section>
    <section class="py-20 bg-brand-black text-white text-center">
      <div class="max-w-3xl mx-auto px-4 space-y-6">
        <h2 class="font-display text-3xl sm:text-4xl font-bold">Ready to Get Started With Android App Development?</h2>
        <div class="flex flex-wrap justify-center gap-4">
          <a href="../start-project.php" class="btn-primary">Start a Project</a>
          <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" class="btn-outline-light">WhatsApp Us</a>
        </div>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
