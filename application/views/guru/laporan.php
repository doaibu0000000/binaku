<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Laporan Bulanan Kelas Wali (Hanya Kelas Sendiri + Rekap Presensi Pribadi Guru).
 * Data: $guru, $bulan, $nama_bulan, $kelas, $rekap, $absen_saya, $info
 */
$bulan_opsi = bulan_opsi($bulan, $nama_bulan);
foreach ($rekap as $r) {
  $r->_pred = predikat_bintang($r->rata_bintang);
  $r->_persen_cls = hadir_badge_cls($r->persen, 80);
}
?>
<form class="m-filter-row m-only" method="get" action="<?= site_url('guru/laporan') ?>">
  <div class="m-search-row">
    <div class="input sm" style="flex:1;min-width:0">
      <select name="bulan" data-autosubmit="1" aria-label="Pilih bulan laporan">
        <?php foreach ($bulan_opsi as $ym => $lbl): ?>
        <option value="<?= html_escape($ym) ?>" <?= $bulan === $ym ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php if ($bulan !== date('Y-m')): ?>
      <a class="btn btn-sm btn-secondary" href="<?= site_url('guru/laporan') ?>">Bulan Ini</a>
    <?php endif; ?>
  </div>
</form>
<div class="m-export-row m-only">
  <a class="btn btn-ghost" href="<?= site_url('guru/laporan_excel?bulan=' . urlencode($bulan)) ?>"><?= ic('download') ?> Unduh Excel</a>
  <a class="btn" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('guru/laporan_cetak?bulan=' . urlencode($bulan)) ?>"><?= ic('download') ?> Unduh PDF</a>
</div>

<div class="panel m-clean m-split">
  <div class="panel-h wrap">
    <div>
      <h3>Rekap Bulanan</h3>
      <small class="hint"><?= (int) count($rekap) ?> murid &middot; Kehadiran, 6 aspek, &amp; hafalan</small>
    </div>
    <div class="hrow d-only lap-act">
      <form method="get" action="<?= site_url('guru/laporan') ?>" class="inline-form">
        <div class="input sm">
          <select name="bulan" data-autosubmit="1" aria-label="Pilih bulan laporan">
            <?php foreach ($bulan_opsi as $ym => $lbl): ?>
            <option value="<?= html_escape($ym) ?>" <?= $bulan === $ym ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
      <a class="btn btn-sm btn-ghost" href="<?= site_url('guru/laporan_excel?bulan=' . urlencode($bulan)) ?>"><?= ic('download') ?> Unduh Excel</a>
      <a class="btn btn-sm" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener"
         href="<?= site_url('guru/laporan_cetak?bulan=' . urlencode($bulan)) ?>"><?= ic('download') ?> Unduh PDF</a>
    </div>
  </div>
  <div class="panel-b">
    <div class="tabel-wrap d-only">
      <table class="tabel t-laporan">
        <thead>
          <tr>
            <th>Murid</th>
            <th>Hadir</th>
            <th>Sakit</th>
            <th>Izin</th>
            <th>Alpa</th>
            <th>% Hadir</th>
            <th>Rata-rata</th>
            <th>Hafalan</th>
            <th class="t-r">Rapor</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($rekap)): ?>
        <tr><td colspan="9"><div class="empty"><?= ic('report') ?><b>Belum ada data murid di kelas Anda</b></div></td></tr>
        <?php endif; ?>
        <?php foreach ($rekap as $r):
          list($pred_kode, $pred_lbl, $pred_cls) = $r->_pred;
        ?>
        <tr>
          <td class="t-id">
            <div class="cell-n">
              <span class="av av-<?= ($r->id % 6) ?>"><?= html_escape(initials($r->nama)) ?></span>
              <b><?= html_escape($r->nama) ?></b>
            </div>
          </td>
          <td data-l="Hadir"><?= (int) $r->hadir ?></td>
          <td data-l="Sakit"><?= (int) $r->sakit ?></td>
          <td data-l="Izin"><?= (int) $r->izin ?></td>
          <td data-l="Alpa"><?= (int) $r->alpa ?></td>
          <td data-l="% Hadir"><?= $r->persen === NULL ? '-' : '<span class="badge ' . $r->_persen_cls . '">' . (int) $r->persen . '%</span>' ?></td>
          <td data-l="Rata-rata Bintang">
            <?php if ($r->rata_bintang !== NULL): ?>
              <b><?= $r->rata_bintang ?> ★</b> <span class="badge <?= $pred_cls ?>"><?= $pred_kode ?></span>
              <small class="t-sub"><?= (int) $r->jumlah_perkembangan ?> catatan</small>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td data-l="Hafalan"><?= $r->hafalan_total ? (int) $r->hafalan_lancar . '/' . (int) $r->hafalan_total : '-' ?></td>
          <td class="t-r" data-l="Rapor">
            <a class="btn btn-sm btn-ghost" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('guru/rapor/' . $r->id) ?>"><?= ic('printer') ?> Rapor</a>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ( ! empty($rekap)): ?>
    <div class="m-rep-card m-only">
      <?php foreach ($rekap as $r):
        list($pred_kode, $pred_lbl, $pred_cls) = $r->_pred;
        $st_murid = array(
          array('Hadir', (int) $r->hadir, 'H'),
          array('Sakit', (int) $r->sakit, 'S'),
          array('Izin',  (int) $r->izin,  'I'),
          array('Alpa',  (int) $r->alpa,  'A'),
        );
      ?>
      <div class="m-rep-item">
        <div class="m-rep-top">
          <div>
            <b><?= html_escape($r->nama) ?></b>
            <small><?= $r->hafalan_total ? 'Hafalan ' . (int) $r->hafalan_lancar . '/' . (int) $r->hafalan_total : 'Belum ada hafalan' ?></small>
          </div>
          <span class="badge <?= $r->_persen_cls ?> m-badge-xs"><?= $r->persen === NULL ? '-' : (int) $r->persen . '% Hadir' ?></span>
        </div>
        <div class="m-rep-chips">
          <?php foreach ($st_murid as $st): ?>
            <span class="chip<?= $st[1] > 0 ? ' ' . $st[2] : '' ?>"><?= $st[0] . ' ' . $st[1] ?></span>
          <?php endforeach; ?>
        </div>
        <div class="m-rep-foot">
          <span><?= $r->rata_bintang !== NULL ? $r->rata_bintang . ' ★ (' . $pred_kode . ') &middot; ' . (int) $r->jumlah_perkembangan . ' catatan' : 'Belum dinilai' ?></span>
          <a class="btn btn-sm btn-ghost" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('guru/rapor/' . $r->id) ?>"><?= ic('printer') ?> Rapor</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty m-only"><?= ic('report') ?><b>Belum ada data murid di kelas Anda</b></div>
    <?php endif; ?>
  </div>
</div>

<div class="panel m-clean" style="margin-top:16px">
  <div class="panel-h wrap">
    <div>
      <h3>Presensi Pribadi</h3>
      <small class="hint"><?= ($guru->peran ?? NULL) === 'pendamping' ? 'Guru Pendamping' : 'Wali Kelas' ?> &middot; <?= html_escape($guru->nama) ?></small>
    </div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('guru/absen') ?>"><?= ic('clock') ?> Buka Presensi</a>
  </div>
  <div class="panel-b">
    <div class="absbreak">
      <?php
        $st_guru = array(
          array('Hadir', (int) $absen_saya['hadir'], 'g'),
          array('Sakit', (int) $absen_saya['sakit'], 'y'),
          array('Izin',  (int) $absen_saya['izin'],  'b'),
          array('Alpa',  (int) $absen_saya['alpa'],  'r'),
        );
        foreach ($st_guru as $sg):
      ?>
        <span class="badge <?= $sg[1] > 0 ? $sg[2] : 'n' ?>"><?= $sg[0] ?>: <?= $sg[1] ?> hari</span>
      <?php endforeach; ?>
      <span class="badge n">Total Tercatat: <?= (int) $absen_saya['total'] ?> hari</span>
    </div>
  </div>
</div>
