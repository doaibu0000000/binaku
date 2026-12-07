(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initEye();
    initRegister();

    var form = document.getElementById('registerForm');
    if (form && document.querySelector('.alert.err')) {
      form.classList.remove('shake');
      void form.offsetWidth;
      form.classList.add('shake');
    }

    initWizard();
  });

  /* Wizard pendaftaran 3 langkah khusus Orang Tua:
     langkah 1 verifikasi 16 digit NIK anak, langkah 2 data diri, langkah 3 kata sandi. */
  function initWizard() {
    var form = document.getElementById('registerForm');
    if (!form) return;

    var langkah = Array.prototype.slice.call(form.querySelectorAll('[data-langkah]'));
    if (langkah.length < 2) return;

    var terakhir = langkah.length - 1;
    var sekarang = 0;

    var dots = document.querySelectorAll('#stepDots .stepdot');
    var btnKembali = document.getElementById('btnKembali');
    var btnLanjut = document.getElementById('btnLanjut');
    var btnDaftar = document.getElementById('btnDaftar');

    function tampil(anim) {
      langkah.forEach(function (p, i) { p.hidden = i !== sekarang; });

      var p = langkah[sekarang];
      if (anim) {
        p.classList.remove('anim-maju', 'anim-mundur');
        void p.offsetWidth;
        p.classList.add(anim === 'maju' ? 'anim-maju' : 'anim-mundur');
      }

      dots.forEach(function (d, i) {
        d.classList.toggle('aktif', i === sekarang);
        d.classList.toggle('selesai', i < sekarang);
      });

      if (btnLanjut) btnLanjut.hidden = sekarang === terakhir;
      if (btnDaftar) btnDaftar.hidden = sekarang !== terakhir;

      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function peringatiNik() {
      var hint = document.getElementById('nikHint');
      if (hint) {
        hint.className = 'nik-hint bad';
        hint.style.display = 'flex';
        hint.innerHTML = ic('alert') + '<span>Masukkan 16 digit NIK anak yang terdaftar terlebih dahulu.</span>';
      }
      var nik = document.getElementById('nikAnak');
      if (nik) nik.focus();
    }

    function childIdTerisi() {
      var cid = document.getElementById('childId');
      return !!(cid && cid.value);
    }

    function validasiLangkah(i) {
      var buruk = null;
      langkah[i].querySelectorAll('input:not([type=hidden]), select').forEach(function (el) {
        if (buruk) return;
        if (el.willValidate && !el.checkValidity()) buruk = el;
      });
      // checkValidity sudah memicu pesan inline dari initValidasi (app.js);
      // reportValidity() tidak dipakai lagi agar bubble bawaan tidak muncul
      if (buruk) { buruk.focus(); return false; }
      if (i === 0 && !childIdTerisi()) { peringatiNik(); return false; }
      return true;
    }

    function cocokPassword() {
      var p1 = document.getElementById('pwR');
      var p2 = document.getElementById('pw2');
      if (!p1 || !p2) return true;
      var beda = p2.value !== '' && p1.value !== p2.value;
      p2.setCustomValidity(beda ? 'Kata sandi tidak sama' : '');
      if (!beda && typeof hapusPesanSalah === 'function') hapusPesanSalah(p2);
      return !beda;
    }

    var pwR = document.getElementById('pwR');
    var pw2 = document.getElementById('pw2');
    if (pwR) pwR.addEventListener('input', cocokPassword);
    if (pw2) pw2.addEventListener('input', cocokPassword);

    function maju() {
      var nikEl = document.getElementById('nikAnak');
      if (sekarang === 0 && !childIdTerisi() && nikEl && nikEl.value.replace(/\D/g, '').length === 16 && window._cekNikSegera) {
        window._cekNikSegera(function (ok) {
          if (ok && validasiLangkah(sekarang)) {
            sekarang = Math.min(sekarang + 1, terakhir);
            tampil('maju');
            var pertama = langkah[sekarang].querySelector('input:not([type=hidden]), select');
            if (pertama) pertama.focus();
          } else {
            validasiLangkah(sekarang);
          }
        });
        return;
      }
      if (!validasiLangkah(sekarang)) return;
      sekarang = Math.min(sekarang + 1, terakhir);
      tampil('maju');
      var pertama = langkah[sekarang].querySelector('input:not([type=hidden]), select');
      if (pertama) pertama.focus();
    }

    function mundur() {
      if (sekarang === 0) {
        var url = btnKembali ? btnKembali.dataset.kembaliUrl : '';
        if (url) { window.location.href = url; return; }
      }
      sekarang = Math.max(sekarang - 1, 0);
      tampil('mundur');
    }

    if (btnLanjut) btnLanjut.addEventListener('click', maju);
    if (btnKembali) btnKembali.addEventListener('click', mundur);

    form.addEventListener('submit', function (e) {
      if (sekarang < terakhir) {
        e.preventDefault();
        maju();
        return;
      }
      if (!cocokPassword() || !childIdTerisi()) {
        e.preventDefault();
        if (!childIdTerisi()) { sekarang = 0; tampil('mundur'); peringatiNik(); }
        else {
          // konfirmasi sandi beda: sebelumnya form berhenti tanpa umpan balik apa pun
          var p2 = document.getElementById('pw2');
          if (p2) { tampilPesanSalah(p2, 'Kata sandi tidak sama'); p2.focus(); }
        }
        return;
      }
    });

    tampil();
  }
})();
