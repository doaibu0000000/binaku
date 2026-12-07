<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pengaturan institusi Admin: identitas lembaga, kepala sekolah, tahun ajaran, & tema. Data: $info */
?>
<div class="set-grid stretch prof-grid">
  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Identitas Lembaga</h3><small class="hint">Tampil di rapor, laporan, &amp; beranda</small></div></div>
    <div class="panel-b">
      <?= form_open('admin/info_sekolah_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <div class="field"><label for="inm">Nama Sekolah</label>
          <div class="input"><input id="inm" name="nama_sekolah" value="<?= html_escape($info['nama_sekolah'] ?? 'TKQ Binaul Iman') ?>" required></div>
        </div>
        <div class="field"><label for="ikep">Kepala Sekolah</label>
          <div class="input"><input id="ikep" name="kepala_sekolah" value="<?= html_escape($info['kepala_sekolah'] ?? '') ?>" placeholder="Contoh: Ustadzah Hj. Siti Maryam, S.Pd.I"></div>
        </div>
        <div class="grid-2" style="gap:10px">
          <div class="field"><label for="ita">Tahun Ajaran</label>
            <div class="input"><input id="ita" name="tahun_ajaran" value="<?= html_escape($info['tahun_ajaran'] ?? '2026/2027') ?>" placeholder="Contoh: 2026/2027"></div>
          </div>
          <div class="field"><label for="ismt">Semester</label>
            <div class="input">
              <select id="ismt" name="semester">
                <option value="Ganjil" <?= (($info['semester'] ?? 'Ganjil') === 'Ganjil') ? 'selected' : '' ?>>Ganjil (Semester I)</option>
                <option value="Genap" <?= (($info['semester'] ?? '') === 'Genap') ? 'selected' : '' ?>>Genap (Semester II)</option>
              </select>
            </div>
          </div>
        </div>
        <div class="field"><label for="ial">Alamat</label>
          <div class="input"><input id="ial" name="alamat" value="<?= html_escape($info['alamat'] ?? '') ?>"></div>
        </div>
        <div class="grid-2" style="gap:10px">
          <div class="field"><label for="iem">Email Resmi</label>
            <div class="input"><input id="iem" name="email" type="email" value="<?= html_escape($info['email'] ?? '') ?>"></div>
          </div>
          <div class="field"><label for="itp">Telepon / WhatsApp</label>
            <div class="input"><input id="itp" name="telepon" value="<?= html_escape($info['telepon'] ?? '') ?>"></div>
          </div>
        </div>
        <div class="field"><label for="ijm">Jam Layanan</label>
          <div class="input"><input id="ijm" name="jam_operasional" value="<?= html_escape($info['jam_operasional'] ?? '') ?>" placeholder="Contoh: Senin - Jumat, 07.30 - 11.30 WIB"></div>
        </div>
        <button class="btn prof-submit" type="submit"><?= ic('save') ?> Simpan Pengaturan</button>
      <?= form_close() ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Tampilan Aplikasi</h3><small class="hint">Tema layar perangkat ini</small></div></div>
    <div class="panel-b">
      <div class="field"><label>Mode Tema</label>
        <div class="seg wide">
          <button type="button" data-m="light"><?= ic('sun') ?> Terang</button>
          <button type="button" data-m="dark"><?= ic('moon') ?> Gelap</button>
          <button type="button" data-m="system"><?= ic('monitor') ?> Sistem</button>
        </div>
      </div>
      <div class="note-strip" style="margin-top:14px">
        <?= ic('shield') ?>
        <span>Identitas lembaga hanya dikelola Admin dan otomatis berlaku pada dokumen cetak.</span>
      </div>
    </div>
  </div>
</div>
