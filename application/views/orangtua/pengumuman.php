<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Info, Agenda & Pengumuman Resmi Sekolah (Orang Tua).
 * Data: $anak_list, $anak, $kegiatan, $info
 */
?>
<div class="set-grid stretch prof-grid">
  <div class="panel m-clean">
    <div class="panel-h">
      <div>
        <h3>Agenda Sekolah</h3>
        <small class="hint">Jadwal kegiatan, edaran, &amp; hari libur</small>
      </div>
    </div>
    <div class="panel-b">
      <?php if ( ! empty($kegiatan)): ?>
      <ul class="list">
        <?php foreach ($kegiatan as $k): ?>
        <li style="align-items:flex-start">
          <span class="nico"><?= ic('calendar') ?></span>
          <div class="n">
            <b><?= html_escape($k->judul) ?></b>
            <small class="tgl-agenda"><?= tgl_id($k->tanggal) ?></small>
            <?php if ( ! empty($k->deskripsi)): ?>
              <span class="desc" style="display:block;margin-top:7px"><?= html_escape($k->deskripsi) ?></span>
            <?php endif; ?>
          </div>
          <span class="aksi"><?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <div class="empty"><?= ic('calendar') ?><b>Belum ada agenda atau pengumuman</b></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h">
      <div>
        <h3>Kontak Lembaga</h3>
        <small class="hint"><?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?></small>
      </div>
    </div>
    <div class="panel-b">
      <?php if ( ! empty($info['kepala_sekolah'])): ?>
      <div class="kv"><?= ic('award') ?><div><b>Kepala Sekolah</b><span><?= html_escape($info['kepala_sekolah']) ?></span></div></div>
      <?php endif; ?>
      <?php if ( ! empty($info['tahun_ajaran'])): ?>
      <div class="kv"><?= ic('school') ?><div><b>Tahun Ajaran Aktif</b><span><?= html_escape($info['tahun_ajaran']) ?><?= ! empty($info['semester']) ? ' · Semester ' . html_escape($info['semester']) : '' ?></span></div></div>
      <?php endif; ?>
      <?php if ($anak && ! empty($anak->wali_kelas_nama)): ?>
      <div class="kv"><?= ic('user') ?><div><b>Wali Kelas <?= html_escape($anak->kelas_nama) ?></b><span><?= html_escape($anak->wali_kelas_nama) ?><?= ! empty($anak->wali_kelas_hp) ? ' (' . html_escape($anak->wali_kelas_hp) . ')' : '' ?></span></div></div>
      <?php endif; ?>
      <div class="kv"><?= ic('pin') ?><div><b>Alamat Sekolah</b><span><?= html_escape($info['alamat'] ?? '-') ?></span></div></div>
      <div class="kv"><?= ic('mail') ?><div><b>Email Resmi</b><span><?= html_escape($info['email'] ?? '-') ?></span></div></div>
      <div class="kv"><?= ic('phone') ?><div><b>Telepon / Sekretariat</b><span><?= html_escape($info['telepon'] ?? '-') ?></span></div></div>
      <div class="kv"><?= ic('clock') ?><div><b>Jam Operasional</b><span><?= html_escape($info['jam_operasional'] ?? '-') ?></span></div></div>
    </div>
  </div>
</div>
