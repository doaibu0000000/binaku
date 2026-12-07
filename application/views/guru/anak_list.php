<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Daftar Murid Kelas Wali & Cetak Rapor Semester.
 * Data: $guru, $kelas, $anak_list, $q
 */
?>
<div class="panel m-clean m-split">
  <div class="panel-h wrap d-only">
    <div>
      <h3>Daftar Murid</h3>
      <small class="hint"><?= (int) count($anak_list) ?> murid<?= $q !== '' ? ' &middot; hasil pencarian "' . html_escape($q) . '"' : '' ?></small>
    </div>
    <form class="hrow anak-search" method="get" action="<?= site_url('guru/anak') ?>">
      <div class="input sm"><?= ic('search') ?><input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama atau NIK..."></div>
      <button class="btn btn-sm btn-soft" type="submit">Cari</button>
      <?php if ($q !== ''): ?>
        <a class="btn btn-sm btn-ghost" href="<?= site_url('guru/anak') ?>">Reset</a>
      <?php endif; ?>
    </form>
  </div>
  <div class="m-hdr-bar m-only">
    <span class="m-hdr-meta"><?= (int) count($anak_list) ?> murid<?= $kelas ? ' Kelas ' . html_escape($kelas->nama) : '' ?></span>
  </div>
  <div class="panel-b">
    <form class="m-filter-row m-only" method="get" action="<?= site_url('guru/anak') ?>">
      <div class="m-search-row">
        <div class="input sm"><?= ic('search') ?><input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama atau NIK..."></div>
        <button class="btn btn-sm" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
          <a class="btn btn-sm btn-secondary" href="<?= site_url('guru/anak') ?>">Reset</a>
        <?php endif; ?>
      </div>
    </form>

    <?php if ( ! empty($anak_list)):
      foreach ($anak_list as $a) {
        $a->_pred = predikat_bintang($a->rata_bintang);
        $a->_hadir_cls = ($a->persen_hadir === NULL || (int) $a->persen_hadir === 0)
          ? 'n'
          : ((int) $a->persen_hadir >= 80 ? 'g' : 'y');
        $a->_meta = ($a->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan') . ' · ' . hitung_usia($a->tanggal_lahir);
      }
    ?>
    <div class="tabel-wrap d-only">
      <table class="tabel t-anak">
        <thead>
          <tr>
            <th>Murid</th>
            <th>Orang Tua / Wali</th>
            <th>Hadir</th>
            <th>Rata-rata</th>
            <th>Hafalan</th>
            <th class="t-r">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($anak_list as $a):
          list($pred_kode, $pred_lbl, $pred_cls) = $a->_pred;
        ?>
        <tr>
          <td class="t-id">
            <div class="cell-n"<?= $a->nik ? ' title="NIK: ' . html_escape($a->nik) . '"' : '' ?>>
              <span class="av av-<?= ($a->id % 6) ?>"><?= html_escape(initials($a->nama)) ?></span>
              <div>
                <b><?= html_escape($a->nama) ?></b>
                <small><?= html_escape($a->_meta) ?></small>
              </div>
            </div>
          </td>
          <td data-l="Orang Tua">
            <?php if ($a->ortu_nama): ?>
              <b><?= html_escape($a->ortu_nama) ?></b>
              <?php if ( ! empty($a->ortu_hp)): ?><small class="t-sub"><?= html_escape($a->ortu_hp) ?></small><?php endif; ?>
            <?php else: ?>
              <span class="badge y">Belum tertaut</span>
            <?php endif; ?>
          </td>
          <td data-l="Hadir Bulan Ini">
            <span class="badge <?= $a->_hadir_cls ?>"><?= $a->persen_hadir === NULL ? 'Belum ada' : (int) $a->persen_hadir . '%' ?></span>
          </td>
          <td data-l="Rata-rata 6 Aspek">
            <?php if ($a->rata_bintang !== NULL): ?>
              <b><?= $a->rata_bintang ?> ★</b> <span class="badge <?= $pred_cls ?>"><?= $pred_kode ?></span>
              <small class="t-sub"><?= (int) $a->jml_perkembangan ?> catatan</small>
            <?php else: ?>
              <span class="badge n">Belum dinilai</span>
            <?php endif; ?>
          </td>
          <td data-l="Hafalan Lancar">
            <b><?= (int) $a->hafalan_lancar ?> / <?= (int) $a->hafalan_total ?></b>
            <small class="t-sub">lancar</small>
          </td>
          <td class="t-r" data-l="Aksi">
            <div class="hrow anak-aksi">
              <a class="ibtn sm ibtn-ok" href="<?= site_url('guru/perkembangan?anak_id=' . $a->id) ?>" title="Nilai Perkembangan" aria-label="Nilai <?= html_escape($a->nama) ?>"><?= ic('trend') ?></a>
              <a class="ibtn sm ibtn-ok" href="<?= site_url('guru/hafalan?anak_id=' . $a->id) ?>" title="Hafalan &amp; Doa" aria-label="Hafalan <?= html_escape($a->nama) ?>"><?= ic('book') ?></a>
              <a class="btn btn-sm" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('guru/rapor/' . $a->id) ?>" title="Cetak Rapor Semester"><?= ic('printer') ?> Rapor</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="m-rep-card m-only">
      <?php foreach ($anak_list as $a):
        list($pred_kode, $pred_lbl, $pred_cls) = $a->_pred;
      ?>
      <div class="m-rep-item">
        <div class="m-rep-top">
          <div>
            <b><?= html_escape($a->nama) ?></b>
            <small><?= html_escape($a->_meta) ?></small>
          </div>
          <span class="badge <?= $a->_hadir_cls ?> m-badge-xs"><?= $a->persen_hadir === NULL ? 'Belum absen' : (int) $a->persen_hadir . '% Hadir' ?></span>
        </div>
        <div class="m-rep-chips">
          <?php if ($a->ortu_nama): ?>
            <span class="badge n m-badge-xs">Ortu: <?= html_escape($a->ortu_nama) ?></span>
          <?php else: ?>
            <span class="badge y m-badge-xs">Belum tertaut</span>
          <?php endif; ?>
          <?php if ($a->rata_bintang !== NULL): ?>
            <span class="badge <?= $pred_cls ?> m-badge-xs"><?= $a->rata_bintang ?> ★ (<?= $pred_kode ?>)</span>
          <?php endif; ?>
          <span class="badge n m-badge-xs">Hafalan <?= (int) $a->hafalan_lancar ?>/<?= (int) $a->hafalan_total ?></span>
        </div>
        <div class="m-rep-foot">
          <div class="hrow" style="width:100%">
            <a class="btn btn-sm btn-ghost" style="flex:1" href="<?= site_url('guru/perkembangan?anak_id=' . $a->id) ?>"><?= ic('trend') ?> Nilai</a>
            <a class="btn btn-sm btn-ghost" style="flex:1" href="<?= site_url('guru/hafalan?anak_id=' . $a->id) ?>"><?= ic('book') ?> Hafalan</a>
            <a class="btn btn-sm" style="flex:1" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('guru/rapor/' . $a->id) ?>"><?= ic('printer') ?> Rapor</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty"><?= ic('users') ?><b>Tidak ada data murid</b>
      <small>Hubungi Admin jika daftar murid Kelas <?= $kelas ? html_escape($kelas->nama) : 'Anda' ?> belum dimasukkan.</small></div>
    <?php endif; ?>
  </div>
</div>
