<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Kepegawaian: Presensi Guru. Data: $tanggal, $bulan, $nama_bulan, $harian, $rekap_bulanan */
$opsi_st = array('hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa');
$ada_belum = FALSE;
foreach ($harian as $gh)
{
	if (empty($gh->status)) { $ada_belum = TRUE; break; }
}
?>
<div class="panel m-clean" style="margin-bottom:16px">
  <div class="panel-h wrap m-stack">
    <div>
      <h3>Presensi Harian Guru</h3>
      <small class="hint"><?= html_escape(tgl_id($tanggal)) ?></small>
    </div>
    <form method="get" action="<?= site_url('admin/absensi_guru') ?>" class="hrow">
      <div class="input sm" style="flex:1;min-width:0"><input type="date" name="tanggal" value="<?= html_escape($tanggal) ?>"></div>
      <button class="btn btn-sm btn-soft" type="submit">Tampilkan</button>
    </form>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($harian)): ?>
    <?= form_open('admin/absensi_guru_simpan', array('data-ajax' => '1')) ?>
      <?= csrf_field() ?>
      <input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">
      <div class="tabel-wrap">
        <table class="tabel t-card t-presensi">
          <thead>
            <tr>
              <th>Nama Pengajar</th>
              <th>Kelas</th>
              <th>Waktu Presensi</th>
              <th>Status Kehadiran</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($harian as $g):
            $sudah = ! empty($g->status);
          ?>
          <tr>
            <td class="t-id">
              <div class="cell-n">
                <b><?= html_escape($g->nama) ?></b>
                <?php if ( ! $sudah): ?><small class="t-sub">Belum presensi</small><?php endif; ?>
              </div>
            </td>
            <td data-l="Kelas"><?= $g->kelas_nama ? '<span class="badge b">' . (($g->peran ?? NULL) === 'pendamping' ? 'Pendamping: ' : 'Wali: ') . html_escape($g->kelas_nama) . '</span>' : '<span class="badge n">Tanpa kelas</span>' ?></td>
            <td data-l="Waktu Presensi" class="mono<?= $g->waktu_masuk ? '' : ' d-only' ?>"><?= $g->waktu_masuk ? substr($g->waktu_masuk, 0, 5) . ' WIB' : '' ?></td>
            <td data-l="Status" class="t-full">
              <?php if ($sudah): ?>
                <div class="hrow" style="gap:6px">
                  <?= status_absen_badge($g->status) ?>
                  <span class="badge n" title="Presensi guru hanya 1 kali sehari dan tidak dapat diubah"><?= ic('lock') ?> Terkunci</span>
                </div>
              <?php else: ?>
                <div class="stbtns">
                  <?php foreach ($opsi_st as $k => $lbl): ?>
                  <label class="<?= $k ?>">
                    <input type="radio" name="status[<?= (int) $g->guru_id ?>]" value="<?= $k ?>">
                    <?= $lbl ?>
                  </label>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </td>
            <td data-l="Keterangan" class="t-full">
              <?php if ($sudah): ?>
                <span style="color:<?= ! empty($g->catatan) ? 'var(--text)' : 'var(--muted)' ?>"><?= ! empty($g->catatan) ? html_escape($g->catatan) : '-' ?></span>
              <?php else: ?>
                <div class="input">
                  <input name="catatan[<?= (int) $g->guru_id ?>]" value="" placeholder="Catatan tugas / sakit (opsional)">
                </div>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php if ($ada_belum): ?>
      <div class="save-bar">
        <button class="btn" type="submit"><?= ic('save') ?> Simpan Presensi</button>
      </div>
      <?php else: ?>
      <div class="note-strip">
        <?= ic('lock') ?>
        <span>Seluruh guru pada tanggal ini sudah tercatat presensinya. Presensi hanya dapat diisi 1 kali per hari dan tidak dapat diubah lagi.</span>
      </div>
      <?php endif; ?>
    <?= form_close() ?>
    <?php else: ?>
    <div class="empty"><?= ic('user') ?><b>Belum Ada Guru Aktif</b>
      <small>Tambahkan data guru terlebih dahulu pada menu Data Guru.</small></div>
    <?php endif; ?>
  </div>
</div>

<div class="panel m-clean m-split">
  <div class="panel-h">
    <div>
      <h3>Rekap Kehadiran</h3>
      <small class="hint"><?= html_escape($nama_bulan) ?></small>
    </div>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($rekap_bulanan)): ?>
    <div class="tabel-wrap d-only">
      <table class="tabel">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Hadir</th>
            <th>Sakit</th>
            <th>Izin</th>
            <th>Alpa</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rekap_bulanan as $rg): ?>
        <tr>
          <td class="t-id"><b><?= html_escape($rg->nama) ?></b></td>
          <td><?= html_escape($rg->kelas_nama ?: '-') ?></td>
          <td><span class="badge <?= (int) $rg->hadir > 0 ? 'g' : 'n' ?>"><?= (int) $rg->hadir ?></span></td>
          <td><?= (int) $rg->sakit ?></td>
          <td><?= (int) $rg->izin ?></td>
          <td><?= (int) $rg->alpa ?></td>
          <td class="mono"><b><?= (int) $rg->total ?> hari</b></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="m-rep-card m-only">
      <?php foreach ($rekap_bulanan as $rg):
        $st_rg = array(
          array('Hadir', (int) $rg->hadir, 'H'),
          array('Sakit', (int) $rg->sakit, 'S'),
          array('Izin',  (int) $rg->izin,  'I'),
          array('Alpa',  (int) $rg->alpa,  'A'),
        );
      ?>
      <div class="m-rep-item">
        <div class="m-rep-top">
          <div>
            <b><?= html_escape($rg->nama) ?></b>
            <small><?= $rg->kelas_nama ? (($rg->peran ?? NULL) === 'pendamping' ? 'Pendamping ' : 'Wali ') . html_escape($rg->kelas_nama) : 'Tanpa kelas' ?></small>
          </div>
          <span class="badge n m-badge-xs"><?= (int) $rg->total ?> hari</span>
        </div>
        <div class="m-rep-chips">
          <?php foreach ($st_rg as $sr): ?>
            <span class="chip<?= $sr[1] > 0 ? ' ' . $sr[2] : '' ?>"><?= $sr[0] . ' ' . $sr[1] ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty"><?= ic('user') ?><b>Belum ada rekap kehadiran guru</b>
      <small>Data presensi pengajar pada bulan ini akan tampil di sini.</small></div>
    <?php endif; ?>
  </div>
</div>
