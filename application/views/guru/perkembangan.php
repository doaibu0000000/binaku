<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Perkembangan Anak 6 Aspek PAUD/TKQ (Khusus Kelas Wali):
 * 1) Grafik Perkembangan Mingguan & Bulanan per Anak + 6 Aspek
 * 2) Penilaian Bintang Seluruh Anak + Catatan Singkat untuk Orang Tua
 * 3) Riwayat Observasi Anak Terpilih
 *
 * Data: $guru, $kelas, $anak_list, $anak, $faspek, $tanggal, $mode_aspek,
 *       $penilaian_harian, $aspek_ringkasan, $rata_total,
 *       $grafik_mingguan, $grafik_bulanan, $riwayat
 */
$aspek_list = aspek_opsi();
$aspek_tampil = $mode_aspek !== '' ? array($mode_aspek => $aspek_list[$mode_aspek]) : $aspek_list;
$aspek_warna = array(
	'nam'      => 'var(--brand)',
	'fisik'    => 'var(--blue)',
	'kognitif' => 'var(--violet)',
	'bahasa'   => 'var(--gold-vivid)',
	'sosem'    => 'var(--teal)',
	'seni'     => 'var(--rose)',
);
?>
<form class="perk-toolbar" method="get" action="<?= site_url('guru/perkembangan') ?>">
  <input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">
  <?php if ($mode_aspek !== ''): ?>
    <input type="hidden" name="mode_aspek" value="<?= html_escape($mode_aspek) ?>">
  <?php endif; ?>
  <div class="input sm">
    <select name="anak_id" data-autosubmit="1" aria-label="Pilih murid">
      <option value="">Pilih murid kelas...</option>
      <?php foreach ($anak_list as $a): ?>
      <option value="<?= $a->id ?>" <?= $anak && (int) $anak->id === (int) $a->id ? 'selected' : '' ?> data-sub="NIK: <?= html_escape($a->nik) ?>">
        <?= html_escape($a->nama) ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="input sm">
    <select name="aspek" data-autosubmit="1" aria-label="Filter aspek riwayat">
      <option value="">Semua Aspek</option>
      <?php foreach ($aspek_list as $kode => $lbl): ?>
      <option value="<?= $kode ?>" <?= $faspek === $kode ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>

<?php if ($anak): ?>
  <?php $this->load->view('partials/perkembangan_grafik', array(
    'anak'            => $anak,
    'aspek_ringkasan' => $aspek_ringkasan,
    'rata_total'      => $rata_total,
    'grafik_mingguan' => $grafik_mingguan,
    'grafik_bulanan'  => $grafik_bulanan,
    'faspek'          => $faspek,
    'rapor_url'       => site_url('guru/rapor/' . $anak->id),
    'anchor_input'    => 'form-penilaian-kelas',
    'tampil_kelas'    => FALSE,
  )); ?>
<?php else: ?>
  <div class="panel">
    <div class="panel-b">
      <div class="empty"><?= ic('trend') ?><b>Belum ada murid aktif di kelas Anda</b>
        <small>Data murid dikelola oleh Admin Lembaga.</small></div>
    </div>
  </div>
<?php endif; ?>

<!-- Input Penilaian Bintang Seluruh Anak + Catatan Singkat untuk Orang Tua -->
<div class="panel m-clean m-split" id="form-penilaian-kelas" style="margin-top:16px">
  <div class="panel-h wrap m-stack">
    <div>
      <h3>Penilaian Bintang Kelas</h3>
      <small class="hint"><?= tgl_id($tanggal) ?></small>
    </div>
    <form class="hrow perk-batch-filter" method="get" action="<?= site_url('guru/perkembangan') ?>">
      <?php if ($anak): ?><input type="hidden" name="anak_id" value="<?= (int) $anak->id ?>"><?php endif; ?>
      <?php if ($faspek !== ''): ?><input type="hidden" name="aspek" value="<?= html_escape($faspek) ?>"><?php endif; ?>
      <div class="input sm"><input type="date" name="tanggal" value="<?= html_escape($tanggal) ?>" data-autosubmit="1" aria-label="Tanggal penilaian"></div>
      <div class="input sm">
        <select name="mode_aspek" data-autosubmit="1" aria-label="Pilih aspek yang dinilai">
          <option value="">Semua Aspek</option>
          <?php foreach ($aspek_list as $kode => $lbl): ?>
          <option value="<?= $kode ?>" <?= $mode_aspek === $kode ? 'selected' : '' ?>>Hanya <?= html_escape($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if ($tanggal !== date('Y-m-d')): ?>
        <a class="btn btn-sm btn-soft" href="<?= site_url('guru/perkembangan' . ($anak ? '?anak_id=' . $anak->id : '')) ?>">Hari Ini</a>
      <?php endif; ?>
    </form>
  </div>
  <div class="panel-b">

    <?php if ( ! $kelas): ?>
      <div class="empty"><?= ic('alert') ?><b>Belum ditugaskan ke kelas</b>
        <small>Minta Admin menugaskan akun Anda ke kelas terlebih dahulu.</small></div>
    <?php elseif (empty($anak_list)): ?>
      <div class="empty"><?= ic('users') ?><b>Belum ada murid aktif di Kelas <?= html_escape($kelas->nama) ?></b>
        <small>Penambahan atau mutasi peserta didik dikelola oleh Admin.</small></div>
    <?php else: ?>
      <?= form_open('guru/perkembangan_simpan_kelas', array('data-ajax' => '1', 'class' => 'perk-batch-form')) ?>
        <?= csrf_field() ?>
        <input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">
        <input type="hidden" name="anak_id" value="<?= $anak ? (int) $anak->id : 0 ?>">

        <div class="perk-batch-list">
          <?php foreach ($anak_list as $a):
            $isi = isset($penilaian_harian[(int) $a->id]) ? $penilaian_harian[(int) $a->id] : array('bintang' => array(), 'catatan' => '');
            $jml_terisi = 0;
            foreach ($aspek_tampil as $kode_c => $lbl_c)
            {
              if ( ! empty($isi['bintang'][$kode_c])) $jml_terisi++;
            }
          ?>
          <div class="perk-child-card" data-perk-child>
            <div class="perk-child-head">
              <div class="cell-n">
                <span class="av av-<?= ($a->id % 6) ?>"><?= html_escape(initials($a->nama)) ?></span>
                <div>
                  <b><?= html_escape($a->nama) ?></b>
                </div>
              </div>
              <span class="badge <?= $jml_terisi > 0 ? 'g' : 'n' ?>" data-perk-count>
                <?= $jml_terisi ?>/<?= count($aspek_tampil) ?> aspek
              </span>
            </div>

            <div class="perk-aspek-grid<?= count($aspek_tampil) === 1 ? ' single' : '' ?>">
              <?php foreach ($aspek_tampil as $kode => $lbl):
                $nilai = isset($isi['bintang'][$kode]) ? (int) $isi['bintang'][$kode] : 0;
                $hid_id = 'pb-' . $a->id . '-' . $kode;
              ?>
              <div class="perk-aspek-item">
                <span class="perk-aspek-lbl">
                  <i class="perk-dot" style="background:<?= $aspek_warna[$kode] ?>"></i>
                  <span><?= html_escape($lbl) ?></span>
                </span>
                <div class="perk-star-ctrl">
                  <div class="bintang-input sm" data-target="#<?= $hid_id ?>" role="radiogroup" aria-label="Bintang <?= html_escape($lbl) ?> untuk <?= html_escape($a->nama) ?>">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <button type="button" class="bintang <?= $i <= $nilai ? 'on' : '' ?>" data-v="<?= $i ?>" aria-label="<?= $i ?> bintang"><?= ic('star') ?></button>
                    <?php endfor; ?>
                    <input type="hidden" id="<?= $hid_id ?>" name="bintang[<?= (int) $a->id ?>][<?= $kode ?>]" value="<?= $nilai ?>">
                  </div>
                  <button type="button" class="perk-star-clear" data-clear="#<?= $hid_id ?>" title="Hapus pilihan bintang" aria-label="Hapus bintang" <?= $nilai > 0 ? '' : 'hidden' ?>><?= ic('x') ?></button>
                </div>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="perk-child-note">
              <div class="input sm">
                <input type="text"
                       name="catatan[<?= (int) $a->id ?>]"
                       value="<?= html_escape($isi['catatan']) ?>"
                       maxlength="500"
                       placeholder="Catatan untuk orang tua (opsional)">
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="save-bar perk-save-bar">
          <button class="btn" type="submit"><?= ic('checkc') ?> Simpan Penilaian Kelas</button>
        </div>
      <?= form_close() ?>
    <?php endif; ?>
  </div>
</div>

<?php if ($anak):
  $urutan_aspek = array_flip(array_keys($aspek_list));
  $riwayat_grup = array();
  foreach ($riwayat as $r)
  {
    $tgl_k = $r->tanggal;
    if ( ! isset($riwayat_grup[$tgl_k])) $riwayat_grup[$tgl_k] = array();
    $riwayat_grup[$tgl_k][] = $r;
  }
  foreach ($riwayat_grup as $tgl_k => $items_g)
  {
    usort($items_g, function ($a, $b) use ($urutan_aspek) {
      $pa = isset($urutan_aspek[$a->aspek ?? 'nam']) ? $urutan_aspek[$a->aspek ?? 'nam'] : 99;
      $pb = isset($urutan_aspek[$b->aspek ?? 'nam']) ? $urutan_aspek[$b->aspek ?? 'nam'] : 99;
      if ($pa !== $pb) return $pa - $pb;
      return (int) $b->id - (int) $a->id;
    });
    $riwayat_grup[$tgl_k] = $items_g;
  }
  $batas_awal = 4;
  $jml_grup = count($riwayat_grup);
?>
<div class="panel m-clean m-split" style="margin-top:16px">
  <div class="panel-h wrap">
    <div>
      <h3>Riwayat Catatan <?= html_escape($anak->nama) ?></h3>
      <small class="hint"><?= count($riwayat) ?> catatan<?= $faspek ? ' &middot; ' . html_escape(aspek_label($faspek)) : '' ?></small>
    </div>
  </div>
  <div class="panel-b">
    <?php if ( ! empty($riwayat_grup)): ?>
    <div class="perk-log" data-perk-hist data-batas="<?= $batas_awal ?>">
      <?php $idx_grup = 0; foreach ($riwayat_grup as $tgl_r => $items_r):
        $idx_grup++;
        $sum_b = 0;
        $catatan_unik = array();
        $stimulasi_unik = array();
        foreach ($items_r as $ir)
        {
          $sum_b += (int) $ir->bintang;
          $ct = trim((string) ($ir->catatan ?? ''));
          if ($ct !== '' && ! in_array($ct, $catatan_unik, TRUE)) $catatan_unik[] = $ct;
          $st = trim((string) ($ir->perlu_diperbaiki ?? ''));
          if ($st !== '' && ! in_array($st, $stimulasi_unik, TRUE)) $stimulasi_unik[] = $st;
        }
        $rata_h = round($sum_b / count($items_r), 1);
        list($pk_h, $pl_h, $pcls_h) = predikat_bintang($rata_h);
        $node_clr = $rata_h >= 3 ? 'var(--brand)' : 'var(--gold)';
      ?>
      <div class="perk-log-row"<?= $idx_grup > $batas_awal ? ' hidden' : '' ?>>
        <div class="perk-log-rail" aria-hidden="true">
          <span class="perk-log-node" style="background:<?= $node_clr ?>"></span>
        </div>
        <div class="perk-log-body">
          <div class="perk-log-head">
            <div class="perk-log-tgl">
              <b><?= tgl_id($tgl_r) ?></b>
              <small><?= count($items_r) ?> aspek</small>
            </div>
            <div class="perk-log-meta">
              <span class="perk-log-avg"><?= $rata_h ?> ★</span>
              <span class="badge <?= $pcls_h ?>" title="<?= html_escape($pl_h) ?>"><?= html_escape($pk_h) ?></span>
            </div>
          </div>

          <div class="perk-log-chips">
            <?php foreach ($items_r as $r):
              $asp = $r->aspek ?? 'nam';
              $asp_clr = isset($aspek_warna[$asp]) ? $aspek_warna[$asp] : 'var(--brand)';
              $keg_teks = trim((string) $r->kegiatan);
              $is_default_keg = ($keg_teks === '' || $keg_teks === 'Observasi Harian');
            ?>
            <span class="perk-chip">
              <i class="perk-dot" style="background:<?= $asp_clr ?>"></i>
              <span class="perk-chip-lbl"><?= html_escape(aspek_label($asp)) ?><?= $is_default_keg ? '' : ' (' . html_escape($keg_teks) . ')' ?></span>
              <b class="perk-chip-val"><?= (int) $r->bintang ?>★</b>
              <a class="perk-chip-del" href="<?= site_url('guru/perkembangan_hapus/' . $r->id) ?>"
                 data-confirm="Hapus catatan penilaian ini?" data-confirm-text="Penilaian <?= html_escape(aspek_label($asp)) ?> pada <?= tgl_pendek($r->tanggal) ?> akan dihapus dari riwayat &amp; grafik."
                 data-confirm-ya="Ya, hapus" title="Hapus" aria-label="Hapus penilaian <?= html_escape(aspek_label($asp)) ?>"><?= ic('trash') ?></a>
            </span>
            <?php endforeach; ?>
          </div>

          <?php if ( ! empty($catatan_unik) || ! empty($stimulasi_unik)): ?>
          <div class="perk-log-notes">
            <?php foreach ($catatan_unik as $ct): ?>
              <p><?= html_escape($ct) ?></p>
            <?php endforeach; ?>
            <?php foreach ($stimulasi_unik as $st): ?>
              <p class="stim">Stimulasi: <?= html_escape($st) ?></p>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if ($jml_grup > $batas_awal): ?>
      <button type="button" class="btn btn-soft btn-sm perk-hist-more" data-perk-more="<?= $jml_grup - $batas_awal ?>">
        Lihat <?= $jml_grup - $batas_awal ?> tanggal lainnya
      </button>
    <?php endif; ?>
    <?php else: ?>
    <div class="empty"><?= ic('trend') ?><b>Belum ada catatan penilaian</b>
      <small>Penilaian bintang yang Anda simpan langsung masuk ke grafik perkembangan, Rapor Semester, dan portal Orang Tua.</small></div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>
