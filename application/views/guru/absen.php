<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Presensi Pribadi Guru (Wali Kelas).
 * Data: $guru, $absen_hari_ini, $riwayat, $rekap
 */
$sudah = (bool) $absen_hari_ini;
$status_map = array('hadir' => 'g', 'sakit' => 'y', 'izin' => 'b', 'alpa' => 'r');
?>
<div class="set-grid stretch">
  <div class="panel m-clean">
    <div class="panel-h">
      <div>
        <h3>Presensi Hari Ini</h3>
        <small class="hint">Diisi 1 kali dalam sehari</small>
      </div>
      <?php if ($sudah): ?><span class="badge <?= $status_map[$absen_hari_ini->status] ?>"><?= html_escape(ucfirst($absen_hari_ini->status)) ?></span><?php endif; ?>
    </div>
    <div class="panel-b">
      <?php if ($sudah): ?>
        <div class="alert-banner" style="margin-bottom:12px">
          <?= ic('checkc') ?>
          <div class="n">
            <b>Sudah tercatat (<?= html_escape(ucfirst($absen_hari_ini->status)) ?>)</b>
            <small>
              Pukul <?= substr((string) $absen_hari_ini->created_at, 11, 5) ?> WIB
              <?= ! empty($absen_hari_ini->keterangan) ? ' · ' . html_escape($absen_hari_ini->keterangan) : '' ?>
            </small>
          </div>
        </div>
        <div class="note-strip">
          <?= ic('lock') ?>
          <span>Presensi harian hanya dapat diisi 1 kali dalam sehari dan tidak dapat diubah lagi.</span>
        </div>
      <?php else: ?>
        <?= form_open('guru/absen_simpan', array('data-ajax' => '1')) ?>
          <?= csrf_field() ?>
          <div class="field"><label>Status Kehadiran</label>
            <div class="seg wide" data-target="#absenStatus" role="group" aria-label="Status kehadiran">
              <button type="button" class="pilih-status on" data-v="hadir">Hadir</button>
              <button type="button" class="pilih-status" data-v="sakit">Sakit</button>
              <button type="button" class="pilih-status" data-v="izin">Izin</button>
              <button type="button" class="pilih-status" data-v="alpa">Alpa</button>
            </div>
            <input type="hidden" id="absenStatus" name="status" value="hadir">
          </div>
          <div class="field"><label for="ket">Keterangan (Opsional)</label>
            <div class="input"><input id="ket" name="keterangan" value="" placeholder="Contoh: Piket pagi / Pelatihan"></div>
          </div>
          <button class="btn absen-submit" type="submit"><?= ic('checkc') ?> Simpan Presensi</button>
        <?= form_close() ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel m-clean">
    <div class="panel-h"><div><h3>Rekap Bulan Ini</h3><small class="hint"><?= bulan_id(date('Y-m')) ?></small></div></div>
    <div class="panel-b">
      <?php $persen_saya = (int) $rekap['total'] > 0 ? (int) round($rekap['hadir'] / $rekap['total'] * 100) : NULL; ?>
      <div class="absen-bar-wrap">
        <div class="absen-summary">
          <div>
            <b class="absen-big"><?= (int) $rekap['hadir'] ?><span>/<?= (int) $rekap['total'] ?> hari</span></b>
            <small>Hari hadir tercatat</small>
          </div>
          <span class="badge <?= $persen_saya !== NULL ? 'g' : 'n' ?>"><?= $persen_saya !== NULL ? $persen_saya . '% hadir' : 'Belum ada' ?></span>
        </div>
        <div class="pbar"><i style="width:<?= $persen_saya !== NULL ? $persen_saya : 0 ?>%"></i></div>
        <!-- Sel tanpa data tampil netral: warna status hanya menyala saat angkanya ada (pola panel beranda) -->
        <div class="absen-Grid">
          <div class="absen-cell <?= (int) $rekap['hadir'] > 0 ? 'g' : 'z' ?>"><b><?= (int) $rekap['hadir'] ?></b><small>Hadir</small></div>
          <div class="absen-cell <?= (int) $rekap['sakit'] > 0 ? 'y' : 'z' ?>"><b><?= (int) $rekap['sakit'] ?></b><small>Sakit</small></div>
          <div class="absen-cell <?= (int) $rekap['izin'] > 0 ? 'b' : 'z' ?>"><b><?= (int) $rekap['izin'] ?></b><small>Izin</small></div>
          <div class="absen-cell <?= (int) $rekap['alpa'] > 0 ? 'r' : 'z' ?>"><b><?= (int) $rekap['alpa'] ?></b><small>Alpa</small></div>
        </div>
      </div>
      <p class="absen-foot">Otomatis tersinkron ke laporan Admin.</p>
    </div>
  </div>
</div>

<div class="panel m-clean" style="margin-top:16px">
  <div class="panel-h"><div><h3>Riwayat Kehadiran</h3><small class="hint">30 hari terakhir</small></div></div>
  <div class="panel-b">
    <?php if ( ! empty($riwayat)): ?>
    <ul class="list">
      <?php foreach ($riwayat as $r):
        $ket_default = $r->status === 'hadir' ? 'Hadir sesuai jadwal' : 'Tanpa keterangan';
      ?>
      <li>
        <span class="nico"><?= ic('clock') ?></span>
        <div class="n"><b><?= tgl_id($r->tanggal) ?></b>
          <small><?= $r->keterangan ? html_escape($r->keterangan) : $ket_default ?></small></div>
        <span class="badge <?= $status_map[$r->status] ?>"><?= html_escape(ucfirst($r->status)) ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="empty"><?= ic('clock') ?><b>Belum ada catatan</b>
      <small>Riwayat kehadiran harian akan muncul di sini.</small></div>
    <?php endif; ?>
  </div>
</div>
