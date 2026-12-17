<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
$container = vipTrackingId($seoTracking, 'gtm');
$trackingConfig = [
    'gtm' => $container, 'scope' => $seoTracking['gtm_scope'],
    'ga4' => $container === '' ? vipTrackingId($seoTracking, 'ga4') : '',
    'ads' => $container === '' ? vipTrackingId($seoTracking, 'ads') : '',
    'pixel' => $container === '' ? vipTrackingId($seoTracking, 'meta_pixel') : '',
    'events' => array_intersect_key($seoTracking['events'], VIP_TRACKING_EVENTS),
    'labels' => array_intersect_key($seoTracking['labels'], VIP_TRACKING_EVENTS),
    'sitePath' => $seoRequest['path'],
    'page' => $seoPage ? vipSeoJoin($seoRequest['base'], $seoPage['path']) : '',
    'receipt' => $form['conversion'] ?? null,
];
?>
<aside id="cookie-consent" class="vip-consent" aria-labelledby="cookie-consent-title" hidden>
  <h2 id="cookie-consent-title" class="font-display text-xl font-bold">Cookie preferences</h2>
  <p>Essential cookies support forms and security. With your permission, we use analytics to measure site use and marketing tools to measure advertising.</p>
  <fieldset id="cookie-choices" hidden>
    <legend class="sr-only">Choose optional cookies</legend>
    <label><input type="checkbox" checked disabled> Essential (always on)</label>
    <label><input type="checkbox" id="cookie-analytics"> Analytics</label>
    <label><input type="checkbox" id="cookie-marketing"> Marketing</label>
  </fieldset>
  <div class="vip-consent-actions">
    <button class="btn-primary" type="button" data-consent="accept">Accept All</button>
    <button class="btn-outline-dark" type="button" data-consent="reject">Reject Optional</button>
    <button class="btn-outline-dark" type="button" data-consent="manage" aria-controls="cookie-choices" aria-expanded="false">Manage Preferences</button>
    <button class="btn-primary" type="button" data-consent="save" hidden>Save Preferences</button>
  </div>
</aside>
<script type="application/json" id="vip-tracking-config"><?= json_encode($trackingConfig,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?></script>
