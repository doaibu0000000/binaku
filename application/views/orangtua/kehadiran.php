<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Kehadiran Anak per Bulan (Orang Tua).
 * Data: $anak_list, $anak, $bulan, $nama_bulan, $rekap, $riwayat
 */
$status_map = array('hadir' => 'g', 'sakit' => 'y', 'izin' => 'b', 'alpa' => 'r');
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
  $bulan_opsi = bulan_opsi($bulan, $nama_bulan);
  $persen_cls = hadir_badge_cls($rekap['total'] > 0 ? $rekap['persen_hadir'] : NULL, 75);
  $st_ortu = array(
    array('Hadir',            (int) $rekap['hadir'], 'g'),
    array('Sakit',            (int) $rekap['sakit'], 'y'),
    array('Izin',             (int) $rekap['izin'],  'b'),
    array('Alpa',             (int) $rekap['alpa'],  'r'),
  );
?>
<div class="panel m-clean">
  <div class="panel-h wrap m-stack">
    <div>
      <h3>Rekap Kehadiran</h3>
      <small class="hint"><?= html_escape($anak->nama) ?> &middot; <?= html_escape($nama_bulan) ?></small>
    </div>
    <div class="hrow lap-act">
      <form class="inline-form" method="get" action="<?= site_url('orangtua/kehadiran') ?>">
        <div class="input sm">
          <select name="bulan" data-autosubmit="1" aria-label="Pilih bulan">
            <?php foreach ($bulan_opsi as $ym => $lbl): ?>
            <option value="<?= html_escape($ym) ?>" <?= $bulan === $ym ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
      <span class="badge <?= $persen_cls ?>"><?= $rekap['total'] > 0 ? (int) $rekap['persen_hadir'] . '% Hadir' : 'Belum ada' ?></span>
      <a class="btn btn-sm" href="<?= site_url('orangtua/izin') ?>"><?= ic('send') ?> Kirim Izin</a>
    </div>
  </div>
  <div class="panel-b">
    <div class="absbreak">
      <?php foreach ($st_ortu as $so): ?>
        <span class="badge <?= $so[1] > 0 ? $so[2] : 'n' ?>"><?= $so[0] ?>: <?= $so[1] ?> hari</span>
      <?php endforeach; ?>
      <span class="badge n">Total Tercatat: <?= (int) $rekap['total'] ?> hari</span>
    </div>

    <?php if ( ! empty($riwayat)): ?>
    <div class="tabel-wrap" style="margin-top:14px">
      <table class="tabel t-card">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($riwayat as $r):
          $ket_def = $r->status === 'hadir' ? 'Hadir mengikuti kegiatan belajar' : 'Tanpa keterangan';
        ?>
          <tr>
            <td data-l="Tanggal"><b><?= tgl_id($r->tanggal) ?></b></td>
            <td data-l="Status"><span class="badge <?= $status_map[$r->status] ?>"><?= ucfirst(html_escape($r->status)) ?></span></td>
            <td data-l="Keterangan"><?= ! empty($r->keterangan) ? html_escape($r->keterangan) : '<span style="color:var(--muted)">' . $ket_def . '</span>' ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty" style="margin-top:14px"><?= ic('clock') ?><b>Belum ada catatan kehadiran</b>
      <small>Presensi dari Wali Kelas pada bulan <?= html_escape($nama_bulan) ?> akan tampil di sini.</small></div>
    <?php endif; ?>
  </div>
</div>
<?php else: ?>
<div class="panel"><div class="panel-b">
  <div class="empty"><?= ic('users') ?><b>Belum ada anak tertaut</b>
    <small>Tautkan anak melalui 16 digit NIK di menu Profil.</small></div>
</div></div>
<?php endif; ?>
