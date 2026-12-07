<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Cetak Rapor Perkembangan 6 Aspek PAUD & Tahfidz Anak (A4 Formal).
 * Dipakai oleh Wali Kelas (guru/rapor/{id}) maupun Orang Tua (orangtua/rapor/{id}).
 * Data: $anak, $guru, $info, $aspek_ringkasan, $rata_total, $hafalan_list, $rekap_absen
 */
list($pred_tot_kode, $pred_tot_lbl) = predikat_bintang($rata_total);
$kat_opsi = hafalan_kategori_opsi();
$wali_nama = ! empty($guru->nama) ? $guru->nama : 'Wali Kelas';
$label_peran = ($guru->peran ?? NULL) === 'pendamping' ? 'Guru Pendamping' : 'Wali Kelas';
$kepsek = ! empty($info['kepala_sekolah']) ? $info['kepala_sekolah'] : '(____________________)';
$thn_ajaran = ! empty($info['tahun_ajaran']) ? $info['tahun_ajaran'] : date('Y') . '/' . (date('Y') + 1);
$semester = ! empty($info['semester']) ? $info['semester'] : 'Ganjil';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Rapor Semester - <?= html_escape($anak->nama) ?> - <?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?></title>
<style>
  * { box-sizing: border-box; }
  body { font: 13px/1.55 Arial, 'Segoe UI', sans-serif; color: #15221a; margin: 26px auto; max-width: 840px; padding: 0 18px; }
  h1 { font-size: 20px; margin: 0; letter-spacing: .2px; }
  h2 { font-size: 14.5px; margin: 20px 0 8px; padding-bottom: 4px; border-bottom: 1.5px solid #235c3f; color: #194730; text-transform: uppercase; letter-spacing: .4px; }
  .sub { color: #4d5f54; font-size: 12px; margin-top: 2px; }
  .kop { display: flex; gap: 16px; align-items: center; border-bottom: 3px double #15221a; padding-bottom: 12px; margin-bottom: 16px; }
  .kop img { height: 58px; width: auto; }
  .judul-rapor { text-align: center; margin: 10px 0 16px; }
  .judul-rapor b { font-size: 16px; text-transform: uppercase; letter-spacing: .5px; display: block; }
  .bio-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; background: #f5f9f6; border: 1px solid #cad8cf; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; font-size: 12.5px; }
  .bio-row { display: flex; gap: 8px; }
  .bio-row span { width: 130px; color: #4d5f54; flex-shrink: 0; }
  .bio-row b { color: #15221a; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
  th, td { border: 1px solid #95a89c; padding: 7px 9px; text-align: left; vertical-align: top; font-size: 12.5px; }
  th { background: #e8f1ec; color: #153826; font-weight: bold; }
  .pred { display: inline-block; padding: 2px 7px; border-radius: 4px; font-weight: bold; font-size: 11.5px; background: #e8f1ec; color: #153826; }
  .absen-box { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 14px; }
  .absen-item { border: 1px solid #95a89c; border-radius: 6px; padding: 8px 12px; text-align: center; background: #fafcfa; }
  .absen-item b { display: block; font-size: 16px; color: #153826; }
  .absen-item small { color: #4d5f54; font-size: 11.5px; }
  .ttd { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 34px; text-align: center; font-size: 12.5px; page-break-inside: avoid; }
  .ttd-space { height: 64px; }
  .foot { margin-top: 22px; color: #55635a; font-size: 11.5px; border-top: 1px solid #d0dcd4; padding-top: 8px; display: flex; justify-content: space-between; }
  .noprint-bar { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 16px; }
  .btn-print { background: #1e7a4c; color: #fff; border: 0; padding: 9px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
  @media print { .noprint { display: none !important; } body { margin: 8mm; max-width: none; padding: 0; } }
  /* Pratinjau di popup aplikasi: tampil sebagai lembar kertas */
  @media screen { html.pratinjau { background: transparent; } html.pratinjau body { box-sizing: border-box; width: 210mm; max-width: none; min-height: 297mm; margin: 28px auto 36px; padding: 16mm 15mm; background: #fff; box-shadow: 0 1px 3px rgba(16,24,20,.08), 0 18px 40px rgba(16,24,20,.14); border-radius: 3px; } html.pratinjau .noprint { display: none !important; } }
</style>
</head>
<body>

<div class="noprint noprint-bar">
  <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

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

<div class="judul-rapor">
  <b>Laporan Capaian Perkembangan &amp; Tahfidz Peserta Didik</b>
  <span class="sub">Tahun Ajaran <?= html_escape($thn_ajaran) ?> &middot; Semester <?= html_escape($semester) ?></span>
</div>

<div class="bio-grid">
  <div class="bio-row"><span>Nama Peserta Didik</span><b>: <?= html_escape($anak->nama) ?></b></div>
  <div class="bio-row"><span>Kelompok / Kelas</span><b>: <?= html_escape($anak->kelas_nama) ?></b></div>
  <div class="bio-row"><span>Nomor Induk / NIK</span><b>: <?= html_escape($anak->nik) ?></b></div>
  <div class="bio-row"><span><?= $label_peran ?></span><b>: <?= html_escape($wali_nama) ?></b></div>
  <div class="bio-row"><span>Jenis Kelamin / Usia</span><b>: <?= $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' ?> (<?= hitung_usia($anak->tanggal_lahir) ?>)</b></div>
  <div class="bio-row"><span>Orang Tua / Wali</span><b>: <?= html_escape($anak->ortu_nama ?: '-') ?></b></div>
</div>

<h2>I. Capaian 6 Aspek Perkembangan PAUD / TKQ</h2>
<table>
  <thead>
    <tr>
      <th style="width:32px">No</th>
      <th style="width:210px">Aspek Perkembangan</th>
      <th style="width:110px">Predikat</th>
      <th>Deskripsi Capaian &amp; Catatan Stimulasi Guru</th>
    </tr>
  </thead>
  <tbody>
  <?php $no = 1; foreach ($aspek_ringkasan as $kode => $ar):
    list($pk, $pl) = predikat_bintang($ar['rata']);
    $terakhir = $ar['terakhir'];
  ?>
    <tr>
      <td><?= $no++ ?></td>
      <td>
        <b><?= html_escape($ar['label']) ?></b><br>
        <small style="color:#4d5f54"><?= (int) $ar['jumlah'] ?> observasi<?= $ar['rata'] !== NULL ? ' · Rata-rata ' . $ar['rata'] . '/5' : '' ?></small>
      </td>
      <td>
        <span class="pred"><?= html_escape($pk) ?></span><br>
        <small style="color:#4d5f54"><?= html_escape($pl) ?></small>
      </td>
      <td>
        <?php if ($terakhir): ?>
          <div><b>Kegiatan diamati:</b> <?= html_escape($terakhir->kegiatan) ?> (<?= tgl_pendek($terakhir->tanggal) ?>)</div>
          <?php if ( ! empty($terakhir->catatan)): ?>
            <div style="margin-top:3px"><?= html_escape($terakhir->catatan) ?></div>
          <?php endif; ?>
          <?php if ( ! empty($terakhir->perlu_diperbaiki)): ?>
            <div style="margin-top:3px;color:#6b4e00"><i>Stimulasi lanjutan: <?= html_escape($terakhir->perlu_diperbaiki) ?></i></div>
          <?php endif; ?>
        <?php else: ?>
          <span style="color:#6c7a72">Belum ada catatan observasi pada aspek ini.</span>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<p style="font-size:11.5px;color:#4d5f54;margin-top:-6px;margin-bottom:14px">
  Keterangan Predikat: <b>BSB</b> = Berkembang Sangat Baik (4–5 ★) &middot; <b>BSH</b> = Berkembang Sesuai Harapan (3 ★) &middot; <b>MB</b> = Mulai Berkembang (2 ★) &middot; <b>BB</b> = Belum Berkembang (1 ★).
  <?php if ($rata_total !== NULL): ?>Rata-rata keseluruhan aspek: <b><?= $rata_total ?>/5 (<?= html_escape($pred_tot_kode . ' - ' . $pred_tot_lbl) ?>)</b>.<?php endif; ?>
</p>

<h2>II. Capaian Hafalan Surat Pendek, Doa Harian, Hadits &amp; Iqra</h2>
<table>
  <thead>
    <tr>
      <th style="width:32px">No</th>
      <th style="width:140px">Kategori</th>
      <th>Materi Hafalan / Jilid Iqra</th>
      <th style="width:110px">Capaian</th>
      <th>Catatan Guru &amp; Murojaah Rumah</th>
    </tr>
  </thead>
  <tbody>
  <?php if (empty($hafalan_list)): ?>
    <tr><td colspan="5" style="color:#6c7a72">Belum ada data materi hafalan yang tercatat pada periode ini.</td></tr>
  <?php else: ?>
    <?php $no = 1; foreach ($hafalan_list as $h):
      list($stcls, $stlbl) = hafalan_label($h->status);
      list($kcls, $klbl) = hafalan_kategori_label($h->kategori ?? 'surat');
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= html_escape($klbl) ?></td>
      <td><b><?= html_escape($h->judul) ?></b></td>
      <td><span class="pred"><?= html_escape($stlbl) ?></span></td>
      <td>
        <?= ! empty($h->catatan) ? html_escape($h->catatan) : '-' ?>
        <?php if ( ! empty($h->target_murojaah)): ?>
          <div style="margin-top:2px;font-size:11.5px;color:#194730">Target rumah: <?= html_escape($h->target_murojaah) ?></div>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  <?php endif; ?>
  </tbody>
</table>

<h2>III. Rekapitulasi Kehadiran</h2>
<div class="absen-box">
  <div class="absen-item"><b><?= (int) $rekap_absen['hadir'] ?> Hari</b><small>Hadir</small></div>
  <div class="absen-item"><b><?= (int) $rekap_absen['sakit'] ?> Hari</b><small>Sakit</small></div>
  <div class="absen-item"><b><?= (int) $rekap_absen['izin'] ?> Hari</b><small>Izin</small></div>
  <div class="absen-item"><b><?= (int) $rekap_absen['alpa'] ?> Hari</b><small>Tanpa Keterangan</small></div>
</div>

<div class="ttd">
  <div>
    Orang Tua / Wali Murid,<br><br>
    <div class="ttd-space"></div>
    <b>( <?= html_escape($anak->ortu_nama ?: '____________________') ?> )</b>
  </div>
  <div>
    Mengetahui,<br>Kepala <?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?><br>
    <div class="ttd-space"></div>
    <b><?= html_escape($kepsek) ?></b>
  </div>
  <div>
    <?= tgl_id(date('Y-m-d')) ?><br><?= $label_peran ?> <?= html_escape($anak->kelas_nama) ?>,<br>
    <div class="ttd-space"></div>
    <b><?= html_escape($wali_nama) ?></b>
  </div>
</div>

<div class="foot">
  <span><?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?> &middot; Sistem Informasi Akademik &amp; Perkembangan Anak</span>
  <span>Dicetak pada <?= tgl_id(date('Y-m-d')) ?></span>
</div>

</body>
</html>
