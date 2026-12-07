<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Dokumentasi: galeri foto kegiatan Kelas Anak + Sekolah (Orang Tua).
 * Data: $anak_list, $anak, $galeri
 */
?>

<?php if (count($anak_list) > 1): ?>
<div class="filterbar" style="margin-bottom:14px">
  <?php foreach ($anak_list as $al): ?>
    <a class="btn btn-sm <?= ($anak && (int) $anak->id === (int) $al->id) ? '' : 'btn-soft' ?>"
       href="<?= site_url('orangtua/pilih_anak/' . $al->id) ?>">
      <?= ic('users') ?> <?= html_escape($al->nama) ?> (<?= html_escape($al->kelas_nama) ?>)
    </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="panel m-clean">
  <div class="panel-h wrap">
    <div>
      <h3>Galeri Foto</h3>
      <small class="hint"><?= count($galeri) ?> foto<?= ! empty($galeri) ? ' &middot; Ketuk untuk memperbesar' : '' ?></small>
    </div>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($galeri)): ?>
    <div class="galeri">
      <?php foreach ($galeri as $d): ?>
      <figure class="galeri-item" data-judul="<?= html_escape($d->judul) ?>"
              data-ket="<?= html_escape(tgl_id($d->tanggal) . ($d->kelas_nama ? ' · Kelas ' . $d->kelas_nama : ' · Sekolah') . ($d->guru_nama ? ' · ' . $d->guru_nama : '')) ?>"
              data-desc="<?= html_escape($d->deskripsi ?: '') ?>">
        <img src="<?= base_url('assets/img/dokumentasi/' . rawurlencode($d->foto)) ?>" alt="<?= html_escape($d->judul) ?>" loading="lazy">
        <figcaption>
          <b><?= html_escape($d->judul) ?></b>
          <small><?= tgl_pendek($d->tanggal) ?><?= ! empty($d->kelas_nama) ? ' &middot; ' . html_escape($d->kelas_nama) : '' ?></small>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty"><?= ic('camera') ?><b>Belum ada foto kegiatan</b>
      <small>Dokumentasi kegiatan belajar dan bermain anak akan tampil di sini.</small></div>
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
