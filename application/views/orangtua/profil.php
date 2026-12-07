<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Profil Orang Tua, Tautan Anak (Kakak/Adik via NIK), Sandi & Tema.
 * Data: $user_row, $anak_list, $anak
 */
?>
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
    <span>Portal Orang Tua</span>
    <span><?= count($anak_list) ?> anak tertaut</span>
  </div>
</div>

<div class="set-grid stretch prof-grid">
  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Profil Akun</h3><small class="hint">Data diri, WhatsApp, &amp; tema</small></div></div>
    <div class="panel-b">
      <?= form_open_multipart('orangtua/profil_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <div class="prof-ava-row">
          <label class="foto-ava" title="Ketuk untuk mengganti foto. Format PNG, JPG, atau WEBP, maksimal 2 MB.">
            <?= user_avatar($user_row->nama, $user_row->foto ?? NULL, 'av-0 av-lg') ?>
            <span class="foto-overlay"><?= ic('camera') ?><small>Ganti</small></span>
            <input type="file" id="fotoInput" name="foto" accept="image/png,image/jpeg,image/webp" class="sr-only">
          </label>
          <div>
            <b class="prof-ava-nama"><?= html_escape($user_row->nama) ?></b>
            <small style="color:var(--muted);font-weight:600"><?= count($anak_list) ?> anak tertaut &middot; Bergabung <?= ! empty($user_row->created_at) ? tgl_pendek($user_row->created_at) : '-' ?></small>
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
          <div class="input"><input id="pemail" name="email" type="email" value="<?= html_escape($user_row->email) ?>" required data-pesan="Isi email yang valid"></div>
        </div>
        <div class="field"><label for="php">No. HP / WhatsApp</label>
          <div class="input"><input id="php" name="no_hp" value="<?= html_escape($user_row->no_hp) ?>" placeholder="08xxxxxxxxxx"></div>
        </div>
        <div class="hrow">
          <button class="btn prof-submit" type="submit"><?= ic('checkc') ?> Simpan Perubahan</button>
          <!-- Aksi jarang: ganti sandi disembunyikan di balik dialog, bukan form permanen -->
          <button class="btn btn-ghost" type="button" data-popup-buka="dlgSandi"><?= ic('lock') ?> Ganti Sandi</button>
        </div>
      <?= form_close() ?>

      <hr class="prof-sep">
      <div class="field" style="margin-bottom:0">
        <label>Mode Tampilan Aplikasi</label>
        <div class="seg wide">
          <button type="button" data-theme-opt="light"><?= ic('sun') ?> Terang</button>
          <button type="button" data-theme-opt="dark"><?= ic('moon') ?> Gelap</button>
          <button type="button" data-theme-opt="system"><?= ic('monitor') ?> Sistem</button>
        </div>
      </div>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Anak Tertaut</h3><small class="hint">Pantau lebih dari satu anak dalam satu akun</small></div></div>
    <div class="panel-b">
      <?php if ( ! empty($anak_list)): ?>
      <ul class="list" style="margin-bottom:14px">
        <?php foreach ($anak_list as $al): ?>
        <li>
          <span class="av av-<?= ($al->id % 6) ?>"><?= html_escape(initials($al->nama)) ?></span>
          <div class="n">
            <b><?= html_escape($al->nama) ?></b>
            <small>Kelas <?= html_escape($al->kelas_nama) ?> &middot; NIK <?= html_escape($al->nik) ?></small>
          </div>
          <?php if ($anak && (int) $anak->id === (int) $al->id): ?>
            <span class="badge g">Aktif</span>
          <?php else: ?>
            <a class="btn btn-sm btn-soft" href="<?= site_url('orangtua/pilih_anak/' . $al->id) ?>">Pilih</a>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>

      <?= form_open('orangtua/tautan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <div class="field">
          <label for="tnik">Tautkan Anak via NIK (16 Digit)</label>
          <div class="input">
            <input id="tnik" name="nik" inputmode="numeric" maxlength="16" pattern="\d{16}" required placeholder="Contoh: 3201234567890005" data-pesan="NIK harus 16 digit angka">
          </div>
        </div>
        <button class="btn btn-sm" type="submit"><?= ic('link') ?> Tautkan Anak</button>
      <?= form_close() ?>

      <!-- Panduan singkat: orang tua sering baru pertama kali memakai aplikasi sekolah -->
      <div class="sub-head" style="margin-top:18px">Cara Menautkan</div>
      <ol class="langkah">
        <li><span class="langkah-n">1</span><span>Minta NIK 16 digit anak ke Admin atau Wali Kelas.</span></li>
        <li><span class="langkah-n">2</span><span>Ketik NIK di atas lalu tekan Tautkan Anak.</span></li>
        <li><span class="langkah-n">3</span><span>Data anak langsung tampil di akun ini.</span></li>
      </ol>
    </div>
  </div>
</div>

<!-- Dialog ganti sandi: SELALU overlay (varian .saja), bukan panel permanen.
     Ganti sandi adalah aksi jarang; panelnya dibongkar agar halaman profil
     tetap ringkas. Escape & klik di luar kartu menutup (initPopupForm). -->
<div class="popup-lapis saja" id="dlgSandi">
  <div class="popup-kartu">
    <div class="popup-kepala">
      <div>
        <h3>Ganti Kata Sandi</h3>
      </div>
      <button type="button" class="popup-tutup" data-popup-tutup aria-label="Tutup"><?= ic('x') ?></button>
    </div>
    <div class="popup-isi">
      <?= form_open('orangtua/sandi_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <div class="field"><label for="plama">Kata Sandi Saat Ini</label>
          <div class="input">
            <input id="plama" name="sandi_lama" type="password" required autocomplete="current-password" data-pesan="Isi kata sandi saat ini">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
        </div>
        <div class="field"><label for="pbaru">Kata Sandi Baru</label>
          <div class="input">
            <input id="pbaru" name="sandi_baru" type="password" required minlength="6" autocomplete="new-password" data-pesan="Minimal 6 karakter">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
        </div>
        <div class="field"><label for="pbaru2">Konfirmasi Kata Sandi Baru</label>
          <div class="input">
            <input id="pbaru2" name="sandi_baru2" type="password" required autocomplete="new-password" data-pesan="Ulangi kata sandi baru">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
          <small class="hint">Minimal 6 karakter.</small>
        </div>
        <div class="hrow">
          <button class="btn" type="submit"><?= ic('save') ?> Simpan Kata Sandi</button>
          <button class="btn btn-soft" type="button" data-popup-tutup>Batal</button>
        </div>
      <?= form_close() ?>
    </div>
  </div>
</div>

<script>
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

/* Fokus ke kolom sandi saat ini saat dialog dibuka: fokus bawaan initPopupForm
   mendarat di input csrf tersembunyi sehingga tidak terlihat. */
document.querySelector('[data-popup-buka="dlgSandi"]').addEventListener('click', function () {
  setTimeout(function () { document.getElementById('plama').focus(); }, 0);
});
</script>
