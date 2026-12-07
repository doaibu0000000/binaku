<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Form tambah/edit peserta didik. Data: $anak (NULL utk tambah), $kelas_list, $ortu_list */
$a = $anak;
?>
<div class="set-grid stretch">
  <div class="panel m-clean">
    <div class="panel-h no-title">
      <div>
        <small class="hint">NIK 16 digit dipakai orang tua untuk menautkan akun anak.</small>
      </div>
      <a class="btn btn-sm m-back m-only" href="<?= site_url('admin/anak') ?>"><?= ic('arrow_l') ?> Kembali</a>
    </div>
    <div class="panel-b">
      <?= form_open('admin/anak_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $a ? (int) $a->id : 0 ?>">
        <div class="field"><label for="anik">NIK (16 Digit)</label>
          <div class="input"><input id="anik" name="nik" maxlength="16" pattern="\d{16}" inputmode="numeric" placeholder="Contoh: 3213012011200001" value="<?= html_escape($a->nik ?? '') ?>" required data-pesan="Isi NIK anak tepat 16 digit angka"></div>
        </div>
        <div class="field"><label for="anama">Nama Lengkap</label>
          <div class="input"><input id="anama" name="nama" value="<?= html_escape($a->nama ?? '') ?>" placeholder="Sesuai akta kelahiran" required data-pesan="Isi nama lengkap anak"></div>
        </div>
        <div class="grid-2" style="gap:10px">
          <div class="field"><label for="ajk">Jenis Kelamin</label>
            <div class="input">
              <select id="ajk" name="jenis_kelamin">
                <option value="L" <?= ! $a || $a->jenis_kelamin === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= $a && $a->jenis_kelamin === 'P' ? 'selected' : '' ?>>Perempuan</option>
              </select>
            </div>
          </div>
          <div class="field"><label for="atgl">Tanggal Lahir</label>
            <div class="input"><input id="atgl" name="tanggal_lahir" type="date" value="<?= html_escape($a->tanggal_lahir ?? '') ?>" required data-pesan="Pilih tanggal lahir anak"></div>
          </div>
        </div>
        <div class="field"><label for="aalamat">Alamat (Opsional)</label>
          <div class="input"><input id="aalamat" name="alamat" value="<?= html_escape($a->alamat ?? '') ?>" placeholder="Contoh: Jl. Raya Subang No. 12"></div>
        </div>
        <div class="grid-2" style="gap:10px">
          <div class="field"><label for="ake">Anak ke- (Opsional)</label>
            <div class="input"><input id="ake" name="anak_ke" type="number" min="1" max="15" value="<?= html_escape($a->anak_ke ?? '') ?>" placeholder="1"></div>
          </div>
          <div class="field"><label for="athn">Tahun Ajaran</label>
            <div class="input"><input id="athn" name="tahun_masuk" type="text" maxlength="9" pattern="\d{4}/\d{4}" placeholder="Contoh: 2026/2027" value="<?= html_escape($a->tahun_masuk ?? (date('Y') . '/' . (date('Y') + 1))) ?>" data-pesan="Isi tahun ajaran dengan format 2026/2027"></div>
          </div>
        </div>
        <div class="grid-2" style="gap:10px">
          <div class="field"><label for="akelas">Kelas</label>
            <div class="input">
              <select id="akelas" name="kelas_id" required data-pesan="Pilih kelas untuk anak ini">
                <?php foreach ($kelas_list as $k): ?>
                <option value="<?= $k->id ?>" <?= $a && (int) $a->kelas_id === (int) $k->id ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="field"><label for="astatus">Status</label>
            <div class="input">
              <select id="astatus" name="status">
                <option value="aktif" <?= ! $a || $a->status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="lulus" <?= $a && $a->status === 'lulus' ? 'selected' : '' ?>>Lulus</option>
                <option value="keluar" <?= $a && $a->status === 'keluar' ? 'selected' : '' ?>>Keluar / Mutasi</option>
              </select>
            </div>
          </div>
        </div>
        <div class="field"><label for="aortu">Tautan Akun Orang Tua (Opsional)</label>
          <div class="input">
            <select id="aortu" name="ortu_user_id">
              <option value="0">Belum tertaut (daftar mandiri via NIK)</option>
              <?php foreach ($ortu_list as $o): ?>
              <option value="<?= $o->id ?>" <?= ($a && (int) $a->ortu_user_id === (int) $o->id) ? 'selected' : '' ?> data-sub="<?= html_escape($o->email) ?>"><?= html_escape($o->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="hrow dok-form-act">
          <button class="btn" type="submit"><?= ic('save') ?> <?= $a ? 'Simpan' : 'Daftarkan' ?></button>
          <a class="btn btn-sm btn-ghost" href="<?= site_url('admin/anak') ?>">Batal</a>
        </div>
      <?= form_close() ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Alur Tautan NIK</h3><small class="hint">Penghubung akun orang tua</small></div></div>
    <div class="panel-b">
      <ul class="list">
        <li><span class="nico"><?= ic('clipboard') ?></span><div class="n"><b>1. Daftarkan oleh Admin</b><small>Masukkan biodata anak, NIK 16 digit, dan kelasnya.</small></div></li>
        <li><span class="nico"><?= ic('user') ?></span><div class="n"><b>2. Registrasi Orang Tua</b><small>Orang tua memasukkan NIK saat mendaftar dan langsung terverifikasi.</small></div></li>
        <li><span class="nico"><?= ic('heart') ?></span><div class="n"><b>3. Multi-Anak (Kakak-Adik)</b><small>Satu akun orang tua dapat memantau lebih dari satu anak.</small></div></li>
      </ul>
    </div>
  </div>
</div>
