<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Berkas Excel (.xls) Laporan Bulanan Kelas Wali.
 * Data: $guru, $bulan, $nama_bulan, $kelas, $rekap, $absen_saya, $info
 */
?><html xmlns:x="urn:schemas-microsoft-com:office:excel">
<head><meta charset="utf-8">
<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>
<x:Name>Laporan Kelas</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>
</x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->
</head>
<body>
<table border="1">
  <tr><td colspan="13" style="font-weight:bold"><?= html_escape(! empty($info['nama_sekolah']) ? $info['nama_sekolah'] : 'TKQ Binaul Iman') ?></td></tr>
  <tr><td colspan="13">Laporan Bulanan Kelas <?= $kelas ? html_escape($kelas->nama) : '' ?> &middot; <?= html_escape($nama_bulan) ?> (<?= ($guru->peran ?? NULL) === 'pendamping' ? 'Guru Pendamping' : 'Wali Kelas' ?>: <?= html_escape($guru->nama ?? '-') ?>)</td></tr>
  <tr><td colspan="13"></td></tr>
  <tr style="font-weight:bold">
    <td>No</td>
    <td>Nama Murid</td>
    <td>Kelas</td>
    <td>Hadir</td>
    <td>Sakit</td>
    <td>Izin</td>
    <td>Alpa</td>
    <td>% Hadir</td>
    <td>Rata-rata Bintang</td>
    <td>Predikat PAUD</td>
    <td>Jumlah Observasi</td>
    <td>Hafalan Lancar</td>
    <td>Total Hafalan</td>
  </tr>
  <?php $no = 1; foreach ($rekap as $r):
    list($pred_kode) = predikat_bintang($r->rata_bintang);
  ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= html_escape($r->nama) ?></td>
    <td><?= html_escape($r->kelas_nama) ?></td>
    <td><?= (int) $r->hadir ?></td>
    <td><?= (int) $r->sakit ?></td>
    <td><?= (int) $r->izin ?></td>
    <td><?= (int) $r->alpa ?></td>
    <td><?= $r->persen === NULL ? '-' : (int) $r->persen . '%' ?></td>
    <td><?= $r->rata_bintang === NULL ? '-' : $r->rata_bintang ?></td>
    <td><?= $r->rata_bintang === NULL ? '-' : html_escape($pred_kode) ?></td>
    <td><?= (int) $r->jumlah_perkembangan ?></td>
    <td><?= (int) $r->hafalan_lancar ?></td>
    <td><?= (int) $r->hafalan_total ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if (empty($rekap)): ?><tr><td colspan="13">Belum ada data murid.</td></tr><?php endif; ?>
</table>
</body>
</html>
