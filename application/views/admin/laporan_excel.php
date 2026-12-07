<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<style>
  td, th { border: 1px solid #999999; padding: 5px 8px; font-family: Arial, sans-serif; font-size: 11pt; }
  th { background-color: #d1fae5; font-weight: bold; }
  .teks { mso-number-format: "\@"; }
</style>
</head>
<body>
<table>
  <tr><th colspan="11" style="font-size:13pt;background:#047857;color:#ffffff">LAPORAN BULANAN <?= html_escape(mb_strtoupper(! empty($info['nama_sekolah']) ? $info['nama_sekolah'] : 'TKQ Binaul Iman', 'UTF-8')) ?> - <?= html_escape(mb_strtoupper((string) $nama_bulan, 'UTF-8')) ?></th></tr>
  <tr><td colspan="11">Cakupan: <?= $kelas ? 'Kelas ' . html_escape($kelas->nama) : 'Seluruh Kelas' ?> | Tahun Ajaran: <?= html_escape(! empty($info['tahun_ajaran']) ? $info['tahun_ajaran'] : '2026/2027') ?></td></tr>
  <tr><td colspan="11"></td></tr>
  <tr>
    <th>No</th>
    <th>NIK</th>
    <th>Nama Peserta Didik</th>
    <th>Kelas</th>
    <th>Hadir</th>
    <th>Sakit</th>
    <th>Izin</th>
    <th>Alpa</th>
    <th>Persen Hadir (%)</th>
    <th>Rata Asesmen (1-5)</th>
    <th>Hafalan Lancar</th>
  </tr>
  <?php $no = 1; foreach ($rekap as $r): ?>
  <tr>
    <td><?= $no++ ?></td>
    <td class="teks"><?= html_escape($r->nik ?: '-') ?></td>
    <td><?= html_escape($r->nama) ?></td>
    <td><?= html_escape($r->kelas_nama) ?></td>
    <td><?= (int) $r->hadir ?></td>
    <td><?= (int) $r->sakit ?></td>
    <td><?= (int) $r->izin ?></td>
    <td><?= (int) $r->alpa ?></td>
    <td><?= $r->persen === NULL ? '-' : (int) $r->persen . '%' ?></td>
    <td><?= $r->rata_bintang ?: '-' ?></td>
    <td class="teks"><?= (int) $r->hafalan_lancar ?> / <?= (int) $r->hafalan_total ?></td>
  </tr>
  <?php endforeach; ?>
  <tr><td colspan="11"></td></tr>
  <tr><th colspan="7">REKAP KEHADIRAN GURU KELAS (<?= html_escape(mb_strtoupper((string) $nama_bulan, 'UTF-8')) ?>)</th></tr>
  <tr>
    <th>No</th>
    <th>Nama Pengajar</th>
    <th>Kelas</th>
    <th>Hadir</th>
    <th>Sakit</th>
    <th>Izin</th>
    <th>Alpa</th>
  </tr>
  <?php $ng = 1; foreach ($guru_rekap as $g): ?>
  <tr>
    <td><?= $ng++ ?></td>
    <td><?= html_escape($g->nama) ?></td>
    <td><?= $g->kelas_nama ? (($g->peran ?? NULL) === 'pendamping' ? 'Pendamping: ' : 'Wali: ') . html_escape($g->kelas_nama) : '-' ?></td>
    <td><?= (int) $g->hadir ?></td>
    <td><?= (int) $g->sakit ?></td>
    <td><?= (int) $g->izin ?></td>
    <td><?= (int) $g->alpa ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
