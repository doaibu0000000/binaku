<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Kehadiran harian khusus murid kelas wali.
 * Data: $guru, $kelas, $tanggal, $baris, $izin_map
 */
$tercatat = 0;
$jml_hadir = $jml_sakit = $jml_izin = $jml_alpa = 0;
$ada_belum = FALSE;
foreach ($baris as $b)
{
	if ($b->absen_status)
	{
		$tercatat++;
		if ($b->absen_status === 'hadir') $jml_hadir++;
		elseif ($b->absen_status === 'sakit') $jml_sakit++;
		elseif ($b->absen_status === 'izin') $jml_izin++;
		elseif ($b->absen_status === 'alpa') $jml_alpa++;
	}
	else
	{
		$ada_belum = TRUE;
	}
}
?>

<div class="panel m-clean">
  <div class="panel-h wrap<?= $tercatat > 0 ? ' m-stack' : '' ?>">
    <div>
      <h3>Presensi Harian</h3>
      <small class="hint"><?= tgl_id($tanggal) ?></small>
    </div>
    <div class="hrow">
      <?php $badge_cls = $tercatat === 0 ? 'n' : ($tercatat === count($baris) ? 'g' : 'y'); ?>
      <span class="badge <?= $badge_cls ?>"><?= $tercatat ?>/<?= count($baris) ?> tercatat</span>
      <?php if ($tercatat > 0): ?>
        <span class="badge g">Hadir: <?= $jml_hadir ?></span>
        <span class="badge y">Sakit: <?= $jml_sakit ?></span>
        <span class="badge b">Izin: <?= $jml_izin ?></span>
        <span class="badge r">Alpa: <?= $jml_alpa ?></span>
      <?php endif; ?>
    </div>
  </div>
  <div class="panel-b">
    <div class="kehadiran-bar">
      <form class="hrow" method="get" action="<?= site_url('guru/kehadiran') ?>">
        <div class="input sm"><input type="date" name="tanggal" value="<?= html_escape($tanggal) ?>" data-autosubmit="1" aria-label="Pilih tanggal kehadiran"></div>
        <?php if ($tanggal !== date('Y-m-d')): ?>
          <a class="btn btn-sm btn-soft" href="<?= site_url('guru/kehadiran') ?>">Hari Ini</a>
        <?php endif; ?>
      </form>
      <?php if ($kelas && ! empty($baris) && $ada_belum): ?>
        <button class="btn btn-sm btn-soft" type="button" id="semuaHadir"><?= ic('check') ?> Semua Hadir</button>
      <?php endif; ?>
    </div>

    <?php if ( ! $kelas): ?>
    <div class="empty"><?= ic('alert') ?><b>Belum ada kelas</b>
      <small>Minta Admin menugaskan akun Anda ke kelas.</small></div>
    <?php elseif (empty($baris)): ?>
    <div class="empty"><?= ic('users') ?><b>Belum ada murid aktif di Kelas <?= html_escape($kelas->nama) ?></b>
      <small>Penambahan atau mutasi peserta didik dikelola oleh Admin.</small></div>
    <?php else: ?>
    <?= form_open('guru/kehadiran_simpan', array('data-ajax' => '1')) ?>
      <?= csrf_field() ?>
      <input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">
      <div class="tabel-wrap">
        <table class="tabel t-card kehadiran-tabel">
          <thead>
            <tr>
              <th>Murid</th>
              <th>Status</th>
              <th>Catatan</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($baris as $b):
            $iz = isset($izin_map[(int) $b->id]) ? $izin_map[(int) $b->id] : NULL;
            $sudah = ! empty($b->absen_status);
          ?>
          <tr>
            <td class="t-id">
              <div class="cell-n">
                <span class="av av-<?= ($b->id % 6) ?>"><?= html_escape(initials($b->nama)) ?></span>
                <div>
                  <b><?= html_escape($b->nama) ?></b>
                  <?php if ($iz): ?>
                    <div style="margin-top:4px">
                      <span class="badge <?= $iz->jenis === 'sakit' ? 'y' : 'b' ?>">
                        Izin Ortu: <?= ucfirst(html_escape($iz->jenis)) ?>
                      </span>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </td>
            <td data-l="Status" class="t-full">
              <?php if ($sudah): ?>
                <div class="hrow" style="gap:6px">
                  <?= status_absen_badge($b->absen_status) ?>
                  <span class="badge n" title="Presensi anak hanya 1 kali sehari dan tidak dapat diubah"><?= ic('lock') ?> Terkunci</span>
                </div>
              <?php else: ?>
                <div class="stbtns">
                  <?php foreach (array('hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa') as $st => $lbl): ?>
                  <label class="<?= $st ?>">
                    <input type="radio" name="status[<?= $b->id ?>]" value="<?= $st ?>">
                    <?= $lbl ?>
                  </label>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </td>
            <td data-l="Catatan" class="t-full<?= ($sudah && empty($b->absen_keterangan)) ? ' d-only' : '' ?>">
              <?php if ($sudah): ?>
                <span style="color:<?= ! empty($b->absen_keterangan) ? 'var(--text)' : 'var(--muted)' ?>"><?= ! empty($b->absen_keterangan) ? html_escape($b->absen_keterangan) : '-' ?></span>
              <?php else: ?>
                <div class="input sm">
                  <input type="text" name="keterangan[<?= $b->id ?>]"
                         value="<?= html_escape($iz ? $iz->alasan : '') ?>"
                         placeholder="Catatan (opsional)">
                </div>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php if ($ada_belum): ?>
      <div class="save-bar kehadiran-save-bar">
        <button class="btn" type="submit"><?= ic('checkc') ?> Simpan Kehadiran</button>
      </div>
      <?php else: ?>
      <div class="note-strip">
        <?= ic('lock') ?>
        <span>Seluruh murid pada tanggal ini sudah tercatat kehadirannya. Presensi anak hanya dapat diisi 1 kali per hari dan tidak dapat diubah lagi.</span>
      </div>
      <?php endif; ?>
    <?= form_close() ?>
    <?php endif; ?>
  </div>
</div>
