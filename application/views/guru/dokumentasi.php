<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Dokumentasi: galeri foto kegiatan khusus kelas wali.
 * Data: $guru, $kelas, $galeri
 */
?>
<div class="panel m-clean">
  <div class="panel-h wrap">
    <div>
      <h3>Galeri Foto</h3>
      <small class="hint"><?= count($galeri) ?> foto<?= ! empty($galeri) ? ' &middot; Ketuk untuk memperbesar' : '' ?></small>
    </div>
    <a class="btn btn-sm" href="<?= site_url('guru/dokumentasi_form') ?>"><?= ic('plus') ?> Unggah Foto</a>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($galeri)): ?>
    <div class="galeri">
      <?php foreach ($galeri as $d): ?>
      <figure class="galeri-item" data-judul="<?= html_escape($d->judul) ?>"
              data-ket="<?= html_escape(tgl_id($d->tanggal) . ($d->guru_nama ? ' · ' . $d->guru_nama : '')) ?>"
              data-desc="<?= html_escape($d->deskripsi ?: '') ?>">
        <img src="<?= base_url('assets/img/dokumentasi/' . rawurlencode($d->foto)) ?>" alt="<?= html_escape($d->judul) ?>" loading="lazy">
        <figcaption>
          <b><?= html_escape($d->judul) ?></b>
          <small><?= tgl_pendek($d->tanggal) ?></small>
        </figcaption>
        <a class="ibtn sm ibtn-danger galeri-hapus" href="<?= site_url('guru/dokumentasi_hapus/' . $d->id) ?>"
           data-confirm="Hapus foto ini?" data-confirm-text="Foto &quot;<?= html_escape($d->judul) ?>&quot; akan dihapus dari galeri kelas &amp; orang tua."
           data-confirm-ya="Ya, hapus" title="Hapus foto"><?= ic('trash') ?></a>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty"><?= ic('camera') ?><b>Belum ada foto kegiatan</b>
      <small>Bagikan momen belajar, bermain, atau praktik ibadah agar dapat dilihat orang tua.</small></div>
    <?php endif; ?>
  </div>
</div>

<!-- Lightbox perbesar foto -->
<div class="lb" id="lightbox" hidden>
  <button class="lb-close ibtn" type="button" aria-label="Tutup"><?= ic('x') ?></button>
  <figure class="lb-body">
    <img id="lbImg" src="" alt="">
    <figcaption>
      <b id="lbJudul"></b>
      <small id="lbKet"></small>
      <span id="lbDesc"></span>
    </figcaption>
  </figure>
</div>
