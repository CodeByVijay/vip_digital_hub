<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

const VIP_TRACKING_INTEGRATIONS = [
    'ga4' => ['Google Analytics 4', 'Measurement ID', '/^G-[A-Z0-9]{4,20}$/D', 'Find the G- measurement ID in your web data stream.'],
    'gtm' => ['Google Tag Manager', 'Container ID', '/^GTM-[A-Z0-9]{4,20}$/D', 'Use the GTM- ID of your web container and configure its consent checks.'],
    'meta_pixel' => ['Meta Pixel', 'Pixel ID', '/^[0-9]{5,22}$/D', 'Copy the numeric Pixel ID from Events Manager.'],
    'ads' => ['Google Ads', 'Conversion ID', '/^AW-[0-9]{5,20}$/D', 'Copy the AW- conversion ID from Google Ads tag setup.'],
    'google_verify' => ['Google Search Console', 'Verification token', '/^[A-Za-z0-9_-]{5,255}$/D', 'Copy the content value of the HTML verification tag.'],
    'bing_verify' => ['Bing Webmaster Tools', 'Verification token', '/^[A-Za-z0-9_-]{5,255}$/D', 'Copy the content value of the msvalidate.01 tag.'],
    'meta_verify' => ['Meta Domain Verification', 'Verification token', '/^[A-Za-z0-9_-]{5,255}$/D', 'Copy the content value of the domain verification tag.'],
];

const VIP_TRACKING_EVENTS = [
    'contact' => 'Contact form', 'consultation' => 'Free consultation', 'project' => 'Project request',
    'audit' => 'Homepage growth audit', 'whatsapp' => 'WhatsApp click', 'phone' => 'Phone click', 'email' => 'Email click',
];

function vipTrackingSettings(): array
{
    return (json_decode(siteSetting('seo_tracking'), true) ?: []) + ['integrations' => [], 'events' => [], 'labels' => [], 'gtm_scope' => 'both'];
}

function vipTrackingId(array $config, string $key): string
{
    $item = $config['integrations'][$key] ?? [];
    $value = $item['id'] ?? '';
    return !empty($item['enabled']) && preg_match(VIP_TRACKING_INTEGRATIONS[$key][2], $value) ? $value : '';
}
