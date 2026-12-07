<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Hafalan, Doa, Hadits & Iqra (Portal Orang Tua - Pantau Progres).
 * Data: $anak_list, $anak, $fkategori, $hafalan_list, $jml_lancar, $jml_total
 */
$kat_opsi = hafalan_kategori_opsi();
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
<div class="panel m-clean">
  <div class="panel-h wrap m-stack">
    <div>
      <h3>Daftar Hafalan</h3>
      <small class="hint"><?= (int) $jml_lancar ?> / <?= (int) $jml_total ?> lancar &middot; <?= html_escape($anak->nama) ?></small>
    </div>
    <form class="hrow" method="get" action="<?= site_url('orangtua/hafalan') ?>">
      <div class="input sm">
        <select name="kategori" data-autosubmit="1" aria-label="Filter kategori hafalan">
          <option value="">Semua Kategori</option>
          <?php foreach ($kat_opsi as $k => $lbl): ?>
          <option value="<?= $k ?>" <?= $fkategori === $k ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($hafalan_list)): ?>
    <ul class="list judul-wrap haf-list">
      <?php foreach ($hafalan_list as $h):
        list($stcls, $stlbl) = hafalan_label($h->status);
        list($kcls, $klbl) = hafalan_kategori_label($h->kategori ?? 'surat');
      ?>
      <li class="haf-item">
        <div class="haf-top">
          <span class="nico"><?= ic('book') ?></span>
          <div class="n">
            <b><?= html_escape($h->judul) ?></b>
            <small class="haf-kat"><?= html_escape($klbl) ?></small>
          </div>
          <span class="aksi haf-aksi">
            <span class="badge <?= $h->status === 'lancar' ? 'g' : ($h->status === 'belum_lancar' ? 'r' : 'y') ?>"><?= html_escape($stlbl) ?></span>
          </span>
        </div>
        <?php if ( ! empty($h->catatan) || ! empty($h->target_murojaah)): ?>
        <div class="haf-notes">
          <?php if ( ! empty($h->catatan)): ?>
            <small class="haf-note"><?= html_escape($h->catatan) ?></small>
          <?php endif; ?>
          <?php if ( ! empty($h->target_murojaah)): ?>
            <small class="haf-target">Target: <?= html_escape($h->target_murojaah) ?></small>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="empty"><?= ic('book') ?><b>Belum ada materi hafalan<?= $fkategori ? ' pada kategori ini' : '' ?></b>
      <small>Materi surat pendek, doa harian, hadits, dan Iqra akan ditambahkan Wali Kelas.</small></div>
    <?php endif; ?>
  </div>
</div>
<?php else: ?>
<div class="panel"><div class="panel-b">
  <div class="empty"><?= ic('users') ?><b>Belum ada anak tertaut</b>
    <small>Tautkan anak lewat NIK 16 digit di menu Profil.</small></div>
</div></div>
<?php endif; ?>
