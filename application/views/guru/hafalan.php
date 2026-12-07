<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Hafalan, Doa & Target Murojaah Rumah (Khusus Kelas Wali).
 * Data: $guru, $kelas, $anak_list, $anak, $fkategori, $hafalan_list
 */
$kat_opsi = hafalan_kategori_opsi();
$opsi_status = array('lancar' => 'Lancar', 'proses' => 'Sedang Dipelajari', 'belum_lancar' => 'Belum Lancar');
?>
<form class="perk-toolbar" method="get" action="<?= site_url('guru/hafalan') ?>">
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
    <select name="kategori" data-autosubmit="1" aria-label="Filter kategori hafalan">
      <option value="">Semua Kategori</option>
      <?php foreach ($kat_opsi as $k => $lbl): ?>
      <option value="<?= $k ?>" <?= $fkategori === $k ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>

<?php if ($anak): ?>
<div class="set-grid stretch haf-grid">
  <div class="panel m-clean">
    <div class="panel-h wrap">
      <div>
        <h3>Tambah Materi Hafalan</h3>
        <small class="hint"><?= html_escape($anak->nama) ?></small>
      </div>
    </div>
    <div class="panel-b">
      <?= form_open('guru/hafalan_simpan', array('data-ajax' => '1')) ?>
        <?= csrf_field() ?>
        <input type="hidden" name="anak_id" value="<?= (int) $anak->id ?>">
        <div class="form-grid">
          <div class="field">
            <label for="hkat">Kategori Materi</label>
            <div class="input">
              <select id="hkat" name="kategori">
                <?php foreach ($kat_opsi as $k => $lbl): ?>
                <option value="<?= $k ?>" <?= $fkategori === $k ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="field">
            <label for="hst">Status Hafalan</label>
            <div class="input">
              <select id="hst" name="status">
                <!-- Label sama dengan yang tampil di portal Orang Tua: satu istilah satu makna -->
                <option value="proses">Sedang Dipelajari</option>
                <option value="lancar">Lancar</option>
                <option value="belum_lancar">Belum Lancar</option>
              </select>
            </div>
          </div>
        </div>
        <div class="field">
          <label for="hjud">Judul Materi</label>
          <div class="input">
            <input id="hjud" name="judul" required data-pesan="Isi nama materi hafalan, mis. QS. Al-Ma'un" placeholder="Contoh: QS. Al-Ma'un / Doa">
          </div>
        </div>
        <div class="field">
          <label for="htarget">Target Latihan di Rumah</label>
          <div class="input">
            <input id="htarget" name="target_murojaah" placeholder="Contoh: Ulangi bakda Maghrib">
          </div>
        </div>
        <div class="field">
          <label for="hcat">Catatan Tajwid / Makhraj (Opsional)</label>
          <div class="input">
            <input id="hcat" name="catatan" placeholder="Contoh: Mad &amp; dengung ayat 4">
          </div>
        </div>
        <button class="btn" type="submit"><?= ic('checkc') ?> Simpan Materi Hafalan</button>
      <?= form_close() ?>
    </div>
  </div>

  <div class="panel m-clean haf-panel-list">
    <div class="panel-h wrap">
      <div>
        <h3>Daftar Hafalan</h3>
        <small class="hint"><?= count($hafalan_list) ?> materi &middot; <?= html_escape($anak->nama) ?></small>
      </div>
    </div>
    <div class="panel-b">
      <?php if ( ! empty($hafalan_list)): ?>
      <ul class="list judul-wrap haf-list">
        <?php foreach ($hafalan_list as $h):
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
              <?= form_open('guru/hafalan_status/' . $h->id, array('class' => 'inline-form')) ?>
                <?= csrf_field() ?>
                <select name="status" class="status-sel" data-status-ajax="1" title="Ubah status hafalan">
                  <?php foreach ($opsi_status as $val => $lbl): ?>
                  <option value="<?= $val ?>" <?= $h->status === $val ? 'selected' : '' ?>><?= html_escape($lbl) ?></option>
                  <?php endforeach; ?>
                </select>
              <?= form_close() ?>
              <a class="ibtn sm ibtn-danger" href="<?= site_url('guru/hafalan_hapus/' . $h->id) ?>"
                 data-confirm="Hapus materi hafalan ini?" data-confirm-text="&quot;<?= html_escape($h->judul) ?>&quot; akan dihapus dari daftar &amp; portal orang tua."
                 data-confirm-ya="Ya, hapus" title="Hapus"><?= ic('trash') ?></a>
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
      <div class="empty"><?= ic('book') ?><b>Belum ada materi hafalan</b>
        <small>Tambahkan surat pendek, doa harian, hadits, atau progres Iqra untuk <?= html_escape($anak->nama) ?>.</small></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php else: ?>
<div class="panel">
  <div class="panel-b">
    <div class="empty"><?= ic('book') ?><b>Pilih murid terlebih dahulu</b>
      <small>Hafalan dan target murojaah rumah dikelola untuk murid kelas Anda.</small></div>
  </div>
</div>
<?php endif; ?>
