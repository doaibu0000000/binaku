<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Kegiatan & pengumuman sekolah. Data: $kegiatan_list, opsional $edit_kegiatan */
$kat_opsi = kegiatan_kategori_opsi();
?>
<div class="set-grid">
  <div class="panel m-clean m-split">
    <div class="panel-h d-only">
      <div>
        <h3>Daftar Agenda</h3>
        <small class="hint"><?= count($kegiatan_list) ?> agenda tercatat</small>
      </div>
    </div>
    <div class="m-hdr-bar m-only">
      <span class="m-hdr-meta"><?= count($kegiatan_list) ?> agenda tercatat</span>
      <?php if (isset($edit_kegiatan)): ?>
      <a class="m-hdr-act" href="<?= site_url('admin/kegiatan') ?>"><?= ic('plus') ?> Tambah</a>
      <?php else: ?>
      <a class="m-hdr-act" href="#formKegiatan" data-popup-buka="formKegiatan"><?= ic('plus') ?> Tambah</a>
      <?php endif; ?>
    </div>
    <div class="panel-b">
      <?php if ( ! empty($kegiatan_list)): ?>
      <ul class="list d-only">
        <?php foreach ($kegiatan_list as $k): ?>
        <li>
          <span class="nico"><?= ic('calendar') ?></span>
          <div class="n">
            <b><?= html_escape($k->judul) ?></b>
            <small><?= tgl_id($k->tanggal) ?> &middot; <?= html_escape(kegiatan_sasaran_label($k->sasaran ?? 'semua')) ?></small>
            <?php if ($k->deskripsi): ?><small class="k-desk"><?= html_escape($k->deskripsi) ?></small><?php endif; ?>
          </div>
          <div class="aksi">
            <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
            <a class="ibtn sm" href="<?= site_url('admin/kegiatan?edit=' . $k->id) ?>" title="Ubah agenda" aria-label="Ubah <?= html_escape($k->judul) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm ibtn-danger" href="<?= site_url('admin/kegiatan_hapus/' . $k->id) ?>"
               data-confirm="Hapus agenda ini?"
               data-confirm-text="Agenda '<?= html_escape($k->judul) ?>' akan dihapus dari portal sekolah."
               data-confirm-ya="Ya, hapus"
               title="Hapus agenda"
               aria-label="Hapus <?= html_escape($k->judul) ?>"><?= ic('trash') ?></a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>

      <ul class="m-list m-card m-only">
        <?php foreach ($kegiatan_list as $k): ?>
        <li class="m-item">
          <span class="nico"><?= ic('calendar') ?></span>
          <div class="m-body">
            <div class="m-top">
              <b><?= html_escape($k->judul) ?></b>
              <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
            </div>
            <div class="m-meta-row">
              <span class="badge n m-badge-xs"><?= tgl_pendek($k->tanggal) ?></span>
              <span class="m-dot">&middot;</span>
              <span class="m-sub"><?= html_escape(kegiatan_sasaran_label($k->sasaran ?? 'semua')) ?></span>
            </div>
            <?php if ($k->deskripsi): ?>
            <div class="m-sub m-wrap" style="margin-top:4px"><?= html_escape($k->deskripsi) ?></div>
            <?php endif; ?>
          </div>
          <div class="m-aksi">
            <a class="ibtn sm" href="<?= site_url('admin/kegiatan?edit=' . $k->id) ?>#formKegiatan" title="Ubah agenda" aria-label="Ubah <?= html_escape($k->judul) ?>"><?= ic('edit') ?></a>
            <a class="ibtn sm ibtn-danger" href="<?= site_url('admin/kegiatan_hapus/' . $k->id) ?>"
               data-confirm="Hapus agenda ini?"
               data-confirm-text="Agenda '<?= html_escape($k->judul) ?>' akan dihapus."
               data-confirm-ya="Ya, hapus"
               title="Hapus agenda"
               aria-label="Hapus <?= html_escape($k->judul) ?>"><?= ic('trash') ?></a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <div class="empty"><?= ic('calendar') ?><b>Belum Ada Agenda</b>
        <small>Terbitkan pengumuman, jadwal libur, pertemuan orang tua, atau kegiatan sekolah.</small></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="popup-lapis<?= isset($edit_kegiatan) ? ' open' : '' ?>" id="formKegiatan"<?= isset($edit_kegiatan) ? ' data-buka-otomatis="1"' : '' ?>>
    <div class="popup-kartu">
      <div class="popup-kepala">
        <div>
          <h3><?= isset($edit_kegiatan) ? 'Ubah Agenda Sekolah' : 'Terbitkan Agenda Baru' ?></h3>
        </div>
        <button type="button" class="popup-tutup m-only" data-popup-tutup aria-label="Tutup form"><?= ic('x') ?></button>
      </div>
      <div class="popup-isi">
        <?= form_open('admin/kegiatan_simpan', array('data-ajax' => '1')) ?>
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= isset($edit_kegiatan) ? (int) $edit_kegiatan->id : 0 ?>">
          <div class="field"><label for="kjudul">Judul kegiatan / pengumuman</label>
            <div class="input"><input id="kjudul" name="judul" value="<?= html_escape($edit_kegiatan->judul ?? '') ?>" placeholder="Contoh: Pertemuan Wali Murid Awal Semester" required data-pesan="Isi judul agenda"></div>
          </div>
          <div class="grid-2" style="gap:10px">
            <div class="field"><label for="kkat">Kategori</label>
              <div class="input">
                <select id="kkat" name="kategori">
                  <?php foreach ($kat_opsi as $kode => $lbl): ?>
                  <option value="<?= $kode ?>" <?= (($edit_kegiatan->kategori ?? 'kegiatan') === $kode) ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="field"><label for="ksas">Sasaran penerima</label>
              <div class="input">
                <select id="ksas" name="sasaran">
                  <option value="semua" <?= (($edit_kegiatan->sasaran ?? 'semua') === 'semua') ? 'selected' : '' ?>>Semua Warga Sekolah</option>
                  <option value="orangtua" <?= (($edit_kegiatan->sasaran ?? '') === 'orangtua') ? 'selected' : '' ?>>Khusus Orang Tua</option>
                  <option value="guru" <?= (($edit_kegiatan->sasaran ?? '') === 'guru') ? 'selected' : '' ?>>Internal Wali Kelas</option>
                </select>
              </div>
            </div>
          </div>
          <div class="field"><label for="ktgl">Tanggal pelaksanaan</label>
            <div class="input"><input id="ktgl" name="tanggal" type="date" value="<?= html_escape($edit_kegiatan->tanggal ?? date('Y-m-d')) ?>" required data-pesan="Pilih tanggal pelaksanaan"></div>
          </div>
          <div class="field"><label for="kdes">Rincian informasi (opsional)</label>
            <div class="input area"><textarea id="kdes" name="deskripsi" rows="3" placeholder="Waktu pelaksanaan, perlengkapan yang dibawa, atau catatan bagi orang tua/guru."><?= html_escape($edit_kegiatan->deskripsi ?? '') ?></textarea></div>
          </div>
          <div class="hrow dok-form-act">
            <button class="btn" type="submit"><?= ic(isset($edit_kegiatan) ? 'save' : 'plus') ?> <?= isset($edit_kegiatan) ? 'Simpan' : 'Terbitkan Agenda' ?></button>
            <?php if (isset($edit_kegiatan)): ?><a class="btn btn-sm btn-ghost" href="<?= site_url('admin/kegiatan') ?>">Batal</a><?php endif; ?>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
