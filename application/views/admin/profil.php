<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Profil admin. Data: $user_row (objek users) */
?>
<!-- Ringkasan Profil & Pengaturan Mobile ala GoPay -->
<div class="m-prof-hero m-only">
  <div class="m-prof-main">
    <?= user_avatar($user_row->nama, $user_row->foto ?? NULL, 'av-0') ?>
    <div class="m-prof-info">
      <b><?= html_escape($user_row->nama) ?></b>
      <?php if ( ! empty($user_row->no_hp)): ?><small class="mono"><?= html_escape($user_row->no_hp) ?></small><?php endif; ?>
      <small><?= html_escape($user_row->email) ?></small>
    </div>
  </div>
  <div class="m-prof-strip">
    <span>Administrator &middot; TKQ Binaul Iman</span>
    <span><?= ! empty($user_row->created_at) ? 'Sejak ' . tgl_pendek($user_row->created_at) : 'Aktif' ?></span>
  </div>
</div>

<div class="m-menu-card m-only">
  <div class="m-theme-row">
    <small>Tampilan Aplikasi</small>
    <div class="seg wide">
      <button type="button" data-theme-opt="light"><?= ic('sun') ?> Terang</button>
      <button type="button" data-theme-opt="dark"><?= ic('moon') ?> Gelap</button>
      <button type="button" data-theme-opt="system"><?= ic('settings') ?> Sistem</button>
    </div>
  </div>
  <a class="m-menu-row" href="<?= site_url('admin/pengaturan') ?>">
    <span class="m-menu-ico g"><?= ic('building') ?></span>
    <span class="m-menu-txt">
      <b>Identitas &amp; Tahun Ajaran</b>
      <small>Nama lembaga, kepala sekolah, dan semester aktif</small>
    </span>
    <?= ic('chev_r') ?>
  </a>
  <a class="m-menu-row danger" href="<?= site_url('auth/logout') ?>"
     data-confirm="Keluar dari akun ini?"
     data-confirm-text="Anda perlu masuk kembali untuk mengelola portal Admin."
     data-confirm-ya="Ya, keluar">
    <span class="m-menu-ico r"><?= ic('logout') ?></span>
    <span class="m-menu-txt">
      <b>Keluar dari Akun</b>
      <small>Akhiri sesi Admin di perangkat ini</small>
    </span>
    <?= ic('chev_r') ?>
  </a>
</div>

<div class="set-grid stretch prof-grid">
  <div class="panel m-clean">
    <div class="panel-h">
      <div><h3>Profil Akun</h3><small class="hint">Data diri, kontak, &amp; foto</small></div>
      <a class="btn btn-sm m-back m-only" href="<?= site_url('admin') ?>"><?= ic('arrow_l') ?> Kembali</a>
    </div>
    <div class="panel-b">
      <?= form_open_multipart('admin/profil_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <div class="prof-ava-row">
          <label class="foto-ava" title="Ketuk untuk mengganti foto. Format PNG, JPG, atau WEBP, maksimal 2 MB.">
            <?= user_avatar($user_row->nama, $user_row->foto ?? NULL, 'av-0 av-lg') ?>
            <span class="foto-overlay"><?= ic('camera') ?><small>Ganti</small></span>
            <input type="file" id="fotoInput" name="foto" accept="image/png,image/jpeg,image/webp" class="sr-only">
          </label>
          <div>
            <b class="prof-ava-nama"><?= html_escape($user_row->nama) ?></b>
            <small style="color:var(--muted);font-weight:600">Administrator &middot; Bergabung <?= ! empty($user_row->created_at) ? tgl_pendek($user_row->created_at) : '-' ?></small>
          </div>
        </div>
        <div class="prof-ava-meta">
          <small class="foto-ket" style="margin-bottom:0">Ketuk foto untuk mengganti.</small>
          <?php if ( ! empty($user_row->foto)): ?>
          <button type="submit" name="hapus_foto" value="1" class="btn-link btn-hapus-foto">Hapus foto</button>
          <?php endif; ?>
        </div>
        <div class="field"><label for="pnama">Nama Lengkap</label>
          <div class="input"><input id="pnama" name="nama" value="<?= html_escape($user_row->nama) ?>" required data-pesan="Isi nama lengkap"></div>
        </div>
        <div class="field"><label for="pemail">Email</label>
          <div class="input"><input id="pemail" name="email" type="email" value="<?= html_escape($user_row->email) ?>" required data-pesan="Isi email dengan format yang benar, contoh nama@email.com"></div>
        </div>
        <div class="field"><label for="php">No. HP / WhatsApp (Opsional)</label>
          <div class="input"><input id="php" name="no_hp" value="<?= html_escape($user_row->no_hp) ?>" placeholder="Contoh: 081234567890"></div>
        </div>
        <button class="btn prof-submit" type="submit"><?= ic('save') ?> Simpan Profil</button>
      <?= form_close() ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Keamanan Kata Sandi</h3><small class="hint">Perbarui kata sandi secara berkala</small></div></div>
    <div class="panel-b">
      <?= form_open('admin/sandi_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <div class="field"><label for="plama">Kata Sandi Saat Ini</label>
          <div class="input">
            <input id="plama" name="sandi_lama" type="password" required autocomplete="current-password" placeholder="Masukkan sandi saat ini" data-pesan="Isi kata sandi saat ini terlebih dahulu">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
        </div>
        <div class="field"><label for="pbaru">Kata Sandi Baru</label>
          <div class="input">
            <input id="pbaru" name="sandi_baru" type="password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter" data-pesan="Buat kata sandi baru minimal 6 karakter">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
        </div>
        <div class="field"><label for="pbaru2">Konfirmasi Kata Sandi Baru</label>
          <div class="input">
            <input id="pbaru2" name="sandi_baru2" type="password" required autocomplete="new-password" placeholder="Ulangi kata sandi baru" data-pesan="Konfirmasi dengan kata sandi yang sama">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
        </div>
        <button class="btn prof-submit" type="submit"><?= ic('save') ?> Simpan Kata Sandi</button>
      <?= form_close() ?>
    </div>
  </div>
</div>

<script>
/* Pratinjau foto instan sebelum disimpan */
document.getElementById('fotoInput').addEventListener('change', function () {
  var file = this.files[0];
  if ( ! file) return;
  var av = document.querySelector('.panel-b .av-lg');
  var pembaca = new FileReader();
  pembaca.onload = function (e) {
    var img = av.querySelector('img');
    if ( ! img) {
      av.classList.add('av-foto');
      av.innerHTML = '<img alt="Pratinjau foto">';
      img = av.querySelector('img');
    }
    img.src = e.target.result;
  };
  pembaca.readAsDataURL(file);
});
</script>
