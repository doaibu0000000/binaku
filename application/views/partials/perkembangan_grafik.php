<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Partial: Grafik Perkembangan Anak (Mingguan & Bulanan) + 6 Aspek PAUD/TKQ.
 * Dipakai bersama di role Guru (guru/perkembangan) dan Orang Tua (orangtua/perkembangan).
 * Butuh: $anak, $aspek_ringkasan, $rata_total, $grafik_mingguan, $grafik_bulanan
 * Opsional: $faspek, $rapor_url, $anchor_input, $tampil_kelas
 */
$tampil_kelas = isset($tampil_kelas) ? (bool) $tampil_kelas : TRUE;
$aspek_list = aspek_opsi();
$aspek_warna = array(
	'nam'      => array('css' => 'var(--brand)',      'hex' => '#136841'),
	'fisik'    => array('css' => 'var(--blue)',       'hex' => '#2758c4'),
	'kognitif' => array('css' => 'var(--violet)',     'hex' => '#6a41d1'),
	'bahasa'   => array('css' => 'var(--gold-vivid)', 'hex' => '#e0a52a'),
	'sosem'    => array('css' => 'var(--teal)',       'hex' => '#0b6e66'),
	'seni'     => array('css' => 'var(--rose)',       'hex' => '#a83e4b'),
);
list($pred_tot_kode, $pred_tot_lbl, $pred_tot_cls) = predikat_bintang($rata_total ?? NULL);
$chart_payload = array(
	'mingguan' => $grafik_mingguan ?? array(),
	'bulanan'  => $grafik_bulanan ?? array(),
	'aspek'    => array_map(function ($kode, $lbl) use ($aspek_warna) {
		return array(
			'kode'  => $kode,
			'label' => $lbl,
			'warna' => $aspek_warna[$kode]['css'],
		);
	}, array_keys($aspek_list), array_values($aspek_list)),
	'awalAspek' => ! empty($faspek) ? $faspek : '',
);
?>
<div class="panel perk-chart-card" data-perk-chart>
  <script type="application/json" class="perk-data"><?= json_encode($chart_payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
  <div class="panel-h wrap">
    <div>
      <h3>Grafik Perkembangan: <?= html_escape($anak->nama) ?></h3>
      <small class="hint">
        <?php if ($tampil_kelas && ! empty($anak->kelas_nama)): ?>Kelas <?= html_escape($anak->kelas_nama) ?> &middot; <?php endif; ?>
        <?php if ($rata_total !== NULL): ?>
          Rata-rata <?= $rata_total ?> ★ <span class="badge <?= $pred_tot_cls ?>" style="vertical-align:middle"><?= html_escape($pred_tot_kode) ?></span>
        <?php else: ?>
          Belum ada penilaian bintang
        <?php endif; ?>
      </small>
    </div>
    <div class="hrow">
      <div class="seg perk-mode-seg" role="group" aria-label="Tampilan grafik mingguan atau bulanan">
        <button type="button" class="on" data-perk-mode="mingguan">Per Minggu</button>
        <button type="button" data-perk-mode="bulanan">Per Bulan</button>
      </div>
      <?php if ( ! empty($anchor_input)): ?>
        <a class="btn btn-sm btn-soft" href="#<?= html_escape($anchor_input) ?>"><?= ic('star') ?> Nilai Kelas</a>
      <?php endif; ?>
      <?php if ( ! empty($rapor_url)): ?>
        <a class="btn btn-sm" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= $rapor_url ?>">
          <?= ic('printer') ?> Cetak Rapor
        </a>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel-b">
    <div class="perk-chart-grid">
      <!-- Kolom kiri: 6 aspek bernomor (1-6) beserta skor rata-rata & klik sorot garis -->
      <div class="perk-legend">
        <div class="perk-leg-head">
          <span>6 Aspek Perkembangan</span>
          <button type="button" class="perk-reset-aspek" hidden>Semua Garis</button>
        </div>
        <div class="perk-leg-list">
          <?php $no_a = 1; foreach ($aspek_list as $kode => $lbl):
            $ar = isset($aspek_ringkasan[$kode]) ? $aspek_ringkasan[$kode] : array('rata' => NULL, 'jumlah' => 0);
            list($pk, $pl, $pcls) = predikat_bintang($ar['rata']);
            $w = $aspek_warna[$kode]['css'];
          ?>
          <button type="button" class="perk-leg-item<?= (! empty($faspek) && $faspek === $kode) ? ' on' : '' ?>" data-perk-aspek="<?= html_escape($kode) ?>">
            <span class="perk-leg-no"><?= $no_a++ ?></span>
            <span class="perk-leg-dot" style="background:<?= $w ?>"></span>
            <span class="perk-leg-txt">
              <b><?= html_escape($lbl) ?></b>
              <small><?= $ar['rata'] !== NULL ? $ar['rata'] . ' ★ · ' . (int) $ar['jumlah'] . ' catatan' : 'Belum dinilai' ?></small>
            </span>
            <span class="badge <?= $pcls ?>" title="<?= html_escape($pl) ?>"><?= html_escape($pk) ?></span>
          </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Kolom kanan: Area grafik garis SVG responsif + tooltip interaktif -->
      <div class="perk-stage">
        <div class="perk-stage-head">
          <b class="perk-periode-lbl">8 Minggu Terakhir</b>
        </div>
        <div class="perk-svg-wrap">
          <svg class="perk-svg" viewBox="0 0 640 290" role="img" aria-label="Grafik garis perkembangan anak per minggu dan per bulan"></svg>
          <div class="perk-tooltip" hidden></div>
          <div class="perk-empty-msg" hidden>
            <?= ic('trend') ?>
            <b>Belum ada data penilaian pada rentang ini</b>
            <small class="perk-empty-sub">Penilaian bintang yang disimpan guru akan membentuk grafik mingguan dan bulanan secara otomatis.</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
