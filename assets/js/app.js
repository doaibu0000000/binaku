/* TKQ Binaul Iman: app.js (vanilla, tanpa dependensi) */
'use strict';

var $ = function (id) { return document.getElementById(id); };
var qsa = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };

/* Ikon */
var ICON = {
  dashboard: '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
  trend: '<path d="M3 17l5.5-5.5 4 4L21 7"/><path d="M15 7h6v6"/>',
  report: '<path d="M6 3h8l5 5v13H6z"/><path d="M14 3v5h5"/><path d="M9.5 13h6M9.5 17h6"/>',
  gear: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h.1a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
  logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
  sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
  moon: '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
  menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
  users: '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 3-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8"/><path d="M18 14.3c2.2.7 3.5 2.6 3.5 5.7"/>',
  book: '<path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>',
  checkc: '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.3 2.4 2.4 4.6-4.9"/>',
  clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  alert: '<circle cx="12" cy="12" r="9"/><path d="M12 8v4.5M12 16h.01"/>',
  info: '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M12 11v5"/>',
  pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
  mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
  phone: '<path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
  check: '<path d="M20 6 9 17l-5-5"/>',
  grid: '<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>',
  graduation: '<path d="m2 9.6 10-5 10 5-10 5z"/><path d="M6.5 12v3.9c0 1.6 2.5 2.9 5.5 2.9s5.5-1.3 5.5-2.9V12"/><path d="M22 9.6v4.9"/>',
  shapes: '<path d="M7.3 3.8 11.6 10.5H3z"/><circle cx="17.3" cy="7.2" r="3.7"/><rect x="13.6" y="13.6" width="7" height="7" rx="1.2"/>',
  calendar: '<rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M8 2.5v4M16 2.5v4M3 9.5h18"/>',
  star: '<path d="M12 2.6l2.9 5.9 6.5.95-4.7 4.55 1.1 6.4L12 17.35 6.2 20.4l1.1-6.4L2.6 9.45l6.5-.95z"/>',
  plus: '<path d="M12 5v14M5 12h14"/>',
  trash: '<path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M10 11v6M14 11v6"/>',
  edit: '<path d="M17 3a2.83 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/>',
  download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/>',
  printer: '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
  eye: '<path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/>',
  copy: '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
  save: '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/>',
  user_x: '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3.5-7 7-7"/><path d="m17 11 5 5M22 11l-5 5"/>',
  user_check: '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3.5-7 7-7"/><path d="m16 14 2 2 4-4"/>',
  link: '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
  clipboard: '<path d="M9 4h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1z"/><path d="M8 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><path d="M9 12h6M9 16h4"/>',
  bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
  award: '<circle cx="12" cy="8" r="6"/><path d="m15.48 12.89 1.52 8.11L12 18l-5 3 1.52-8.11"/>',
  heart: '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
  camera: '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
  user: '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
  x: '<path d="M18 6 6 18M6 6l12 12"/>',
  search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
  chev_d: '<path d="m6 9 6 6 6-6"/>',
  chev_r: '<path d="m9 18 6-6-6-6"/>',
  arrow_l: '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
  arrow_r: '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
  school: '<path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/><path d="M10 10h4"/>',
  inbox: '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
  send: '<path d="M22 2 11 13"/><path d="m22 2-7 20-4-9-9-4z"/>',
  key: '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>',
  monitor: '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
  sun_horizon: '<path d="M12 10a4 4 0 0 0-4 4h8a4 4 0 0 0-4-4z"/><path d="M12 3v3M4.9 6.9l2.1 2.1M19.1 6.9l-2.1 2.1M2 14h2M20 14h2M3 18h18"/>',
  sprout: '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
  moon_star: '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9z"/><path d="M19 3v4M17 5h4"/>',
  building: '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
  settings: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h.1a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
  print: '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
  ban: '<circle cx="12" cy="12" r="9"/><path d="m5.7 5.7 12.6 12.6"/>',
  lock: '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
  shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
  message: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'
};

function ic(n) {
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ICON[n] || '') + '</svg>';
}

var STAR = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.95-4.7 4.55 1.1 6.4L12 17.35 6.2 20.4l1.1-6.4L2.6 9.45l6.5-.95z"/></svg>';

function escHtml(s) {
  return String(s == null ? '' : s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;')
    .replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

function starsHtml(n) {
  var h = '<span class="stars" role="img" aria-label="' + n + ' dari 5 bintang">';
  for (var j = 0; j < 5; j++) h += STAR.replace('<svg', '<svg class="' + (j < n ? 'f' : '') + '"');
  return h + '</span>';
}

var AVC = ['av-0', 'av-1', 'av-2', 'av-3', 'av-4', 'av-5'];
function hstr(s) { var h = 0; for (var i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function initials(n) {
  var t = (n || '').trim() || '?';
  var w = t.split(/\s+/);
  return (w[0].charAt(0) + (w[1] ? w[1].charAt(0) : '')).toUpperCase();
}
function avHtml(n) { return '<span class="av ' + AVC[hstr(n || '?') % 6] + '">' + escHtml(initials(n)) + '</span>'; }

/* Tema */
var mqDark = window.matchMedia('(prefers-color-scheme: dark)');
var mqMobile = window.matchMedia('(max-width: 640px)');
var K_THEME = 'bi-theme';

function themeMode() {
  try { return localStorage.getItem(K_THEME) || 'dark'; } catch (e) { return 'dark'; }
}
function applyTheme() {
  var m = themeMode();
  if (m === 'auto') m = 'system';
  var dark = m === 'dark' || (m === 'system' && mqDark.matches);
  document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
  var mt = document.getElementById('metaTheme');
  var heroMobile = mqMobile.matches && !!document.querySelector('.main.has-hero');
  if (mt) mt.setAttribute('content', heroMobile ? '#0c4f30' : (dark ? '#0e1113' : '#d4d7d6'));
  var btn = document.getElementById('themeBtn');
  if (btn) btn.innerHTML = ic(dark ? 'sun' : 'moon');
  qsa('[data-m], [data-theme-opt]').forEach(function (b) {
    var opt = b.dataset.m || b.dataset.themeOpt;
    if (opt === 'auto') opt = 'system';
    b.classList.toggle('on', opt === m);
  });
}
function bindThemeOpts(root) {
  qsa('[data-m], [data-theme-opt]', root).forEach(function (b) {
    if (b.dataset.themeBound) return;
    b.dataset.themeBound = '1';
    b.addEventListener('click', function () {
      var opt = b.dataset.m || b.dataset.themeOpt;
      try { localStorage.setItem(K_THEME, opt); } catch (e) { }
      applyTheme();
    });
  });
}
function initTheme() {
  applyTheme();
  if (mqDark.addEventListener) {
    mqDark.addEventListener('change', function () {
      var m = themeMode();
      if (m === 'system' || m === 'auto') applyTheme();
    });
  }
  if (mqMobile.addEventListener) {
    mqMobile.addEventListener('change', applyTheme);
  }
  var btn = document.getElementById('themeBtn');
  if (btn) btn.addEventListener('click', function () {
    var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem(K_THEME, next); } catch (e) { }
    applyTheme();
  });
  bindThemeOpts(document);
}

/* Sidebar seluler */
function openSide() { var s = $('side'); if (s) { s.classList.add('open'); var sc = $('scrim'); if (sc) sc.classList.add('open'); } }
function closeSide() {
  var s = $('side'); if (s) s.classList.remove('open');
  var sc = $('scrim'); if (sc) sc.classList.remove('open');
}
function initSidebar() {
  var m = $('menu'); if (m) m.addEventListener('click', openSide);
  var sc = $('scrim'); if (sc) sc.addEventListener('click', closeSide);
  var mq = window.matchMedia('(max-width: 900px)');
  if (mq.addEventListener) mq.addEventListener('change', function (e) { if (!e.matches) closeSide(); });
}

/* Dropdown */
function initDropdowns(root) {
  if ( ! root) {
    document.addEventListener('click', function (e) {
      qsa('.dd.open').forEach(function (d) { if (!d.contains(e.target)) d.classList.remove('open'); });
    });
  }
  qsa('[data-dd]', root).forEach(function (b) {
    if (b.dataset.ddBound) return;
    b.dataset.ddBound = '1';
    b.addEventListener('click', function (e) {
      e.stopPropagation();
      tutupDdAktif();
      var d = b.closest('.dd');
      if (!d) return;
      var was = d.classList.contains('open');
      qsa('.dd.open').forEach(function (x) { x.classList.remove('open'); });
      if (!was) d.classList.add('open');
    });
  });
}

/* Tombol lihat sandi */
function initEye(root) {
  qsa('button.eye', root).forEach(function (btn) {
    if (btn.dataset.eyeBound) return; // cegah listener dobel bila initEye dipanggil lagi
    btn.dataset.eyeBound = '1';
    btn.addEventListener('click', function () {
      // mendukung pembungkus desain baru (.form-group) maupun lama (.input)
      var wrap = btn.closest('.form-group') || btn.closest('.input');
      var p = wrap ? wrap.querySelector('input') : null;
      if (!p) return;
      var show = p.type === 'password';
      p.type = show ? 'text' : 'password';
      var buka = btn.querySelector('.i-buka');
      var tutup = btn.querySelector('.i-tutup');
      if (buka && tutup) {
        // atribut di-set langsung: properti .hidden pada SVG tidak selalu menulis atribut
        if (show) { buka.removeAttribute('hidden'); tutup.setAttribute('hidden', ''); }
        else { tutup.removeAttribute('hidden'); buka.setAttribute('hidden', ''); }
      }
      else {
        btn.classList.toggle('show', show);
      }
      btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  });
}

/* Daftar: cek NIK anak (pendaftaran mandiri khusus orang tua) */
function initRegister() {
  var tabs = qsa('.atabs button');
  tabs.forEach(function (b) {
    if (b.dataset.tabBound) return;
    b.dataset.tabBound = '1';
    b.addEventListener('click', function () {
      tabs.forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');
      qsa('.atab-pane').forEach(function (p) { p.classList.toggle('on', p.id === b.dataset.pane); });
    });
  });

  var nikInput = $('nikAnak'), hint = $('nikHint'), form = $('registerForm');
  if (!nikInput || !form || form.dataset.regBound) return;
  form.dataset.regBound = '1';
  var checkedNik = '';
  var timeout = null;
  var reqSeq = 0;

  function setHint(ok, html) {
    if (!hint) return;
    hint.style.display = 'flex';
    hint.className = 'nik-hint ' + (ok ? 'ok' : 'bad');
    hint.innerHTML = ic(ok ? 'checkc' : 'alert') + '<span>' + html + '</span>';
  }

  function checkNik(cb) {
    var v = nikInput.value.replace(/\D/g, '');
    if (checkedNik === v && !cb) return;
    if (!hint) { if (cb) cb(false); return; }
    if (v.length < 16) {
      checkedNik = v;
      hint.style.display = 'none';
      $('childId').value = '';
      if (cb) cb(false);
      return;
    }
    if (checkedNik === v && $('childId').value) {
      if (cb) cb(true);
      return;
    }
    checkedNik = v;
    var curReq = ++reqSeq;
    var fd = new FormData();
    fd.append('nik', v);
    var csrfInput = form.querySelector('input[name="csrf_token"]');
    if (csrfInput && csrfInput.value) fd.append('csrf_token', csrfInput.value);
    fetch(form.dataset.cekUrl, { method: 'POST', body: fd })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (d) {
        if (d.csrf && csrfInput) csrfInput.value = d.csrf;
        if (curReq !== reqSeq || nikInput.value.replace(/\D/g, '') !== v) {
          if (cb) cb(false);
          return;
        }
        if (d.found) {
          setHint(true, 'Ditemukan: <b>' + escHtml(d.nama) + '</b> (' + escHtml(d.kelas) + ')');
          $('childId').value = d.id;
          if (cb) cb(true);
        } else {
          var m = d.msg || d.message || '';
          if (m === 'sudah_ditautkan') m = 'NIK ini sudah terhubung ke akun wali lain. Hubungi Admin Sekolah bila ini anak Anda.';
          else if (m === 'tidak_ditemukan') m = 'NIK belum terdaftar di Data Induk sekolah. Periksa kembali 16 digit NIK anak.';
          else if (!m) m = 'NIK belum terdaftar atau sudah terhubung ke akun wali lain.';
          setHint(false, escHtml(m));
          $('childId').value = '';
          if (cb) cb(false);
        }
      })
      .catch(function () {
        if (curReq === reqSeq) {
          checkedNik = '';
          setHint(false, 'Gagal memeriksa NIK, coba lagi.');
        }
        if (cb) cb(false);
      });
  }
  window._cekNikSegera = function (cb) { clearTimeout(timeout); checkNik(cb); };
  nikInput.addEventListener('input', function () {
    if (nikInput.value.replace(/\D/g, '') !== checkedNik) { $('childId').value = ''; }
    clearTimeout(timeout);
    timeout = setTimeout(function () { checkNik(); }, 400);
  });

  form.addEventListener('submit', function (e) {
    var roleInput = document.getElementById('roleInput');
    var role = roleInput ? roleInput.value : 'orangtua';
    if (role === 'orangtua' && !$('childId').value) {
      e.preventDefault();
      setHint(false, 'Masukkan NIK anak yang terdaftar terlebih dahulu.');
      nikInput.focus();
    }
  });
}

/* Cetak / PDF: popup "Pratinjau Cetak" bergaya aplikasi. Dokumen laporan dimuat
   di iframe (tampil sebagai lembar A4), lengkap dengan zoom.
   - "Unduh PDF": berkas PDF dibuat langsung di browser (html2pdf) lalu tersimpan
     otomatis TANPA dialog cetak bawaan browser.
   Tidak ada tombol cetak ke printer: hasil akhirnya selalu berkas PDF. */
var CETAK_LIB = ((document.currentScript && document.currentScript.src) || '')
  .replace(/app\.js(\?.*)?$/, 'vendor/html2pdf.bundle.min.js');
var CETAK_IKON = {
  unduh: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5M12 15V3"/></svg>',
  printer: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="7" rx="1"/></svg>',
  tutup: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>',
  minus: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12h14"/></svg>',
  plus: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>',
  pas: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3"/></svg>',
  tab: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>',
  info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>',
  dok: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>'
};

function bukaPratinjauCetak(url, judul, format) {
  var lama = document.getElementById('cetak-modal');
  if (lama && lama._tutupCetak) lama._tutupCetak(true);
  else if (lama) lama.remove();
  var fokusAsal = document.activeElement;

  var m = document.createElement('div');
  m.id = 'cetak-modal';
  m.className = 'cetak-modal';
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-labelledby', 'cetak-judul');
  m.innerHTML =
    '<div class="cetak-kartu">' +
      '<header class="cetak-kepala">' +
        '<div class="cetak-ident">' +
          '<span class="cetak-ikon">' + CETAK_IKON.dok + '</span>' +
          '<div><h3 id="cetak-judul">Pratinjau Dokumen</h3><small data-sub>' + escHtml(judul || 'Menyiapkan dokumen…') + '</small></div>' +
        '</div>' +
        '<div class="cetak-zoom" role="group" aria-label="Perbesaran">' +
          '<button type="button" data-z="-" aria-label="Perkecil">' + CETAK_IKON.minus + '</button>' +
          '<span data-zl>100%</span>' +
          '<button type="button" data-z="+" aria-label="Perbesar">' + CETAK_IKON.plus + '</button>' +
          '<i></i>' +
          '<button type="button" data-z="fit" aria-label="Sesuaikan lebar" title="Sesuaikan lebar">' + CETAK_IKON.pas + '</button>' +
        '</div>' +
        '<button type="button" class="cetak-x" data-tutup aria-label="Tutup">' + CETAK_IKON.tutup + '</button>' +
      '</header>' +
      '<div class="cetak-isi">' +
        '<div class="cetak-muat"><span class="cetak-putar"></span><b data-mt>Menyiapkan dokumen</b><small data-ms>Mohon tunggu sebentar…</small></div>' +
        '<iframe title="Pratinjau dokumen" src="' + escHtml(url) + '"></iframe>' +
      '</div>' +
      '<footer class="cetak-kaki">' +
        '<div class="cetak-meta">' +
          '<span class="cetak-chip">' + CETAK_IKON.dok + ' ' + escHtml(format || 'A4 · Lanskap') + '</span>' +
        '</div>' +
        '<div class="cetak-aksi">' +
          '<button type="button" class="btn" data-cetak-ok disabled>' + CETAK_IKON.unduh + '<span>Unduh PDF</span></button>' +
        '</div>' +
      '</footer>' +
    '</div>';
  document.body.appendChild(m);
  document.documentElement.classList.add('cetak-terkunci');

  var iframe = m.querySelector('iframe');
  var isi = m.querySelector('.cetak-isi');
  var btnOk = m.querySelector('[data-cetak-ok]');
  var label = m.querySelector('[data-zl]');
  var zoom = 1, siap = false, sibuk = false, ditutup = false;

  function lebarKertas() {
    try {
      var b = iframe.contentDocument.body;
      b.style.zoom = 1;
      return b.offsetWidth || 1123;
    } catch (e) { return 1123; }
  }
  var kertas = 1123;
  function terapkanZoom(z) {
    zoom = Math.max(0.3, Math.min(2, Math.round(z * 100) / 100));
    label.textContent = Math.round(zoom * 100) + '%';
    try { iframe.contentDocument.body.style.zoom = zoom; } catch (e) {}
  }
  function pasLebar() {
    var ruang = isi.clientWidth - 48;
    terapkanZoom(Math.min(1, ruang / kertas));
  }

  iframe.addEventListener('load', function () {
    if (ditutup) return;
    try {
      var d = iframe.contentDocument;
      d.documentElement.classList.add('pratinjau');
      if (d.title) m.querySelector('[data-sub]').textContent = d.title;
      // Esc di dalam iframe juga menutup popup
      d.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
      kertas = lebarKertas();
    } catch (e) {}
    pasLebar();
    siap = true;
    btnOk.disabled = false;
    isi.classList.add('siap');
  });

  function tutup(segera) {
    if (ditutup) return;
    ditutup = true;
    window.removeEventListener('resize', saatResize);
    document.removeEventListener('keydown', saatTombol);
    document.documentElement.classList.remove('cetak-terkunci');
    if (segera) { m.remove(); return; }
    m.classList.add('keluar');
    setTimeout(function () { m.remove(); }, 160);
    if (fokusAsal && fokusAsal.focus) fokusAsal.focus();
  }
  m._tutupCetak = tutup;
  function saatTombol(e) {
    if (e.key === 'Escape') tutup();
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'p') { e.preventDefault(); unduhPdf(); }
  }
  function saatResize() { if (siap && !sibuk) pasLebar(); }
  /* Muat pustaka html2pdf DI DALAM iframe agar memakai gaya dokumen laporan */
  function muatLib(w, d) {
    if (w.html2pdf) return Promise.resolve();
    return new Promise(function (ok, gagal) {
      var s = d.createElement('script');
      s.src = CETAK_LIB;
      s.onload = function () { ok(); };
      s.onerror = function () { gagal(new Error('Pustaka PDF gagal dimuat')); };
      d.head.appendChild(s);
    });
  }
  function isiPdf(d) {
    var el = d.querySelector('[data-pdf-isi]');
    if (el) return el;
    // Dokumen tanpa penanda: bungkus seluruh isi body
    el = d.createElement('div');
    el.setAttribute('data-pdf-isi', '1');
    Array.prototype.slice.call(d.body.childNodes).forEach(function (n) {
      if (n.nodeName !== 'SCRIPT') el.appendChild(n);
    });
    d.body.insertBefore(el, d.body.firstChild);
    return el;
  }
  function setSibuk(on) {
    sibuk = on;
    btnOk.disabled = on;
    btnOk.querySelector('span').textContent = on ? 'Membuat PDF…' : 'Unduh PDF';
    m.querySelector('[data-mt]').textContent = 'Membuat berkas PDF';
    m.querySelector('[data-ms]').textContent = 'Berkas akan tersimpan otomatis…';
    isi.classList.toggle('membuat', on);
  }
  function unduhPdf() {
    if ( ! siap || sibuk) return;
    var w, d;
    try { w = iframe.contentWindow; d = iframe.contentDocument; } catch (e) { return; }
    setSibuk(true);
    var zLama = d.body.style.zoom;
    var gulirLama = w.pageYOffset || 0;
    muatLib(w, d).then(function () {
      if ( ! d.getElementById('gaya-mode-pdf')) {
        var g = d.createElement('style');
        g.id = 'gaya-mode-pdf';
        g.textContent = 'html.mode-pdf .spasi-atas,html.mode-pdf .kaki-lembar,html.mode-pdf .noprint,html.mode-pdf .aksi-cetak{display:none!important}' +
          'html.mode-pdf [data-pdf-isi]{background:#fff}' +
          // Netralkan tampilan 'lembar kertas' pratinjau (margin, lebar, bayangan, zoom)
          // agar hasil render tidak bergeser lalu terpotong di bawah
          'html.mode-pdf,html.mode-pdf body{background:#fff!important}' +
          'html.mode-pdf body{margin:0!important;padding:0!important;width:auto!important;min-height:0!important;box-shadow:none!important;border-radius:0!important;zoom:1!important}' +
          // Wadah render html2pdf dipaku ke kiri: bila iframe lebih lebar dari kertas,
          // margin:auto bawaan memusatkannya dan Chrome/Edge memotong sisi kanan
          '.html2pdf__container{margin:0!important;left:0!important;right:auto!important}';
        d.head.appendChild(g);
      }
      var el = isiPdf(d);
      d.body.style.zoom = 1;
      d.documentElement.classList.add('mode-pdf');
      // Gulir ke paling atas: html2canvas menghitung posisi dari gulir halaman,
      // gulir yang tersisa membuat isi bergeser ke bawah dan bagian akhir terpotong
      w.scrollTo(0, 0);
      var potret = /potret/i.test(format || '');
      var judulDok = (d.title || 'Dokumen').replace(/\s+/g, ' ').trim();
      var nama = judulDok.replace(/[\\/:*?"<>|]+/g, '').replace(/\s*-\s*/g, ' - ') + '.pdf';
      var waktu = new Date().toLocaleString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
      // Opsi dibuat ulang di "realm" iframe: html2pdf memeriksa array dengan
      // instanceof Array, yang gagal untuk array buatan jendela induk.
      var opsi = w.JSON.parse(JSON.stringify({
        margin: [10, 12, 13, 12],
        filename: nama,
        image: { type: 'jpeg', quality: 0.97 },
        html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff', logging: false, scrollX: 0, scrollY: 0 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: potret ? 'portrait' : 'landscape', compress: true },
        pagebreak: { mode: ['css', 'legacy'], avoid: ['tr', '.ttd', '.ringkas', '.kop', 'h2', 'h3', '.bio-grid', '.absen-box'] }
      }));
      return w.html2pdf().set(opsi).from(el).toPdf().get('pdf').then(function (pdf) {
        // Kaki halaman rapi di setiap lembar: judul dokumen & nomor halaman
        var n = pdf.internal.getNumberOfPages();
        var W = pdf.internal.pageSize.getWidth(), H = pdf.internal.pageSize.getHeight();
        for (var i = 1; i <= n; i++) {
          pdf.setPage(i);
          pdf.setDrawColor(227, 232, 229); pdf.setLineWidth(0.25);
          pdf.line(12, H - 9, W - 12, H - 9);
          pdf.setFont('helvetica', 'normal'); pdf.setFontSize(7.5); pdf.setTextColor(122, 134, 127);
          pdf.text(judulDok + '  |  Diunduh ' + waktu, 12, H - 5);
          pdf.text('Halaman ' + i + ' dari ' + n, W - 12, H - 5, w.JSON.parse('{"align":"right"}'));
        }
      }).save();
    }).then(function () {
      // Tanpa toast sukses: browser sudah menampilkan notifikasi unduhannya
      // sendiri dan footer pratinjau sudah menjelaskan lokasi berkas; tiga
      // pemberitahuan untuk satu unduhan hanya menumpuk di layar.
      selesaiPdf();
    }).catch(function (err) {
      if (ditutup) return;
      selesaiPdf();
      if (window.console) console.error('Gagal membuat PDF:', err);
      // Jangan buka dialog cetak; beri tahu pengguna saja
      if (typeof Swal !== 'undefined') {
        Swal.fire({ icon: 'error', title: 'PDF gagal dibuat', text: 'Silakan coba lagi. Detail: ' + ((err && err.message) || err) });
      } else { alert('PDF gagal dibuat: ' + ((err && err.message) || err)); }
    });
    function selesaiPdf() {
      if (ditutup) return;
      d.documentElement.classList.remove('mode-pdf');
      d.body.style.zoom = zLama;
      w.scrollTo(0, gulirLama);
      setSibuk(false);
    }
  }

  m.addEventListener('click', function (e) {
    if (e.target === m || e.target.closest('[data-tutup]')) return tutup();
    var z = e.target.closest('[data-z]');
    if (z && siap) {
      if (z.dataset.z === '+') terapkanZoom(zoom + 0.1);
      else if (z.dataset.z === '-') terapkanZoom(zoom - 0.1);
      else pasLebar();
    }
  });
  btnOk.addEventListener('click', unduhPdf);
  document.addEventListener('keydown', saatTombol);
  window.addEventListener('resize', saatResize);
  setTimeout(function () { btnOk.focus(); }, 50);
}

function initCetak(root) {
  qsa('[data-cetak]', root).forEach(function (b) {
    if (b.dataset.cetakBound) return;
    b.dataset.cetakBound = '1';
    b.addEventListener('click', function (e) {
      e.preventDefault();
      bukaPratinjauCetak(b.dataset.cetak || b.getAttribute('href'), b.dataset.cetakJudul, b.dataset.cetakFormat);
    });
  });
}

/* Dialog konfirmasi (data-confirm) memakai SweetAlert2 dengan tema aplikasi */
function initConfirm(root) {
  qsa('[data-confirm]', root).forEach(function (el) {
    if (el.dataset.confirmBound) return;
    el.dataset.confirmBound = '1';
    el.addEventListener('click', function (e) {
      var pesan = el.dataset.confirm;
      // cadangan bila swal gagal dimuat: pakai dialog bawaan browser
      if (typeof Swal === 'undefined') {
        if (!confirm(pesan)) { e.preventDefault(); e.stopPropagation(); akanPindah = false; }
        return;
      }
      e.preventDefault(); // aksi asli dijalankan ulang setelah disetujui
      Swal.fire({
        icon: 'question',
        title: pesan,
        text: el.dataset.confirmText || '',
        showCancelButton: true,
        reverseButtons: true,
        confirmButtonText: el.dataset.confirmYa || 'Ya, lanjutkan',
        cancelButtonText: 'Batal'
      }).then(function (r) {
        if (!r.isConfirmed) { akanPindah = false; return; }
        akanPindah = true;
        // tautan dinavigasi ulang; tombol submit mengirim form induknya
        if (el.tagName === 'A' && el.href) location.href = el.href;
        else if (el.form) el.form.submit();
      });
    });
  });
}

/* Validasi form berbahasa Indonesia: pesan kesalahan tampil sebagai teks
   bergaya di bawah kolom yang gagal (bubble bawaan browser tidak bisa
   distyling dan muncul-hilang sendiri, terasa tidak profesional) */
function initValidasi(root) {
  qsa('form', root).forEach(function (f) {
    if (f.dataset.valBound) return;
    f.dataset.valBound = '1';
    var pertamaGagal = null;
    // Event "invalid" tidak melembang (bubble); tangkap dari form dengan capture
    f.addEventListener('invalid', function (e) {
      var el = e.target;
      if ( ! el.willValidate) return;
      akanPindah = false;
      var msg = el.dataset.pesan;
      if ( ! msg) {
        if (el.validity.valueMissing) msg = 'Isi kolom ini terlebih dahulu.';
        else if (el.validity.typeMismatch && el.type === 'email') msg = 'Format email belum benar, contoh: nama@email.com';
        else if (el.validity.patternMismatch) msg = 'Isi dengan format yang benar.';
        else if (el.validity.tooShort) msg = 'Minimal ' + el.getAttribute('minlength') + ' karakter.';
        else msg = 'Isi kolom ini dengan benar.';
      }
      e.preventDefault(); // matikan bubble bawaan browser
      el.setCustomValidity(msg);
      tampilPesanSalah(el, msg);
      if ( ! pertamaGagal) {
        pertamaGagal = el;
        el.focus();
        setTimeout(function () { pertamaGagal = null; }, 0);
      }
    }, true);
    // Bersihkan pesan saat pengguna mengetik, agar form bisa dikirim setelah dibetulkan
    var bersihkan = function (e) {
      e.target.setCustomValidity('');
      hapusPesanSalah(e.target);
    };
    f.addEventListener('input', bersihkan, true);
    f.addEventListener('change', bersihkan, true);
  });
}

/* Pesan kesalahan inline: teks merah kecil di bawah kolom + kolom disorot merah.
   Dua pola pembungkus kolom dikenali: .input (halaman aplikasi) dan .form-group
   (halaman masuk/daftar) — tanpa ini, pesan <small> masuk ke dalam baris flex
   .form-group dan tampil nyasar di samping kolom. */
function tampilPesanSalah(el, msg) {
  el.setAttribute('aria-invalid', 'true');
  var kotak = el.closest('.input') || el.closest('.form-group') || el.closest('.dropzone') || el;
  kotak.classList.add('gagal');
  var wadah = kotak.classList.contains('dropzone') ? kotak.parentElement : kotak.parentElement;
  var catatan = wadah ? wadah.querySelector(':scope > .pesan-salah') : null;
  if ( ! catatan) {
    catatan = document.createElement('small');
    catatan.className = 'pesan-salah';
    if (wadah) wadah.appendChild(catatan); else document.body.appendChild(catatan);
  }
  catatan.textContent = msg;
}

function hapusPesanSalah(el) {
  el.removeAttribute('aria-invalid');
  var kotak = el.closest('.input') || el.closest('.form-group') || el.closest('.dropzone') || el;
  kotak.classList.remove('gagal');
  var wadah = kotak.parentElement;
  var catatan = wadah ? wadah.querySelector(':scope > .pesan-salah') : null;
  if (catatan) catatan.remove();
}

/* Sorot item Profil/Pengaturan di dropdown sesuai halaman aktif.
   Di-set ulang setiap halaman tampil agar tetap benar bila HTML lama tersimpan di tab. */
function initMenuAktif() {
  qsa('.dd-user .dd-item').forEach(function (a) {
    a.classList.toggle('on', a.pathname === location.pathname);
  });
}

/* Gulir item aktif navigasi bawah ke tengah strip agar selalu terlihat */
function initBnavScroll() {
  var on = document.querySelector('#bnav a.on');
  if (on && on.scrollIntoView) on.scrollIntoView({ block: 'nearest', inline: 'center' });
}

/* Segmen pilih nilai: .seg[data-target] > button[data-v] -> input tersembunyi target */
function initSegPick(root) {
  qsa('.seg[data-target]', root).forEach(function (seg) {
    if (seg.dataset.segBound) return;
    seg.dataset.segBound = '1';
    var inp = document.querySelector(seg.dataset.target);
    if (!inp) return;
    qsa('button[data-v]', seg).forEach(function (b) {
      b.addEventListener('click', function () {
        qsa('button[data-v]', seg).forEach(function (x) { x.classList.remove('on'); });
        b.classList.add('on');
        inp.value = b.dataset.v;
      });
    });
  });
}

/* Nilai bintang: .bintang-input[data-target] > button.bintang[data-v] (ketuk bintang ke-i = nilai i) */
function initBintang(root) {
  qsa('.bintang-input[data-target]', root).forEach(function (w) {
    if (w.dataset.bintangBound) return;
    w.dataset.bintangBound = '1';
    var inp = document.querySelector(w.dataset.target);
    if (!inp) return;
    var clearBtn = w.parentElement ? w.parentElement.querySelector('.perk-star-clear[data-clear]') : null;
    function setNilai(v) {
      qsa('button.bintang', w).forEach(function (x) {
        x.classList.toggle('on', parseInt(x.dataset.v, 10) <= v);
      });
      inp.value = v;
      if (clearBtn) {
        if (v > 0) clearBtn.removeAttribute('hidden');
        else clearBtn.setAttribute('hidden', '');
      }
      inp.dispatchEvent(new Event('change', { bubbles: true }));
    }
    qsa('button.bintang', w).forEach(function (b) {
      b.addEventListener('pointerdown', function () { b.dataset.ptr = '1'; });
      b.addEventListener('click', function (e) {
        if (b.dataset.ptr || e.detail !== 0) { delete b.dataset.ptr; b.blur(); }
        var v = parseInt(b.dataset.v, 10) || 0;
        var cur = parseInt(inp.value, 10) || 0;
        setNilai((clearBtn || w.dataset.allowZero === '1') && v === cur ? v - 1 : v);
      });
    });
    if (clearBtn && !clearBtn.dataset.clearBound) {
      clearBtn.dataset.clearBound = '1';
      clearBtn.addEventListener('pointerdown', function () { clearBtn.dataset.ptr = '1'; });
      clearBtn.addEventListener('click', function (e) {
        if (clearBtn.dataset.ptr || e.detail !== 0) { delete clearBtn.dataset.ptr; clearBtn.blur(); }
        setNilai(0);
      });
    }
  });
}

/* Penilaian bintang massal seluruh anak: hitung aspek terisi per kartu anak secara live */
function initBatchPerkembangan(root) {
  qsa('[data-perk-child]', root).forEach(function (card) {
    if (card.dataset.batchBound) return;
    card.dataset.batchBound = '1';
    var badge = card.querySelector('[data-perk-count]');
    if (!badge) return;
    function perbaruiHitung() {
      var inputs = qsa('.bintang-input input[type="hidden"]', card);
      var terisi = 0;
      inputs.forEach(function (i) { if (parseInt(i.value, 10) > 0) terisi++; });
      badge.textContent = terisi + '/' + inputs.length + ' aspek';
      badge.className = 'badge ' + (terisi > 0 ? 'g' : 'n');
    }
    card.addEventListener('change', function (e) {
      if (e.target && e.target.type === 'hidden') perbaruiHitung();
    });
  });

  qsa('[data-perk-more]', root).forEach(function (btn) {
    if (btn.dataset.histBound) return;
    btn.dataset.histBound = '1';
    var panel = btn.closest('.panel-b');
    var list = panel ? panel.querySelector('[data-perk-hist]') : null;
    if (!list) return;
    var batas = parseInt(list.dataset.batas || '4', 10);
    var sisa = btn.dataset.perkMore || '';
    var expanded = false;
    btn.addEventListener('click', function () {
      expanded = !expanded;
      qsa('.perk-log-row', list).forEach(function (el, idx) {
        if (idx >= batas) {
          if (expanded) el.removeAttribute('hidden');
          else el.setAttribute('hidden', '');
        }
      });
      btn.textContent = expanded ? 'Tampilkan lebih ringkas' : 'Lihat ' + sisa + ' tanggal lainnya';
    });
  });
}

/* Grafik perkembangan anak (baseline target BSH 3★ + area gradasi per aspek) */
var perkGlobalSiap = false;
var perkChartSeq = 0;
function initPerkembanganChart(root) {
  if (!perkGlobalSiap) {
    perkGlobalSiap = true;
    document.addEventListener('click', function (e) {
      qsa('[data-perk-chart]').forEach(function (card) {
        if (card.contains(e.target) || e.target.closest('.sel-dd-panel, .swal2-container')) {
          return;
        }
        if (card._resetPerk) card._resetPerk();
      });
    });
  }
  function svgEl(tag, attrs) {
    var el = document.createElementNS('http://www.w3.org/2000/svg', tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (k) { el.setAttribute(k, attrs[k]); });
    }
    return el;
  }
  function smoothPath(pts, minY, maxY) {
    if (pts.length < 2) return '';
    var d = 'M ' + pts[0].x.toFixed(1) + ' ' + pts[0].y.toFixed(1);
    for (var i = 0; i < pts.length - 1; i++) {
      var p0 = pts[i === 0 ? i : i - 1];
      var p1 = pts[i];
      var p2 = pts[i + 1];
      var p3 = pts[i + 2 < pts.length ? i + 2 : i + 1];
      var cp1x = p1.x + (p2.x - p0.x) / 6;
      var cp1y = p1.y + (p2.y - p0.y) / 6;
      var cp2x = p2.x - (p3.x - p1.x) / 6;
      var cp2y = p2.y - (p3.y - p1.y) / 6;
      cp1y = Math.max(minY, Math.min(maxY, cp1y));
      cp2y = Math.max(minY, Math.min(maxY, cp2y));
      d += ' C ' + cp1x.toFixed(1) + ' ' + cp1y.toFixed(1) + ', ' + cp2x.toFixed(1) + ' ' + cp2y.toFixed(1) + ', ' + p2.x.toFixed(1) + ' ' + p2.y.toFixed(1);
    }
    return d;
  }

  qsa('[data-perk-chart]', root).forEach(function (card) {
    if (card.dataset.perkBound) return;
    card.dataset.perkBound = '1';
    var dataEl = card.querySelector('.perk-data');
    if (!dataEl) return;
    var payload;
    try { payload = JSON.parse(dataEl.textContent || '{}'); } catch (e) { return; }

    var svg = card.querySelector('.perk-svg');
    if (!svg) return;
    var wrap = card.querySelector('.perk-svg-wrap');
    var tooltip = card.querySelector('.perk-tooltip');
    var emptyBox = card.querySelector('.perk-empty-msg');
    var emptySub = card.querySelector('.perk-empty-sub');
    var periodeLbl = card.querySelector('.perk-periode-lbl');
    var resetBtn = card.querySelector('.perk-reset-aspek');
    var modeBtns = qsa('[data-perk-mode]', card);
    var aspekBtns = qsa('[data-perk-aspek]', card);

    var mode = 'mingguan';
    var fokusAspek = payload.awalAspek || '';
    var activeCol = -1;
    var animFrameId = 0;

    function cancelAnim() {
      if (animFrameId) {
        cancelAnimationFrame(animFrameId);
        animFrameId = 0;
      }
    }

    var W = 640, H = 290;
    var padL = 34, padR = 50, padT = 18, padB = 34;
    var plotW = W - padL - padR;
    var plotH = H - padT - padB;
    var yBase = padT + plotH;
    var isMob = false;

    function syncMetrics() {
      var cw = wrap ? Math.round(wrap.clientWidth) : 0;
      if (cw >= 240) {
        W = Math.max(330, Math.min(960, cw - 12));
        isMob = W < 440;
        H = isMob ? Math.round(W * 0.58) : Math.max(250, Math.min(340, Math.round(W * 0.43)));
      } else {
        W = 640;
        H = 290;
        isMob = false;
      }
      padL = isMob ? 24 : 34;
      padR = isMob ? 40 : 50;
      padT = isMob ? 14 : 18;
      padB = isMob ? 26 : 34;
      plotW = W - padL - padR;
      plotH = H - padT - padB;
      yBase = padT + plotH;
      if (svg) svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
    }

    var minYVal = 0.75;
    function yVal(v) {
      var ratio = (Math.max(minYVal, Math.min(5, v)) - minYVal) / (5 - minYVal);
      return padT + plotH - ratio * plotH;
    }

    function updateLegendUI() {
      aspekBtns.forEach(function (b) {
        var k = b.dataset.perkAspek;
        b.classList.toggle('on', fokusAspek === k);
        b.classList.toggle('dim', fokusAspek !== '' && fokusAspek !== k);
      });
      if (resetBtn) {
        if (fokusAspek !== '') resetBtn.removeAttribute('hidden');
        else resetBtn.setAttribute('hidden', '');
      }
    }

    function hideTooltip() {
      activeCol = -1;
      if (tooltip) tooltip.setAttribute('hidden', '');
      var guide = svg ? svg.querySelector('.perk-guide') : null;
      if (guide) guide.setAttribute('opacity', '0');
      if (svg) qsa('.perk-dot-pt', svg).forEach(function (c) {
        c.setAttribute('r', c.dataset.baseR || '3.6');
      });
    }

    function render(animate) {
      cancelAnim();
      syncMetrics();
      var list = (mode === 'bulanan' ? payload.bulanan : payload.mingguan) || [];
      var otherList = (mode === 'bulanan' ? payload.mingguan : payload.bulanan) || [];
      if (periodeLbl) {
        periodeLbl.textContent = mode === 'bulanan'
          ? list.length + ' Bulan Terakhir'
          : list.length + ' Minggu Terakhir';
      }

      var hasData = list.some(function (b) { return (b.total_obs || 0) > 0; });
      var otherHasData = otherList.some(function (b) { return (b.total_obs || 0) > 0; });
      hideTooltip();

      while (svg.firstChild) svg.removeChild(svg.firstChild);

      if (!list.length || !hasData) {
        if (emptyBox) emptyBox.removeAttribute('hidden');
        if (emptySub) {
          emptySub.textContent = otherHasData
            ? (mode === 'mingguan'
                ? 'Belum ada catatan pada 8 minggu terakhir. Ketuk "Per Bulan" untuk melihat riwayat bulanan.'
                : 'Belum ada catatan pada 6 bulan terakhir. Ketuk "Per Minggu" untuk melihat riwayat mingguan.')
            : 'Penilaian bintang yang disimpan guru akan membentuk grafik mingguan dan bulanan secara otomatis.';
        }
        return;
      }
      if (emptyBox) emptyBox.setAttribute('hidden', '');

      var n = list.length;
      function xPos(idx) {
        if (n <= 1) return padL + plotW / 2;
        return padL + (idx / (n - 1)) * plotW;
      }

      var uid = 'pk-' + (++perkChartSeq);
      var y3 = yVal(3);
      var aspekArr = payload.aspek || [];
      var fAspekObj = null;
      aspekArr.some(function (a) {
        if (a.kode === fokusAspek) { fAspekObj = a; return true; }
        return false;
      });

      function makeGrad(id, y1, y2, color, op1, op2) {
        var g = svgEl('linearGradient', {
          id: id, gradientUnits: 'userSpaceOnUse',
          x1: '0', y1: y1.toFixed(1), x2: '0', y2: y2.toFixed(1)
        });
        g.appendChild(svgEl('stop', { offset: '0%', 'stop-color': color, 'stop-opacity': op1 }));
        g.appendChild(svgEl('stop', { offset: '100%', 'stop-color': color, 'stop-opacity': op2 }));
        return g;
      }

      var defs = svgEl('defs');
      var clipUp = svgEl('clipPath', { id: uid + '-up' });
      clipUp.appendChild(svgEl('rect', { x: padL - 4, y: 0, width: plotW + 8, height: y3.toFixed(1) }));
      var clipDn = svgEl('clipPath', { id: uid + '-dn' });
      clipDn.appendChild(svgEl('rect', { x: padL - 4, y: y3.toFixed(1), width: plotW + 8, height: (H - y3).toFixed(1) }));
      defs.appendChild(clipUp);
      defs.appendChild(clipDn);
      defs.appendChild(makeGrad(uid + '-gup', padT, y3, 'var(--brand)', '0.36', '0.04'));
      defs.appendChild(makeGrad(uid + '-gdn', y3, yBase, 'var(--gold)', '0.05', '0.34'));
      if (fAspekObj) {
        defs.appendChild(makeGrad(uid + '-gf', padT, yBase, fAspekObj.warna, '0.34', '0.03'));
      }
      svg.appendChild(defs);

      // Grid horizontal (1..5 bintang) + garis acuan BSH (3★) + garis dasar bawah
      var gGrid = svgEl('g');
      gGrid.appendChild(svgEl('line', {
        x1: padL, y1: yBase, x2: W - padR, y2: yBase,
        stroke: 'var(--line-2)', 'stroke-width': '1.2'
      }));
      for (var lv = 1; lv <= 5; lv++) {
        var yy = yVal(lv);
        var isTarget = lv === 3;
        gGrid.appendChild(svgEl('line', {
          x1: padL, y1: yy.toFixed(1), x2: W - padR, y2: yy.toFixed(1),
          stroke: isTarget ? 'var(--muted)' : 'var(--line)',
          'stroke-width': isTarget ? '1.1' : '1',
          'stroke-dasharray': isTarget ? '4 3' : '3 4',
          opacity: isTarget ? '0.6' : '1'
        }));
        var lbl = svgEl('text', {
          x: padL - (isMob ? 6 : 8), y: (yy + 3.5).toFixed(1),
          'text-anchor': 'end', fill: isTarget ? 'var(--text-2)' : 'var(--muted)',
          'font-size': isMob ? '10.5' : '11', 'font-weight': '600'
        });
        lbl.textContent = lv + '★';
        gGrid.appendChild(lbl);
      }
      // Garis vertikal sumbu Y kiri
      gGrid.appendChild(svgEl('line', {
        x1: padL, y1: padT, x2: padL, y2: yBase,
        stroke: 'var(--line-2)', 'stroke-width': '1.2'
      }));
      svg.appendChild(gGrid);

      // Label sumbu X
      var gX = svgEl('g');
      var xFont = isMob ? (n > 6 ? '9.2' : '10.5') : '11';
      list.forEach(function (b, idx) {
        var xx = xPos(idx);
        gX.appendChild(svgEl('line', {
          x1: xx.toFixed(1), y1: yBase, x2: xx.toFixed(1), y2: yBase + 5,
          stroke: 'var(--line-2)', 'stroke-width': '1.2'
        }));
        var xt = svgEl('text', {
          x: xx.toFixed(1), y: yBase + (isMob ? 17 : 20),
          'text-anchor': 'middle', fill: 'var(--muted)',
          'font-size': xFont, 'font-weight': '600'
        });
        xt.textContent = b.label;
        gX.appendChild(xt);
      });
      svg.appendChild(gX);

      // Garis panduan vertikal saat hover/tap
      var guideLine = svgEl('line', {
        class: 'perk-guide',
        x1: padL, y1: padT, x2: padL, y2: yBase,
        stroke: 'var(--brand)', 'stroke-width': '1.2',
        'stroke-dasharray': '4 3', opacity: '0'
      });
      svg.appendChild(guideLine);

      var totalAnimDur = 0;
      var animTracks = [];

      function easePowOut(t, pow) {
        return 1 - Math.pow(1 - Math.max(0, Math.min(1, t)), pow);
      }

      function registerTrack(delay, dur, onStep) {
        totalAnimDur = Math.max(totalAnimDur, delay + dur);
        animTracks.push({ delay: delay, dur: dur, onStep: onStep });
      }

      function addSweepClip(targetEl, idSuffix, pts) {
        var xStart = pts[0].x;
        var xFrom = xStart - 4;
        var xTo = pts[pts.length - 1].x + 5;
        var cp = svgEl('clipPath', { id: uid + '-cp-' + idSuffix });
        var rect = svgEl('rect', { x: xFrom.toFixed(1), y: 0, width: 0, height: H });
        cp.appendChild(rect);
        defs.appendChild(cp);
        targetEl.setAttribute('clip-path', 'url(#' + uid + '-cp-' + idSuffix + ')');
        return { rect: rect, xFrom: xFrom, xStart: xStart, xTo: xTo };
      }

      function updateClip(clip, sweep, u) {
        var cw = u <= 0 ? 0 : (u >= 1 ? (clip.xTo - clip.xFrom) : Math.max(0, (clip.xStart + (clip.xTo - clip.xStart) * sweep) - clip.xFrom));
        clip.rect.setAttribute('width', cw.toFixed(1));
      }

      function computeSweepState(pts, u, pow) {
        var sweep = easePowOut(u, pow);
        var xStart = pts[0].x;
        var xEnd = pts[pts.length - 1].x;
        var span = xEnd - xStart;
        var curTipX = span > 0 ? xStart + span * sweep : xEnd;
        var curPts = u >= 1 ? pts : pts.map(function (pt) {
          var fx = span > 0 ? (pt.x - xStart) / span : 0;
          var rawLift = span > 0 ? Math.max(0, Math.min(1, (sweep - fx * 0.68) / 0.32)) : Math.min(1, sweep / 0.35);
          var lift = easePowOut(rawLift, 2.5);
          return { idx: pt.idx, x: pt.x, y: yBase + (pt.y - yBase) * lift, val: pt.val };
        });
        return { sweep: sweep, curTipX: curTipX, curPts: curPts };
      }

      function createRightPill(pt, pillClr) {
        if (!pt) return null;
        var pw = isMob ? 35 : 41;
        var ph = isMob ? 18 : 20;
        var px = W - padR + (isMob ? 4 : 6);
        var gPill = svgEl('g');
        var lineEl = svgEl('line', {
          x1: padL, stroke: pillClr,
          'stroke-width': '1', 'stroke-dasharray': '2 3', opacity: '0.65'
        });
        var rectEl = svgEl('rect', {
          x: px, width: pw, height: ph, rx: 5, fill: pillClr
        });
        var ptLbl = svgEl('text', {
          x: (px + pw / 2).toFixed(1),
          'text-anchor': 'middle', fill: 'var(--btn-contrast)',
          'font-size': isMob ? '9.5' : '10.5', 'font-weight': '700'
        });
        ptLbl.textContent = Number(pt.val).toFixed(1).replace(/\.0$/, '') + '★';
        gPill.appendChild(lineEl);
        gPill.appendChild(rectEl);
        gPill.appendChild(ptLbl);
        svg.appendChild(gPill);
        return {
          update: function (curY, u) {
            var pillU = u >= 1 ? 1 : Math.max(0, Math.min(1, (u - 0.62) / 0.38));
            var pillEase = easePowOut(pillU, 2.5);
            var py = Math.max(2, Math.min(yBase - ph, curY - ph / 2));
            var x2 = padL + (px - padL) * pillEase;
            lineEl.setAttribute('y1', curY.toFixed(1));
            lineEl.setAttribute('y2', curY.toFixed(1));
            lineEl.setAttribute('x2', x2.toFixed(1));
            rectEl.setAttribute('y', py.toFixed(1));
            ptLbl.setAttribute('y', (py + ph / 2 + 3.5).toFixed(1));
            gPill.setAttribute('opacity', Math.min(1, pillEase * 1.4).toFixed(3));
          }
        };
      }

      function animateHeroSeries(gLines, gDots, pts, dotR, dotColorFn, pillClr, prof, onLinesUpdate) {
        var heroClip = pts.length >= 2 ? addSweepClip(gLines, 'hero', pts) : null;
        var dots = pts.map(function (pt) {
          var el = svgEl('circle', {
            class: 'perk-dot-pt',
            cx: pt.x.toFixed(1), cy: pt.y.toFixed(1), r: dotR,
            fill: dotColorFn(pt), stroke: 'var(--surface)', 'stroke-width': '1.6',
            'data-col': pt.idx, 'data-base-r': dotR
          });
          gDots.appendChild(el);
          return { el: el, pt: pt };
        });
        var pill = createRightPill(pts[pts.length - 1], pillClr);
        var stepDot = pts.length > 1 ? Math.max(24, (pts[pts.length - 1].x - pts[0].x) / (pts.length - 1)) : 24;
        registerTrack(prof.delay, prof.dur, function (u) {
          var st = computeSweepState(pts, u, prof.pow);
          if (heroClip && onLinesUpdate) {
            onLinesUpdate(st, u);
            updateClip(heroClip, st.sweep, u);
          }
          dots.forEach(function (d, i) {
            d.el.setAttribute('cy', st.curPts[i].y.toFixed(1));
            var op;
            if (u <= 0) op = 0;
            else if (u >= 1) op = 1;
            else if (pts.length === 1) op = Math.min(1, u * 4);
            else op = Math.min(1, u * 8, Math.max(0, (st.curTipX - (d.pt.x - stepDot * 0.45)) / (stepDot * 0.65)));
            d.el.setAttribute('opacity', op.toFixed(3));
          });
          if (pill) {
            pill.update(st.curPts[st.curPts.length - 1].y, u);
          }
        });
      }

      function numVal(v) {
        if (v === null || v === undefined || v === '' || typeof v === 'boolean') return null;
        var num = Number(v);
        return isFinite(num) ? num : null;
      }

      if (fAspekObj) {
        // Mode fokus 1 aspek: area gradasi halus sesuai warna aspek + pill skor kanan
        var fPts = [];
        list.forEach(function (b, idx) {
          var v = b.aspek && b.aspek[fAspekObj.kode] !== undefined ? numVal(b.aspek[fAspekObj.kode]) : null;
          if (v !== null) {
            fPts.push({ idx: idx, x: xPos(idx), y: yVal(v), val: v });
          }
        });
        if (!fPts.length) {
          while (svg.firstChild) svg.removeChild(svg.firstChild);
          if (emptyBox) emptyBox.removeAttribute('hidden');
          if (emptySub) emptySub.textContent = 'Belum ada catatan untuk aspek ' + fAspekObj.label + ' pada periode ini.';
          return;
        }
        var gF = svgEl('g');
        var gFDots = svgEl('g');
        var fAreaEl = null;
        var fLineEl = null;
        if (fPts.length >= 2) {
          fAreaEl = svgEl('path', { fill: 'url(#' + uid + '-gf)' });
          fLineEl = svgEl('path', {
            fill: 'none', stroke: fAspekObj.warna,
            'stroke-width': isMob ? '2.4' : '2.5', 'stroke-linecap': 'round', 'stroke-linejoin': 'round'
          });
          gF.appendChild(fAreaEl);
          gF.appendChild(fLineEl);
        }
        svg.appendChild(gF);
        svg.appendChild(gFDots);
        animateHeroSeries(
          gF, gFDots, fPts, isMob ? '4' : '4.2',
          function () { return fAspekObj.warna; },
          fAspekObj.kode === 'bahasa' ? 'var(--gold)' : fAspekObj.warna,
          { delay: 0, dur: 800, pow: 2.65 },
          function (st, u) {
            var cur = st.curPts;
            var fPathD = smoothPath(cur, padT, yBase);
            var fAreaD = fPathD + ' L ' + cur[cur.length - 1].x.toFixed(1) + ' ' + yBase.toFixed(1) + ' L ' + cur[0].x.toFixed(1) + ' ' + yBase.toFixed(1) + ' Z';
            fAreaEl.setAttribute('d', fAreaD);
            fAreaEl.setAttribute('opacity', Math.min(1, u * 1.4).toFixed(3));
            fLineEl.setAttribute('d', fPathD);
            fLineEl.setAttribute('opacity', Math.min(1, u * 3).toFixed(3));
          }
        );
      } else {
        // Mode Semua Aspek: jejak tipis 6 aspek (staggered) + kurva Baseline Area rata-rata (hijau >=3★, emas <3★)
        var traceProfiles = [
          { delay: 0,   dur: 760, pow: 2.8 },
          { delay: 110, dur: 850, pow: 2.1 },
          { delay: 55,  dur: 930, pow: 3.1 },
          { delay: 175, dur: 730, pow: 2.4 },
          { delay: 230, dur: 840, pow: 2.9 },
          { delay: 140, dur: 940, pow: 1.95 }
        ];
        aspekArr.forEach(function (asp, tIdx) {
          var pts = [];
          list.forEach(function (b, idx) {
            var v = b.aspek && b.aspek[asp.kode] !== undefined ? numVal(b.aspek[asp.kode]) : null;
            if (v !== null) {
              pts.push({ idx: idx, x: xPos(idx), y: yVal(v), val: v });
            }
          });
          if (pts.length >= 2) {
            var traceEl = svgEl('path', {
              fill: 'none', stroke: asp.warna,
              'stroke-width': isMob ? '1.35' : '1.45', 'stroke-linecap': 'round', 'stroke-linejoin': 'round'
            });
            svg.appendChild(traceEl);
            var prof = traceProfiles[tIdx % traceProfiles.length];
            var traceClip = addSweepClip(traceEl, 'tr-' + tIdx, pts);
            registerTrack(prof.delay, prof.dur, function (u) {
              var st = computeSweepState(pts, u, prof.pow);
              traceEl.setAttribute('d', smoothPath(st.curPts, padT, yBase));
              traceEl.setAttribute('opacity', (0.46 * Math.min(1, u * 3)).toFixed(3));
              updateClip(traceClip, st.sweep, u);
            });
          }
        });

        var avgPts = [];
        list.forEach(function (b, idx) {
          var rv = numVal(b.rata);
          if (rv !== null) {
            avgPts.push({ idx: idx, x: xPos(idx), y: yVal(rv), val: rv });
          }
        });
        if (avgPts.length) {
          var gBase = svgEl('g');
          var gBaseDots = svgEl('g');
          var bSw = isMob ? '2.2' : '2.3';
          var bAreaUp = null;
          var bAreaDn = null;
          var bLineUp = null;
          var bLineDn = null;
          if (avgPts.length >= 2) {
            bAreaUp = svgEl('path', { fill: 'url(#' + uid + '-gup)', 'clip-path': 'url(#' + uid + '-up)' });
            bAreaDn = svgEl('path', { fill: 'url(#' + uid + '-gdn)', 'clip-path': 'url(#' + uid + '-dn)' });
            bLineUp = svgEl('path', {
              fill: 'none', stroke: 'var(--brand)',
              'stroke-width': bSw, 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
              'clip-path': 'url(#' + uid + '-up)'
            });
            bLineDn = svgEl('path', {
              fill: 'none', stroke: 'var(--gold)',
              'stroke-width': bSw, 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
              'clip-path': 'url(#' + uid + '-dn)'
            });
            gBase.appendChild(bAreaUp);
            gBase.appendChild(bAreaDn);
            gBase.appendChild(bLineUp);
            gBase.appendChild(bLineDn);
          }
          svg.appendChild(gBase);
          svg.appendChild(gBaseDots);
          var avgLast = avgPts[avgPts.length - 1];
          animateHeroSeries(
            gBase, gBaseDots, avgPts, isMob ? '3.5' : '3.6',
            function (pt) { return pt.val >= 3 ? 'var(--brand)' : 'var(--gold)'; },
            avgLast.val >= 3 ? 'var(--brand)' : 'var(--gold)',
            { delay: 80, dur: 1020, pow: 2.65 },
            function (st, u) {
              var cur = st.curPts;
              var avgD = smoothPath(cur, padT, yBase);
              var bAreaD = avgD + ' L ' + cur[cur.length - 1].x.toFixed(1) + ' ' + y3.toFixed(1) + ' L ' + cur[0].x.toFixed(1) + ' ' + y3.toFixed(1) + ' Z';
              var lineOp = Math.min(1, u * 3).toFixed(3);
              bAreaUp.setAttribute('d', bAreaD);
              bAreaUp.setAttribute('opacity', Math.min(1, u * 1.4).toFixed(3));
              bAreaDn.setAttribute('d', bAreaD);
              bAreaDn.setAttribute('opacity', Math.min(1, u * 1.35).toFixed(3));
              bLineUp.setAttribute('d', avgD);
              bLineUp.setAttribute('opacity', lineOp);
              bLineDn.setAttribute('d', avgD);
              bLineDn.setAttribute('opacity', lineOp);
            }
          );
        }
      }

      // Area sentuh/hover per kolom X
      var colW = n > 1 ? plotW / (n - 1) : plotW;
      var gHit = svgEl('g');
      list.forEach(function (b, idx) {
        var xx = xPos(idx);
        var hx = Math.max(padL - 12, xx - colW / 2);
        var hw = colW;
        if (n === 1) { hx = padL - 14; hw = plotW + 28; }
        else if (idx === 0) { hx = padL - 14; hw = colW / 2 + 14; }
        else if (idx === n - 1) { hw = colW / 2 + 14; }

        var rect = svgEl('rect', {
          x: hx.toFixed(1), y: padT, width: Math.max(20, hw).toFixed(1), height: plotH,
          fill: 'transparent', style: 'cursor:pointer'
        });
        function showCol() {
          activeCol = idx;
          guideLine.setAttribute('x1', xx.toFixed(1));
          guideLine.setAttribute('x2', xx.toFixed(1));
          guideLine.setAttribute('opacity', '0.65');
          qsa('.perk-dot-pt', svg).forEach(function (c) {
            var base = parseFloat(c.dataset.baseR || '3.6');
            c.setAttribute('r', parseInt(c.dataset.col, 10) === idx ? (base + 1.8).toFixed(1) : base);
          });
          if (!tooltip || !wrap) return;
          var html = '<div class="pt-head">' + escHtml(b.rentang || b.label) + '</div>';
          var rowHtml = '';
          if ((b.total_obs || 0) > 0) {
            aspekArr.forEach(function (asp) {
              if (fokusAspek && fokusAspek !== asp.kode) return;
              var val = b.aspek && b.aspek[asp.kode] !== undefined ? numVal(b.aspek[asp.kode]) : null;
              if (val === null) return;
              var cnt = (b.jml && b.jml[asp.kode]) ? b.jml[asp.kode] : 0;
              rowHtml += '<div class="pt-row">'
                + '<span class="pt-lbl"><i style="background:' + escHtml(asp.warna) + '"></i>' + escHtml(asp.label) + '</span>'
                + '<b>' + escHtml(val) + ' ★ <small>(' + escHtml(cnt) + ')</small></b>'
                + '</div>';
            });
          }
          if (!rowHtml) {
            html += '<div class="pt-empty">Belum ada penilaian di periode ini</div>';
          } else {
            html += rowHtml;
            if (!fokusAspek && b.rata !== null && b.rata !== undefined) {
              html += '<div class="pt-foot"><span>Rata-rata</span><b>' + escHtml(b.rata) + ' ★ (' + escHtml(b.total_obs) + ' catatan)</b></div>';
            }
          }
          tooltip.innerHTML = html;
          tooltip.removeAttribute('hidden');
          var svgW = svg.clientWidth || wrap.clientWidth;
          var px = (xx / W) * svgW;
          var tipW = tooltip.offsetWidth || 200;
          var onRight = xx > W * 0.56;
          var leftPos = onRight ? Math.max(8, px - tipW - 10) : Math.min(Math.max(8, svgW - tipW - 8), px + 10);
          tooltip.style.left = leftPos + 'px';
          tooltip.style.right = 'auto';
        }
        rect.addEventListener('pointerenter', function (e) {
          if (e.pointerType === 'touch') return;
          showCol();
        });
        rect.addEventListener('click', function (e) {
          e.stopPropagation();
          if (activeCol === idx) hideTooltip(); else showCol();
        });
        gHit.appendChild(rect);
      });
      svg.appendChild(gHit);

      function applyElapsed(elapsed) {
        animTracks.forEach(function (tr) {
          var u = tr.dur > 0 ? Math.max(0, Math.min(1, (elapsed - tr.delay) / tr.dur)) : 1;
          tr.onStep(u);
        });
      }

      var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (animate !== false && !reduceMotion && animTracks.length && totalAnimDur > 0 && typeof window.requestAnimationFrame === 'function') {
        applyElapsed(0);
        var startTs = 0;
        function stepAnim(now) {
          if (!document.body.contains(card)) { animFrameId = 0; return; }
          if (!startTs) startTs = now;
          var elapsed = now - startTs;
          applyElapsed(elapsed);
          if (elapsed < totalAnimDur) {
            animFrameId = requestAnimationFrame(stepAnim);
          } else {
            animFrameId = 0;
          }
        }
        animFrameId = requestAnimationFrame(stepAnim);
      } else {
        applyElapsed(totalAnimDur + 1);
      }
    }

    modeBtns.forEach(function (btn) {
      btn.addEventListener('pointerdown', function () { btn.dataset.ptr = '1'; });
      btn.addEventListener('click', function (e) {
        if (btn.dataset.ptr || e.detail !== 0) { delete btn.dataset.ptr; btn.blur(); }
        mode = btn.dataset.perkMode === 'bulanan' ? 'bulanan' : 'mingguan';
        modeBtns.forEach(function (x) { x.classList.toggle('on', x === btn); });
        render();
      });
    });

    aspekBtns.forEach(function (btn) {
      btn.addEventListener('pointerdown', function () { btn.dataset.ptr = '1'; });
      btn.addEventListener('click', function (e) {
        if (btn.dataset.ptr || e.detail !== 0) { delete btn.dataset.ptr; btn.blur(); }
        var k = btn.dataset.perkAspek || '';
        fokusAspek = (fokusAspek === k) ? '' : k;
        updateLegendUI();
        render();
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('pointerdown', function () { resetBtn.dataset.ptr = '1'; });
      resetBtn.addEventListener('click', function (e) {
        if (resetBtn.dataset.ptr || e.detail !== 0) { delete resetBtn.dataset.ptr; resetBtn.blur(); }
        fokusAspek = '';
        updateLegendUI();
        render();
      });
    }

    if (wrap) {
      wrap.addEventListener('pointerleave', hideTooltip);
      wrap.addEventListener('click', hideTooltip);
    }

    card._resetPerk = function () {
      hideTooltip();
      if (fokusAspek !== '') {
        fokusAspek = '';
        updateLegendUI();
        render();
      }
    };

    updateLegendUI();
    render();

    if (wrap && window.ResizeObserver) {
      var lastWrapW = Math.round(wrap.clientWidth);
      var ro = new ResizeObserver(function () {
        if (!document.body.contains(card)) { cancelAnim(); ro.disconnect(); return; }
        var nw = Math.round(wrap.clientWidth);
        if (nw >= 240 && Math.abs(nw - lastWrapW) > 6) {
          lastWrapW = nw;
          render(false);
        }
      });
      ro.observe(wrap);
    }
  });
}

/* Ceklis kehadiran: "Tandai semua hadir" + warna tombol mengikuti radio terpilih */
function initKehadiran(root) {
  var semua = (root || document).querySelector('#semuaHadir');
  if (semua && !semua.dataset.kehadiranBound) {
    semua.dataset.kehadiranBound = '1';
    semua.addEventListener('click', function () {
      qsa('.stbtns input[value="hadir"]', root).forEach(function (h) {
        h.checked = true;
        h.dispatchEvent(new Event('change'));
      });
    });
  }
  qsa('.stbtns input', root).forEach(function (r) {
    if (r.dataset.stBound) return;
    r.dataset.stBound = '1';
    r.addEventListener('change', function () {
      var row = r.closest('.stbtns');
      qsa('label', row).forEach(function (x) {
        var inp = x.querySelector('input');
        if (inp) x.classList.toggle('on', inp.checked);
      });
    });
  });
}

/* Select status & filter otomatis kirim form saat nilai berubah;
   select ber-marking data-status-ajax dikirim via AJAX (baris beranimasi) */
function initStatusSel(root) {
  qsa('.status-sel, select[data-autosubmit], input[data-autosubmit]', root).forEach(function (s) {
    if (s.dataset.selBound) return;
    s.dataset.selBound = '1';
    s.dataset.prevVal = s.value;
    s.addEventListener('change', function () {
      if (s.dataset.statusAjax !== undefined) { kirimStatusAjax(s); return; }
      if ( ! s.form) return;
      // Filter GET (pilih murid, aspek, bulan, tanggal...): isi halaman diganti
      // tanpa muat ulang agar layar tidak berkedip; POST tetap dikirim biasa.
      if ((s.form.getAttribute('method') || 'get').toLowerCase() === 'get') { kirimFilterLunak(s); return; }
      s.form.submit();
    });
  });

  // Status hafalan via AJAX: tanpa muat ulang halaman; baris yang berubah
  // muncul turun dari atas sebagai umpan balik, token CSRF di semua form
  // diperbarui dari balasan agar perubahan berikutnya tidak gagal.
  function kirimStatusAjax(s) {
    var form = s.form;
    if ( ! form || s.dataset.kirim === '1') return;
    var nilaiLama = s.dataset.prevVal !== undefined ? s.dataset.prevVal : s.value;
    function pulihkanStatus() {
      s.value = nilaiLama;
      if (s._syncDd) s._syncDd();
    }
    s.dataset.kirim = '1';
    // isi FormData SEBELUM select dimatikan: select disabled tidak ikut
    // FormData, dulu field status hilang dan server diam-diam hanya
    // memperbarui tanggal sambil membalas "Sukses!"
    var body = new FormData(form);
    s.disabled = true;
    fetch(form.action, {
      method: 'POST',
      body: body,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (d) {
        s.disabled = false;
        delete s.dataset.kirim;
        var tok = d.csrf || d.csrf_hash;
        if (tok) qsa('input[name="csrf_token"]').forEach(function (i) { i.value = tok; });
        if (d.ikon === 'err' || d.status === 'err') {
          pulihkanStatus();
          if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: d.judul || 'Gagal!', text: d.pesan || 'Status tidak tersimpan.' });
          return;
        }
        s.dataset.prevVal = s.value;
        var baris = form.closest('li');
        if (baris) {
          baris.classList.remove('muncul-turun');
          void baris.offsetWidth; // paksa aliran ulang agar animasi bisa diputar lagi
          baris.classList.add('muncul-turun');
        }
      })
      .catch(function () {
        s.disabled = false;
        delete s.dataset.kirim;
        pulihkanStatus();
        if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Status tidak tersimpan. Periksa koneksi lalu coba lagi.' });
      });
  }
}

/* Semua <select> disulap jadi dropdown (.sel-dd): panel opsi di-portal ke
   akhir <body> dengan posisi fixed yang dihitung dari kotak trigger. Dulu
   panel absolute di dalam kartu dan terpotong overflow:hidden .panel sehingga
   opsi teratas tak bisa dipilih; portal membuat dropdown utuh di kontainer
   mana pun, membalik ke atas saat ruang bawah habis, menggulir sendiri bila
   opsi panjang, dan ikut bergeser saat halaman menggulir. <select> asli tetap
   di DOM tersembunyi agar nilainya ikut tersubmit dan handler change lama
   (autosubmit, validasi, status-ajax) tetap bekerja tanpa perubahan di
   halaman mana pun. Opsi turun bertingkat dari atas ke bawah saat terbuka. */
var ddAktif = null;     // kotak dropdown yang sedang terbuka (dipakai bersama semua select)
var ddGlobalSiap = false;
var urutDd = 0;

function tutupDdAktif() {
  if (ddAktif) { ddAktif._tutupDd(); ddAktif = null; }
}

function initSelectDd(root) {
  var tutupAktif = tutupDdAktif;

  // Satu pendengar global untuk semua dropdown (bukan satu per select):
  // klik di luar, gulir/resize, dan Escape saat fokus jatuh di luar panel.
  // Dipasang sekali saja walau initSelectDd dipanggil ulang setelah isi
  // halaman diganti tanpa muat ulang (muatLunak).
  if ( ! ddGlobalSiap) {
    ddGlobalSiap = true;
    document.addEventListener('click', function (e) {
      if (ddAktif && !ddAktif.contains(e.target) && !ddAktif._panelDd.contains(e.target)) tutupAktif();
    });
    document.addEventListener('scroll', function (e) {
      if (!ddAktif || ddAktif._panelDd.contains(e.target)) return; // gulir di dalam panel: biarkan
      var r = ddAktif.getBoundingClientRect();
      if (r.bottom < 0 || r.top > window.innerHeight) { tutupAktif(); return; } // trigger keluar layar
      ddAktif._posisiDd();
      // trigger setengah keluar layar bisa menempatkan panel sepenuhnya di luar
      // viewport: panel yang tak terlihat sama sekali lebih baik ditutup
      var pr = ddAktif._panelDd.getBoundingClientRect();
      if (pr.bottom < 0 || pr.top > window.innerHeight) tutupAktif();
    }, true);
    window.addEventListener('resize', tutupAktif);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && ddAktif && !document.querySelector('.swal2-container')) tutupAktif();
    });
  }

  qsa('select', root).forEach(function (sel) {
    if (sel.dataset.selDd || sel.closest('.sel-dd') || sel.multiple) return;
    sel.dataset.selDd = '1';

    var kotak = sel.closest('.input');
    if ( ! kotak) {
      // Select telanjang dibungkus .input; kelasnya disalin agar ukuran dan
      // tampilannya tidak berubah (mis. status-sel tetap rapat 36px)
      kotak = document.createElement('div');
      kotak.className = 'input' + (sel.className ? ' ' + sel.className : '');
      sel.parentNode.insertBefore(kotak, sel);
      kotak.appendChild(sel);
    }
    // Nama aksesibel: aria-label select, lalu label field, lalu title
    var namaAkses = sel.getAttribute('aria-label');
    if ( ! namaAkses && sel.id) {
      var labl = document.querySelector('label[for="' + sel.id + '"]');
      if (labl) namaAkses = labl.textContent.trim();
    }
    if ( ! namaAkses && sel.title) namaAkses = sel.title;
    if (namaAkses) kotak.setAttribute('aria-label', namaAkses);
    kotak.classList.add('sel-dd');
    kotak.setAttribute('role', 'combobox');
    kotak.setAttribute('aria-haspopup', 'listbox');
    kotak.setAttribute('aria-expanded', 'false');
    kotak.tabIndex = 0;

    var lbl = document.createElement('span');
    lbl.className = 'sel-dd-lbl';
    lbl.textContent = sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].text : '';

    // Lebar kotak saat select native masih tampil (mengikuti opsi terpanjang)
    // dipertahankan sebagai lebar minimum: pertukaran ke trigger custom saat
    // halaman pertama tampil tidak menggeser ukuran, dan kotak tidak berkedip
    // menyusut-membesar tiap kali nilai berganti - perilaku sama dengan
    // select native. Dilewati untuk kotak yang lebar ditentukan flex-grow
    // (mis. .filterbar .grow): lebar mereka dihitung flex, bukan konten, jadi
    // sama sebelum & sesudah penukaran (tak ada kedip); min-width justru
    // mengunci kotak di lebar baris penuh hasil pemuatan awal dan mendorong
    // filter di sebelahnya turun ke baris sendiri.
    var lebarAwal = (getComputedStyle(kotak).flexGrow !== '0' || kotak.closest('.m-filter-chips'))
      ? 0 : Math.ceil(kotak.getBoundingClientRect().width);
    if (lebarAwal > 0) kotak.style.minWidth = lebarAwal + 'px';

    sel.classList.add('sel-asli');
    sel.tabIndex = -1;
    sel.setAttribute('aria-hidden', 'true');
    kotak.insertBefore(lbl, sel);
    kotak.insertAdjacentHTML('beforeend',
      '<svg class="sel-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>');

    var panel = document.createElement('div');
    urutDd += 1;
    panel.id = 'dd-opsi-' + urutDd;
    panel.className = 'sel-dd-panel';
    panel.setAttribute('role', 'listbox');
    kotak.setAttribute('aria-controls', panel.id);
    kotak._panelDd = panel;

    var opsi = [...sel.options].map(function (o) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'sel-dd-opt' + (o.selected ? ' on' : '') + (o.disabled ? ' mati' : '');
      b.dataset.val = o.value;
      b.setAttribute('role', 'option');
      b.setAttribute('aria-selected', o.selected ? 'true' : 'false');
      if (o.disabled) b.disabled = true;
      var nama = document.createElement('span');
      nama.className = 'op-nama';
      nama.textContent = o.text;
      b.appendChild(nama);
      // metadata opsional dari view (data-sub="NIK: ..." dsb.) jadi baris kedua
      if (o.dataset.sub) {
        var sub = document.createElement('small');
        sub.className = 'op-sub';
        sub.textContent = o.dataset.sub;
        b.appendChild(sub);
      }
      panel.appendChild(b);
      return b;
    });
    if ( ! opsi.some(function (b) { return ! b.disabled; })) {
      panel.insertAdjacentHTML('beforeend', '<div class="sel-dd-kosong">Tidak ada opsi</div>');
    }
    document.body.appendChild(panel);

    function selaras() {
      opsi.forEach(function (b) {
        var on = b.dataset.val === sel.value;
        b.classList.toggle('on', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      var o = sel.options[sel.selectedIndex];
      lbl.textContent = o ? o.text : '';
      if (kotak.classList.contains('status-sel')) kotak.dataset.status = sel.value || '';
    }
    sel._syncDd = selaras;
    if (kotak.classList.contains('status-sel')) kotak.dataset.status = sel.value || '';

    function posisi() {
      var r = kotak.getBoundingClientRect();
      var m = 8, jeda = 6;
      var bawah = window.innerHeight - r.bottom - m;
      var atas = r.top - m;
      var lebar = Math.max(r.width, 200);
      panel.style.width = lebar + 'px';
      var h = panel.scrollHeight;
      var naik = bawah < h - 16 && bawah < atas;
      panel.style.maxHeight = Math.max(naik ? atas : bawah, 120) + 'px';
      panel.classList.toggle('buka-atas', naik);
      panel.style.left = Math.min(Math.max(r.left, m), Math.max(m, window.innerWidth - m - lebar)) + 'px';
      panel.style.top = naik ? Math.max(r.top - jeda - panel.offsetHeight, m) + 'px' : (r.bottom + jeda) + 'px';
    }
    kotak._posisiDd = posisi;

    function buka() {
      if (sel.disabled) return;
      if (ddAktif && ddAktif !== kotak) tutupAktif();
      posisi();
      kotak.classList.add('buka');
      panel.classList.add('buka');
      kotak.setAttribute('aria-expanded', 'true');
      ddAktif = kotak;
      // jeda bertingkat atas-ke-bawah, dibatasi agar daftar panjang tak melewati batas gerak
      opsi.forEach(function (b, i) { b.style.animationDelay = Math.min(i * 30, 180) + 'ms'; });
      var mula = panel.querySelector('.sel-dd-opt.on') || panel.querySelector('.sel-dd-opt:not(.mati)');
      if (mula) { mula.focus({ preventScroll: true }); mula.scrollIntoView({ block: 'nearest' }); }
    }

    function tutup() {
      kotak.classList.remove('buka');
      panel.classList.remove('buka');
      kotak.setAttribute('aria-expanded', 'false');
      if (ddAktif === kotak) ddAktif = null;
    }
    kotak._tutupDd = tutup;

    kotak.addEventListener('click', function () {
      if (sel.disabled) return;
      if (kotak.classList.contains('buka')) tutup(); else buka();
    });

    panel.addEventListener('click', function (e) {
      if (sel.disabled) return;
      var b = e.target.closest('.sel-dd-opt');
      if ( ! b || b.disabled) return;
      var berubah = sel.value !== b.dataset.val;
      sel.value = b.dataset.val;
      selaras();
      tutup();
      kotak.focus();
      if (berubah) sel.dispatchEvent(new Event('change', { bubbles: true }));
    });

    kotak.addEventListener('keydown', function (e) {
      if (sel.disabled) return;
      if (kotak.classList.contains('buka')) {
        if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); tutup(); kotak.focus(); }
        else if (e.key === 'Tab') tutup(); // fokus mengalir ke elemen berikutnya
        return;
      }
      if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault(); buka();
      }
    });

    function fokusOpsi(b) {
      if (b) { b.focus({ preventScroll: true }); b.scrollIntoView({ block: 'nearest' }); }
    }

    panel.addEventListener('keydown', function (e) {
      var urut = opsi.filter(function (b) { return ! b.disabled; });
      if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); tutup(); kotak.focus(); }
      else if (e.key === 'Tab') { tutup(); kotak.focus(); }
      else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        var pos = urut.indexOf(document.activeElement);
        var idx = pos === -1 ? 0 : Math.min(urut.length - 1, Math.max(0, pos + (e.key === 'ArrowDown' ? 1 : -1)));
        fokusOpsi(urut[idx]);
      }
      else if (e.key === 'Home') { e.preventDefault(); fokusOpsi(urut[0]); }
      else if (e.key === 'End') { e.preventDefault(); fokusOpsi(urut[urut.length - 1]); }
    });

    // fokus yang jatuh ke select tersembunyi (mis. dari validasi) dipindah ke kotak
    sel.addEventListener('focus', function () { kotak.focus(); });
    sel.addEventListener('change', selaras);
  });
}

/* Lightbox galeri foto: .galeri-item[data-judul][data-ket][data-desc] -> #lightbox */
var lbGlobalSiap = false;
function initLightbox(root) {
  var lb = (root || document).querySelector('#lightbox');
  if (!lb) return;
  var img = lb.querySelector('#lbImg'), judul = lb.querySelector('#lbJudul'), ket = lb.querySelector('#lbKet'), desc = lb.querySelector('#lbDesc');
  function buat(item) {
    var foto = item.querySelector('img');
    if (!foto || !img || !judul || !ket || !desc) return;
    img.src = foto.src;
    judul.textContent = item.dataset.judul || '';
    ket.textContent = item.dataset.ket || '';
    desc.textContent = item.dataset.desc || '';
    lb.removeAttribute('hidden');
  }
  function tutup() { lb.setAttribute('hidden', ''); }
  qsa('.galeri-item', root).forEach(function (item) {
    if (item.dataset.lbBound) return;
    item.dataset.lbBound = '1';
    item.addEventListener('click', function (e) {
      if (e.target.closest('a')) return; // klik tombol hapus jangan memperbesar foto
      buat(item);
    });
  });
  var closeBtn = lb.querySelector('.lb-close');
  if (closeBtn && !closeBtn.dataset.lbCloseBound) {
    closeBtn.dataset.lbCloseBound = '1';
    closeBtn.addEventListener('click', tutup);
  }
  if (!lb.dataset.lbBackdropBound) {
    lb.dataset.lbBackdropBound = '1';
    lb.addEventListener('click', function (e) { if (e.target === lb) tutup(); });
  }
  if (!lbGlobalSiap) {
    lbGlobalSiap = true;
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      var activeLb = document.querySelector('#lightbox:not([hidden])');
      if (activeLb) activeLb.setAttribute('hidden', '');
    });
  }
}

/* Tombol salin NIK: [data-nik] pada .salin-nik, isi tombol berubah jadi "Tersalin" */
function initSalin(root) {
  qsa('.salin-nik[data-nik]', root).forEach(function (b) {
    if (b.dataset.salinBound) return;
    b.dataset.salinBound = '1';
    b.addEventListener('click', function () {
      var nik = b.dataset.nik;
      function selesai() {
        var lama = b.innerHTML;
        var ikonSaja = b.classList.contains('ibtn') || b.classList.contains('m-copy');
        b.innerHTML = ikonSaja ? ic('check') : (ic('check') + '<span>Tersalin</span>');
        b.classList.add('copied');
        b.disabled = true;
        setTimeout(function () {
          b.innerHTML = lama;
          b.classList.remove('copied');
          b.disabled = false;
        }, 1600);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(nik).then(selesai, function () { salinManual(nik, selesai); });
      } else {
        salinManual(nik, selesai);
      }
    });
  });
}
/* Cadangan untuk halaman non-HTTPS: textarea sementara + execCommand */
function salinManual(teks, selesai) {
  var ta = document.createElement('textarea');
  ta.value = teks;
  ta.style.position = 'fixed';
  ta.style.opacity = '0';
  document.body.appendChild(ta);
  ta.select();
  try { document.execCommand('copy'); selesai(); } catch (e) { }
  document.body.removeChild(ta);
}

/* Pulihkan posisi gulir setelah aksi yang memuat ulang halaman (form POST,
   konfirmasi hapus/aktifkan). Halaman tujuan selalu terbuka dari atas, jadi
   popup Sukses/Gagal muncul di atas halaman, bukan di dekat tombol yang
   baru ditap. Posisi disimpan saat halaman hendak berpindah, lalu
   dipulihkan di halaman tujuan bila masih halaman yang sama. */
var K_SCROLL = 'bi-form-scroll';
var akanPindah = false; // di-set saat halaman hendak berpindah karena form/konfirmasi dikirim

function scrollFamily() {
  // anak_form dan anak_form/4 dihitung halaman sama (form baru tersimpan jadi mode edit)
  return location.pathname.replace(/\/\d+(?=\/?$)/, '');
}

function initScrollRestore() {
  var appEl = document.querySelector('#app');
  if ( ! appEl) return;
  appEl.addEventListener('submit', function () { akanPindah = true; }, true);
  appEl.addEventListener('click', function (e) {
    if (e.target.closest('a[data-confirm]')) akanPindah = true;
  }, true);
  window.addEventListener('pagehide', function () {
    if ( ! akanPindah) return;
    akanPindah = false;
    try { sessionStorage.setItem(K_SCROLL, JSON.stringify({ f: scrollFamily(), y: window.scrollY, t: Date.now() })); } catch (e) { }
  });

  var simpan = null;
  try { simpan = JSON.parse(sessionStorage.getItem(K_SCROLL) || 'null'); } catch (e) { }
  if (simpan && simpan.f === scrollFamily() && Date.now() - simpan.t < 30000) {
    try { sessionStorage.removeItem(K_SCROLL); } catch (e) { }
    window.scrollTo(0, simpan.y);
    // tinggi halaman bisa berubah setelah font/gambar termuat: kunci ulang posisi
    window.addEventListener('load', function () { window.scrollTo(0, simpan.y); });
  }
}

/* Dipanggil langsung, bukan lewat DOMContentLoaded, agar gulir pulih sebelum
   halaman sempat terlihat melompat ke atas. */
initScrollRestore();

/* Form simpan lewat fetch (form[data-ajax]): popup tampil tanpa memuat ulang
   halaman, sehingga gulir dan tampilan tidak bergeser sedikit pun. */
function perbaruiCsrf(form, token) {
  // token CSRF dirotasi tiap permintaan: input tersembunyi diisi ulang dari balasan server
  var t = form.querySelector('input[name="csrf_token"]');
  if (t && token) t.value = token;
}

function initFormAjax(root) {
  qsa('form[data-ajax]', root).forEach(function (form) {
    if (form.dataset.ajaxBound) return;
    form.dataset.ajaxBound = '1';
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      akanPindah = false; // halaman tidak berpindah, posisi gulir tidak perlu disimpan
      var submitter = e.submitter || form.querySelector('button[type="submit"]');
      var fd = new FormData(form);
      if (submitter && submitter.name && !fd.has(submitter.name)) {
        fd.append(submitter.name, submitter.value);
      }
      if (submitter) submitter.disabled = true;
      fetch(form.action, {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(function (r) { return r.text(); })
        .then(function (txt) {
          var d;
          try { d = JSON.parse(txt); }
          catch (e) {
            // balasan bukan JSON (mis. sesi habis): jangan kirim ulang agar data tidak dobel
            if (submitter) submitter.disabled = false;
            if (typeof Swal === 'undefined') { location.reload(); return; }
            Swal.fire({
              icon: 'error',
              title: 'Gagal!',
              text: 'Balasan server tidak dikenali. Coba muat ulang halaman.',
              confirmButtonText: 'Muat ulang',
              showCancelButton: true,
              cancelButtonText: 'Tutup'
            }).then(function (r2) { if (r2.isConfirmed) location.reload(); });
            return;
          }
          var tokenBaru = d.csrf || d.csrf_hash;
          perbaruiCsrf(form, tokenBaru);
          qsa('form input[name="csrf_token"]').forEach(function (inp) {
            if (tokenBaru) inp.value = tokenBaru;
          });
          if (d.id) {
            var hid = form.querySelector('input[name="id"]');
            if (hid) hid.value = d.id; // simpanan berikutnya menjadi pembaruan, bukan duplikat
          }
          var isErr = (d.ikon === 'err' || d.status === 'err');
          var harusMuat = Boolean(d.muat || d.reload);
          if (typeof Swal === 'undefined') {
            if (submitter) submitter.disabled = false;
            akanPindah = true;
            form.submit();
            return;
          }
          Swal.fire({
            icon: isErr ? 'error' : 'success',
            title: d.judul || (isErr ? 'Gagal!' : 'Sukses!'),
            text: d.pesan || '',
            showConfirmButton: false,
            timer: isErr ? 2500 : 2000
          }).then(function () {
            if (harusMuat) {
              // Form di dalam popup mobile yang sedang terbuka: popup tetap diam,
              // daftar di belakangnya disegarkan sekali saat popup ditutup agar tidak berkedip.
              var pop = form.closest('.popup-lapis');
              if (pop && pop.classList.contains('open') && !pop.classList.contains('saja') && window.matchMedia('(max-width: 640px)').matches) {
                if (submitter) submitter.disabled = false;
                pop.dataset.muatTunda = '1';
                return;
              }
              // daftar atau isi halaman ikut berubah: muat ulang dengan posisi gulir terjaga
              akanPindah = true;
              location.reload();
              return;
            }
            if (submitter) submitter.disabled = false;
          });
        })
        .catch(function () {
          if (submitter) submitter.disabled = false;
          if (typeof Swal === 'undefined') { akanPindah = true; form.submit(); return; }
          Swal.fire({
            icon: 'error',
            title: 'Koneksi Gagal!',
            text: 'Gagal menghubungi server. Periksa koneksi lalu coba lagi.'
          });
        });
    });
  });
}

/* Popup dialog form tambah/ubah di mobile: [data-popup-buka] membuka .popup-lapis,
   [data-popup-tutup], Escape, atau klik di luar kartu menutupnya; lapis berisi
   data-buka-otomatis terbuka sendiri saat halaman dibuka dalam mode ubah. */
function initPopupForm(root) {
  /* Setelah popup ditutup, ?edit= dan anchor #form... dibuang dari URL agar
     reload berikutnya membuka halaman bersih, bukan popup yang sudah ditutup. */
  function bersihkanUrlEdit() {
    var u = new URL(location.href);
    if ( ! u.searchParams.has('edit')) return;
    u.searchParams.delete('edit');
    history.replaceState(null, '', u.pathname + (u.searchParams.toString() ? '?' + u.searchParams.toString() : ''));
  }

  function tutup(p) {
    p.classList.remove('open');
    bersihkanUrlEdit();
    if (p.dataset.muatTunda) {
      // simpanan tadi mengubah daftar di belakang popup: segarkan halaman saat popup ditutup
      delete p.dataset.muatTunda;
      akanPindah = true;
      location.reload();
    }
  }

  qsa('[data-popup-buka]', root).forEach(function (b) {
    if (b.dataset.popOpenBound) return;
    b.dataset.popOpenBound = '1';
    b.addEventListener('click', function (e) {
      e.preventDefault();
      var p = document.getElementById(b.dataset.popupBuka);
      if ( ! p) return;
      p.classList.add('open');
      var f = p.querySelector('input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])');
      if (f) f.focus();
    });
  });
  qsa('[data-popup-tutup]', root).forEach(function (b) {
    if (b.dataset.popCloseBound) return;
    b.dataset.popCloseBound = '1';
    b.addEventListener('click', function () {
      var p = b.closest('.popup-lapis');
      if (p) tutup(p);
    });
  });
  /* Klik pada lapisan redup di luar kartu menutup popup. Tekan awal dicatat agar
     seleksi teks dari dalam kartu yang berakhir di lapisan tidak ikut menutup.
     Di desktop .popup-lapis display:contents (bukan target klik), aman tanpa cek. */
  qsa('.popup-lapis', root).forEach(function (p) {
    if (p.dataset.popLapisBound) return;
    p.dataset.popLapisBound = '1';
    var turunDiLapis = false;
    p.addEventListener('pointerdown', function (e) {
      turunDiLapis = e.target === p;
    });
    p.addEventListener('click', function (e) {
      if (e.target === p && turunDiLapis) tutup(p);
    });
  });
  if ( ! root) {
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      if (document.querySelector('.swal2-container')) return;
      var isMobile = window.matchMedia('(max-width: 900px)').matches;
      qsa('.popup-lapis.open').forEach(function (p) {
        if ( ! isMobile && ! p.classList.contains('saja')) return;
        tutup(p);
      });
    });
  }
  qsa('.popup-lapis[data-buka-otomatis]', root).forEach(function (p) { p.classList.add('open'); });
}

/* Strip chip yang digulir (.filterbar.gulir): di perangkat sentuh gulir native;
   dengan mouse strip bisa ditarik kiri-kanan. Kursor tangan hanya tampil bila
   isinya benar melebihi lebar tampak; setelah digeser, klik chip tidak ikut
   terpicu agar tarikan tidak membuka halaman kategori. */
function initGulirStrip(root) {
  qsa('.filterbar.gulir', root).forEach(function (bar) {
    if (bar.dataset.gulirBound) return;
    bar.dataset.gulirBound = '1';
    var turun = false, geser = 0, awalX = 0, awalGulir = 0;

    function lepas() {
      window.removeEventListener('pointermove', onMove);
      window.removeEventListener('pointerup', onUp);
      window.removeEventListener('pointercancel', onUp);
      window.removeEventListener('resize', periksa);
    }

    function periksa() {
      if ( ! document.body.contains(bar)) { lepas(); return; }
      bar.classList.toggle('bisa-gulir', bar.scrollWidth > bar.clientWidth + 1);
    }

    function onMove(e) {
      if ( ! document.body.contains(bar)) { lepas(); return; }
      if ( ! turun) return;
      geser = Math.abs(e.clientX - awalX);
      bar.scrollLeft = awalGulir - (e.clientX - awalX);
    }

    function onUp() {
      if ( ! document.body.contains(bar)) { lepas(); return; }
      if ( ! turun) return;
      turun = false;
      bar.classList.remove('digenggam');
      if (geser > 6) {
        bar.dataset.cegahKlik = '1';
        setTimeout(function () { bar.removeAttribute('data-cegah-klik'); }, 0);
      }
    }

    bar.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || bar.scrollWidth <= bar.clientWidth + 1) return;
      turun = true; geser = 0; awalX = e.clientX; awalGulir = bar.scrollLeft;
      bar.classList.add('digenggam');
    });

    window.addEventListener('pointermove', onMove);
    window.addEventListener('pointerup', onUp);
    window.addEventListener('pointercancel', onUp);

    // tarikan mouse tidak boleh memicu seret tautan bawaan browser
    bar.addEventListener('dragstart', function (e) { if (turun) e.preventDefault(); });

    bar.addEventListener('click', function (e) {
      if (bar.dataset.cegahKlik === '1') { e.preventDefault(); e.stopPropagation(); }
    }, true);

    window.addEventListener('resize', periksa);
    periksa();
  });
}

/* Inisialisasi elemen di dalam root (seluruh dokumen saat halaman dibuka,
   atau hanya .pages setelah isinya diganti oleh muatLunak). */
function initIsi(root) {
  initDropdowns(root);
  bindThemeOpts(root);
  initEye(root);
  initConfirm(root);
  initValidasi(root);
  initCetak(root);
  initSegPick(root);
  initBintang(root);
  initBatchPerkembangan(root);
  initPerkembanganChart(root);
  initKehadiran(root);
  initStatusSel(root);
  initLightbox(root);
  initSalin(root);
  initFormAjax(root);
  initPopupForm(root);
  initGulirStrip(root);
  initSelectDd(root);
}

/* Filter GET tanpa muat ulang halaman ("muat lunak").
   Dulu tiap ganti murid/aspek/bulan memanggil form.submit(): seluruh halaman
   dimuat ulang, layar sempat berkedip, dropdown custom tampil sebagai select
   bawaan sesaat, dan gulir melompat. Sekarang halaman tujuan diambil lewat
   fetch lalu hanya isi .pages yang ditukar dalam satu frame, sehingga
   sidebar, topbar, dan posisi gulir tetap diam. Bila ada yang tidak beres
   (sesi habis, server galat), jatuh kembali ke navigasi biasa. */
var lunakUrut = 0;
var lunakAktif = false;
var lunakAlamat = location.pathname + location.search;

function kirimFilterLunak(el) {
  var form = el.form;
  var params = new URLSearchParams();
  new FormData(form).forEach(function (v, k) { if (typeof v === 'string') params.append(k, v); });
  var u = new URL(form.getAttribute('action') || location.href, location.href);
  u.search = params.toString();
  muatLunak(u.href, true, { form: form, name: el.name });
}

function muatLunak(url, push, fokus) {
  var pages = document.querySelector('.pages');
  if ( ! pages || ! window.fetch || ! window.DOMParser) { location.href = url; return; }
  var urut = ++lunakUrut;
  // redupkan isi hanya bila server lambat, agar respons cepat tidak terlihat berkedip
  var tRedup = setTimeout(function () { if (urut === lunakUrut) pages.classList.add('memuat-lunak'); }, 250);

  fetch(url, { credentials: 'same-origin' })
    .then(function (r) {
      if ( ! r.ok) throw new Error('HTTP ' + r.status);
      // dialihkan ke halaman lain (mis. login karena sesi habis): ikuti saja
      if (r.redirected && new URL(r.url).pathname !== new URL(url, location.href).pathname) throw new Error('redirect');
      return r.text();
    })
    .then(function (html) {
      if (urut !== lunakUrut) return; // sudah ada pilihan yang lebih baru
      var doc = new DOMParser().parseFromString(html, 'text/html');
      var baru = doc.querySelector('.pages');
      if ( ! baru) throw new Error('isi tidak dikenali');

      clearTimeout(tRedup);
      tutupDdAktif();
      // panel opsi dropdown lama di-portal ke <body>: buang agar tidak menumpuk
      qsa('.sel-dd', pages).forEach(function (k) { if (k._panelDd) k._panelDd.remove(); });

      pages.innerHTML = baru.innerHTML;
      pages.classList.remove('memuat-lunak');
      var ttAsli = document.querySelector('.top .tt'), ttBaru = doc.querySelector('.top .tt');
      if (ttAsli && ttBaru) ttAsli.innerHTML = ttBaru.innerHTML;
      if (doc.title) document.title = doc.title;
      if (push) history.pushState({ lunak: 1 }, '', url);
      else history.replaceState({ lunak: 1 }, '', url);
      lunakAktif = true;
      lunakAlamat = location.pathname + location.search;
      initIsi(pages);

      // kembalikan fokus ke kontrol filter yang baru dipakai (navigasi keyboard tetap mulus)
      if (fokus && fokus.name) {
        var forms = qsa('form', pages).filter(function (f) {
          return f.getAttribute('action') === fokus.form.getAttribute('action') && f.className === fokus.form.className;
        });
        var el = forms.length ? forms[0].elements[fokus.name] : null;
        if (el && el.focus) {
          var kotak = el.closest('.sel-dd');
          (kotak || el).focus({ preventScroll: true });
        }
      }
    })
    .catch(function () {
      clearTimeout(tRedup);
      if (urut === lunakUrut) location.href = url;
    });
}

// Tombol Back/Forward setelah filter lunak: muat isi sesuai alamat tanpa kedip
// (perubahan #hash saja tidak memuat ulang isi)
window.addEventListener('popstate', function () {
  if ( ! lunakAktif) return;
  if (location.pathname + location.search === lunakAlamat) return;
  muatLunak(location.href, false);
});

/* Inisialisasi global. app.js dimuat di akhir <body>, jadi DOM sudah lengkap:
   jalankan langsung (tidak menunggu DOMContentLoaded) agar select bawaan
   sudah berganti jadi dropdown custom sebelum frame pertama tampil. */
function mulaiApp() {
  initTheme();
  initSidebar();
  initMenuAktif();
  initRegister();
  initBnavScroll();
  initIsi();
}
if (document.body && document.querySelector('#app')) mulaiApp();
else document.addEventListener('DOMContentLoaded', mulaiApp);
