<?php defined('BASEPATH') OR exit('No direct script access allowed');
$u = isset($user) ? $user : current_user();
$seg1 = $this->uri->segment(1, '');
$seg2 = $this->uri->segment(2, '');
?>
<!DOCTYPE html>
<html lang="id" translate="no" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="google" content="notranslate">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <?php
  // sufiks nama sekolah pada tab dilewati bila judul halaman sudah sama (mis. beranda memakai nama sekolah)
  $nama_hdr = nama_sekolah();
  $judul_hdr = ! empty($judul) ? $judul : $nama_hdr;
  ?>
  <title><?= html_escape($judul_hdr) ?><?= $judul_hdr === $nama_hdr ? '' : ' - ' . html_escape($nama_hdr) ?></title>
  <meta name="theme-color" content="#e8ece8" id="metaTheme">
  <link rel="icon" type="image/png" href="<?= asset_v('assets/img/logo.png') ?>">
  <script>
    (function () {
      try {
        var m = localStorage.getItem('bi-theme') || 'dark';
        var d = m === 'dark' || (m === 'system' && matchMedia('(prefers-color-scheme:dark)').matches);
        document.documentElement.setAttribute('data-theme', d ? 'dark' : 'light');
      } catch (e) { }
    })();
  </script>
  <link rel="preload" href="<?= base_url('assets/fonts/plus-jakarta-sans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= asset_v('assets/css/app.css') ?>">
</head>
<body>
<div id="app">
