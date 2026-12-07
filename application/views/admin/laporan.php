<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Laporan Eksekutif Sekolah (Admin). Data: $bulan, $nama_bulan, $fkelas, $kelas_list, $kelas, $rekap, $guru_rekap, $info */
$q_ekspor = 'bulan=' . urlencode($bulan) . ($fkelas ? '&kelas_id=' . (int) $fkelas : '');
$bulan_opsi = bulan_opsi($bulan, $nama_bulan);
?>
<div class="perk-toolbar d-only admin-lap-bar">
  <form method="get" action="<?= site_url('admin/laporan') ?>" class="hrow">
    <div class="input sm">
      <select name="bulan" data-autosubmit="1" aria-label="Pilih bulan laporan">
        <?php foreach ($bulan_opsi as $ym => $lbl): ?>
        <option value="<?= html_escape($ym) ?>" <?= $bulan === $ym ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="input sm">
      <select name="kelas_id" data-autosubmit="1" aria-label="Filter kelas">
        <option value="0">Semua Kelas</option>
        <?php foreach ($kelas_list as $k): ?>
        <option value="<?= $k->id ?>" <?= ((int) $fkelas === (int) $k->id) ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
  <div class="hrow lap-act" style="margin-left:auto">
    <a class="btn btn-sm btn-ghost" href="<?= site_url('admin/laporan_excel?' . $q_ekspor) ?>"><?= ic('download') ?> Unduh Excel</a>
    <button type="button" class="btn btn-sm" data-cetak="<?= site_url('admin/laporan_cetak?' . $q_ekspor) ?>"><?= ic('download') ?> Unduh PDF</button>
  </div>
</div>

<!-- Filter & Ekspor Mobile ala Riwayat GoPay; bulan & kelas langsung diterapkan saat diubah -->
<form method="get" action="<?= site_url('admin/laporan') ?>" class="m-filter-row m-only">
  <div class="m-search-row">
    <div class="input sm" style="flex:1;min-width:0">
      <select name="bulan" data-autosubmit="1" aria-label="Pilih bulan laporan">
        <?php foreach ($bulan_opsi as $ym => $lbl): ?>
        <option value="<?= html_escape($ym) ?>" <?= $bulan === $ym ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="input sm" style="flex:1;min-width:0">
      <select name="kelas_id" data-autosubmit="1" aria-label="Filter kelas">
        <option value="0">Semua Kelas</option>
        <?php foreach ($kelas_list as $k): ?>
        <option value="<?= $k->id ?>" <?= ((int) $fkelas === (int) $k->id) ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</form>

<div class="m-export-row m-only">
  <a class="btn btn-ghost" href="<?= site_url('admin/laporan_excel?' . $q_ekspor) ?>"><?= ic('download') ?> Unduh Excel</a>
  <button type="button" class="btn" data-cetak="<?= site_url('admin/laporan_cetak?' . $q_ekspor) ?>"><?= ic('download') ?> Unduh PDF</button>
</div>

<div class="panel m-clean m-split" style="margin-bottom:16px">
  <div class="panel-h">
    <div>
      <h3>Rekap Siswa</h3>
      <small class="hint"><?= $kelas ? 'Kelas ' . html_escape($kelas->nama) : 'Seluruh kelas aktif' ?> &middot; <?= count($rekap) ?> siswa</small>
    </div>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($rekap)): ?>
    <div class="tabel-wrap d-only">
      <table class="tabel">
        <thead>
          <tr>
            <th>Peserta Didik</th>
            <th>Kelas</th>
            <th>Hadir</th>
            <th>Sakit</th>
            <th>Izin</th>
            <th>Alpa</th>
            <th>% Hadir</th>
            <th>Asesmen</th>
            <th>Hafalan</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rekap as $r):
          $p_cls = hadir_badge_cls($r->persen, 75);
        ?>
        <tr>
          <td class="t-id">
            <div class="cell-n"<?= $r->nik ? ' title="NIK: ' . html_escape($r->nik) . '"' : '' ?>>
              <span class="av av-<?= ($r->id % 6) ?>"><?= html_escape(initials($r->nama)) ?></span>
              <div>
                <b><?= html_escape($r->nama) ?></b>
                <?php if ($r->nik): ?><small class="mono"><?= html_escape($r->nik) ?></small><?php endif; ?>
              </div>
            </div>
          </td>
          <td><span class="badge b"><?= html_escape($r->kelas_nama) ?></span></td>
          <td><span class="badge <?= (int) $r->hadir > 0 ? 'g' : 'n' ?>"><?= (int) $r->hadir ?></span></td>
          <td><?= (int) $r->sakit ?></td>
          <td><?= (int) $r->izin ?></td>
          <td><?= (int) $r->alpa ?></td>
          <td><span class="badge <?= $p_cls ?>"><?= $r->persen !== NULL ? (int) $r->persen . '%' : '-' ?></span></td>
          <td><?= $r->rata_bintang ? starsHtml(round($r->rata_bintang)) . ' <small class="t-sub">' . $r->rata_bintang . ' &middot; ' . (int) $r->jumlah_perkembangan . ' catatan</small>' : '<span style="color:var(--faint)">-</span>' ?></td>
          <td><?= $r->hafalan_total > 0 ? '<b>' . (int) $r->hafalan_lancar . '</b> / ' . (int) $r->hafalan_total : '<span style="color:var(--faint)">-</span>' ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="m-rep-card m-only">
      <?php foreach ($rekap as $r):
        $p_cls = hadir_badge_cls($r->persen, 75);
        $st_m = array(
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
            <small><?= html_escape($r->kelas_nama) ?><?= $r->nik ? ' &middot; NIK ' . html_escape($r->nik) : '' ?></small>
          </div>
          <span class="badge <?= $p_cls ?> m-badge-xs"><?= $r->persen !== NULL ? (int) $r->persen . '% Hadir' : '-' ?></span>
        </div>
        <div class="m-rep-chips">
          <?php foreach ($st_m as $sm): ?>
            <span class="chip<?= $sm[1] > 0 ? ' ' . $sm[2] : '' ?>"><?= $sm[0] . ' ' . $sm[1] ?></span>
          <?php endforeach; ?>
        </div>
        <div class="m-rep-foot">
          <span><?= $r->rata_bintang ? starsHtml(round($r->rata_bintang)) . ' (' . $r->rata_bintang . ') &middot; ' . (int) $r->jumlah_perkembangan . ' catatan' : 'Belum ada asesmen' ?></span>
          <span><?= $r->hafalan_total > 0 ? 'Hafalan ' . (int) $r->hafalan_lancar . '/' . (int) $r->hafalan_total : 'Hafalan -' ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty"><?= ic('report') ?><b>Belum Ada Data</b><small>Tidak ada siswa pada filter kelas yang dipilih.</small></div>
    <?php endif; ?>
  </div>
</div>

<div class="panel m-clean m-split">
  <div class="panel-h">
    <div>
      <h3>Rekap Guru</h3>
      <small class="hint"><?= html_escape($nama_bulan) ?></small>
    </div>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($guru_rekap)): ?>
    <div class="tabel-wrap d-only">
      <table class="tabel">
        <thead><tr><th>Nama</th><th>Kelas</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th></tr></thead>
        <tbody>
        <?php foreach ($guru_rekap as $g): ?>
        <tr>
          <td><b><?= html_escape($g->nama) ?></b></td>
          <td><?= html_escape($g->kelas_nama ?: '-') ?></td>
          <td><span class="badge <?= (int) $g->hadir > 0 ? 'g' : 'n' ?>"><?= (int) $g->hadir ?></span></td>
          <td><?= (int) $g->sakit ?></td>
          <td><?= (int) $g->izin ?></td>
          <td><?= (int) $g->alpa ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="m-rep-card m-only">
      <?php foreach ($guru_rekap as $g):
        $st_g = array(
          array('Hadir', (int) $g->hadir, 'H'),
          array('Sakit', (int) $g->sakit, 'S'),
          array('Izin',  (int) $g->izin,  'I'),
          array('Alpa',  (int) $g->alpa,  'A'),
        );
      ?>
      <div class="m-rep-item">
        <div class="m-rep-top">
          <div>
            <b><?= html_escape($g->nama) ?></b>
            <small><?= $g->kelas_nama ? (($g->peran ?? NULL) === 'pendamping' ? 'Pendamping ' : 'Wali ') . html_escape($g->kelas_nama) : 'Tanpa kelas' ?></small>
          </div>
          <span class="badge <?= (int) $g->hadir > 0 ? 'g' : 'n' ?> m-badge-xs">Hadir <?= (int) $g->hadir ?></span>
        </div>
        <div class="m-rep-chips">
          <?php foreach ($st_g as $sg): ?>
            <span class="chip<?= $sg[1] > 0 ? ' ' . $sg[2] : '' ?>"><?= $sg[0] . ' ' . $sg[1] ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty"><?= ic('user') ?><b>Belum ada rekap kehadiran guru</b>
      <small>Data presensi pengajar pada bulan ini akan tampil di sini.</small></div>
    <?php endif; ?>
  </div>
</div>
