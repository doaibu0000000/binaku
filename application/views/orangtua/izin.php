<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Pengajuan Izin & Sakit Anak oleh Orang Tua ke Wali Kelas.
 * Data: $anak_list, $anak, $izin_list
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

<?php if ($anak):
  $hari_ini = isset($hari_ini) ? $hari_ini : date('Y-m-d');
  $izin_hari_ini = isset($izin_hari_ini) ? $izin_hari_ini : NULL;
  $absen_hari_ini = isset($absen_hari_ini) ? $absen_hari_ini : NULL;
  $sudah_hari_ini = (bool) ($izin_hari_ini || $absen_hari_ini);
  $status_hari_ini = $izin_hari_ini ? $izin_hari_ini->jenis : ($absen_hari_ini ? $absen_hari_ini->status : NULL);
  $status_map = array('hadir' => 'g', 'sakit' => 'y', 'izin' => 'b', 'alpa' => 'r');
?>
<div class="set-grid stretch prof-grid">
  <div class="panel m-clean">
    <div class="panel-h">
      <div>
        <h3>Kirim Izin / Sakit</h3>
        <small class="hint"><?= html_escape($anak->nama) ?> &middot; Dikirim 1 kali dalam sehari</small>
      </div>
      <?php if ($sudah_hari_ini && isset($status_map[$status_hari_ini])): ?>
        <span class="badge <?= $status_map[$status_hari_ini] ?>"><?= html_escape(ucfirst($status_hari_ini)) ?></span>
      <?php endif; ?>
    </div>
    <div class="panel-b">
      <?php if ($sudah_hari_ini): ?>
        <div class="alert-banner" style="margin-bottom:12px">
          <?= ic('checkc') ?>
          <div class="n">
            <?php if ($izin_hari_ini): ?>
              <b>Izin hari ini sudah terkirim (<?= html_escape(ucfirst($izin_hari_ini->jenis)) ?>)</b>
              <small><?= tgl_id($hari_ini) ?> &middot; <?= html_escape($izin_hari_ini->alasan) ?></small>
            <?php else: ?>
              <b>Kehadiran hari ini sudah tercatat (<?= html_escape(ucfirst($absen_hari_ini->status)) ?>)</b>
              <small><?= tgl_id($hari_ini) ?><?= ! empty($absen_hari_ini->keterangan) ? ' · ' . html_escape($absen_hari_ini->keterangan) : ' · Sudah dicatat oleh Wali Kelas' ?></small>
            <?php endif; ?>
          </div>
        </div>
        <div class="note-strip">
          <?= ic('lock') ?>
          <span>Pemberitahuan izin/sakit hanya dapat dikirim 1 kali dalam sehari dan tidak dapat diubah lagi.</span>
        </div>
      <?php else: ?>
        <?= form_open('orangtua/izin_simpan', array('data-ajax' => '1')) ?>
          <?= csrf_field() ?>
          <input type="hidden" name="anak_id" value="<?= (int) $anak->id ?>">
          <div class="form-grid">
            <div class="field">
              <label for="itgl">Tanggal</label>
              <div class="input"><input id="itgl" name="tanggal" type="date" value="<?= html_escape($hari_ini) ?>" required></div>
            </div>
            <div class="field">
              <label for="ijenis">Jenis</label>
              <div class="input">
                <select id="ijenis" name="jenis" required>
                  <option value="sakit">Sakit</option>
                  <option value="izin">Izin Keperluan Keluarga</option>
                </select>
              </div>
            </div>
          </div>
          <div class="field">
            <label for="ialasan">Alasan / Keterangan</label>
            <div class="input area">
              <textarea id="ialasan" name="alasan" rows="3" required data-pesan="Isi alasan sakit atau izin anak" placeholder="Contoh: Ananda demam sejak semalam dan perlu istirahat"></textarea>
            </div>
            <small class="hint">Hanya dapat dikirim 1 kali per hari. Pemberitahuan langsung masuk ke Wali Kelas dan otomatis tercatat pada presensi.</small>
          </div>
          <button class="btn absen-submit" type="submit"><?= ic('send') ?> Kirim Pemberitahuan</button>
        <?= form_close() ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h">
      <div>
        <h3>Riwayat Izin</h3>
        <small class="hint"><?= count($izin_list) ?> catatan &middot; <?= html_escape($anak->nama) ?></small>
      </div>
    </div>
    <div class="panel-b">
      <?php if ( ! empty($izin_list)): ?>
      <ul class="list">
        <?php foreach ($izin_list as $iz): ?>
        <li style="align-items:flex-start">
          <span class="nico"><?= ic('inbox') ?></span>
          <div class="n">
            <b><?= tgl_id($iz->tanggal) ?></b>
            <small><?= html_escape($iz->alasan) ?></small>
            <?php if ( ! empty($iz->catatan_guru)): ?>
              <div class="murojaah-box" style="margin-top:6px">
                <b>Catatan Wali Kelas:</b>
                <div><?= html_escape($iz->catatan_guru) ?></div>
              </div>
            <?php endif; ?>
          </div>
          <span class="badge <?= $iz->jenis === 'sakit' ? 'y' : 'b' ?>"><?= ucfirst(html_escape($iz->jenis)) ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <div class="empty"><?= ic('inbox') ?><b>Belum ada pengajuan izin</b>
        <small>Gunakan formulir di samping bila Ananda berhalangan hadir.</small></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php else: ?>
<div class="panel"><div class="panel-b">
  <div class="empty"><?= ic('users') ?><b>Belum ada anak tertaut</b>
    <small>Tautkan anak melalui 16 digit NIK di menu Profil.</small></div>
</div></div>
<?php endif; ?>
