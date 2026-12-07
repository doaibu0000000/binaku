<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id" translate="no">
<head>
  <meta charset="utf-8">
  <meta name="google" content="notranslate">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Masuk - <?= html_escape(nama_sekolah()) ?></title>
  <meta name="theme-color" content="#041b13">
  <link rel="icon" type="image/png" href="<?= asset_v('assets/img/logo.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_v('assets/css/login.css') ?>">
</head>
<body>

  <div class="form-bg">
    <div class="login-wrap">
      <div class="logo-atas">
        <img src="<?= asset_v('assets/img/logo_ypi_bima.png') ?>" alt="Logo YPI Bima">
      </div>

    <div class="form-container">
      <?= form_open('auth/login', array('class' => 'form-horizontal', 'id' => 'loginCard', 'autocomplete' => 'off')) ?>

        <img class="banner" src="<?= asset_v('assets/img/logo_ypi_bima_panjang.png') ?>" alt="YPI Binaul Iman">

        <p class="login-sekolah">Aplikasi resmi <b><?= html_escape(nama_sekolah()) ?></b></p>

          <?= flash_render() ?>

          <?php $pesanGagal = trim(validation_errors()) ?: (string) $this->session->flashdata('flash_err'); ?>
          <?php if ($pesanGagal !== ''): ?>
            <div id="pesanGagal" hidden><?= html_escape($pesanGagal) ?></div>
          <?php endif; ?>

        <div class="form-group">
          <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
          <input class="form-control" type="email" name="email" id="email" placeholder="Email" autocomplete="off" required data-pesan="Isi email dengan format yang benar, contoh nama@email.com" value="<?= html_escape(set_value('email') ?: $this->session->flashdata('login_email')) ?>">
          <span class="input-view" aria-hidden="true"></span>
        </div>

        <div class="form-group">
          <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 448 512" fill="currentColor"><path d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64v192c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"/></svg></span>
          <input class="form-control" type="password" name="password" id="password" placeholder="Kata Sandi" autocomplete="new-password" required data-pesan="Isi kata sandi terlebih dahulu." value="">
          <button type="button" class="input-view eye" id="eye" aria-label="Tampilkan kata sandi">
            <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
            <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
          </button>
        </div>

        <div class="captcha-row">
          <canvas id="cvCaptcha" width="300" height="100" data-kode="<?= html_escape($kode_captcha) ?>" aria-label="Gambar captcha"></canvas>
          <button type="button" class="btn-refresh" id="btnRefresh" aria-label="Perbarui captcha" data-url="<?= site_url('auth/captcha_baru') ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
          </button>
          <input class="form-control captcha-input" type="text" name="captcha" id="captcha" placeholder="Masukkan Captcha" autocomplete="off" inputmode="numeric" required data-pesan="Isi captcha terlebih dahulu.">
        </div>

        <div class="btn-wrap">
          <button type="submit" class="btnlogin">Masuk</button>
        </div>

        <div class="daftar-baris">Belum punya akun? <a class="link-daftar" href="<?= site_url('auth/register') ?>">Daftar Akun Orang Tua</a></div>

      <?= form_close() ?>
    </div>
    </div>
  </div>

  <script src="<?= asset_v('assets/js/sweetalert2.all.min.js') ?>"></script>
  <script src="<?= asset_v('assets/js/login.js') ?>"></script>
</body>
</html>
