<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Daftar peserta didik Admin. Data: $anak_list, $kelas_list, $q, $fkelas, $fstatus */
?>
<div class="panel m-clean m-split">
  <div class="panel-h wrap d-only">
    <div>
      <h3>Daftar Siswa</h3>
      <small class="hint"><?= count($anak_list) ?> siswa ditampilkan</small>
    </div>
    <a class="btn btn-sm" href="<?= site_url('admin/anak_form') ?>"><?= ic('plus') ?> Tambah Anak</a>
  </div>
  <div class="m-hdr-bar m-only">
    <span class="m-hdr-meta"><?= count($anak_list) ?> siswa ditampilkan</span>
  </div>
  <div class="panel-b">
    <form method="get" action="<?= site_url('admin/anak') ?>" class="fbar d-only">
      <div class="input sm fbar-grow">
        <?= ic('search') ?>
        <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama atau NIK 16 digit...">
      </div>
      <div class="input sm fbar-sel">
        <select name="kelas_id" data-autosubmit="1">
          <option value="0">Semua Kelas</option>
          <?php foreach ($kelas_list as $k): ?>
          <option value="<?= $k->id ?>" <?= ((int) $fkelas === (int) $k->id) ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="input sm fbar-sel">
        <select name="status" data-autosubmit="1">
          <option value="semua" <?= ($fstatus === 'semua') ? 'selected' : '' ?>>Semua Status</option>
          <option value="aktif" <?= ($fstatus === 'aktif') ? 'selected' : '' ?>>Aktif</option>
          <option value="lulus" <?= ($fstatus === 'lulus') ? 'selected' : '' ?>>Lulus</option>
          <option value="keluar" <?= ($fstatus === 'keluar') ? 'selected' : '' ?>>Keluar</option>
        </select>
      </div>
      <div class="fbar-act">
        <button class="btn btn-sm btn-soft" type="submit">Cari</button>
        <?php if ($q || $fkelas || ($fstatus && $fstatus !== 'semua')): ?><a class="btn btn-sm btn-ghost" href="<?= site_url('admin/anak') ?>">Reset</a><?php endif; ?>
      </div>
    </form>

    <form method="get" action="<?= site_url('admin/anak') ?>" class="m-filter-row m-only">
      <div class="m-search-row">
        <div class="input sm">
          <?= ic('search') ?>
          <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama atau NIK...">
        </div>
        <button class="btn btn-sm" type="submit">Cari</button>
        <?php if ($q || $fkelas || ($fstatus && $fstatus !== 'semua')): ?><a class="btn btn-sm btn-secondary" href="<?= site_url('admin/anak') ?>">Reset</a><?php endif; ?>
      </div>
      <div class="m-filter-chips">
        <div class="input sm">
          <select name="kelas_id" data-autosubmit="1">
            <option value="0">Semua Kelas</option>
            <?php foreach ($kelas_list as $k): ?>
            <option value="<?= $k->id ?>" <?= ((int) $fkelas === (int) $k->id) ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="input sm">
          <select name="status" data-autosubmit="1">
            <option value="semua" <?= ($fstatus === 'semua') ? 'selected' : '' ?>>Semua Status</option>
            <option value="aktif" <?= ($fstatus === 'aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="lulus" <?= ($fstatus === 'lulus') ? 'selected' : '' ?>>Lulus</option>
            <option value="keluar" <?= ($fstatus === 'keluar') ? 'selected' : '' ?>>Keluar</option>
          </select>
        </div>
      </div>
    </form>

    <?php if ( ! empty($anak_list)): ?>
    <div class="tabel-wrap d-only">
      <table class="tabel">
        <thead>
          <tr>
            <th>Peserta Didik</th>
            <th>NIK</th>
            <th>Kelas</th>
            <th>Orang Tua</th>
            <th>Status</th>
            <th class="t-r">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($anak_list as $a): ?>
        <tr>
          <td class="t-id">
            <div class="cell-n">
              <span class="av av-<?= ($a->id % 6) ?>"><?= html_escape(initials($a->nama)) ?></span>
              <div>
                <b><?= html_escape($a->nama) ?></b>
                <small><?= $a->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki' ?> &middot; <?= hitung_usia($a->tanggal_lahir) ?></small>
              </div>
            </div>
          </td>
          <td class="mono t-id nowrap">
            <?php if ($a->nik): ?>
              <?= html_escape($a->nik) ?>
              <button type="button" class="ibtn xs salin-nik" data-nik="<?= html_escape($a->nik) ?>" title="Salin NIK" aria-label="Salin NIK <?= html_escape($a->nama) ?>"><?= ic('copy') ?></button>
            <?php else: ?>
              <span class="badge r">Belum ada</span>
            <?php endif; ?>
          </td>
          <td class="nowrap"><span class="badge b"><?= html_escape($a->kelas_nama) ?></span></td>
          <td>
            <?php if ($a->ortu_user_id): ?>
              <b><?= html_escape($a->ortu_nama) ?></b>
              <?php if ($a->ortu_hp): ?><small class="t-sub"><?= html_escape($a->ortu_hp) ?></small><?php endif; ?>
            <?php else: ?>
              <span class="badge y">Belum tertaut</span>
            <?php endif; ?>
          </td>
          <td class="nowrap">
            <span class="badge <?= $a->status === 'aktif' ? 'g' : ($a->status === 'lulus' ? 'b' : 'n') ?>"><?= ucfirst($a->status) ?></span>
          </td>
          <td class="aksi t-r">
            <a class="ibtn sm" href="<?= site_url('admin/anak_form/' . $a->id) ?>" title="Ubah data peserta didik" aria-label="Ubah <?= html_escape($a->nama) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm ibtn-danger" href="<?= site_url('admin/anak_hapus/' . $a->id) ?>"
               data-confirm="Hapus data peserta didik ini?"
               data-confirm-text="Seluruh riwayat presensi, perkembangan, dan hafalan <?= html_escape($a->nama) ?> akan ikut terhapus permanen."
               data-confirm-ya="Ya, hapus"
               title="Hapus data"
               aria-label="Hapus <?= html_escape($a->nama) ?>"><?= ic('trash') ?></a>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <ul class="m-list m-card m-only">
      <?php foreach ($anak_list as $a): ?>
      <li class="m-item m-wide">
        <div class="m-row">
          <span class="av av-sm av-<?= (int) $a->id % 4 ?>"><?= html_escape(initials($a->nama)) ?></span>
          <div class="m-top">
            <b style="flex:1;min-width:0"><?= html_escape($a->nama) ?></b>
            <span class="badge b m-badge-xs"><?= html_escape($a->kelas_nama) ?></span>
            <?php if ($a->status !== 'aktif'): ?><span class="badge <?= $a->status === 'lulus' ? 'b' : 'n' ?> m-badge-xs"><?= ucfirst($a->status) ?></span><?php endif; ?>
          </div>
          <div class="m-aksi">
            <a class="ibtn sm" href="<?= site_url('admin/anak_form/' . $a->id) ?>" title="Ubah data" aria-label="Ubah <?= html_escape($a->nama) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm ibtn-danger" href="<?= site_url('admin/anak_hapus/' . $a->id) ?>"
               data-confirm="Hapus data peserta didik ini?"
               data-confirm-text="Seluruh riwayat <?= html_escape($a->nama) ?> akan ikut terhapus permanen."
               data-confirm-ya="Ya, hapus"
               title="Hapus data"
               aria-label="Hapus <?= html_escape($a->nama) ?>"><?= ic('trash') ?></a>
          </div>
        </div>
        <div class="m-detail">
          <div class="m-meta-row">
            <?php if ($a->nik): ?>
              <span class="m-nik-row">
                <span class="m-nik mono"><?= html_escape($a->nik) ?></span>
                <button type="button" class="m-copy salin-nik" data-nik="<?= html_escape($a->nik) ?>" title="Salin NIK" aria-label="Salin NIK <?= html_escape($a->nama) ?>"><?= ic('copy') ?></button>
              </span>
            <?php else: ?>
              <span class="badge r m-badge-xs">Belum ada NIK</span>
            <?php endif; ?>
          </div>
          <div class="m-sub"><?= $a->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki' ?> &middot; Usia <?= hitung_usia($a->tanggal_lahir) ?></div>
          <div class="m-ortu">
            <?php if ($a->ortu_user_id): ?>
              <span class="m-ortu-tag ok">Orang Tua: <b><?= html_escape($a->ortu_nama) ?></b><?= $a->ortu_hp ? ' &middot; ' . html_escape($a->ortu_hp) : '' ?></span>
            <?php else: ?>
              <span class="m-ortu-tag wait">Belum tertaut ke akun orang tua</span>
            <?php endif; ?>
          </div>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="empty"><?= ic('users') ?><b>Tidak Ada Peserta Didik</b>
      <small><?= ($q || $fkelas || ($fstatus && $fstatus !== 'semua')) ? 'Tidak ada data yang cocok dengan filter pencarian.' : 'Tambahkan peserta didik pertama beserta NIK 16 digitnya.' ?></small></div>
    <?php endif; ?>
    <?php if ( ! empty($anak_list) || ! ($q || $fkelas || ($fstatus && $fstatus !== 'semua'))): ?>
    <a class="btn m-add-btn m-only" href="<?= site_url('admin/anak_form') ?>"><?= ic('plus') ?> Tambah Peserta Didik</a>
    <?php endif; ?>
  </div>
</div>
