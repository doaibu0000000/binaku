<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Cetak Laporan Bulanan Kelas Wali (A4 Formal).
 * Data: $guru, $bulan, $nama_bulan, $kelas, $rekap, $absen_saya, $info, $user
 */
$kepsek = ! empty($info['kepala_sekolah']) ? $info['kepala_sekolah'] : '(____________________)';
$wali_nama = ! empty($guru->nama) ? $guru->nama : $user['nama'];
$label_peran = ($guru->peran ?? NULL) === 'pendamping' ? 'Guru Pendamping' : 'Wali Kelas';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Kelas <?= $kelas ? html_escape($kelas->nama) : '' ?> - <?= html_escape($nama_bulan) ?></title>
<style>
  body { font: 13px/1.5 Arial, 'Segoe UI', sans-serif; color: #1b231e; margin: 28px; }
  h1 { font-size: 19px; margin: 0; }
  .sub { color: #55635a; margin-top: 2px; }
  .kop { display: flex; gap: 14px; align-items: center; border-bottom: 2px solid #1b231e; padding-bottom: 12px; margin-bottom: 18px; }
  .kop img { height: 52px; width: auto; }
  h2 { font-size: 15px; margin: 18px 0 8px; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #9aa8a0; padding: 6px 8px; text-align: left; font-size: 12.5px; }
  th { background: #eef2ef; }
  tfoot td { font-weight: bold; background: #f6f8f7; }
  .foot { margin-top: 26px; color: #55635a; font-size: 12px; }
  .ttd { display: flex; justify-content: space-between; margin-top: 42px; page-break-inside: avoid; }
  .ttd div { text-align: center; font-size: 12.5px; min-width: 200px; }
  @media print { .noprint { display: none } body { margin: 12mm } }
  /* Pratinjau di popup aplikasi: tampil sebagai lembar kertas */
  @media screen { html.pratinjau { background: transparent; } html.pratinjau body { box-sizing: border-box; width: 210mm; max-width: none; min-height: 297mm; margin: 28px auto 36px; padding: 16mm 15mm; background: #fff; box-shadow: 0 1px 3px rgba(16,24,20,.08), 0 18px 40px rgba(16,24,20,.14); border-radius: 3px; } html.pratinjau .noprint { display: none !important; } }
</style>
</head>
<body>
<div class="kop">
  <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo">
  <div>
    <h1><?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?></h1>
    <div class="sub"><?= html_escape($info['alamat'] ?? '') ?></div>
    <div class="sub"><?php
      $kontak = array();
      if ( ! empty($info['telepon'])) $kontak[] = 'Telp. ' . html_escape($info['telepon']);
      if ( ! empty($info['email'])) $kontak[] = html_escape($info['email']);
      echo implode(' &middot; ', $kontak);
    ?></div>
  </div>
</div>

<h2>Laporan Bulanan Kelas <?= $kelas ? html_escape($kelas->nama) : '' ?> &middot; <?= html_escape($nama_bulan) ?></h2>
<p class="sub" style="margin-top:-4px;margin-bottom:10px">
  <?= $label_peran ?>: <b><?= html_escape($wali_nama) ?></b>
  <?php if ( ! empty($info['tahun_ajaran'])): ?> &middot; Tahun Ajaran <?= html_escape($info['tahun_ajaran']) ?><?php endif; ?>
  <?php if ( ! empty($info['semester'])): ?> (Semester <?= html_escape($info['semester']) ?>)<?php endif; ?>
</p>

<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Murid</th>
      <th>Hadir</th>
      <th>Sakit</th>
      <th>Izin</th>
      <th>Alpa</th>
      <th>% Hadir</th>
      <th>Rata-rata Bintang</th>
      <th>Predikat</th>
      <th>Hafalan Lancar</th>
    </tr>
  </thead>
  <tbody>
  <?php $no = 1; $tH = $tS = $tI = $tA = 0; foreach ($rekap as $r):
    $tH += (int) $r->hadir; $tS += (int) $r->sakit; $tI += (int) $r->izin; $tA += (int) $r->alpa;
    list($pred_kode, $pred_lbl) = predikat_bintang($r->rata_bintang);
  ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= html_escape($r->nama) ?></td>
      <td><?= (int) $r->hadir ?></td>
      <td><?= (int) $r->sakit ?></td>
      <td><?= (int) $r->izin ?></td>
      <td><?= (int) $r->alpa ?></td>
      <td><?= $r->persen === NULL ? '-' : (int) $r->persen . '%' ?></td>
      <td><?= $r->rata_bintang === NULL ? '-' : $r->rata_bintang . ' ★ (' . (int) $r->jumlah_perkembangan . ' obs)' ?></td>
      <td><?= $r->rata_bintang === NULL ? '-' : html_escape($pred_kode) ?></td>
      <td><?= $r->hafalan_total ? (int) $r->hafalan_lancar . '/' . (int) $r->hafalan_total : '-' ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (empty($rekap)): ?>
    <tr><td colspan="10">Belum ada data murid di kelas ini.</td></tr>
  <?php endif; ?>
  </tbody>
  <?php if ( ! empty($rekap)): ?>
  <tfoot>
    <tr>
      <td colspan="2">Total Kehadiran Kelas</td>
      <td><?= $tH ?></td>
      <td><?= $tS ?></td>
      <td><?= $tI ?></td>
      <td><?= $tA ?></td>
      <td colspan="4"></td>
    </tr>
  </tfoot>
  <?php endif; ?>
</table>

<div class="ttd">
  <div>
    Mengetahui,<br>Kepala <?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?><br><br><br><br>
    <b><?= html_escape($kepsek) ?></b>
  </div>
  <div>
    <?= tgl_id(date('Y-m-d')) ?><br><?= $label_peran ?> <?= $kelas ? html_escape($kelas->nama) : '' ?><br><br><br><br>
    <b><?= html_escape($wali_nama) ?></b>
  </div>
</div>

<p class="foot">Dicetak oleh <?= html_escape($wali_nama) ?> pada <?= tgl_id(date('Y-m-d')) ?>. Predikat PAUD: BSB (4–5★), BSH (3★), MB (2★), BB (1★).</p>

<button class="noprint" onclick="window.print()" style="padding:10px 18px;font-weight:bold;cursor:pointer">Cetak / Simpan PDF</button>
<script>/* Cetak otomatis hanya bila dibuka langsung di tab, bukan di popup pratinjau */
if (window.self === window.top) window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });</script>
</body>
</html>
