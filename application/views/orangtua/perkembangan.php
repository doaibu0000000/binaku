<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Perkembangan Anak (Grafik Mingguan & Bulanan + Catatan Guru) - Orang Tua.
 * Data: $anak_list, $anak, $faspek, $aspek_ringkasan, $rata_total,
 *       $grafik_mingguan, $grafik_bulanan, $riwayat
 */
$aspek_list = aspek_opsi();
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

<?php if ($anak): ?>
<?php $this->load->view('partials/perkembangan_grafik', array(
  'anak'            => $anak,
  'aspek_ringkasan' => $aspek_ringkasan,
  'rata_total'      => $rata_total,
  'grafik_mingguan' => $grafik_mingguan,
  'grafik_bulanan'  => $grafik_bulanan,
  'faspek'          => $faspek,
  'rapor_url'       => site_url('orangtua/rapor/' . $anak->id),
  'tampil_kelas'    => TRUE,
)); ?>

<div class="panel" style="margin-top:16px">
  <div class="panel-h wrap">
    <div>
      <h3>Catatan Guru</h3>
      <small class="hint"><?= count($riwayat) ?> catatan dari Wali Kelas<?= $faspek ? ' &middot; ' . html_escape(aspek_label($faspek)) : '' ?></small>
    </div>
    <form method="get" action="<?= site_url('orangtua/perkembangan') ?>" class="hrow">
      <div class="input sm">
        <select name="aspek" data-autosubmit="1" aria-label="Filter aspek">
          <option value="">Semua Aspek</option>
          <?php foreach ($aspek_list as $kode => $lbl): ?>
          <option value="<?= $kode ?>" <?= $faspek === $kode ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($riwayat)): ?>
    <ul class="list">
      <?php foreach ($riwayat as $p):
        $keg_teks = trim((string) $p->kegiatan);
        $is_default_keg = ($keg_teks === '' || $keg_teks === 'Observasi Harian');
      ?>
      <li style="align-items:flex-start">
        <span class="nico"><?= ic('trend') ?></span>
        <div class="n">
          <b>
            <?= $is_default_keg ? aspek_badge($p->aspek ?? 'nam') : html_escape($keg_teks) . ' ' . aspek_badge($p->aspek ?? 'nam') ?>
          </b>
          <small class="meta-catatan"><?= tgl_id($p->tanggal) ?><?= ! empty($p->guru_nama) ? ' &middot; ' . html_escape($p->guru_nama) : '' ?></small>
          <?php if ( ! empty($p->catatan)): ?>
            <small style="margin-top:8px;display:block"><b>Catatan Guru:</b> <?= html_escape($p->catatan) ?></small>
          <?php endif; ?>
          <?php if ( ! empty($p->perlu_diperbaiki)): ?>
            <small style="color:var(--gold);margin-top:6px;display:block"><b>Latihan di Rumah:</b> <?= html_escape($p->perlu_diperbaiki) ?></small>
          <?php endif; ?>
        </div>
        <div class="aksi" style="flex-shrink:0">
          <?= starsHtml($p->bintang) ?>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="empty"><?= ic('trend') ?><b>Belum ada catatan perkembangan<?= $faspek ? ' pada aspek ini' : '' ?></b>
      <small>Wali Kelas akan mencatat bintang dan catatan perkembangan Ananda secara berkala.</small></div>
    <?php endif; ?>
  </div>
</div>
<?php else: ?>
<div class="panel"><div class="panel-b">
  <div class="empty"><?= ic('users') ?><b>Belum ada anak tertaut</b>
    <small>Tautkan anak lewat NIK 16 digit di menu Profil.</small></div>
</div></div>
<?php endif; ?>
