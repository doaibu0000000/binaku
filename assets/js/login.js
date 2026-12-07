(function () {
  'use strict';

  var cv = document.getElementById('cvCaptcha');
  var ctx = cv ? cv.getContext('2d') : null;

  /* Validasi browser dalam bahasa Indonesia: halaman login tidak memuat app.js */
  var formLogin = document.getElementById('loginCard');
  if (formLogin) {
    formLogin.addEventListener('invalid', function (e) {
      var el = e.target;
      if (!el.willValidate) return;
      var msg = el.dataset.pesan;
      if (!msg) {
        if (el.validity.valueMissing) msg = 'Isi kolom ini terlebih dahulu.';
        else if (el.validity.patternMismatch) msg = 'Isi dengan format yang benar.';
        else msg = 'Isi kolom ini dengan benar.';
      }
      el.setCustomValidity(msg);
    }, true);
    formLogin.addEventListener('input', function (e) { e.target.setCustomValidity(''); }, true);
    formLogin.addEventListener('change', function (e) { e.target.setCustomValidity(''); }, true);
  }

  /* Popup isi-otomatis Chrome/Firefox dipicu saat kolom yang bisa diisi mendapat
     fokus, dan pemeriksaannya berjalan SETELAH handler focus halaman. Dicegah dua
     lapis: kolom sandi sementara type="text" sampai pengguna mulai mengetik agar
     browser tidak mengenalinya sebagai kolom sandi, dan kolom email & sandi
     dibuat readonly sampai mulai diisi — readonly hanya dilepas saat
     keydown/beforeinput/paste, bukan saat fokus. Readonly hanya di desktop; di
     perangkat sentuh itu bisa menghalangi papan ketik. */
  var isiDimulai = function (el) {
    if (!el) return;
    el.removeAttribute('readonly');
    if (el.id === 'password' && el.type === 'text') el.type = 'password';
  };
  ['email', 'password'].forEach(function (id) {
    var el = document.getElementById(id);
    if (!el) return;
    if (id === 'password' && el.value === '') el.type = 'text';
    ['keydown', 'beforeinput', 'paste', 'drop'].forEach(function (ev) {
      el.addEventListener(ev, function () { isiDimulai(el); });
    });
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      if (document.activeElement !== el) el.setAttribute('readonly', '');
      el.addEventListener('blur', function () {
        el.setAttribute('readonly', '');
        if (id === 'password' && el.value === '') {
          el.type = 'text';
          resetEyeIcon();
        }
      });
      if (id === 'password') {
        el.addEventListener('input', function () {
          if (el.value === '') resetEyeIcon();
        });
      }
    }
  });
  function resetEyeIcon() {
    var eb = document.getElementById('eye');
    if (!eb) return;
    eb.setAttribute('aria-label', 'Tampilkan kata sandi');
    var b = eb.querySelector('.i-buka');
    var t = eb.querySelector('.i-tutup');
    if (b) b.setAttribute('hidden', '');
    if (t) t.removeAttribute('hidden');
  }
  if (formLogin) {
    var btnMasuk = formLogin.querySelector('.btnlogin');
    if (btnMasuk) {
      // Validasi HTML5 mengabaikan required pada kolom readonly — lepas sebelum validasi berjalan
      btnMasuk.addEventListener('click', function () {
        isiDimulai(document.getElementById('email'));
        isiDimulai(document.getElementById('password'));
      });
    }
  }


  function acak(min, max) {
    return min + Math.random() * (max - min);
  }

  function gambarCaptcha(kode) {
    var W = cv.width, H = cv.height;
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, W, H);

    for (var i = 0; i < 60; i++) {
      ctx.fillStyle = 'rgba(0,0,0,' + acak(0.06, 0.22).toFixed(2) + ')';
      ctx.fillRect(Math.random() * W, Math.random() * H, acak(1, 2.6), acak(1, 2.6));
    }

    for (var g = 0; g < 3; g++) {
      ctx.strokeStyle = 'rgba(72,72,72,' + acak(0.4, 0.75).toFixed(2) + ')';
      ctx.lineWidth = acak(1.2, 2.4);
      ctx.beginPath();
      ctx.moveTo(-12, acak(H * 0.1, H * 0.9));
      ctx.lineTo(W + 12, acak(H * 0.1, H * 0.9));
      ctx.stroke();
    }

    var langkah = W / (kode.length + 1);
    for (var d = 0; d < kode.length; d++) {
      ctx.save();
      ctx.translate(langkah * (d + 1) + acak(-6, 6), H / 2 + acak(-9, 9));
      ctx.rotate(acak(-0.34, 0.34));
      ctx.font = acak(400, 600).toFixed(0) + ' ' + acak(46, 60).toFixed(0) + 'px "Times New Roman", Georgia, serif';
      ctx.fillStyle = 'rgb(' + Math.round(acak(0, 45)) + ',' + Math.round(acak(0, 45)) + ',' + Math.round(acak(0, 45)) + ')';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(kode.charAt(d), 0, 0);
      ctx.restore();
    }
  }

  if (cv) gambarCaptcha(cv.dataset.kode || '');

  var btnRefresh = document.getElementById('btnRefresh');
  if (btnRefresh) {
    btnRefresh.addEventListener('click', function () {
      btnRefresh.classList.add('putar');
      window.setTimeout(function () { btnRefresh.classList.remove('putar'); }, 500);
      fetch(btnRefresh.dataset.url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(function (data) {
          if (cv && data && data.kode) {
            cv.dataset.kode = data.kode;
            gambarCaptcha(data.kode);
          }
        })
        .catch(function () {});
    });
  }

  var eye = document.getElementById('eye');
  var pw = document.getElementById('password');
  if (eye && pw) {
    eye.addEventListener('click', function () {
      if (!pw.value) return;
      var tampil = pw.type === 'password';
      pw.type = tampil ? 'text' : 'password';
      eye.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      var buka = eye.querySelector('.i-buka');
      var tutup = eye.querySelector('.i-tutup');
      // atribut di-set langsung: properti .hidden pada SVG tidak selalu menulis atribut
      if (tampil) { if (buka) buka.removeAttribute('hidden'); if (tutup) tutup.setAttribute('hidden', ''); }
      else { if (tutup) tutup.removeAttribute('hidden'); if (buka) buka.setAttribute('hidden', ''); }
    });
  }

  var pesanGagal = document.getElementById('pesanGagal');
  if (pesanGagal) {
    if (window.Swal) {
      Swal.fire({
        icon: 'error',
        title: 'Masuk gagal!',
        text: pesanGagal.textContent,
        confirmButtonText: 'OK',
        confirmButtonColor: '#6c5ce7',
        allowOutsideClick: true,
        allowEscapeKey: true
      });
    } else {
      var errBox = formLogin ? formLogin.querySelector('.alert.err') : null;
      if (errBox) errBox.style.display = 'flex';
    }
  }

})();
