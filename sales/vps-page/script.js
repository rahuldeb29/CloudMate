/* CloudMate VPS landing page — standalone vanilla JS (no libraries, no main-site scripts). */
(function () {
  'use strict';

  var readJSON = function (id, fallback) {
    try { return JSON.parse(document.getElementById(id).textContent); } catch (e) { return fallback; }
  };
  var CFG = readJSON('vo-config', {});
  var PLANS = readJSON('vo-plans', []);
  var body = document.body;
  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var store = {
    get: function (s, k) { try { return window[s].getItem(k); } catch (e) { return null; } },
    set: function (s, k, v) { try { window[s].setItem(k, v); } catch (e) { /* private mode */ } }
  };
  var currency = body.getAttribute('data-currency') === 'USD' ? 'USD' : 'INR';
  var fmt = function (amount, cur) {
    return cur === 'INR' ? '₹' + Number(amount).toLocaleString('en-IN') : '$' + Number(amount).toLocaleString('en-US');
  };
  var uid = function () {
    var a = new Uint8Array(12);
    (window.crypto || window.msCrypto).getRandomValues(a);
    return Array.prototype.map.call(a, function (b) { return ('0' + b.toString(16)).slice(-2); }).join('');
  };

  /* ------------------------------------------------------------------
   * Campaign attribution (utm_*, fbclid) — kept for this browser session.
   * ------------------------------------------------------------------ */
  var ATTR_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'];
  var attr = {};
  try { attr = JSON.parse(store.get('sessionStorage', 'vo_attr') || '{}') || {}; } catch (e) { attr = {}; }
  (function () {
    var params = new URLSearchParams(window.location.search);
    var fresh = false;
    ATTR_KEYS.forEach(function (k) {
      var v = params.get(k);
      if (v && /^[\w\-.~:%+\/ |]{1,200}$/.test(v)) { attr[k] = v; fresh = true; }
    });
    if (attr.fbclid && (fresh || !attr.fbc)) { attr.fbc = 'fb.1.' + Date.now() + '.' + attr.fbclid; }
    store.set('sessionStorage', 'vo_attr', JSON.stringify(attr));
  })();

  var withAttribution = function (url) {
    try {
      var u = new URL(url, window.location.href);
      ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'].forEach(function (k) {
        if (attr[k]) { u.searchParams.set(k, attr[k]); }
      });
      return u.toString();
    } catch (e) { return url; }
  };

  /* ------------------------------------------------------------------
   * Meta Pixel (+ optional Conversions API relay) — consent-aware.
   * Nothing loads unless a real Pixel ID is configured server-side.
   * ------------------------------------------------------------------ */
  var tracking = {
    enabled: /^\d{10,20}$/.test(CFG.pixelId || ''),
    consent: function () {
      if (!CFG.consentRequired) { return 'granted'; }
      return store.get('localStorage', 'vo_consent') || '';
    },
    loaded: false,
    sent: {},
    load: function () {
      if (!this.enabled || this.loaded || this.consent() !== 'granted') { return; }
      this.loaded = true;
      /* Standard Meta Pixel bootstrap */
      var f = window, b = document;
      if (!f.fbq) {
        var n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
        if (!f._fbq) { f._fbq = n; }
        n.push = n; n.loaded = true; n.version = '2.0'; n.queue = [];
        var t = b.createElement('script'); t.async = true; t.src = 'https://connect.facebook.net/en_US/fbevents.js';
        var s = b.getElementsByTagName('script')[0]; s.parentNode.insertBefore(t, s);
      }
      window.fbq('init', CFG.pixelId);
      this.track('PageView');
    },
    fbp: function () {
      var m = document.cookie.match(/(?:^|;\s*)_fbp=([^;]+)/);
      return m ? decodeURIComponent(m[1]) : '';
    },
    /** Fires a browser event and, when CAPI is configured, the same event server-side (deduplicated by eventID). */
    track: function (name, params, eventId, onceKey) {
      if (!this.enabled || this.consent() !== 'granted') { return false; }
      if (onceKey) { if (this.sent[onceKey]) { return true; } this.sent[onceKey] = true; }
      if (!this.loaded) { this.load(); if (name === 'PageView') { return true; } }
      eventId = eventId || uid();
      window.fbq('track', name, params || {}, { eventID: eventId });
      if (CFG.capi && name !== 'Lead') {
        var payload = JSON.stringify({
          event_name: name, event_id: eventId, consent: 'granted', page_url: window.location.href,
          fbp: this.fbp(), fbc: attr.fbc || '',
          value: params && params.value, currency: params && params.currency,
          content_ids: params && params.content_ids, content_name: params && params.content_name
        });
        try {
          if (!(navigator.sendBeacon && navigator.sendBeacon('track.php', new Blob([payload], { type: 'application/json' })))) {
            fetch('track.php', { method: 'POST', body: payload, headers: { 'Content-Type': 'application/json' }, keepalive: true, credentials: 'same-origin' });
          }
        } catch (e) { /* tracking must never break the page */ }
      }
      return true; // sent (callers only spend their one-time trigger when this is true)
    }
  };

  var banner = $('#cookie-banner');
  var setConsent = function (value) {
    store.set('localStorage', 'vo_consent', value);
    if (banner) { banner.hidden = true; }
    if (value === 'granted') { tracking.load(); }
    else if (tracking.loaded) { window.location.reload(); } // withdraw: reload without the Pixel
  };
  if (tracking.enabled) {
    if (tracking.consent() === 'granted') { tracking.load(); }
    else if (banner && !tracking.consent()) { banner.hidden = false; }
  }
  $$('[data-consent]').forEach(function (btn) {
    btn.addEventListener('click', function () { setConsent(btn.getAttribute('data-consent')); });
  });
  $$('[data-cookie-settings]').forEach(function (btn) {
    btn.addEventListener('click', function () { if (banner) { banner.hidden = false; var b = $('button', banner); if (b) { b.focus(); } } });
  });

  /* ------------------------------------------------------------------
   * In-page links: smooth scroll (CSS) + move focus for keyboard users.
   * ------------------------------------------------------------------ */
  $$('a[data-scroll]').forEach(function (a) {
    a.addEventListener('click', function (ev) {
      var id = (a.getAttribute('href') || '').replace(/^.*#/, '');
      var target = id && document.getElementById(id);
      if (!target) { return; }
      ev.preventDefault();
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
      if (history.replaceState) { history.replaceState(null, '', '#' + id); }
      window.setTimeout(function () { target.focus({ preventScroll: true }); }, reduce ? 0 : 450);
    });
  });

  /* ------------------------------------------------------------------
   * Currency switch (INR / USD) — updates prices and checkout links.
   * ------------------------------------------------------------------ */
  var applyCurrency = function (cur) {
    currency = cur;
    body.setAttribute('data-currency', cur);
    $$('.price-swap').forEach(function (el) {
      var v = el.getAttribute(cur === 'USD' ? 'data-usd' : 'data-inr');
      if (v) { el.textContent = v; }
    });
    $$('[data-currency-switch]').forEach(function (el) {
      el.setAttribute('aria-pressed', el.getAttribute('data-currency-switch') === cur ? 'true' : 'false');
    });
    $$('a[data-checkout]').forEach(function (a) {
      var plan = PLANS[+a.getAttribute('data-checkout')];
      if (plan) { a.href = withAttribution(plan.url[cur]); }
    });
    if (CFG) { CFG.currency = cur; }
  };
  $$('[data-currency-switch]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      ev.preventDefault();
      var cur = el.getAttribute('data-currency-switch');
      applyCurrency(cur);
      try {
        var u = new URL(window.location.href);
        u.searchParams.set('currency', cur.toLowerCase());
        history.replaceState(null, '', u.pathname + u.search + u.hash);
      } catch (e) { /* ignore */ }
    });
  });
  applyCurrency(currency); // also appends attribution to checkout links

  /* ------------------------------------------------------------------
   * Checkout clicks → InitiateCheckout (never Purchase).
   * ------------------------------------------------------------------ */
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest && ev.target.closest('a[data-checkout]');
    if (!a) { return; }
    var plan = PLANS[+a.getAttribute('data-checkout')];
    if (!plan) { return; }
    tracking.track('InitiateCheckout', {
      value: plan.price[currency], currency: currency, content_ids: [plan.id], content_type: 'product', content_name: plan.id, num_items: 1
    });
  });

  /* Navbar (cloudmate.in style): notice bar, dropdowns, mobile drawer, Products panel. */
  (function () {
    var nav = $('.cm-nav');
    if (!nav) { return; }
    var overlay = $('[data-nav-overlay]', nav);
    var drawer = $('#cm-links');
    var burger = $('[data-menu-open]', nav);
    var panel = $('#cm-products');
    var prodBtn = $('[data-products-open]', nav);
    var ddBtns = $$('[data-dd]', nav);
    var wide = window.matchMedia('(min-width: 1200px)');
    var lastFocus = null;

    var setDd = function (b, open) {
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
      var m = document.getElementById(b.getAttribute('aria-controls'));
      if (m) { m.hidden = !open; }
    };
    var closeDd = function (except) { ddBtns.forEach(function (b) { if (b !== except) { setDd(b, false); } }); };
    ddBtns.forEach(function (b) {
      var li = b.parentElement;
      b.addEventListener('click', function (ev) { ev.stopPropagation(); var open = b.getAttribute('aria-expanded') !== 'true'; closeDd(b); setDd(b, open); });
      if (li.classList.contains('cm-link')) { // desktop menus also open on hover, like the main site
        li.addEventListener('mouseenter', function () { if (wide.matches) { closeDd(b); setDd(b, true); } });
        li.addEventListener('mouseleave', function () { if (wide.matches) { setDd(b, false); } });
      }
    });
    document.addEventListener('click', function (ev) { if (!ev.target.closest('.cm-link, .cm-user')) { closeDd(); } });

    var anyOpen = function () { return (drawer && drawer.classList.contains('is-open')) || (panel && !panel.hidden); };
    var sync = function () { overlay.hidden = !anyOpen(); document.documentElement.classList.toggle('nav-locked', anyOpen()); };
    var openDrawer = function () { lastFocus = document.activeElement; drawer.classList.add('is-open'); burger.setAttribute('aria-expanded', 'true'); sync(); var f = $('a, button', drawer); if (f) { window.setTimeout(function () { f.focus(); }, 30); } };
    var closeDrawer = function () { if (!drawer.classList.contains('is-open')) { return false; } drawer.classList.remove('is-open'); burger.setAttribute('aria-expanded', 'false'); closeDd(); sync(); if (lastFocus) { lastFocus.focus(); } return true; };
    var openPanel = function () { lastFocus = document.activeElement; panel.hidden = false; prodBtn.setAttribute('aria-expanded', 'true'); sync(); $('[data-products-close]', panel).focus(); };
    var closePanel = function () { if (panel.hidden) { return false; } panel.hidden = true; prodBtn.setAttribute('aria-expanded', 'false'); sync(); if (lastFocus) { lastFocus.focus(); } return true; };

    if (burger) { burger.addEventListener('click', openDrawer); }
    $$('[data-menu-close]', nav).forEach(function (b) { b.addEventListener('click', closeDrawer); });
    if (prodBtn) { prodBtn.addEventListener('click', openPanel); }
    $$('[data-products-close]', nav).forEach(function (b) { b.addEventListener('click', closePanel); });
    overlay.addEventListener('click', function () { closeDrawer(); closePanel(); });
    document.addEventListener('keydown', function (ev) {
      if (ev.key !== 'Escape') { return; }
      var openBtn = ddBtns.filter(function (b) { return b.getAttribute('aria-expanded') === 'true'; })[0];
      if (openBtn) { closeDd(); openBtn.focus(); return; }
      if (!closePanel()) { closeDrawer(); }
    });
    var onWide = function () { closeDd(); if (wide.matches) { closeDrawer(); } };
    if (wide.addEventListener) { wide.addEventListener('change', onWide); } else if (wide.addListener) { wide.addListener(onWide); }

    // Notice bar: closing it hides it for the rest of this browser session.
    var notice = $('[data-notice]', nav);
    var noticeClose = $('[data-notice-close]', nav);
    try { if (notice && sessionStorage.getItem('vo_notice_closed') === '1') { notice.hidden = true; } } catch (e) { /* storage blocked */ }
    if (noticeClose) {
      noticeClose.addEventListener('click', function () { notice.hidden = true; try { sessionStorage.setItem('vo_notice_closed', '1'); } catch (e) { /* ignore */ } });
    }
  })();

  /* Contact intent (phone link) */
  $$('[data-contact-intent]').forEach(function (a) {
    a.addEventListener('click', function () { tracking.track('Contact', { content_name: 'Phone call' }, null, 'contact-phone'); });
  });

  /* ViewContent when the pricing table is first seen */
  var plansSection = $('#plans');
  if (plansSection && 'IntersectionObserver' in window) {
    var vio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) {
          // Keep observing until consent allows the event, so a pre-consent view is not lost.
          var sent = tracking.track('ViewContent', { content_name: 'VPS plans', content_type: 'product', content_ids: PLANS.map(function (p) { return p.id; }) }, null, 'vc-plans');
          if (sent || !tracking.enabled) { vio.disconnect(); }
        }
      });
    }, { threshold: 0.25 });
    vio.observe(plansSection);
  }

  /* ------------------------------------------------------------------
   * Accordions
   * ------------------------------------------------------------------ */
  $$('[data-accordion]').forEach(function (group) {
    var single = group.hasAttribute('data-single');
    $$('.acc__btn', group).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var open = btn.getAttribute('aria-expanded') !== 'true';
        if (single && open) {
          $$('.acc__btn[aria-expanded="true"]', group).forEach(function (other) {
            if (other !== btn) { setAcc(other, false); }
          });
        }
        setAcc(btn, open);
      });
    });
  });
  function setAcc(btn, open) {
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    var panel = document.getElementById(btn.getAttribute('aria-controls'));
    if (panel) { panel.hidden = !open; }
    var item = btn.closest('.acc');
    if (item) { item.classList.toggle('is-open', open); }
  }

  /* ------------------------------------------------------------------
   * Plan features modal (focus trap, Escape, focus return, scroll lock)
   * ------------------------------------------------------------------ */
  var modal = $('#plan-modal');
  var dialog = modal && $('.modal__dialog', modal);
  var lastFocus = null;
  var esc = function (s) {
    return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
  };
  var openModal = function (index, trigger) {
    var p = PLANS[index];
    if (!p || !modal) { return; }
    lastFocus = trigger || document.activeElement;
    $('.modal__title', modal).textContent = p.id + ' · ' + p.type;
    $('.modal__price', modal).innerHTML = '<strong>' + esc(fmt(p.price[currency], currency)) + '</strong>/mo · billed monthly' +
      (currency === 'INR' ? ' · + 18% GST' : '');
    var specs = [
      [p.cores, p.cores > 1 ? 'vCPU cores' : 'vCPU core'], [p.ram, 'RAM (DDR4)'], [p.storage, 'SSD storage'],
      [p.uplink, 'Uplink'], [p.traffic, 'Traffic / month'], ['1', 'Dedicated IPv4']
    ];
    $('.modal__specs', modal).innerHTML = specs.map(function (s) {
      return '<div><dt>' + esc(s[1]) + '</dt><dd>' + esc(s[0]) + '</dd></div>';
    }).join('');
    $('.modal__list', modal).innerHTML = (CFG.included || []).map(function (t) {
      return '<li><svg aria-hidden="true"><use href="#i-check"/></svg>' + esc(t) + '</li>';
    }).join('');
    var cta = $('.modal__cta', modal);
    cta.setAttribute('data-checkout', String(index));
    cta.href = withAttribution(p.url[currency]);
    cta.textContent = 'Get ' + p.id + ' Now';
    modal.hidden = false;
    body.classList.add('has-modal');
    dialog.focus();
    tracking.track('ViewContent', { content_name: p.id, content_ids: [p.id], content_type: 'product', value: p.price[currency], currency: currency }, null, 'vc-' + p.id);
  };
  var closeModal = function () {
    if (!modal || modal.hidden) { return; }
    modal.hidden = true;
    body.classList.remove('has-modal');
    if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
  };
  $$('[data-features]').forEach(function (btn) {
    btn.addEventListener('click', function () { openModal(+btn.getAttribute('data-features'), btn); });
  });
  if (modal) {
    $$('[data-close]', modal).forEach(function (el) { el.addEventListener('click', closeModal); });
    modal.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' || ev.key === 'Esc') { ev.preventDefault(); closeModal(); return; }
      if (ev.key !== 'Tab') { return; }
      var f = $$('a[href], button:not([disabled])', dialog).filter(function (el) { return el.offsetParent !== null; });
      if (!f.length) { return; }
      var first = f[0], last = f[f.length - 1];
      if (ev.shiftKey && (document.activeElement === first || document.activeElement === dialog)) { ev.preventDefault(); last.focus(); }
      else if (!ev.shiftKey && document.activeElement === last) { ev.preventDefault(); first.focus(); }
    });
  }

  /* ------------------------------------------------------------------
   * Trustpilot widget — loaded only when the reviews section approaches.
   * ------------------------------------------------------------------ */
  var tp = $('.trustpilot-widget');
  if (tp && 'IntersectionObserver' in window) {
    var tio = new IntersectionObserver(function (entries) {
      if (!entries.some(function (en) { return en.isIntersecting; })) { return; }
      tio.disconnect();
      var s = document.createElement('script');
      s.src = 'https://widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js';
      s.async = true;
      s.onload = function () { if (window.Trustpilot && window.Trustpilot.loadFromElement) { window.Trustpilot.loadFromElement(tp, true); } };
      document.head.appendChild(s);
    }, { rootMargin: '600px 0px' });
    tio.observe(tp);
  }

  /* ------------------------------------------------------------------
   * Reviews carousel (native scroll-snap; buttons and dots only steer it)
   * ------------------------------------------------------------------ */
  $$('[data-carousel]').forEach(function (car) {
    var track = car.querySelector('.rev-track');
    var cards = track ? track.querySelectorAll('.rev-card') : [];
    var dots = car.querySelectorAll('.rev-dots span');
    var prev = car.querySelector('[data-dir="-1"]');
    var next = car.querySelector('[data-dir="1"]');
    if (!track || !cards.length) { return; }
    var step = function () { return cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth; };
    var update = function () {
      var max = track.scrollWidth - track.clientWidth - 2;
      var idx = Math.round(track.scrollLeft / step());
      if (track.scrollLeft >= max) { idx = cards.length - 1; }
      Array.prototype.forEach.call(dots, function (d, i) { d.classList.toggle('is-active', i === idx); });
      if (prev) { prev.disabled = track.scrollLeft <= 2; }
      if (next) { next.disabled = track.scrollLeft >= max; }
    };
    [prev, next].forEach(function (b) {
      if (!b) { return; }
      b.addEventListener('click', function () {
        var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.scrollBy({ left: Number(b.getAttribute('data-dir')) * step(), behavior: still ? 'auto' : 'smooth' });
      });
    });
    track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
    window.addEventListener('resize', update);
    update();
  });

  /* ------------------------------------------------------------------
   * Contact sales form
   * ------------------------------------------------------------------ */
  var form = $('#contact-form');
  if (!form) { return; }
  var statusEl = $('.form-status', form);
  var submitBtn = $('.btn--submit', form);
  var msg = $('#f-message');
  var count = $('#f-count');
  var tokenPromise = null;
  var busy = false;
  var contactFired = false;

  ATTR_KEYS.forEach(function (k) { if (form.elements[k] && attr[k]) { form.elements[k].value = attr[k]; } });

  var MIN_FILL_MS = 4500; // server rejects submissions made < 4 s after the token was issued
  var tokenAt = 0;
  var getToken = function (force) {
    if (tokenPromise && !force) { return tokenPromise; }
    tokenPromise = fetch('contact.php?action=token', {
      method: 'POST', credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' }
    }).then(function (r) { return r.json(); }).then(function (d) {
      if (!d || !d.token) { throw new Error('token'); }
      form.elements.csrf_token.value = d.token;
      tokenAt = Date.now();
      return d.token;
    }).catch(function (e) { tokenPromise = null; throw e; });
    return tokenPromise;
  };
  /* Resolves once the token is old enough for the server's anti-bot timer (real users never notice). */
  var tokenReady = function (force) {
    return getToken(force).then(function (t) {
      var wait = MIN_FILL_MS - (Date.now() - tokenAt);
      return wait > 0 ? new Promise(function (res) { window.setTimeout(function () { res(t); }, wait); }) : t;
    });
  };
  form.addEventListener('focusin', function () {
    getToken().catch(function () { /* retried on submit */ });
    // Contact fires on the first focus after consent; focus before consent does not use it up.
    if (!contactFired && tracking.track('Contact', { content_name: 'Contact sales form' }, null, 'contact-form')) { contactFired = true; }
  });
  // Fetch the token as the form approaches the viewport, so it is ready before anyone types.
  if ('IntersectionObserver' in window) {
    var fio = new IntersectionObserver(function (entries) {
      if (entries.some(function (en) { return en.isIntersecting; })) { fio.disconnect(); getToken().catch(function () {}); }
    }, { rootMargin: '400px 0px' });
    fio.observe(form);
  }

  var updateCount = function () {
    var n = msg.value.trim().length;
    count.innerHTML = String(msg.value.length) + '/1000 · min <b>50</b>'; // number only, no user text
    count.classList.toggle('is-ok', n >= 50);
  };
  msg.addEventListener('input', updateCount);
  updateCount();

  var rules = {
    name: function (v) {
      v = v.trim();
      if (!v) { return 'Please enter your full name.'; }
      if (v.length < 2 || v.length > 100 || !/^[\p{L}\p{M}][\p{L}\p{M} .'\-]*$/u.test(v)) { return 'Please use letters, spaces, apostrophes and hyphens only.'; }
      return '';
    },
    email: function (v) {
      v = v.trim();
      if (!v) { return 'Please enter your email address.'; }
      return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) && v.length <= 254 ? '' : 'Please enter a valid email address.';
    },
    service_type: function (v) { return v ? '' : 'Please select the service you are interested in.'; },
    message: function (v) {
      var n = v.trim().length;
      if (n < 50) { return 'Please tell us a little more (at least 50 characters, ' + (50 - n) + ' to go).'; }
      return v.length > 1000 ? 'Please keep your message under 1,000 characters.' : '';
    }
  };
  var setError = function (name, text) {
    var input = form.elements[name];
    var err = document.getElementById('e-' + name);
    if (err) { err.textContent = text || ''; }
    if (input && input.setAttribute) { if (text) { input.setAttribute('aria-invalid', 'true'); } else { input.removeAttribute('aria-invalid'); } }
  };
  var validateField = function (name) {
    var input = form.elements[name];
    var text = rules[name](input && input.value !== undefined ? input.value : '');
    setError(name, text);
    return text;
  };
  Object.keys(rules).forEach(function (name) {
    var input = form.elements[name];
    if (!input) { return; }
    var touched = false;
    input.addEventListener('blur', function () { if (input.value || touched) { touched = true; validateField(name); } });
    input.addEventListener(input.type === 'checkbox' || input.tagName === 'SELECT' ? 'change' : 'input', function () {
      if (input.getAttribute('aria-invalid') === 'true') { validateField(name); }
    });
  });

  /* ------------------------------------------------------------------
   * Custom "Service" dropdown (listbox) on top of the native select.
   * The select stays in the form: it holds the value, is validated and submitted,
   * and is what visitors without JavaScript use.
   * ------------------------------------------------------------------ */
  (function () {
    var select = form.elements.service_type;
    var box = select && select.closest('.fbox');
    if (!box) { return; }
    var opts = Array.prototype.filter.call(select.options, function (o) { return o.value !== ''; });
    var placeholder = (select.querySelector('option[value=""]') || {}).textContent || 'Select';
    var labelEl = document.querySelector('label[for="' + select.id + '"]');
    if (labelEl && !labelEl.id) { labelEl.id = select.id + '-label'; }

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'dd__btn';
    btn.id = select.id + '-btn';
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('aria-labelledby', (labelEl ? labelEl.id + ' ' : '') + btn.id);
    btn.setAttribute('aria-describedby', select.getAttribute('aria-describedby') || '');
    var val = document.createElement('span');
    val.className = 'dd__val';
    btn.appendChild(val);

    var list = document.createElement('ul');
    list.className = 'dd__list';
    list.id = select.id + '-list';
    list.setAttribute('role', 'listbox');
    list.setAttribute('tabindex', '-1');
    if (labelEl) { list.setAttribute('aria-labelledby', labelEl.id); }
    list.hidden = true;
    btn.setAttribute('aria-controls', list.id);
    var items = opts.map(function (o, i) {
      var li = document.createElement('li');
      li.id = list.id + '-' + i;
      li.setAttribute('role', 'option');
      li.setAttribute('aria-selected', 'false');
      li.setAttribute('data-value', o.value);
      li.textContent = o.textContent;
      list.appendChild(li);
      return li;
    });

    box.classList.add('dd');
    select.classList.add('dd__native');
    select.setAttribute('tabindex', '-1');
    select.setAttribute('aria-hidden', 'true');
    box.insertBefore(btn, select);
    box.appendChild(list);

    var active = -1;
    var sync = function () {
      var idx = opts.findIndex(function (o) { return o.value === select.value; });
      val.textContent = idx >= 0 ? opts[idx].textContent : placeholder;
      btn.classList.toggle('has-value', idx >= 0);
      items.forEach(function (li, i) { li.setAttribute('aria-selected', i === idx ? 'true' : 'false'); });
      btn.setAttribute('aria-invalid', select.getAttribute('aria-invalid') === 'true' ? 'true' : 'false');
    };
    var setActive = function (i) {
      if (!items.length) { return; }
      active = Math.max(0, Math.min(items.length - 1, i));
      items.forEach(function (li, k) { li.classList.toggle('is-active', k === active); });
      list.setAttribute('aria-activedescendant', items[active].id);
      var li = items[active];
      if (li.offsetTop < list.scrollTop) { list.scrollTop = li.offsetTop - 6; }
      else if (li.offsetTop + li.offsetHeight > list.scrollTop + list.clientHeight) { list.scrollTop = li.offsetTop + li.offsetHeight - list.clientHeight + 6; }
    };
    var isOpen = function () { return !list.hidden; };
    var open = function () {
      if (isOpen()) { return; }
      list.hidden = false;
      box.classList.add('is-open');
      btn.setAttribute('aria-expanded', 'true');
      var sel = opts.findIndex(function (o) { return o.value === select.value; });
      setActive(sel >= 0 ? sel : 0);
      list.focus({ preventScroll: true });
      document.addEventListener('pointerdown', outside, true);
    };
    var close = function (refocus) {
      if (!isOpen()) { return; }
      list.hidden = true;
      box.classList.remove('is-open');
      btn.setAttribute('aria-expanded', 'false');
      list.removeAttribute('aria-activedescendant');
      document.removeEventListener('pointerdown', outside, true);
      if (refocus) { btn.focus(); }
    };
    var choose = function (i) {
      if (i < 0 || !opts[i]) { return; }
      select.value = opts[i].value;
      select.dispatchEvent(new Event('change', { bubbles: true }));
      sync();
      close(true);
    };
    var outside = function (ev) { if (!box.contains(ev.target)) { close(false); } };

    btn.addEventListener('click', function () { if (isOpen()) { close(true); } else { open(); } });
    btn.addEventListener('keydown', function (ev) {
      if (['ArrowDown', 'ArrowUp', 'Enter', ' '].indexOf(ev.key) !== -1) { ev.preventDefault(); open(); }
    });
    list.addEventListener('keydown', function (ev) {
      switch (ev.key) {
        case 'ArrowDown': ev.preventDefault(); setActive(active + 1); break;
        case 'ArrowUp': ev.preventDefault(); setActive(active - 1); break;
        case 'Home': ev.preventDefault(); setActive(0); break;
        case 'End': ev.preventDefault(); setActive(items.length - 1); break;
        case 'Enter': case ' ': ev.preventDefault(); choose(active); break;
        case 'Escape': ev.preventDefault(); close(true); break;
        case 'Tab': close(false); break;
        default:
          if (ev.key.length === 1) { // type-ahead: jump to the next option starting with that letter
            var ch = ev.key.toLowerCase();
            for (var k = 1; k <= items.length; k++) {
              var j = (active + k) % items.length;
              if (items[j].textContent.trim().toLowerCase().charAt(0) === ch) { setActive(j); break; }
            }
          }
      }
    });
    list.addEventListener('mousemove', function (ev) {
      var li = ev.target.closest('[role="option"]');
      if (li) { setActive(items.indexOf(li)); }
    });
    list.addEventListener('click', function (ev) {
      var li = ev.target.closest('[role="option"]');
      if (li) { choose(items.indexOf(li)); }
    });
    // Error handling focuses the select; send focus to the visible button instead.
    select.addEventListener('focus', function () { btn.focus(); });
    // Mirror validation state (aria-invalid is set on the select by setError).
    new MutationObserver(sync).observe(select, { attributes: true, attributeFilter: ['aria-invalid'] });
    select.addEventListener('change', sync);
    form.addEventListener('reset', function () { window.setTimeout(sync, 0); });
    sync();
  })();

  var setStatus = function (text, kind) {
    statusEl.textContent = text || '';
    statusEl.className = 'form-status' + (kind ? ' is-' + kind : '');
  };
  var setLoading = function (on) {
    busy = on;
    submitBtn.disabled = on;
    submitBtn.classList.toggle('is-loading', on);
    $('.btn__label', submitBtn).textContent = on ? 'Sending…' : 'Send Message';
    submitBtn.setAttribute('aria-busy', on ? 'true' : 'false');
  };

  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    if (busy) { return; }
    setStatus('');
    var firstBad = null;
    Object.keys(rules).forEach(function (name) {
      if (validateField(name) && !firstBad) { firstBad = form.elements[name]; }
    });
    if (firstBad) {
      setStatus('Please correct the highlighted fields.', 'error');
      firstBad.focus();
      return;
    }

    setLoading(true);
    var eventId = uid();
    form.elements.event_id.value = eventId;
    form.elements.tracking_consent.value = tracking.enabled ? tracking.consent() : '';
    form.elements.fbp.value = tracking.fbp();
    form.elements.fbc.value = attr.fbc || '';

    var send = function (retry) {
      return tokenReady(retry).then(function () {
        return fetch('contact.php', {
          method: 'POST', body: new FormData(form), credentials: 'same-origin',
          headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' }
        });
      }).then(function (r) {
        return r.json().catch(function () { return { ok: false }; }).then(function (d) { d.status = r.status; return d; });
      }).then(function (d) {
        if (d.status === 419 && !retry) { return send(true); } // session expired → fresh token, one retry
        return d;
      });
    };

    send(false).then(function (d) {
      if (d.ok) {
        if (d.token) { form.elements.csrf_token.value = d.token; tokenAt = Date.now(); tokenPromise = Promise.resolve(d.token); }
        form.reset();
        updateCount();
        Object.keys(rules).forEach(function (n) { setError(n, ''); });
        setStatus(d.message || 'Thank you! Your enquiry has been sent.', 'success');
        tracking.track('Lead', { content_name: 'VPS contact sales' }, d.event_id || eventId);
      } else if (d.errors) {
        var first = null;
        Object.keys(d.errors).forEach(function (n) { setError(n, d.errors[n]); if (!first && form.elements[n]) { first = form.elements[n]; } });
        setStatus(d.message || 'Please correct the highlighted fields.', 'error');
        if (first && first.focus) { first.focus(); }
        return;
      } else {
        setStatus(d.message || 'Sorry, something went wrong. Please try again, or call +91 94610 43473.', d.duplicate ? 'success' : 'error');
      }
      statusEl.focus();
    }).catch(function () {
      setStatus('We could not reach our server. Please check your connection and try again, or call +91 94610 43473.', 'error');
      statusEl.focus();
    }).then(function () { setLoading(false); });
  });
})();
