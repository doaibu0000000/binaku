<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id" translate="no">
<head>
  <meta charset="utf-8">
  <meta name="google" content="notranslate">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Daftar Akun Orang Tua - <?= html_escape(nama_sekolah()) ?></title>
  <meta name="theme-color" content="#041b13">
  <link rel="icon" type="image/png" href="<?= asset_v('assets/img/logo.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_v('assets/css/login.css') ?>">
  <link rel="stylesheet" href="<?= asset_v('assets/css/register.css') ?>">
</head>
<body>

  <div class="form-bg">
    <div class="daftar-wrap">
      <div class="logo-atas">
        <img src="<?= asset_v('assets/img/logo_ypi_bima.png') ?>" alt="Logo YPI Bima">
      </div>

      <div class="daftar-kepala">
        <h2 class="judul">Daftar Akun Orang Tua</h2>
        <p class="sub">Verifikasi NIK anak dalam tiga langkah singkat untuk memantau perkembangan belajar ananda</p>
      </div>

      <?= form_open('auth/daftar', array('id' => 'registerForm', 'data-cek-url' => site_url('auth/cek_nik'), 'autocomplete' => 'off', 'novalidate' => 'novalidate')) ?>

        <?= flash_render() ?>
        <?php if (validation_errors()): ?>
          <div class="alert err"><?= ic('alert') ?><span><?= strip_tags(validation_errors()) ?></span></div>
        <?php endif; ?>

        <input type="hidden" name="role" id="roleInput" value="orangtua">

        <div data-langkah>
          <div class="langkah-head">
            <span class="langkah-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h6M7 13h4"/><path d="M15 15l2 2 4-4"/></svg></span>
            <div>
              <h3 class="langkah-judul">Verifikasi NIK Anak</h3>
              <p class="langkah-panduan">Masukkan 16 digit NIK anak sesuai Kartu Keluarga yang terdaftar di sekolah. Akun Wali Kelas dan Admin dikelola langsung oleh Admin Sekolah.</p>
            </div>
          </div>

          <div class="fieldr">
            <label for="nikAnak">NIK Anak (16 digit angka)</label>
            <div class="form-group">
              <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h6M7 13h4"/><path d="M15 15l2 2 4-4" opacity=".8"/></svg></span>
              <input class="form-control" id="nikAnak" name="nik_anak" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" autocomplete="off" placeholder="Contoh: 321301xxxxxxxxxx" value="<?= html_escape(set_value('nik_anak')) ?>" required data-pesan="NIK harus 16 digit angka">
            </div>
          </div>
          <div class="nik-hint" id="nikHint" style="display:none"></div>
          <input type="hidden" name="child_id" id="childId" value="">
        </div>

        <div data-langkah hidden>
          <div class="langkah-head">
            <span class="langkah-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg></span>
            <div>
              <h3 class="langkah-judul">Data Orang Tua / Wali</h3>
              <p class="langkah-panduan">Isi nama lengkap dan kontak aktif yang digunakan sekolah untuk berkomunikasi dengan Anda.</p>
            </div>
          </div>

          <div class="fieldr">
            <label for="namaR">Nama lengkap Orang Tua / Wali</label>
            <div class="form-group">
              <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg></span>
              <input class="form-control" id="namaR" name="nama" placeholder="Contoh: Bpk. Ahmad / Ibu Siti" value="<?= html_escape(set_value('nama') ?: $this->session->flashdata('reg_nama')) ?>" required data-pesan="Isi nama lengkap Anda">
            </div>
          </div>

          <div class="fieldr">
            <label for="emailR">Email (untuk masuk)</label>
            <div class="form-group">
              <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
              <input class="form-control" id="emailR" name="email" type="email" autocomplete="email" placeholder="email@contoh.com" value="<?= html_escape(set_value('email') ?: $this->session->flashdata('reg_email')) ?>" required data-pesan="Isi email dengan format yang benar, contoh nama@email.com">
            </div>
          </div>

          <div class="fieldr">
            <label for="hpR">No. HP / WhatsApp</label>
            <div class="form-group">
              <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span>
              <input class="form-control" id="hpR" name="no_hp" inputmode="tel" placeholder="Contoh: 0812xxxxxxx" value="<?= html_escape(set_value('no_hp') ?: $this->session->flashdata('reg_hp')) ?>" data-pesan="Isi nomor HP / WhatsApp Anda">
            </div>
          </div>
        </div>

        <div data-langkah hidden>
          <div class="langkah-head">
            <span class="langkah-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span>
            <div>
              <h3 class="langkah-judul">Keamanan Akun</h3>
              <p class="langkah-panduan">Buat kata sandi minimal 6 karakter, lalu ulangi sama persis. Jangan bagikan kata sandi kepada siapa pun.</p>
            </div>
          </div>

          <div class="fieldr">
            <label for="pwR">Kata Sandi (min. 6 karakter)</label>
            <div class="form-group">
              <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 448 512" fill="currentColor"><path d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64v192c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"/></svg></span>
              <input class="form-control" id="pwR" name="password" type="password" placeholder="Buat kata sandi" required minlength="6" autocomplete="new-password" data-pesan="Buat kata sandi minimal 6 karakter">
              <button type="button" class="input-view eye" aria-label="Tampilkan kata sandi">
                <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
                <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
              </button>
            </div>
          </div>

          <div class="fieldr">
            <label for="pw2">Konfirmasi kata sandi</label>
            <div class="form-group">
              <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 448 512" fill="currentColor"><path d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64v192c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"/></svg></span>
              <input class="form-control" id="pw2" name="password2" type="password" placeholder="Ulangi kata sandi" required autocomplete="new-password" data-pesan="Ulangi kata sandi yang sama">
              <button type="button" class="input-view eye" aria-label="Tampilkan kata sandi">
                <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
                <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
              </button>
            </div>
          </div>
        </div>

        <div class="stepbar">
          <div class="stepbar-dalam">
            <button type="button" id="btnKembali" class="btnkembali" aria-label="Kembali" data-kembali-url="<?= site_url('auth') ?>">
              <svg class="ik-panah" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
              <span class="ik-teks">Kembali</span>
            </button>
            <div class="stepdots" id="stepDots" aria-hidden="true">
              <div class="stepdot aktif"><span class="bulat">1</span><span class="label">NIK Anak</span></div>
              <i class="sambung"></i>
              <div class="stepdot"><span class="bulat">2</span><span class="label">Data Diri</span></div>
              <i class="sambung"></i>
              <div class="stepdot"><span class="bulat">3</span><span class="label">Keamanan</span></div>
            </div>
            <button type="button" id="btnLanjut" class="btnlogin" aria-label="Lanjut"><span class="ik-teks">Lanjut</span><svg class="ik-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px"><path d="m9 6 6 6-6 6"/></svg></button>
            <button type="submit" id="btnDaftar" class="btnlogin" aria-label="Daftar" hidden><span class="ik-teks">Daftar</span><svg class="ik-cek" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg></button>
          </div>
        </div>

      <?= form_close() ?>

      <div class="daftar-baris">Sudah punya akun? <a class="link-daftar" href="<?= site_url('auth') ?>">Masuk di sini</a></div>
    </div>
  </div>

  <script src="<?= asset_v('assets/js/app.js') ?>"></script>
  <script src="<?= asset_v('assets/js/register.js') ?>"></script>
</body>
</html>
