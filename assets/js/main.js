/* ==========================================================================
   VIP Digital Hub - Performance-Optimized Plain JS & jQuery
   Native Browser Scrolling (60 FPS, Zero Scroll-Hijacking)
   ========================================================================== */
(function ($) {
  'use strict';

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var isDesktop = window.innerWidth >= 1024;

  // 1. Hydrate Lucide Icons
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }

  // 2. Dynamic Copyright Year
  var yearEl = document.getElementById('current-year');
  if (yearEl) {
    yearEl.textContent = String(new Date().getFullYear());
  }

  // 3. Throttled Scroll Progress (GPU scaleX) & Sticky Header
  var headerEl = document.getElementById('site-header');
  var progressEl = document.getElementById('scroll-progress');
  var scrollTicking = false;

  function updateScrollUI() {
    var scrollTop = window.scrollY || document.documentElement.scrollTop;
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    var ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollTop / docHeight)) : 0;

    if (progressEl) {
      progressEl.style.transform = 'scaleX(' + ratio + ')';
    }
    if (headerEl) {
      if (scrollTop > 32) {
        headerEl.classList.add('is-scrolled');
      } else {
        headerEl.classList.remove('is-scrolled');
      }
    }
    scrollTicking = false;
  }

  window.addEventListener(
    'scroll',
    function () {
      if (!scrollTicking) {
        window.requestAnimationFrame(updateScrollUI);
        scrollTicking = true;
      }
    },
    { passive: true }
  );
  updateScrollUI();

  // 4. Mobile Navigation Drawer
  var $drawer = $('#mobile-drawer');
  var $openBtn = $('#mobile-menu-open');
  var $closeBtn = $('#mobile-menu-close');

  function openDrawer() {
    $drawer.removeClass('hidden').addClass('flex').attr('aria-hidden', 'false');
    $openBtn.attr('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    $drawer.addClass('hidden').removeClass('flex').attr('aria-hidden', 'true');
    $openBtn.attr('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  $openBtn.on('click', openDrawer);
  $closeBtn.on('click', closeDrawer);
  $drawer.find('a').on('click', closeDrawer);
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && $drawer.hasClass('flex')) {
      closeDrawer();
    }
  });

  $('#mobile-services-toggle').on('click', function () {
    var $list = $('#mobile-services-list');
    var isExpanded = $(this).attr('aria-expanded') === 'true';
    $(this).attr('aria-expanded', String(!isExpanded));
    $list.toggleClass('hidden');
  });

  // 5. Lightweight IntersectionObserver for Section Reveals (Zero Scroll-Loop Overhead)
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (!prefersReducedMotion && 'IntersectionObserver' in window && revealEls.length) {
    var revealObserver = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -60px 0px', threshold: 0.06 }
    );
    revealEls.forEach(function (el) {
      revealObserver.observe(el);
    });
  } else {
    revealEls.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  // 6. Coordinated Hero Entrance (~1.1s) & Targeted Bar Animations
  if (!prefersReducedMotion && window.gsap) {
    if ($('#hero-section').length) {
      var heroTl = window.gsap.timeline({ defaults: { ease: 'power3.out' } });

      heroTl
        .from('#site-header a, #site-header nav', {
          y: -10,
          opacity: 0,
          duration: 0.45,
          stagger: 0.05,
          clearProps: 'transform,opacity'
        }, 0)
        .from('.hero-eyebrow', {
          y: 14,
          opacity: 0,
          duration: 0.45,
          clearProps: 'transform,opacity'
        }, 0.08)
        .from('.hero-line', {
          yPercent: 105,
          opacity: 0,
          duration: 0.6,
          stagger: 0.09,
          clearProps: 'transform,opacity'
        }, 0.16)
        .from('.hero-desc', {
          y: 16,
          opacity: 0,
          duration: 0.45,
          clearProps: 'transform,opacity'
        }, 0.36)
        .from('.hero-ctas', {
          y: 14,
          opacity: 0,
          duration: 0.45,
          clearProps: 'transform,opacity'
        }, 0.48)
        .from('.hero-visual', {
          y: 22,
          scale: 0.97,
          opacity: 0,
          duration: 0.65,
          clearProps: 'transform,opacity'
        }, 0.28)
        .from('.hero-pillar', {
          y: 14,
          opacity: 0,
          duration: 0.4,
          stagger: 0.06,
          clearProps: 'transform,opacity'
        }, 0.58);
    }

    // Pause continuous hero animations when off-screen or tab is hidden
    var heroEl = document.getElementById('hero-section');
    if (heroEl && 'IntersectionObserver' in window) {
      var isHeroInView = true;
      var syncHeroMotion = function () {
        if (isHeroInView && !document.hidden) {
          heroEl.classList.remove('hero-animations-paused');
        } else {
          heroEl.classList.add('hero-animations-paused');
        }
      };

      var heroObserver = new IntersectionObserver(
        function (entries) {
          isHeroInView = entries[0].isIntersecting;
          syncHeroMotion();
        },
        { threshold: 0.05 }
      );
      heroObserver.observe(heroEl);
      document.addEventListener('visibilitychange', syncHeroMotion);
    }
  }

  // 6b. Performance Marketing Bars & Percentage Counters (Never Empty Fallback)
  var perfCard = document.getElementById('perf-allocation-card');
  if (perfCard) {
    var bars = perfCard.querySelectorAll('[data-bar-target]');
    var animatePerfBars = function () {
      bars.forEach(function (bar, idx) {
        var target = parseInt(bar.getAttribute('data-bar-target'), 10) || 0;
        var counterEl = perfCard.querySelector('[data-counter-idx="' + idx + '"]');
        setTimeout(function () {
          bar.style.width = target + '%';
          if (counterEl && !prefersReducedMotion) {
            var start = 0;
            var duration = 850;
            var startTime = performance.now();
            function tickCounter(now) {
              var progress = Math.min(1, (now - startTime) / duration);
              var eased = 1 - Math.pow(1 - progress, 3);
              counterEl.textContent = Math.round(start + (target - start) * eased) + '%';
              if (progress < 1) requestAnimationFrame(tickCounter);
            }
            requestAnimationFrame(tickCounter);
          } else if (counterEl) {
            counterEl.textContent = target + '%';
          }
        }, idx * 180);
      });
    };

    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
      bars.forEach(function (b) { b.style.width = '0%'; });
      var perfObs = new IntersectionObserver(
        function (entries, obs) {
          if (entries[0].isIntersecting) {
            animatePerfBars();
            obs.unobserve(perfCard);
          }
        },
        { threshold: 0.25 }
      );
      perfObs.observe(perfCard);
    }
  }

  // 6c. SEO Search Visibility Unlimited Typing & Deleting Loop
  var seoDemo = document.getElementById('seo-demo');
  if (seoDemo && !prefersReducedMotion) {
    var seoQueryEl = document.getElementById('seo-typed-query');
    var seoSerpCard = seoDemo.querySelector('.seo-serp-card');
    var seoPillars = seoDemo.querySelectorAll('.seo-pillar');
    var seoQueries = [
      'digital marketing agency for global growth',
      'SEO services for growing businesses',
      'best digital marketing strategies',
      'website development for businesses',
      'how to generate more qualified leads',
      'local SEO services in India',
      'performance marketing for e-commerce',
      'international digital marketing solutions'
    ];
    var qIdx = 0;
    var charIdx = 0;
    var seoPhase = 'typing'; // typing | pause | deleting | gap
    var seoPauseUntil = 0;
    var seoInView = false;
    var seoPillarStep = 0;

    if (seoQueryEl) seoQueryEl.textContent = '';

    setInterval(function () {
      if (!seoInView || document.hidden || !seoQueryEl) return;
      var now = Date.now();
      if (now < seoPauseUntil) return;

      var currentQ = seoQueries[qIdx];

      if (seoPhase === 'typing') {
        if (charIdx < currentQ.length) {
          charIdx++;
          seoQueryEl.textContent = currentQ.slice(0, charIdx);
        } else {
          seoPhase = 'pause';
          seoPauseUntil = now + 1800;
          if (seoSerpCard) {
            seoSerpCard.style.opacity = '0.65';
            setTimeout(function () { if (seoSerpCard) seoSerpCard.style.opacity = '1'; }, 160);
          }
          if (seoPillars.length) {
            seoPillars.forEach(function (p) { p.classList.remove('is-active'); });
            seoPillars[seoPillarStep].classList.add('is-active');
            seoPillarStep = (seoPillarStep + 1) % seoPillars.length;
          }
        }
      } else if (seoPhase === 'pause') {
        seoPhase = 'deleting';
      } else if (seoPhase === 'deleting') {
        if (charIdx > 0) {
          charIdx = Math.max(0, charIdx - 2);
          seoQueryEl.textContent = currentQ.slice(0, charIdx);
        } else {
          seoPhase = 'gap';
          seoPauseUntil = now + 350;
          qIdx = (qIdx + 1) % seoQueries.length;
        }
      } else if (seoPhase === 'gap') {
        seoPhase = 'typing';
      }
    }, 45);

    if ('IntersectionObserver' in window) {
      var seoObs = new IntersectionObserver(
        function (entries) {
          seoInView = entries[0].isIntersecting;
        },
        { threshold: 0.15 }
      );
      seoObs.observe(seoDemo);
    }
  }

  // 6d. Global Reach Dotted SVG Map (Pause Offscreen + Interactive Country Highlight)
  var mapSection = document.getElementById('global-map-section');
  if (mapSection) {
    var mapSvg = document.getElementById('global-world-svg');
    var mapInView = true;

    function syncMapAnimations() {
      if (!mapSvg) return;
      var active = mapInView && !document.hidden && !prefersReducedMotion;
      if (active) {
        mapSection.classList.remove('map-animations-paused');
        if (typeof mapSvg.unpauseAnimations === 'function') mapSvg.unpauseAnimations();
      } else {
        mapSection.classList.add('map-animations-paused');
        if (typeof mapSvg.pauseAnimations === 'function') mapSvg.pauseAnimations();
      }
    }

    if ('IntersectionObserver' in window) {
      var mapObs = new IntersectionObserver(
        function (entries) {
          mapInView = entries[0].isIntersecting;
          syncMapAnimations();
        },
        { threshold: 0.08 }
      );
      mapObs.observe(mapSection);
      document.addEventListener('visibilitychange', syncMapAnimations);
    }

    var $badges = $(mapSection).find('.map-badge');
    var $arcs = $(mapSection).find('.map-arc');
    var $nodes = $(mapSection).find('.map-node-group');

    function highlightMarket(market) {
      if (!market || market === 'all') {
        $badges.removeClass('is-active');
        $arcs.removeClass('is-dimmed is-highlighted');
        $nodes.removeClass('is-dimmed');
        return;
      }
      $badges.removeClass('is-active').filter('[data-market="' + market + '"]').addClass('is-active');
      $arcs.each(function () {
        var m = $(this).data('market');
        $(this).toggleClass('is-highlighted', m === market).toggleClass('is-dimmed', m !== market);
      });
      $nodes.each(function () {
        var m = $(this).data('market');
        $(this).toggleClass('is-dimmed', m !== market && m !== 'india');
      });
    }

    $badges.on('mouseenter focus click', function () {
      var m = $(this).data('market');
      if ($(this).hasClass('is-active') && event && event.type === 'click') {
        highlightMarket('all');
      } else {
        highlightMarket(m);
      }
    });

    $(mapSection).on('mouseleave', function () {
      highlightMarket('all');
    });
  }

  // 6e. Working Process Repeating Connected Timeline
  var processTimeline = document.getElementById('process-timeline');
  if (processTimeline) {
    var procSteps = processTimeline.querySelectorAll('.process-step');
    var procInView = false;
    var procIdx = 0;
    var procPauseUntil = 0;

    if (prefersReducedMotion) {
      processTimeline.classList.add('is-animated');
      procSteps.forEach(function (s) { s.classList.add('is-active'); });
    } else {
      setInterval(function () {
        if (!procInView || document.hidden || !procSteps.length) return;
        var now = Date.now();
        if (now < procPauseUntil) return;

        if (procIdx === 0) {
          processTimeline.classList.add('is-animated');
        }
        if (procIdx < procSteps.length) {
          procSteps[procIdx].classList.add('is-active');
          procIdx++;
        } else {
          procPauseUntil = now + 2600;
          setTimeout(function () {
            if (!procInView || document.hidden) return;
            processTimeline.classList.remove('is-animated');
            procSteps.forEach(function (s) { s.classList.remove('is-active'); });
            procIdx = 0;
          }, 2200);
        }
      }, 320);

      if ('IntersectionObserver' in window) {
        var procObs = new IntersectionObserver(
          function (entries) {
            procInView = entries[0].isIntersecting;
          },
          { threshold: 0.18 }
        );
        procObs.observe(processTimeline);
      }
    }
  }

  // 6f. Unified Continuous Animation Lifecycle Controller ([data-continuous-section])
  var continuousSections = document.querySelectorAll('[data-continuous-section]');
  if (continuousSections.length && 'IntersectionObserver' in window) {
    var sectionVisibility = new Map();

    function syncSectionState(sec) {
      var isVis = !!sectionVisibility.get(sec) && !document.hidden && !prefersReducedMotion;
      sec.classList.toggle('animations-paused', !isVis);
      sec.querySelectorAll('svg').forEach(function (svg) {
        if (isVis && typeof svg.unpauseAnimations === 'function') svg.unpauseAnimations();
        if (!isVis && typeof svg.pauseAnimations === 'function') svg.pauseAnimations();
      });
    }

    var contObs = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          sectionVisibility.set(entry.target, entry.isIntersecting);
          syncSectionState(entry.target);
        });
      },
      { threshold: 0.06 }
    );

    continuousSections.forEach(function (sec) {
      sectionVisibility.set(sec, false);
      contObs.observe(sec);
    });

    document.addEventListener('visibilitychange', function () {
      continuousSections.forEach(syncSectionState);
    });
  }

  // 7. Compact Services Explorer (Section 02 - Smooth, Queue-Free Switching)
  var svcSwitchTimer = null;
  $('[data-svc-tab]').on('click', function () {
    var $tab = $(this);
    var key = $tab.data('svc-tab');
    if ($tab.hasClass('is-active')) return;

    $('[data-svc-tab]').removeClass('is-active').attr('aria-selected', 'false');
    $tab.addClass('is-active').attr('aria-selected', 'true');

    if (svcSwitchTimer) clearTimeout(svcSwitchTimer);
    var $panels = $('[data-svc-panel]');
    var $target = $panels.filter('[data-svc-panel="' + key + '"]');

    $panels.not($target).addClass('hidden').css({ opacity: 0, transform: 'translateY(6px)' });
    $target.removeClass('hidden').css({ opacity: 0, transform: 'translateY(6px)' });

    window.requestAnimationFrame(function () {
      svcSwitchTimer = setTimeout(function () {
        $target.css({
          transition: 'opacity 320ms cubic-bezier(0.22, 1, 0.36, 1), transform 320ms cubic-bezier(0.22, 1, 0.36, 1)',
          opacity: 1,
          transform: 'translateY(0)'
        });
      }, 16);
    });
  });

  // 8. Editorial Portfolio Category Filter (Section 09)
  $('[data-portfolio-filter]').on('click', function () {
    var filter = $(this).data('portfolio-filter');
    $('[data-portfolio-filter]')
      .removeClass('bg-brand-black text-white border-brand-black')
      .addClass('bg-transparent text-brand-black border-gray-300');
    $(this)
      .removeClass('bg-transparent text-brand-black border-gray-300')
      .addClass('bg-brand-black text-white border-brand-black');

    $('.gallery-card[data-portfolio-item]').each(function () {
      var itemCat = $(this).data('portfolio-item');
      if (filter === 'all' || itemCat === filter) {
        $(this).removeClass('hidden');
      } else {
        $(this).addClass('hidden');
      }
    });
  });

  // 8b. Continuous Editorial Case Study Storyboard Highlight (Section 10)
  var csSection = document.getElementById('case-study-section');
  if (csSection && !prefersReducedMotion) {
    var csInView = false;
    var storyStep = 0;

    setInterval(function () {
      if (!csInView || document.hidden) return;
      $(csSection).find('[data-story-track]').each(function () {
        var $nodes = $(this).find('.story-node');
        if (!$nodes.length) return;
        $nodes.removeClass('is-active');
        $nodes.eq(storyStep % $nodes.length).addClass('is-active');
      });
      storyStep++;
    }, 1800);

    if ('IntersectionObserver' in window) {
      var csObs = new IntersectionObserver(
        function (entries) {
          csInView = entries[0].isIntersecting;
        },
        { threshold: 0.1 }
      );
      csObs.observe(csSection);
    }
  }

  // 9. Before & After Comparison Slider
  $('.ba-slider').each(function () {
    var $slider = $(this);
    var $after = $slider.find('.ba-after');
    var $handle = $slider.find('.ba-handle');
    var isDragging = false;

    function updatePosition(clientX) {
      var rect = $slider[0].getBoundingClientRect();
      var pct = ((clientX - rect.left) / rect.width) * 100;
      pct = Math.max(8, Math.min(92, pct));
      $after.css('clip-path', 'inset(0 0 0 ' + pct + '%)');
      $handle.css('left', pct + '%');
    }

    $slider.on('mousedown touchstart', function (e) {
      isDragging = true;
      var clientX = e.type === 'touchstart' ? e.originalEvent.touches[0].clientX : e.clientX;
      updatePosition(clientX);
    });

    $(window).on('mousemove touchmove', function (e) {
      if (!isDragging) return;
      var clientX = e.type === 'touchmove' ? e.originalEvent.touches[0].clientX : e.clientX;
      updatePosition(clientX);
    });

    $(window).on('mouseup touchend', function () {
      isDragging = false;
    });
  });

  // 10. Marketing Budget Calculator (Smooth Animated Lead Counter)
  var $calcBudget = $('#calc-budget');
  var $calcCurrency = $('#calc-currency');
  var $calcCpl = $('#calc-cpl');
  var prevLeads = 100;

  function updateCalculator() {
    if (!$calcBudget.length) return;
    var rawBudget = parseFloat($calcBudget.val());
    var rawCpl = parseFloat($calcCpl.val());
    var budget = isNaN(rawBudget) ? 0 : Math.max(0, rawBudget);
    var cpl = isNaN(rawCpl) || rawCpl <= 0 ? 1 : rawCpl;
    var currency = $calcCurrency.val() || 'INR';
    var symbols = { INR: '₹', USD: '$', GBP: '£', AED: 'AED ' };
    var sym = symbols[currency] || '';

    var estimatedLeads = budget > 0 ? Math.floor(budget / cpl) : 0;
    var lowLeads = Math.max(0, Math.floor(estimatedLeads * 0.8));
    var highLeads = Math.ceil(estimatedLeads * 1.2);

    $('#calc-budget-display').text(sym + budget.toLocaleString());
    $('#calc-cpl-display').text(sym + cpl.toLocaleString());
    $('#calc-range-output').text(lowLeads.toLocaleString() + ' – ' + highLeads.toLocaleString() + ' leads/mo (estimate)');

    var leadsEl = document.getElementById('calc-leads-output');
    if (leadsEl) {
      if (!prefersReducedMotion && prevLeads !== estimatedLeads) {
        var startVal = prevLeads;
        var diff = estimatedLeads - startVal;
        var t0 = performance.now();
        function stepLead(now) {
          var p = Math.min(1, (now - t0) / 320);
          leadsEl.textContent = Math.round(startVal + diff * p).toLocaleString();
          if (p < 1) requestAnimationFrame(stepLead);
        }
        requestAnimationFrame(stepLead);
        leadsEl.classList.remove('calc-pop');
        void leadsEl.offsetWidth;
        leadsEl.classList.add('calc-pop');
      } else {
        leadsEl.textContent = estimatedLeads.toLocaleString();
      }
      prevLeads = estimatedLeads;
    }
  }

  $calcBudget.add($calcCurrency).add($calcCpl).on('input change', updateCalculator);
  updateCalculator();

  // 11. FAQ Accordion (Single Open at a Time, First Open by Default)
  $('[data-faq-group]').each(function () {
    var $group = $(this);
    var $items = $group.find('.faq-item');

    $items.each(function (idx) {
      var $item = $(this);
      var $btn = $item.find('[data-faq-btn]');
      var $panel = $item.find('[data-faq-panel]');
      if (idx === 0) {
        $item.addClass('is-active');
        $btn.attr('aria-expanded', 'true');
        $panel.show();
      } else {
        $item.removeClass('is-active');
        $btn.attr('aria-expanded', 'false');
        $panel.hide();
      }
    });
  });

  $(document).on('click', '[data-faq-btn]', function () {
    var $btn = $(this);
    var $item = $btn.closest('.faq-item');
    var $group = $btn.closest('[data-faq-group]');
    var $panel = $item.find('[data-faq-panel]');
    var isOpen = $item.hasClass('is-active');

    if (isOpen) {
      $item.removeClass('is-active');
      $btn.attr('aria-expanded', 'false');
      $panel.stop(true, true).slideUp(280);
      return;
    }

    // Close any currently open FAQ in this group
    $group.find('.faq-item.is-active').each(function () {
      var $openItem = $(this);
      $openItem.removeClass('is-active');
      $openItem.find('[data-faq-btn]').attr('aria-expanded', 'false');
      $openItem.find('[data-faq-panel]').stop(true, true).slideUp(280);
    });

    // Open the clicked FAQ
    $item.addClass('is-active');
    $btn.attr('aria-expanded', 'true');
    $panel.stop(true, true).slideDown(280);
  });

  // 12. Multi-Step Project Wizard
  var $wizard = $('#project-wizard');
  if ($wizard.length) {
    var currentStep = 1;
    var totalSteps = 4;

    function showStep(step) {
      currentStep = step;
      $wizard.find('[data-wizard-step]').addClass('hidden');
      $wizard.find('[data-wizard-step="' + step + '"]').removeClass('hidden');
      $wizard.find('[data-step-indicator]').each(function () {
        var s = parseInt($(this).data('step-indicator'), 10);
        if (s <= step) {
          $(this).addClass('bg-brand-orange text-white border-brand-orange').removeClass('bg-white text-gray-500 border-gray-200');
        } else {
          $(this).removeClass('bg-brand-orange text-white border-brand-orange').addClass('bg-white text-gray-500 border-gray-200');
        }
      });
    }

    $wizard.find('[data-wizard-next]').on('click', function () {
      if (currentStep < totalSteps) showStep(currentStep + 1);
    });

    $wizard.find('[data-wizard-prev]').on('click', function () {
      if (currentStep > 1) showStep(currentStep - 1);
    });

    $('#wizard-currency').on('change', function () {
      var cur = $(this).val();
      var ranges = {
        INR: ['₹25,000 – ₹50,000', '₹50,000 – ₹1,50,000', '₹1,50,000 – ₹5,00,000', '₹5,00,000+'],
        USD: ['$500 – $1,500', '$1,500 – $3,500', '$3,500 – $8,000', '$8,000+'],
        GBP: ['£400 – £1,200', '£1,200 – £3,000', '£3,000 – £6,500', '£6,500+'],
        AED: ['AED 2,000 – 5,000', 'AED 5,000 – 12,000', 'AED 12,000 – 30,000', 'AED 30,000+']
      };
      var opts = ranges[cur] || ranges.INR;
      var $budgetSelect = $('#wizard-budget');
      $budgetSelect.empty();
      opts.forEach(function (opt) {
        $budgetSelect.append('<option value="' + opt + '">' + opt + '</option>');
      });
      if (typeof window.refreshCustomSelect === 'function') {
        window.refreshCustomSelect($budgetSelect);
      }
    });
  }

  // 13. Premium Accessible Custom Dropdowns & Country Code Selector
  function buildCustomSelect($native) {
    if ($native.data('vip-enhanced')) return;
    $native.data('vip-enhanced', true);

    var isSearchable = $native.attr('data-searchable') === 'true' || $native.find('option').length > 6;
    var placeholder = $native.attr('data-placeholder') || '';
    var wrapperClass = $native.attr('data-wrapper-class') || '';

    $native.addClass('sr-only').attr('tabindex', '-1').attr('aria-hidden', 'true');

    var $wrap = $('<div class="vip-select ' + wrapperClass + '"></div>');
    var $trigger = $(
      '<button type="button" class="vip-select-trigger" aria-haspopup="listbox" aria-expanded="false">' +
        '<span class="vip-select-value flex items-center gap-2 truncate"></span>' +
        '<svg class="vip-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>' +
      '</button>'
    );
    var $menu = $('<div class="vip-select-menu" role="listbox"></div>');
    var $searchInput = null;
    if (isSearchable) {
      var $searchWrap = $('<div class="vip-select-search-wrap"></div>');
      $searchInput = $('<input type="text" class="vip-select-search" placeholder="Search..." aria-label="Filter options">');
      $searchWrap.append($searchInput);
      $menu.append($searchWrap);
    }
    var $list = $('<div class="vip-select-list"></div>');
    $menu.append($list);

    $wrap.append($trigger).append($menu);
    $native.after($wrap);

    function syncTrigger() {
      var $selected = $native.find('option:selected');
      var text = $selected.length ? $selected.text() : placeholder;
      var flag = $selected.attr('data-flag') || '';
      var isPlaceholder = !$selected.val() && placeholder;
      var $valSpan = $trigger.find('.vip-select-value');
      $valSpan.empty();
      if (flag) {
        $valSpan.append('<img src="' + flag + '" alt="" class="vip-select-flag">');
      }
      var $txt = $('<span></span>').text(text);
      if (isPlaceholder) $txt.addClass('text-gray-400');
      $valSpan.append($txt);
    }

    function renderOptions(filterText) {
      var q = (filterText || '').toLowerCase().trim();
      var currentVal = $native.val();
      $list.empty();

      $native.find('option').each(function () {
        var $opt = $(this);
        var val = $opt.attr('value');
        if (val === undefined) val = $opt.text();
        var text = $opt.text();
        var flag = $opt.attr('data-flag') || '';
        var searchMeta = ($opt.attr('data-search') || text).toLowerCase();

        if (q && searchMeta.indexOf(q) === -1) return;

        var $item = $('<div class="vip-select-option" role="option" tabindex="-1"></div>');
        $item.attr('data-value', val);
        if (val === currentVal) {
          $item.addClass('is-selected').attr('aria-selected', 'true');
        }
        if (flag) {
          $item.append('<img src="' + flag + '" alt="" class="vip-select-flag">');
        }
        $item.append($('<span></span>').text(text));

        $item.on('click', function (e) {
          e.stopPropagation();
          $native.val(val).trigger('change');
          syncTrigger();
          closeMenu();
          $trigger.focus();
        });

        $list.append($item);
      });

      if ($list.children().length === 0) {
        $list.append('<div class="px-3 py-2 text-xs text-gray-400">No matching options</div>');
      }
    }

    function openMenu() {
      $('.vip-select.is-open').not($wrap).each(function () {
        $(this).removeClass('is-open').find('.vip-select-trigger').attr('aria-expanded', 'false');
      });
      renderOptions('');
      $wrap.addClass('is-open');
      $trigger.attr('aria-expanded', 'true');
      if ($searchInput) {
        $searchInput.val('');
        setTimeout(function () { $searchInput.focus(); }, 20);
      }
    }

    function closeMenu() {
      $wrap.removeClass('is-open');
      $trigger.attr('aria-expanded', 'false');
    }

    $trigger.on('click', function (e) {
      e.stopPropagation();
      if ($wrap.hasClass('is-open')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    if ($searchInput) {
      $searchInput.on('input', function () {
        renderOptions($(this).val());
      });
      $searchInput.on('click', function (e) { e.stopPropagation(); });
    }

    $wrap.on('keydown', function (e) {
      if (e.key === 'Escape') {
        closeMenu();
        $trigger.focus();
      } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        if (!$wrap.hasClass('is-open')) {
          e.preventDefault();
          openMenu();
          return;
        }
        e.preventDefault();
        var $opts = $list.find('.vip-select-option');
        if (!$opts.length) return;
        var idx = $opts.index($opts.filter('.is-highlighted'));
        idx = e.key === 'ArrowDown' ? (idx + 1) % $opts.length : (idx - 1 + $opts.length) % $opts.length;
        $opts.removeClass('is-highlighted').eq(idx).addClass('is-highlighted')[0].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'Enter' && $wrap.hasClass('is-open')) {
        var $hi = $list.find('.vip-select-option.is-highlighted');
        if ($hi.length) {
          e.preventDefault();
          $hi.trigger('click');
        }
      }
    });

    $native.data('vip-sync', function () {
      syncTrigger();
      if ($wrap.hasClass('is-open')) renderOptions('');
    });

    syncTrigger();
  }

  window.refreshCustomSelect = function ($select) {
    var syncFn = $select.data('vip-sync');
    if (typeof syncFn === 'function') syncFn();
  };

  $('select[data-custom-select]').each(function () {
    buildCustomSelect($(this));
  });

  $(document).on('click', function () {
    $('.vip-select.is-open').removeClass('is-open').find('.vip-select-trigger').attr('aria-expanded', 'false');
  });

  // 14. Hero Interactive Discipline Switcher (Cycles or Clicks, Paused Offscreen)
  var $heroTabs = $('[data-hero-tab]');
  if ($heroTabs.length) {
    var heroSlides = {
      brand: {
        title: 'Branding · Websites · Campaigns',
        badge: 'Full-Service',
        img: 'assets/images/studio-showcase.webp'
      },
      ads: {
        title: 'Meta Ads · Google Search · Retargeting',
        badge: 'Paid Media',
        img: 'assets/images/portfolio-ecommerce.webp'
      },
      seo: {
        title: 'Technical SEO · Local Visibility · Content',
        badge: 'Organic Growth',
        img: 'assets/images/portfolio-realestate.webp'
      },
      web: {
        title: 'Custom Web Apps · Shopify · Android',
        badge: 'Engineering',
        img: 'assets/images/web-app-showcase.webp'
      }
    };

    function activateHeroTab(key) {
      var data = heroSlides[key];
      if (!data) return;
      $heroTabs.removeClass('is-active').attr('aria-selected', 'false');
      $heroTabs.filter('[data-hero-tab="' + key + '"]').addClass('is-active').attr('aria-selected', 'true');
      $('#hero-stage-title').text(data.title);
      $('#hero-stage-badge').text(data.badge);
      $('#hero-stage-img').attr('src', data.img);
    }

    $heroTabs.on('click', function () {
      activateHeroTab($(this).data('hero-tab'));
    });

    if (!prefersReducedMotion) {
      var keys = ['brand', 'ads', 'seo', 'web'];
      var currentIdx = 0;
      setInterval(function () {
        var heroSec = document.getElementById('hero-section');
        if (document.hidden || (heroSec && heroSec.classList.contains('hero-animations-paused'))) return;
        currentIdx = (currentIdx + 1) % keys.length;
        activateHeroTab(keys[currentIdx]);
      }, 4500);
    }
  }

  // 13. Accessible Client-Side Form Validation (Phase 1 Frontend Preview)
  $('form[data-validate-form]').on('submit', function (e) {
    e.preventDefault();
    var $form = $(this);
    var valid = true;

    $form.find('[data-error-msg]').addClass('hidden').text('');
    $form.find('input, textarea, select').each(function () {
      var $field = $(this);
      var val = ($field.val() || '').toString().trim();
      var type = $field.attr('type');
      var isReq = $field.prop('required');
      var err = '';

      if (isReq && !val) {
        err = 'This field is required.';
      } else if (val && type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
        err = 'Please enter a valid email address.';
      } else if (val && type === 'url' && !/^https?:\/\/[^\s/$.?#].[^\s]*$/i.test(val)) {
        err = 'Please enter a valid URL starting with http:// or https://';
      } else if (val && type === 'tel' && val.replace(/\D/g, '').length < 7) {
        err = 'Please enter a valid phone number (at least 7 digits).';
      }

      if (err) {
        valid = false;
        $field.addClass('border-red-500');
        $field.siblings('.vip-select').find('.vip-select-trigger').addClass('border-red-500');
        var $errEl = $field.closest('div').find('[data-error-msg]');
        if (!$errEl.length) $errEl = $field.closest('div').parent().find('[data-error-msg]');
        if ($errEl.length) $errEl.text(err).removeClass('hidden');
      } else {
        $field.removeClass('border-red-500');
        $field.siblings('.vip-select').find('.vip-select-trigger').removeClass('border-red-500');
      }
    });

    var $status = $form.find('[data-form-status]');
    if (valid && $status.length) {
      $status
        .removeClass('hidden bg-red-50 text-red-700 border-red-200')
        .addClass('bg-yellow-50 text-gray-900 border-yellow-300')
        .html(
          '<strong>Validation passed (Phase 1 Frontend Preview):</strong> Backend submission will be connected in Phase 2 (Core PHP &amp; MySQL). To connect immediately, reach us via <a href="https://wa.me/917000153244" target="_blank" rel="noopener noreferrer" class="underline font-semibold text-brand-orange">WhatsApp (+91 7000153244)</a> or <a href="mailto:vipdigitalhub@gmail.com" class="underline font-semibold text-brand-orange">vipdigitalhub@gmail.com</a>.'
        );
    }
  });
})(jQuery);
