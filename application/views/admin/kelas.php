<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Data kelas. Data: $kelas_list (dengan jml_anak, wali_nama, kelompok_usia, kapasitas), opsional $edit_kelas */
?>
<div class="set-grid">
  <div class="panel m-clean m-split">
    <div class="panel-h d-only">
      <div>
        <h3>Daftar Kelas</h3>
      </div>
      <span class="badge n"><?= count($kelas_list) ?> Kelas</span>
    </div>
    <div class="m-hdr-bar m-only">
      <span class="m-hdr-meta"><?= count($kelas_list) ?> kelas aktif</span>
      <?php if (isset($edit_kelas)): ?>
      <a class="m-hdr-act" href="<?= site_url('admin/kelas') ?>"><?= ic('plus') ?> Tambah</a>
      <?php else: ?>
      <a class="m-hdr-act" href="#formKelas" data-popup-buka="formKelas"><?= ic('plus') ?> Tambah</a>
      <?php endif; ?>
    </div>
    <div class="panel-b">
      <?php if ( ! empty($kelas_list)): ?>
      <div class="tabel-wrap d-only">
        <table class="tabel">
          <thead>
            <tr>
              <th>Nama Kelas</th>
              <th>Kelompok Usia</th>
              <th>Wali Kelas &amp; Pendamping</th>
              <th>Keterisian</th>
              <th>Urutan</th>
              <th class="t-r">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($kelas_list as $k):
            $kap = max(1, (int) ($k->kapasitas ?? 20));
            $isi = (int) $k->jml_anak;
          ?>
          <tr>
            <td class="t-id"><b><?= html_escape($k->nama) ?></b></td>
            <td><?= html_escape($k->kelompok_usia ?: '-') ?></td>
            <td>
              <?php if ( ! empty($k->wali_nama)): ?>
                <?= html_escape($k->wali_nama) ?>
              <?php else: ?>
                <span class="badge y">Belum ditetapkan</span>
              <?php endif; ?>
              <?php if ( ! empty($k->pendamping_nama)): ?>
                <div class="t-sub">Pendamping: <?= html_escape($k->pendamping_nama) ?></div>
              <?php endif; ?>
            </td>
            <td class="nowrap">
              <span class="badge <?= $isi > 0 ? 'b' : 'n' ?>"><?= $isi ?> / <?= $kap ?> Siswa</span>
            </td>
            <td class="mono"><?= (int) $k->urutan ?></td>
            <td class="aksi t-r">
              <a class="ibtn sm" href="<?= site_url('admin/kelas?edit=' . $k->id) ?>" title="Ubah kelas" aria-label="Ubah kelas <?= html_escape($k->nama) ?>"><?= ic('edit') ?></a>
              <a class="ibtn sm ibtn-danger" href="<?= site_url('admin/kelas_hapus/' . $k->id) ?>"
                 data-confirm="Hapus kelas ini?"
                 data-confirm-text="Kelas hanya dapat dihapus apabila tidak memiliki siswa aktif maupun penugasan wali kelas."
                 data-confirm-ya="Ya, hapus"
                 title="Hapus kelas"
                 aria-label="Hapus kelas <?= html_escape($k->nama) ?>"><?= ic('trash') ?></a>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <ul class="m-list m-card m-only">
        <?php foreach ($kelas_list as $k):
          $kap = max(1, (int) ($k->kapasitas ?? 20));
          $isi = (int) $k->jml_anak;
        ?>
        <li class="m-item center">
          <span class="nico"><?= ic(ikon_kelas($k->nama)) ?></span>
          <div class="m-body">
            <div class="m-top">
              <b><?= html_escape($k->nama) ?><?= ! empty($k->kelompok_usia) ? ' (' . html_escape($k->kelompok_usia) . ')' : '' ?></b>
            </div>
            <div class="m-meta-row">
              <span class="badge <?= $isi > 0 ? 'b' : 'n' ?> m-badge-xs"><?= $isi ?>/<?= $kap ?> Siswa</span>
              <span class="m-dot">&middot;</span>
              <span class="m-sub">Wali: <?= html_escape($k->wali_nama ?: 'Belum ada') ?></span>
              <?php if ( ! empty($k->pendamping_nama)): ?>
              <span class="m-dot">&middot;</span>
              <span class="m-sub">Pendamping: <?= html_escape($k->pendamping_nama) ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="m-aksi">
            <a class="ibtn sm" href="<?= site_url('admin/kelas?edit=' . $k->id) ?>#formKelas" title="Ubah kelas" aria-label="Ubah kelas <?= html_escape($k->nama) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm ibtn-danger" href="<?= site_url('admin/kelas_hapus/' . $k->id) ?>"
               data-confirm="Hapus kelas ini?"
               data-confirm-text="Kelas hanya dapat dihapus apabila tidak memiliki siswa aktif maupun penugasan wali kelas."
               data-confirm-ya="Ya, hapus"
               title="Hapus kelas"
               aria-label="Hapus kelas <?= html_escape($k->nama) ?>"><?= ic('trash') ?></a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <div class="empty"><?= ic('grid') ?><b>Belum Ada Kelas</b>
        <small>Tambahkan kelas terlebih dahulu sebelum menugaskan wali kelas dan mendaftarkan peserta didik.</small></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="popup-lapis<?= isset($edit_kelas) ? ' open' : '' ?>" id="formKelas"<?= isset($edit_kelas) ? ' data-buka-otomatis="1"' : '' ?>>
    <div class="popup-kartu">
      <div class="popup-kepala">
        <div>
          <h3><?= isset($edit_kelas) ? 'Ubah Data Kelas' : 'Tambah Kelas Baru' ?></h3>
        </div>
        <button type="button" class="popup-tutup m-only" data-popup-tutup aria-label="Tutup form"><?= ic('x') ?></button>
      </div>
      <div class="popup-isi">
        <?= form_open('admin/kelas_simpan', array('data-ajax' => '1')) ?>
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= isset($edit_kelas) ? (int) $edit_kelas->id : 0 ?>">
          <div class="field">
            <label for="knama">Nama Kelas</label>
            <div class="input"><input id="knama" name="nama" value="<?= html_escape($edit_kelas->nama ?? '') ?>" placeholder="Contoh: TK A" required data-pesan="Isi nama kelas terlebih dahulu."></div>
          </div>
          <div class="field">
            <label for="kusia">Kelompok Usia (Opsional)</label>
            <div class="input"><input id="kusia" name="kelompok_usia" value="<?= html_escape($edit_kelas->kelompok_usia ?? '') ?>" placeholder="Contoh: 4-5 Tahun"></div>
          </div>
          <div class="grid-2" style="gap:10px">
            <div class="field">
              <label for="kkap">Kapasitas Siswa</label>
              <div class="input"><input id="kkap" name="kapasitas" type="number" min="1" max="100" value="<?= (int) ($edit_kelas->kapasitas ?? 20) ?>" required></div>
            </div>
            <div class="field">
              <label for="kurut">Urutan</label>
              <div class="input"><input id="kurut" name="urutan" type="number" min="1" value="<?= (int) ($edit_kelas->urutan ?? (count($kelas_list) + 1)) ?>" required></div>
            </div>
          </div>
          <div class="hrow dok-form-act">
            <button class="btn" type="submit"><?= ic(isset($edit_kelas) ? 'save' : 'plus') ?> <?= isset($edit_kelas) ? 'Simpan' : 'Tambah Kelas' ?></button>
            <?php if (isset($edit_kelas)): ?><a class="btn btn-sm btn-ghost" href="<?= site_url('admin/kelas') ?>">Batal</a><?php endif; ?>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
