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
