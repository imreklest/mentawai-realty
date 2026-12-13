(function () {
  'use strict';
  var KEY = 'mr_last_property';
  var cfg = window.MR || {};

  // Simpan properti terakhir yang dilihat (localStorage; session PHP diisi oleh detail.php)
  if (cfg.propertyId) {
    try { localStorage.setItem(KEY, JSON.stringify({ id: cfg.propertyId, t: Date.now() })); } catch (e) {}
  }

  function lastPropertyId() {
    if (cfg.propertyId) return cfg.propertyId;
    try {
      var v = JSON.parse(localStorage.getItem(KEY) || 'null');
      return v && v.id ? v.id : null;
    } catch (e) { return null; }
  }

  // Semua tombol WhatsApp: catat klik dulu, baru buka wa.me
  document.querySelectorAll('[data-wa]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      ev.preventDefault();
      var fallback = el.getAttribute('href');
      var pid = el.getAttribute('data-property') || lastPropertyId();
      var opened = false;
      function go(url) { if (opened) return; opened = true; window.location.href = url || fallback; }

      var timer = setTimeout(function () { go(fallback); }, 1500);
      var body = new URLSearchParams();
      body.set('event', 'click_wa');
      if (pid) body.set('property_id', pid);

      fetch(cfg.trackUrl, { method: 'POST', body: body, credentials: 'same-origin', keepalive: true })
        .then(function (r) { return r.json(); })
        .then(function (d) { clearTimeout(timer); go(d && d.url); })
        .catch(function () { clearTimeout(timer); go(fallback); });
    });
  });

  // Galeri detail: klik thumbnail untuk mengganti foto utama
  var main = document.getElementById('main-photo');
  document.querySelectorAll('[data-thumb]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (main) main.src = btn.getAttribute('data-thumb');
      document.querySelectorAll('[data-thumb]').forEach(function (b) { b.classList.remove('ring-2', 'ring-brand'); });
      btn.classList.add('ring-2', 'ring-brand');
    });
  });
})();
