(function () {
  'use strict';

  var node = document.getElementById('vip-tracking-config');
  if (!node) return;
  var config = JSON.parse(node.textContent);
  var panel = document.getElementById('cookie-consent');
  var choices = document.getElementById('cookie-choices');
  var analytics = document.getElementById('cookie-analytics');
  var marketing = document.getElementById('cookie-marketing');
  var manage = panel.querySelector('[data-consent="manage"]');
  var save = panel.querySelector('[data-consent="save"]');
  var storageKey = 'vip-cookie-preferences';
  var consentVersion = 1;
  var loaded = {};
  var lastPreferencesLink;
  var enabled = Boolean(config.gtm || config.ga4 || config.ads || config.pixel);

  function readConsent() {
    try {
      var value = JSON.parse(window.localStorage.getItem(storageKey));
      return value && value.version === consentVersion &&
        typeof value.analytics === 'boolean' && typeof value.marketing === 'boolean' ? value : null;
    } catch (error) {
      return null;
    }
  }

  var consent = readConsent();
  var page = config.page ? new URL(config.page, window.location.origin) : null;
  // Provider scripts can read the browser URL. Permit only the current page slug and recognized ad click IDs.
  function locationAllowsTags() {
    if (!page || (window.location.hash && window.location.hash !== '#enquiry-form')) return false;
    if (!window.location.search || window.location.search === page.search) return true;
    if (!consent || !consent.marketing) return false;
    var seen = {};
    return Array.from(new URLSearchParams(window.location.search)).every(function (entry) {
      var key = entry[0], value = entry[1];
      if (Object.prototype.hasOwnProperty.call(seen, key)) return false;
      seen[key] = true;
      if (key === 'slug') return page.searchParams.get('slug') === value;
      return /^(gclid|gbraid|wbraid|fbclid|msclkid)$/.test(key) &&
        /^[A-Za-z0-9_-]{10,250}$/.test(value) && /[A-Za-z]/.test(value);
    });
  }
  var defaultGoogleConsent = {
    analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'
  };

  function googleConsent() {
    return {
      analytics_storage: consent.analytics && (!config.gtm || config.scope !== 'marketing') ? 'granted' : 'denied',
      ad_storage: consent.marketing && (!config.gtm || config.scope !== 'analytics') ? 'granted' : 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied'
    };
  }

  function loadScript(url) {
    var script = document.createElement('script');
    script.async = true;
    script.referrerPolicy = 'no-referrer';
    script.src = url;
    document.head.appendChild(script);
  }

  function googleTag() {
    if (loaded.google) return;
    loaded.google = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('consent', 'default', defaultGoogleConsent);
    window.gtag('js', new Date());
    window.gtag('set', { page_location: page.href, page_referrer: '', allow_google_signals: false,
      allow_ad_personalization_signals: false });
    loadScript('https://www.googletagmanager.com/gtag/js?id=' +
      encodeURIComponent(consent.analytics && config.ga4 ? config.ga4 : config.ads));
  }

  function containerAllowed() {
    return (config.scope === 'analytics' && consent.analytics) ||
      (config.scope === 'marketing' && consent.marketing) ||
      (config.scope === 'both' && consent.analytics && consent.marketing);
  }

  function startTags() {
    if (!locationAllowsTags() || !consent || !enabled) return;
    if (config.gtm) {
      if (!containerAllowed() || loaded.gtm) return;
      loaded.gtm = true;
      window.dataLayer = window.dataLayer || [];
      // Keep the consent commands ahead of the container's first event.
      function queueConsent() { window.dataLayer.push(arguments); }
      queueConsent('consent', 'default', defaultGoogleConsent);
      queueConsent('consent', 'update', googleConsent());
      window.dataLayer.push({ vip_analytics_consent: consent.analytics && config.scope !== 'marketing',
        vip_marketing_consent: consent.marketing && config.scope !== 'analytics',
        'gtm.start': Date.now(), event: 'gtm.js' });
      loadScript('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(config.gtm));
      return;
    }

    if ((consent.analytics && config.ga4) || (consent.marketing && config.ads)) {
      googleTag();
      window.gtag('consent', 'update', googleConsent());
    }
    if (consent.analytics && config.ga4 && !loaded.ga4) {
      loaded.ga4 = true;
      window.gtag('config', config.ga4, { send_page_view: false });
      window.gtag('event', 'page_view', { send_to: config.ga4 });
    }
    if (consent.marketing && config.ads && !loaded.ads) {
      loaded.ads = true;
      window.gtag('config', config.ads, { send_page_view: false });
    }
    if (consent.marketing && config.pixel && !loaded.pixel) {
      loaded.pixel = true;
      var pixel = window.fbq = function () {
        if (pixel.callMethod) pixel.callMethod.apply(pixel, arguments);
        else pixel.queue.push(arguments);
      };
      pixel.queue = [];
      pixel.push = pixel;
      pixel.loaded = true;
      pixel.version = '2.0';
      window._fbq = pixel;
      pixel('set', 'autoConfig', false, config.pixel);
      pixel('init', config.pixel);
      pixel('trackSingle', config.pixel, 'PageView');
      loadScript('https://connect.facebook.net/en_US/fbevents.js');
    }
  }

  function track(kind, key) {
    if (!consent || !locationAllowsTags() || config.events[key] !== true) return;
    var enquiry = kind === 'enquiry';
    var params = enquiry ? { form_source: key } : { contact_method: key };
    if (loaded.gtm && containerAllowed()) {
      window.dataLayer.push(Object.assign({ event: enquiry ? 'vip_enquiry_submitted' : 'vip_contact_click' }, params));
      return;
    }
    if (consent.analytics && loaded.ga4) {
      window.gtag('event', enquiry ? 'generate_lead' : 'contact_click', Object.assign({ send_to: config.ga4 }, params));
    }
    if (consent.marketing && loaded.ads && /^[A-Za-z0-9_-]{1,100}$/.test(config.labels[key] || '')) {
      window.gtag('event', 'conversion', { send_to: config.ads + '/' + config.labels[key] });
    }
    if (consent.marketing && loaded.pixel) {
      window.fbq('trackSingle', config.pixel, enquiry ? 'Lead' : 'Contact', params);
    }
  }

  function clearCookies(category) {
    var match = category === 'analytics' ? /^_(ga(?:_|$)|gid$|gat(?:_|$)|gac_)/ : /^_(gcl_|fbp$|fbc$)/;
    var parts = window.location.hostname.split('.');
    var folders = window.location.pathname.split('/');
    var paths = ['/', config.sitePath];
    for (var level = 2; level < folders.length; level++) paths.push(folders.slice(0, level).join('/'));
    var domains = [''];
    for (var i = 0; i < parts.length - 1; i++) domains.push('; Domain=' + parts.slice(i).join('.'));
    document.cookie.split(';').forEach(function (entry) {
      var name = entry.split('=')[0].trim();
      if (!match.test(name)) return;
      paths.forEach(function (path) {
        domains.forEach(function (domain) {
          document.cookie = name + '=; Max-Age=0; Path=' + path + domain + '; SameSite=Lax';
        });
      });
    });
  }

  function setPreferences(allowAnalytics, allowMarketing) {
    var previous = consent;
    consent = { version: consentVersion, analytics: allowAnalytics, marketing: allowMarketing };
    var persisted = false;
    try {
      window.localStorage.setItem(storageKey, JSON.stringify(consent));
      persisted = true;
    } catch (error) {
      // The selection still applies to the current document.
    }
    if (!allowAnalytics) clearCookies('analytics');
    if (!allowMarketing) clearCookies('marketing');
    var changed = previous && (previous.analytics !== allowAnalytics || previous.marketing !== allowMarketing);
    var withdrawn = previous && ((previous.analytics && !allowAnalytics) || (previous.marketing && !allowMarketing));
    if ((loaded.gtm && changed) || withdrawn) {
      if (config.ga4) window['ga-disable-' + config.ga4] = !allowAnalytics;
      if (loaded.pixel && !allowMarketing) window.fbq('consent', 'revoke');
      window.location.reload();
      return;
    }
    panel.hidden = true;
    if (lastPreferencesLink) lastPreferencesLink.focus();
    if (persisted) startTags();
  }

  function showChoices() {
    panel.hidden = choices.hidden = save.hidden = false;
    analytics.checked = Boolean(consent && consent.analytics);
    marketing.checked = Boolean(consent && consent.marketing);
    manage.setAttribute('aria-expanded', 'true');
    analytics.focus();
  }

  if (!consent && enabled) panel.hidden = false;
  panel.addEventListener('click', function (event) {
    var action = event.target.getAttribute('data-consent');
    if (action === 'manage') showChoices();
    if (action === 'accept') setPreferences(true, true);
    if (action === 'reject') setPreferences(false, false);
    if (action === 'save') setPreferences(analytics.checked, marketing.checked);
  });
  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-cookie-preferences]');
    if (button) {
      lastPreferencesLink = button;
      showChoices();
      return;
    }
    var link = event.target.closest('a[href]');
    if (!link) return;
    if (link.protocol === 'tel:') track('click', 'phone');
    else if (link.protocol === 'mailto:') track('click', 'email');
    else if (/^(wa\.me|(?:api\.|web\.|www\.)?whatsapp\.com)$/i.test(link.hostname)) track('click', 'whatsapp');
  });

  window.addEventListener('storage', function (event) {
    if (event.key === storageKey) window.location.reload();
  });
  window.addEventListener('pageshow', function (event) {
    if (event.persisted && JSON.stringify(readConsent()) !== JSON.stringify(consent)) window.location.reload();
  });

  startTags();
  if (config.receipt && config.events[config.receipt.source] === true && enabled) {
    var receiptKey = 'vip-enquiry-' + config.receipt.once;
    var consumed = false;
    try {
      consumed = window.sessionStorage.getItem(receiptKey) === '1';
      window.sessionStorage.setItem(receiptKey, '1');
    } catch (error) {
      // The server consumes the receipt on first render.
    }
    if (!consumed) track('enquiry', config.receipt.source);
  }
})();
