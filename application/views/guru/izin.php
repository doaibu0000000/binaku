<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Pemberitahuan Izin & Sakit Murid oleh Orang Tua (Langsung Masuk ke Wali Kelas).
 * Data: $guru, $kelas, $fjenis, $izin_list, $jml_hari_ini
 */
?>
<div class="panel m-clean m-split">
  <div class="panel-h wrap m-stack no-title">
    <div>
      <h3 class="d-only">Daftar Izin &amp; Sakit</h3>
      <small class="hint"><?= $kelas ? '<span class="m-only">Kelas ' . html_escape($kelas->nama) . ' &middot; </span>' : '' ?>Otomatis masuk ke presensi</small>
    </div>
    <?php if ($jml_hari_ini > 0): ?>
      <span class="badge b d-only"><?= (int) $jml_hari_ini ?> masuk hari ini</span>
    <?php else: ?>
      <span class="badge n d-only"><?= count($izin_list) ?> catatan</span>
    <?php endif; ?>
  </div>
  <div class="panel-b">
    <div class="filterbar gulir izin-filter" style="margin-bottom:14px">
      <?php foreach (array('semua' => 'Semua', 'sakit' => 'Sakit', 'izin' => 'Izin') as $k => $lbl): ?>
        <a class="btn btn-sm <?= $fjenis === $k ? '' : 'btn-soft' ?>" href="<?= site_url('guru/izin?jenis=' . $k) ?>">
          <?= html_escape($lbl) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($izin_list)): ?>
    <div class="empty">
      <?= ic('inbox') ?>
      <b>Belum ada catatan izin/sakit</b>
      <small>Izin atau sakit yang dikirim orang tua langsung tampil di sini dan otomatis tercatat pada presensi.</small>
    </div>
    <?php else: ?>
    <div class="tabel-wrap izin-card-wrap">
      <table class="tabel t-card izin-tabel">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Murid</th>
            <th>Alasan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($izin_list as $iz):
          $diajukan = strtotime($iz->created_at);
        ?>
          <tr>
            <td data-l="Tanggal" class="t-tgl">
              <div>
                <b><?= tgl_tahun($iz->tanggal) ?></b>
                <small class="t-sub"><?= date('H:i', $diajukan) ?> WIB</small>
              </div>
            </td>
            <td class="t-id">
              <div class="cell-n">
                <span class="av av-<?= ($iz->anak_id % 6) ?>"><?= html_escape(initials($iz->anak_nama)) ?></span>
                <div>
                  <b><?= html_escape($iz->anak_nama) ?></b>
                  <small><?= html_escape($iz->ortu_nama ?: '-') ?><?= ! empty($iz->ortu_hp) ? ' &middot; ' . html_escape($iz->ortu_hp) : '' ?></small>
                </div>
              </div>
            </td>
            <td data-l="Alasan" class="t-full">
              <span style="font-weight:500;color:var(--text-2)"><?= html_escape($iz->alasan) ?></span>
            </td>
            <td data-l="Status">
              <?= status_absen_badge($iz->jenis) ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
