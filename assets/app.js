/* Sindu Wisata - interaksi ringan website publik */
(function () {
  'use strict';

  // Nav shadow saat discroll
  var nav = document.getElementById('nav');
  if (nav) {
    var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 10); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Menu mobile
  var burger = document.getElementById('burger');
  var menu = document.getElementById('menu');
  if (burger && menu) {
    burger.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.innerHTML = open
        ? '<svg class="icon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
        : '<svg class="icon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>';
      document.body.style.overflow = open ? 'hidden' : '';
    });
    menu.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        if (menu.classList.contains('open')) burger.click();
      });
    });
  }

  // ---- Pelacakan klik WhatsApp & konversi iklan ----
  var WTRACK = window.SINDU_TRACK || null;
  function abs(u) { try { return new URL(u, location.href).toString(); } catch (e) { return u; } }
  // Halaman pertama + gclid/utm disimpan agar sumber iklan tetap terketahui meski pengunjung berpindah halaman
  try {
    if (!sessionStorage.getItem('sw_landing')) {
      var p = new URL(location.href), keep = [];
      ['gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'].forEach(function (k) {
        var v = p.searchParams.get(k); if (v) keep.push(k + '=' + encodeURIComponent(v));
      });
      sessionStorage.setItem('sw_landing', p.pathname + (keep.length ? '?' + keep.join('&') : ''));
    }
  } catch (e) {}
  var landingInput = document.getElementById('landing-input');
  try { if (landingInput) landingInput.value = sessionStorage.getItem('sw_landing') || ''; } catch (e) {}
  function fireEvent(name) {
    try { if (typeof gtag === 'function' && WTRACK && WTRACK.ga4) gtag('event', name, { event_category: 'engagement' }); } catch (e) {}
    try { if (typeof fbq === 'function') fbq('trackCustom', name); } catch (e) {}
  }
  function fireConversion(label) {
    try { if (typeof gtag === 'function' && WTRACK && WTRACK.gads && label) gtag('event', 'conversion', { send_to: WTRACK.gads + '/' + label }); } catch (e) {}
  }
  document.addEventListener('click', function (ev) {
    var a = ev.target && ev.target.closest ? ev.target.closest('a[href*="wa.me/"]') : null;
    if (!a) return;
    // Sumber tombol: data-src (label rapi di admin) atau teks tombol
    var src = a.getAttribute('data-src')
      || (a.textContent || a.getAttribute('aria-label') || '').trim().replace(/\s+/g, ' ').slice(0, 60)
      || 'WhatsApp';
    // Item: data-item (judul paket/armada di kartu) atau judul halaman
    var pkgEl = document.querySelector('.page-hero h1');
    var item = a.getAttribute('data-item')
      || (pkgEl ? pkgEl.textContent.trim().slice(0, 120) : document.title.slice(0, 120));
    var data = { source: src, item: item, page: location.href,
                 landing: (function () { try { return sessionStorage.getItem('sw_landing') || ''; } catch (e) { return ''; } })() };
    try { var t = new URL(a.href).searchParams.get('text'); if (t) data.msg = t.slice(0, 250); } catch (e) {}
    try {
      var body = JSON.stringify(data);
      if (navigator.sendBeacon) navigator.sendBeacon(WTRACK ? WTRACK.endpoint : 'track.php', new Blob([body], { type: 'application/json' }));
      else { var x = new XMLHttpRequest(); x.open('POST', WTRACK ? WTRACK.endpoint : 'track.php', true); x.setRequestHeader('Content-Type', 'application/json'); x.send(body); }
    } catch (e) {}
    if (WTRACK && WTRACK.track) { fireEvent('whatsapp_click'); fireConversion(WTRACK.labelWa); }
  }, false);
  // Konversi booking: dipicu di halaman paket setelah form berhasil terkirim
  if (document.querySelector('.alert-success') && WTRACK && WTRACK.track) { fireEvent('booking'); fireConversion(WTRACK.labelBooking); }

  // Hero slider
  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero .slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.hero .dot'));
  if (slides.length > 1) {
    var idx = 0, timer = null;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var show = function (n) {
      idx = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === idx); });
      dots.forEach(function (d, i) { d.classList.toggle('active', i === idx); });
    };
    var play = function () {
      if (reduce) return;
      stop();
      timer = setInterval(function () { show(idx + 1); }, 6500);
    };
    var stop = function () { if (timer) { clearInterval(timer); timer = null; } };
    dots.forEach(function (d) { d.addEventListener('click', function () { show(+d.dataset.slide); play(); }); });
    var hero = document.querySelector('.hero');
    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', play);
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : play(); });
    var sx = 0;
    hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', function (e) {
      var dx = e.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 50) { show(idx + (dx < 0 ? 1 : -1)); play(); }
    });
    play();
  }

  // Tab kategori paket
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.tabs .tab'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('.tab-panel'));
  if (tabs.length) {
    var hash = location.hash.replace('#', '');
    var init = 0;
    tabs.forEach(function (t, i) { if (t.dataset.tab === hash) init = i; });
    var activate = function (i) {
      tabs.forEach(function (t, j) { t.classList.toggle('active', j === i); t.setAttribute('aria-selected', j === i ? 'true' : 'false'); });
      panels.forEach(function (p, j) { p.classList.toggle('active', j === i); });
    };
    tabs.forEach(function (t, i) { t.addEventListener('click', function () { activate(i); }); });
    if (init) activate(init);
  }

  // Tombol "Selengkapnya" untuk teks panjang
  document.querySelectorAll('.toggle-more').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var box = document.getElementById(btn.dataset.target);
      if (!box) return;
      var open = box.classList.toggle('collapsed');
      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
      var label = btn.firstChild;
      label.textContent = open ? 'Selengkapnya ' : 'Ringkas ';
    });
  });

  // Tahun berjalan di footer jika ada elemen .year
  document.querySelectorAll('.year').forEach(function (y) { y.textContent = new Date().getFullYear(); });
})();
