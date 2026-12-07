<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Form tambah/edit wali kelas. Data: $guru (NULL utk tambah), $kelas_list (dari with_jml_anak) */
$g = $guru;
?>
<div class="set-grid stretch">
  <div class="panel m-clean">
    <div class="panel-h no-title">
      <div>
        <small class="hint">Atur email masuk dan kelas binaan (1 wali kelas per kelas).</small>
      </div>
      <a class="btn btn-sm m-back m-only" href="<?= site_url('admin/guru') ?>"><?= ic('arrow_l') ?> Kembali</a>
    </div>
    <div class="panel-b">
      <?= form_open('admin/guru_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $g ? (int) $g->id : 0 ?>">
        <div class="field"><label for="gnama">Nama Lengkap</label>
          <div class="input"><input id="gnama" name="nama" value="<?= html_escape($g->nama ?? '') ?>" placeholder="Contoh: Bu Nur Aisyah" required data-pesan="Isi nama lengkap guru"></div>
        </div>
        <div class="field"><label for="gemail">Email Login</label>
          <div class="input"><input id="gemail" name="email" type="email" value="<?= html_escape($g->email ?? '') ?>" placeholder="guru@binauliman.sch.id" required data-pesan="Isi email dengan format yang benar"></div>
        </div>
        <div class="field"><label for="ghp">No. HP / WhatsApp (Opsional)</label>
          <div class="input"><input id="ghp" name="no_hp" value="<?= html_escape($g->no_hp ?? '') ?>" placeholder="Contoh: 081234567890"></div>
        </div>
        <div class="grid-2" style="gap:10px">
          <div class="field"><label for="gjk">Jenis Kelamin</label>
            <div class="input">
              <select id="gjk" name="jenis_kelamin">
                <option value="P" <?= ($g && $g->jenis_kelamin === 'P') || ! $g ? 'selected' : '' ?>>Perempuan</option>
                <option value="L" <?= ($g && $g->jenis_kelamin === 'L') ? 'selected' : '' ?>>Laki-laki</option>
              </select>
            </div>
          </div>
          <div class="field"><label for="gperan">Peran</label>
            <div class="input">
              <select id="gperan" name="peran">
                <option value="wali" <?= ! $g || ($g->peran ?? NULL) !== 'pendamping' ? 'selected' : '' ?>>Wali Kelas</option>
                <option value="pendamping" <?= $g && ($g->peran ?? NULL) === 'pendamping' ? 'selected' : '' ?>>Guru Pendamping</option>
              </select>
            </div>
          </div>
        </div>
        <div class="field"><label for="gkelas">Kelas Penugasan</label>
          <div class="input">
            <select id="gkelas" name="kelas_id">
              <option value="">Belum ditugaskan ke kelas tertentu</option>
              <?php foreach ($kelas_list as $k):
                $suf = array();
                if ( ! empty($k->wali_guru_id) && ( ! $g || (int) $k->wali_guru_id !== (int) $g->id)) $suf[] = 'Wali: ' . html_escape($k->wali_nama);
                if ( ! empty($k->pendamping_nama)) $suf[] = 'Pendamping: ' . html_escape($k->pendamping_nama);
                if (empty($suf)) $suf[] = (int) $k->jml_anak . ' siswa';
                $terpilih = $g && ((int) $g->kelas_id === (int) $k->id || (int) $g->kelas_pendamping_id === (int) $k->id);
              ?>
              <option value="<?= $k->id ?>" <?= $terpilih ? 'selected' : '' ?>>
                <?= html_escape($k->nama) ?> (<?= implode(', ', $suf) ?>)
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="field"><label for="gpwd"><?= $g ? 'Kata Sandi Baru (Kosongkan jika tetap)' : 'Kata Sandi Awal' ?></label>
          <div class="input">
            <input id="gpwd" name="password" type="password" <?= $g ? '' : 'required' ?> minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter" data-pesan="Isi kata sandi minimal 6 karakter">
            <button type="button" class="eye" aria-label="Tampilkan kata sandi">
              <svg class="i-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/><line x1="4" y1="4" x2="20" y2="20"/></svg>
              <svg class="i-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/></svg>
            </button>
          </div>
        </div>
        <div class="hrow dok-form-act">
          <button class="btn" type="submit"><?= ic('save') ?> <?= $g ? 'Simpan' : 'Buat Akun' ?></button>
          <a class="btn btn-sm btn-ghost" href="<?= site_url('admin/guru') ?>">Batal</a>
        </div>
      <?= form_close() ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Wewenang Guru</h3><small class="hint">Batasan akses antarmenu</small></div></div>
    <div class="panel-b">
      <ul class="list">
        <li><span class="nico"><?= ic('shield') ?></span><div class="n"><b>Fokus Kelas Binaan</b><small>Hanya mengakses siswa, presensi, izin, nilai, dan hafalan kelasnya.</small></div></li>
        <li><span class="nico"><?= ic('clipboard') ?></span><div class="n"><b>Izin &amp; Sakit</b><small>Laporan izin dari orang tua langsung masuk dan tercatat di presensi.</small></div></li>
        <li><span class="nico"><?= ic('award') ?></span><div class="n"><b>Penilaian &amp; Rapor</b><small>Mengisi perkembangan 6 aspek, hafalan, dan mencetak rapor semester.</small></div></li>
        <li><span class="nico"><?= ic('lock') ?></span><div class="n"><b>Data Induk Terkunci</b><small>Penambahan siswa, NIK, mutasi kelas, dan pengaturan dikelola Admin.</small></div></li>
      </ul>
    </div>
  </div>
</div>
