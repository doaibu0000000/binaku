<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Form unggah foto kegiatan khusus kelas wali (bisa banyak foto sekaligus).
 * Data: $guru, $kelas
 */
?>
<div class="set-grid">
  <div class="panel m-clean">
    <div class="panel-h">
      <div>
        <h3>Detail Kegiatan</h3>
        <small class="hint">JPG, PNG, atau WEBP &middot; Maks. 5 MB per foto</small>
      </div>
      <a class="btn btn-sm m-back m-only" href="<?= site_url('guru/dokumentasi') ?>"><?= ic('arrow_l') ?> Kembali</a>
    </div>
    <div class="panel-b">
      <?= form_open_multipart('guru/dokumentasi_simpan') ?>
        <?= csrf_field() ?>
        <div class="field">
          <label for="djud">Judul Kegiatan</label>
          <div class="input"><input id="djud" name="judul" required data-pesan="Isi judul kegiatan, mis. Praktik Sholat Dhuha" placeholder="Contoh: Praktik Sholat Dhuha"></div>
        </div>
        <div class="field">
          <label for="dtgl">Tanggal Kegiatan</label>
          <div class="input"><input id="dtgl" name="tanggal" type="date" value="<?= date('Y-m-d') ?>" required></div>
        </div>
        <div class="field">
          <label for="ddes">Catatan Kegiatan (Opsional)</label>
          <div class="input area"><textarea id="ddes" name="deskripsi" rows="3" placeholder="Contoh: Momen belajar &amp; praktik bersama"></textarea></div>
        </div>
        <div class="field">
          <label for="dfoto">Pilih Foto</label>
          <label class="dropzone" for="dfoto">
            <?= ic('camera') ?>
            <b>Pilih foto dari perangkat</b>
            <small id="dfotoKet">Bisa pilih beberapa foto sekaligus</small>
            <input type="file" id="dfoto" name="foto[]" accept="image/png,image/jpeg,image/webp" multiple required>
          </label>
        </div>
        <div class="hrow dok-form-act">
          <button class="btn" type="submit"><?= ic('checkc') ?> Unggah Foto</button>
          <a class="btn btn-sm btn-ghost" href="<?= site_url('guru/dokumentasi') ?>">Batal</a>
        </div>
      <?= form_close() ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Ketentuan Galeri</h3><small class="hint">Ringkasan unggah foto</small></div></div>
    <div class="panel-b">
      <ul class="list">
        <li><span class="nico"><?= ic('shield') ?></span><div class="n"><b>Tampil ke Orang Tua</b><small>Foto otomatis dibagikan ke portal orang tua murid kelas ini.</small></div></li>
        <li><span class="nico"><?= ic('camera') ?></span><div class="n"><b>Banyak Foto Sekaligus</b><small>Satu judul kegiatan dapat memuat beberapa foto sekaligus.</small></div></li>
        <li><span class="nico"><?= ic('info') ?></span><div class="n"><b>Format &amp; Ukuran</b><small>Mendukung JPG, PNG, atau WEBP hingga 5 MB per foto.</small></div></li>
      </ul>
    </div>
  </div>
</div>

<script>
var dfoto = document.getElementById('dfoto');
if (dfoto) dfoto.addEventListener('change', function () {
  var ket = document.getElementById('dfotoKet');
  if (ket && dfoto.files.length) {
    ket.textContent = dfoto.files.length + ' foto dipilih: ' + dfoto.files[0].name + (dfoto.files.length > 1 ? ' dan ' + (dfoto.files.length - 1) + ' lainnya' : '');
  }
});
</script>
