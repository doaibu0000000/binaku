<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Daftar wali kelas. Data: $guru_list */
?>
<div class="panel m-clean m-split">
  <div class="panel-h wrap d-only">
    <div>
      <h3>Daftar Guru</h3>
      <small class="hint"><?= count($guru_list) ?> akun terdaftar</small>
    </div>
    <a class="btn btn-sm" href="<?= site_url('admin/guru_form') ?>"><?= ic('plus') ?> Tambah Guru</a>
  </div>
  <div class="m-hdr-bar m-only">
    <span class="m-hdr-meta"><?= count($guru_list) ?> guru terdaftar</span>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($guru_list)): ?>
    <div class="tabel-wrap d-only">
      <table class="tabel">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Kelas</th>
            <th>No. HP</th>
            <th>Status</th>
            <th class="t-r">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($guru_list as $g): ?>
        <tr>
          <td class="t-id"><b><?= html_escape($g->nama) ?></b></td>
          <td class="t-sub"><?= html_escape($g->email) ?></td>
          <td class="nowrap">
            <?php if ($g->kelas_nama): ?>
              <span class="badge b"><?= ($g->peran ?? NULL) === 'pendamping' ? 'Pendamping' : 'Wali Kelas' ?> &middot; <?= html_escape($g->kelas_nama) ?></span>
            <?php else: ?>
              <span class="badge y">Tanpa kelas</span>
            <?php endif; ?>
          </td>
          <td class="mono t-sub"><?= html_escape($g->no_hp ?: '') ?></td>
          <td class="nowrap">
            <span class="badge <?= $g->aktif ? 'g' : 'r' ?>"><?= $g->aktif ? 'Aktif' : 'Nonaktif' ?></span>
          </td>
          <td class="aksi t-r">
            <a class="ibtn sm" href="<?= site_url('admin/guru_form/' . $g->id) ?>" title="Ubah data guru" aria-label="Ubah <?= html_escape($g->nama) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm <?= $g->aktif ? 'ibtn-danger' : 'ibtn-ok' ?>" href="<?= site_url('admin/guru_toggle/' . $g->id) ?>"
               data-confirm="<?= $g->aktif ? 'Nonaktifkan akun guru ini?' : 'Aktifkan kembali akun guru ini?' ?>"
               data-confirm-text="<?= $g->aktif ? html_escape($g->nama) . ' tidak akan bisa masuk ke Panel Wali Kelas sampai diaktifkan kembali.' : html_escape($g->nama) . ' dapat kembali masuk ke Panel Wali Kelas.' ?>"
               data-confirm-ya="<?= $g->aktif ? 'Ya, nonaktifkan' : 'Ya, aktifkan' ?>"
               title="<?= $g->aktif ? 'Nonaktifkan akun' : 'Aktifkan akun' ?>"
               aria-label="<?= $g->aktif ? 'Nonaktifkan' : 'Aktifkan' ?> <?= html_escape($g->nama) ?>"><?= ic($g->aktif ? 'ban' : 'check') ?></a>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <ul class="m-list m-card m-only">
      <?php foreach ($guru_list as $g): ?>
      <li class="m-item m-wide">
        <div class="m-row">
          <span class="av av-sm av-<?= (int) $g->id % 4 ?>"><?= html_escape(initials($g->nama)) ?></span>
          <div class="m-top">
            <b style="flex:1;min-width:0"><?= html_escape($g->nama) ?></b>
            <?php if ($g->kelas_nama): ?><span class="badge b m-badge-xs"><?= (($g->peran ?? NULL) === 'pendamping' ? 'Pendamping' : 'Wali') ?> &middot; <?= html_escape($g->kelas_nama) ?></span><?php else: ?><span class="badge y m-badge-xs">Tanpa kelas</span><?php endif; ?>
            <?php if ( ! $g->aktif): ?><span class="badge r m-badge-xs">Nonaktif</span><?php endif; ?>
          </div>
          <div class="m-aksi">
            <a class="ibtn sm" href="<?= site_url('admin/guru_form/' . $g->id) ?>" title="Ubah data" aria-label="Ubah <?= html_escape($g->nama) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm <?= $g->aktif ? 'ibtn-danger' : 'ibtn-ok' ?>" href="<?= site_url('admin/guru_toggle/' . $g->id) ?>"
               data-confirm="<?= $g->aktif ? 'Nonaktifkan akun wali kelas ini?' : 'Aktifkan kembali akun wali kelas ini?' ?>"
               data-confirm-text="<?= $g->aktif ? html_escape($g->nama) . ' tidak akan bisa masuk ke aplikasi.' : html_escape($g->nama) . ' dapat kembali masuk ke aplikasi.' ?>"
               data-confirm-ya="<?= $g->aktif ? 'Ya, nonaktifkan' : 'Ya, aktifkan' ?>"
               title="<?= $g->aktif ? 'Nonaktifkan akun' : 'Aktifkan akun' ?>"
               aria-label="<?= $g->aktif ? 'Nonaktifkan' : 'Aktifkan' ?> <?= html_escape($g->nama) ?>"><?= ic($g->aktif ? 'ban' : 'check') ?></a>
          </div>
        </div>
        <div class="m-detail">
          <div class="m-sub m-wrap"><?= html_escape($g->email) ?></div>
          <?php if ($g->no_hp): ?><div class="m-sub mono"><?= html_escape($g->no_hp) ?></div><?php endif; ?>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="empty"><?= ic('user') ?><b>Belum Ada Guru</b>
      <small>Tambahkan akun guru pertama agar pengisian presensi dan perkembangan kelas dapat berjalan.</small></div>
    <?php endif; ?>
    <a class="btn m-add-btn m-only" href="<?= site_url('admin/guru_form') ?>"><?= ic('plus') ?> Tambah Guru</a>
  </div>
</div>
