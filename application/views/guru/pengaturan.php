<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pengaturan guru: tampilan tema + info sekolah (baca saja; diubah admin). Data: $info */
?>
<div class="set-grid">
  <div class="panel">
    <div class="panel-h"><div><h3>Tampilan</h3><small class="hint">Mode tema aplikasi</small></div></div>
    <div class="panel-b">
      <div class="seg" role="group" aria-label="Mode tema">
        <button type="button" data-m="light">Terang</button>
        <button type="button" data-m="dark">Gelap</button>
        <button type="button" data-m="system">Sistem</button>
      </div>
      <p style="color:var(--muted);font-size:13px;font-weight:600;margin-top:12px">Mode &ldquo;Sistem&rdquo; mengikuti preferensi perangkat Anda secara otomatis.</p>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><div><h3>Informasi sekolah</h3><small class="hint">Perubahan dilakukan lewat akun admin</small></div></div>
    <div class="panel-b">
      <div class="kv"><?= ic('pin') ?><div><b>Alamat</b><span><?= html_escape($info['alamat'] ?? '-') ?></span></div></div>
      <div class="kv"><?= ic('mail') ?><div><b>Email</b><span><?= html_escape($info['email'] ?? '-') ?></span></div></div>
      <div class="kv"><?= ic('phone') ?><div><b>Telepon</b><span><?= html_escape($info['telepon'] ?? '-') ?></span></div></div>
      <div class="kv"><?= ic('clock') ?><div><b>Jam operasional</b><span><?= html_escape($info['jam_operasional'] ?? '-') ?></span></div></div>
    </div>
  </div>
</div>
