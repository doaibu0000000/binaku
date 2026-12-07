<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Dokumen Cetak Laporan Eksekutif Bulanan (A4 lanskap).
 * Ditampilkan di dalam popup "Pratinjau Cetak" (iframe, kelas html.pratinjau)
 * atau langsung di tab sendiri sebagai cadangan.
 * Data: $bulan, $nama_bulan, $kelas, $rekap, $guru_rekap, $info, $user
 */
$sekolah  = ! empty($info['nama_sekolah']) ? $info['nama_sekolah'] : 'TKQ Binaul Iman';
$cakupan  = $kelas ? 'Kelas ' . $kelas->nama : 'Seluruh Kelas';
$ta       = ! empty($info['tahun_ajaran']) ? $info['tahun_ajaran'] : '2026/2027';

// Ringkasan angka untuk kartu statistik
$tot_siswa = count($rekap);
$tH = $tS = $tI = $tA = 0; $sum_persen = 0; $cnt_absen = 0; $hf_l = $hf_t = 0;
foreach ($rekap as $r)
{
	$tH += (int) $r->hadir; $tS += (int) $r->sakit; $tI += (int) $r->izin; $tA += (int) $r->alpa;
	if ($r->persen !== NULL) { $sum_persen += (int) $r->persen; $cnt_absen++; }
	$hf_l += (int) $r->hafalan_lancar; $hf_t += (int) $r->hafalan_total;
}
$rata_hadir = $cnt_absen ? round($sum_persen / $cnt_absen) : 0;
$kelas_persen = function ($p) {
	if ($p === NULL) return '';
	$p = (int) $p;
	return $p >= 85 ? 'ok' : ($p >= 60 ? 'warn' : 'bad');
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Sekolah - <?= html_escape($nama_bulan) ?> - <?= html_escape($cakupan) ?></title>
<link rel="icon" type="image/png" href="<?= asset_v('assets/img/logo.png') ?>">
<style>
  /* Margin halaman 0 agar kepala/kaki bawaan browser (judul, URL, tanggal)
     tidak ikut tercetak; jarak tepi diganti padding & baris spasi tabel. */
  @page { size: A4 landscape; margin: 0; }
  * { box-sizing: border-box; }
  html { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  body {
    margin: 0; padding: 0 14mm;
    font: 10.5px/1.5 'Segoe UI', 'Plus Jakarta Sans', Roboto, Arial, sans-serif;
    color: #1f2a24; background: #fff;
  }

  /* Rangka halaman: thead/tfoot berulang di tiap lembar = margin atas/bawah */
  table.lembar { width: 100%; border-collapse: collapse; }
  table.lembar > thead > tr > td, table.lembar > tfoot > tr > td,
  table.lembar > tbody > tr > td { padding: 0; border: 0; }
  .spasi-atas { height: 12mm; }
  .kaki-lembar {
    height: 14mm; display: flex; align-items: center; justify-content: space-between;
    border-top: 1px solid #e3e8e5; margin-top: 6mm; font-size: 8.5px; color: #7a867f;
  }

  /* Kop surat */
  .kop { display: flex; align-items: center; gap: 14px; padding-bottom: 12px; border-bottom: 2.5px solid #136841; position: relative; }
  .kop::after { content: ''; position: absolute; left: 0; right: 0; bottom: -5px; border-bottom: 1px solid #136841; }
  .kop img { width: 56px; height: 56px; object-fit: contain; }
  .kop-id { flex: 1; }
  .kop-id h1 { margin: 0; font-size: 19px; letter-spacing: .2px; color: #0f5133; }
  .kop-id p { margin: 2px 0 0; color: #5b6861; font-size: 10px; }
  .kop-doc { text-align: right; }
  .kop-doc .tag {
    display: inline-block; padding: 3px 10px; border-radius: 999px; background: #e6f4ec; color: #136841;
    font-size: 8.5px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;
  }
  .kop-doc h2 { margin: 6px 0 0; font-size: 15px; color: #1f2a24; }
  .kop-doc p { margin: 1px 0 0; font-size: 10px; color: #5b6861; }

  /* Kartu ringkasan */
  .ringkas { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin: 16px 0 4px; }
  .ringkas div { border: 1px solid #e3e8e5; border-radius: 8px; padding: 8px 12px; background: #fafcfb; }
  .ringkas small { display: block; font-size: 8.5px; color: #6b7871; text-transform: uppercase; letter-spacing: .8px; font-weight: 600; }
  .ringkas b { display: block; font-size: 17px; color: #0f5133; line-height: 1.3; }
  .ringkas span { font-size: 9px; color: #6b7871; }

  /* Judul bagian */
  h3.bagian { display: flex; align-items: center; gap: 8px; margin: 16px 0 7px; font-size: 12px; color: #1f2a24; }
  h3.bagian i { font-style: normal; display: inline-grid; place-items: center; width: 20px; height: 20px; border-radius: 6px; background: #136841; color: #fff; font-size: 10px; }

  /* Tabel data */
  table.data { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #dfe5e2; border-radius: 8px; overflow: hidden; }
  table.data th, table.data td { padding: 6px 8px; text-align: left; border-bottom: 1px solid #e9eeeb; }
  table.data thead th {
    background: #136841; color: #fff; font-size: 9px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase;
    border-bottom: 0;
  }
  table.data tbody tr:nth-child(even) td { background: #f6f9f7; }
  table.data tbody tr:last-child td { border-bottom: 0; }
  table.data tr { page-break-inside: avoid; break-inside: avoid; }
  table.data .num { text-align: center; }
  table.data .mono { font-family: Consolas, 'Courier New', monospace; font-size: 10px; color: #3d4943; }
  table.data .nama { font-weight: 700; }
  .pill { display: inline-block; min-width: 42px; padding: 1px 8px; border-radius: 999px; font-weight: 700; font-size: 9.5px; }
  .pill.ok   { background: #e3f4ea; color: #136841; }
  .pill.warn { background: #fcf1d9; color: #8a5f00; }
  .pill.bad  { background: #fbe7e6; color: #b83b3b; }
  .redup { color: #9aa59f; }
  .kosong { text-align: center; padding: 18px; color: #7a867f; }

  /* Tanda tangan */
  .ttd { margin-top: 22px; display: flex; justify-content: flex-end; page-break-inside: avoid; break-inside: avoid; }
  .ttd-box { width: 240px; text-align: center; font-size: 10.5px; }
  .ttd-space { height: 58px; }
  .ttd-nama { font-weight: 700; border-top: 1px solid #1f2a24; display: inline-block; padding-top: 3px; min-width: 180px; }

  /* Tombol cadangan (hanya saat dibuka langsung di tab, bukan di pratinjau) */
  .aksi-cetak { position: sticky; top: 0; z-index: 2; display: flex; justify-content: flex-end; gap: 8px; padding: 12px 0; background: #fff; }
  .aksi-cetak button { height: 38px; padding: 0 16px; border-radius: 10px; border: 1px solid #136841; background: #136841; color: #fff; font: 700 13px 'Segoe UI', Arial, sans-serif; cursor: pointer; }
  .aksi-cetak button.sec { background: #fff; color: #1f2a24; border-color: #d1d6d4; }

  /* Mode layar: tampil sebagai lembar kertas A4 di atas latar abu */
  @media screen {
    html { background: #e7ebe9; }
    body { width: 297mm; min-height: 210mm; margin: 24px auto; box-shadow: 0 1px 3px rgba(16, 24, 20, .08), 0 18px 40px rgba(16, 24, 20, .14); border-radius: 3px; }
    html.pratinjau { background: transparent; }
    html.pratinjau body { margin: 28px auto 36px; }
    html.pratinjau .aksi-cetak { display: none; }
  }
  @media print { .aksi-cetak { display: none; } }

  /* Mode Unduh PDF: sedikit lebih rapat agar tanda tangan muat di halaman pertama */
  html.mode-pdf .kop { padding-bottom: 10px; }
  html.mode-pdf .ringkas { margin: 12px 0 2px; }
  html.mode-pdf h3.bagian { margin: 12px 0 6px; }
  html.mode-pdf table.data th, html.mode-pdf table.data td { padding: 5px 8px; }
  html.mode-pdf .ttd { margin-top: 4px; }
  html.mode-pdf .ttd-space { height: 30px; }
  html.mode-pdf .ringkas div { padding: 6px 12px; }
</style>
</head>
<body>
<div class="aksi-cetak">
  <button class="sec" type="button" onclick="window.close()">Tutup</button>
  <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<table class="lembar" data-pdf-isi>
  <thead><tr><td><div class="spasi-atas"></div></td></tr></thead>
  <tfoot><tr><td>
    <div class="kaki-lembar">
      <span><?= html_escape($sekolah) ?> &middot; Laporan Eksekutif Bulanan &middot; <?= html_escape($nama_bulan) ?></span>
      <span>Dicetak <?= tgl_id(date('Y-m-d')) ?>, <?= date('H:i') ?> WIB<?= ! empty($user['nama']) ? ' oleh ' . html_escape($user['nama']) : '' ?></span>
    </div>
  </td></tr></tfoot>
  <tbody><tr><td>

    <div class="kop">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo">
      <div class="kop-id">
        <h1><?= html_escape($sekolah) ?></h1>
        <p><?= html_escape($info['alamat'] ?? '') ?></p>
        <p><?= ! empty($info['telepon']) ? 'Telp. ' . html_escape($info['telepon']) : '' ?><?= ! empty($info['email']) ? (! empty($info['telepon']) ? ' &middot; ' : '') . html_escape($info['email']) : '' ?></p>
      </div>
      <div class="kop-doc">
        <span class="tag">Laporan Eksekutif</span>
        <h2>Rekapitulasi Bulanan &middot; <?= html_escape($nama_bulan) ?></h2>
        <p><?= html_escape($cakupan) ?> &middot; Tahun Ajaran <?= html_escape($ta) ?></p>
      </div>
    </div>

    <div class="ringkas">
      <div><small>Peserta Didik</small><b><?= $tot_siswa ?></b><span>siswa aktif</span></div>
      <div><small>Rata-rata Kehadiran</small><b><?= $rata_hadir ?>%</b><span>seluruh siswa</span></div>
      <div><small>Total Hadir</small><b><?= $tH ?></b><span>catatan presensi</span></div>
      <div><small>Sakit / Izin / Alpa</small><b><?= $tS ?> / <?= $tI ?> / <?= $tA ?></b><span>ketidakhadiran</span></div>
      <div><small>Hafalan Lancar</small><b><?= $hf_l ?> / <?= $hf_t ?></b><span>surah &amp; doa</span></div>
    </div>

    <h3 class="bagian"><i>A</i> Rekapitulasi Kehadiran, Perkembangan &amp; Hafalan Peserta Didik</h3>
    <table class="data">
      <thead>
        <tr>
          <th class="num" style="width:34px">No</th>
          <th>NIK</th>
          <th>Nama Peserta Didik</th>
          <th>Kelas</th>
          <th class="num">Hadir</th>
          <th class="num">Sakit</th>
          <th class="num">Izin</th>
          <th class="num">Alpa</th>
          <th class="num">% Hadir</th>
          <th class="num">Rata Asesmen</th>
          <th class="num">Catatan Perkembangan</th>
          <th class="num">Hafalan Lancar</th>
        </tr>
      </thead>
      <tbody>
      <?php if ( ! empty($rekap)): $no = 1; foreach ($rekap as $r): ?>
      <tr>
        <td class="num"><?= $no++ ?></td>
        <td class="mono"><?= html_escape($r->nik ?: '-') ?></td>
        <td class="nama"><?= html_escape($r->nama) ?></td>
        <td><?= html_escape($r->kelas_nama) ?></td>
        <td class="num"><?= (int) $r->hadir ?></td>
        <td class="num"><?= (int) $r->sakit ?></td>
        <td class="num"><?= (int) $r->izin ?></td>
        <td class="num"><?= (int) $r->alpa ?></td>
        <td class="num"><?= $r->persen !== NULL ? '<span class="pill ' . $kelas_persen($r->persen) . '">' . (int) $r->persen . '%</span>' : '<span class="redup">&ndash;</span>' ?></td>
        <td class="num"><?= $r->rata_bintang ? $r->rata_bintang . ' / 5' : '<span class="redup">&ndash;</span>' ?></td>
        <td class="num"><?= (int) $r->jumlah_perkembangan ?: '<span class="redup">0</span>' ?></td>
        <td class="num"><?= (int) $r->hafalan_lancar ?> / <?= (int) $r->hafalan_total ?></td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="12" class="kosong">Tidak ada data peserta didik pada periode ini.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>

    <h3 class="bagian"><i>B</i> Rekapitulasi Kehadiran Guru Kelas</h3>
    <table class="data">
      <thead>
        <tr>
          <th class="num" style="width:34px">No</th>
          <th>Nama Pengajar</th>
          <th>Kelas</th>
          <th class="num">Hadir</th>
          <th class="num">Sakit</th>
          <th class="num">Izin</th>
          <th class="num">Alpa</th>
        </tr>
      </thead>
      <tbody>
      <?php if ( ! empty($guru_rekap)): $ng = 1; foreach ($guru_rekap as $g): ?>
      <tr>
        <td class="num"><?= $ng++ ?></td>
        <td class="nama"><?= html_escape($g->nama) ?></td>
        <td><?= $g->kelas_nama ? (($g->peran ?? NULL) === 'pendamping' ? 'Pendamping: ' : 'Wali: ') . html_escape($g->kelas_nama) : '-' ?></td>
        <td class="num"><?= (int) $g->hadir ?></td>
        <td class="num"><?= (int) $g->sakit ?></td>
        <td class="num"><?= (int) $g->izin ?></td>
        <td class="num"><?= (int) $g->alpa ?></td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="7" class="kosong">Belum ada data pengajar.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>

    <div class="ttd">
      <div class="ttd-box">
        <div><?= tgl_id(date('Y-m-d')) ?></div>
        <div>Kepala <?= html_escape($sekolah) ?>,</div>
        <div class="ttd-space"></div>
        <div class="ttd-nama"><?= html_escape(! empty($info['kepala_sekolah']) ? $info['kepala_sekolah'] : 'Kepala Sekolah') ?></div>
      </div>
    </div>

  </td></tr></tbody>
</table>
</body>
</html>
