<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Beranda Orang Tua (Anak Aktif).
 * Data: $anak_list, $anak, $info, $rekap, $absen_hari_ini, $absen_terakhir,
 *       $aspek_ringkasan, $rata_bintang, $perkembangan, $hafalan_belum,
 *       $hafalan_lancar, $hafalan_total, $izin_terakhir, $kegiatan
 */
$jam_o = (int) date('G');
if ($jam_o >= 4 && $jam_o < 11)      { $salam_o = 'Selamat Pagi';  $ikon_o = 'sun_horizon'; }
elseif ($jam_o >= 11 && $jam_o < 15) { $salam_o = 'Selamat Siang'; $ikon_o = 'sun'; }
elseif ($jam_o >= 15 && $jam_o < 18) { $salam_o = 'Selamat Sore';  $ikon_o = 'sprout'; }
else                                 { $salam_o = 'Selamat Malam'; $ikon_o = 'moon_star'; }
$thn_o = ! empty($info['tahun_ajaran']) ? $info['tahun_ajaran'] : '2026/2027';
$smt_o = ! empty($info['semester']) ? $info['semester'] : 'Ganjil';
$status_map_o = array('hadir' => 'g', 'sakit' => 'y', 'izin' => 'b', 'alpa' => 'r');
?>

<!-- ======================================================================
     TAMPILAN MOBILE ORANG TUA (.m-beranda, struktur GoPay)
     ====================================================================== -->
<div class="m-only m-beranda">

  <section class="m-hero">
    <div class="m-hero-top">
      <div class="m-hero-greet">
        <small class="m-hero-time"><?= ic($ikon_o) ?> <?= $salam_o ?>, <?= html_escape($user['nama'] ?? 'Orang Tua') ?></small>
        <h2><?= $anak ? html_escape($anak->nama) : 'Portal Orang Tua' ?></h2>
      </div>
      <?php if ($anak): ?>
      <a class="m-presensi-cta" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('orangtua/rapor/' . $anak->id) ?>" style="min-height:36px;padding:0 11px;font-size:11.5px;border-radius:999px">
        <?= ic('printer') ?> <span>Rapor</span>
      </a>
      <?php endif; ?>
    </div>

    <?php if ($anak): ?>
    <div class="m-hero-presensi">
      <div class="m-presensi-head">
        <div>
          <span class="m-presensi-lbl">Kehadiran Bulan Ini &middot; Kelas <?= html_escape($anak->kelas_nama) ?></span>
          <div class="m-presensi-val">
            <b><?= (int) $rekap['persen_hadir'] ?>%</b>
            <span>(<?= (int) $rekap['hadir'] ?> hari hadir)</span>
          </div>
        </div>
        <a class="m-presensi-cta" href="<?= site_url('orangtua/izin') ?>">
          <?= ic('send') ?> <span>Kirim Izin</span>
        </a>
      </div>
      <div class="m-presensi-bar"><i style="width:<?= min(100, (int) $rekap['persen_hadir']) ?>%"></i></div>
      <div class="m-presensi-pills">
        <span><i class="dot g"></i>Hari ini: <b><?= $absen_hari_ini ? ucfirst(html_escape($absen_hari_ini->status)) : 'Belum tercatat' ?></b></span>
        <span><i class="dot y"></i>Hafalan: <b><?= (int) $hafalan_lancar ?>/<?= (int) $hafalan_total ?></b></span>
      </div>
    </div>
    <?php endif; ?>
  </section>

  <div class="m-sheet">
    <?php if (count($anak_list) > 1): ?>
    <div class="filterbar" style="margin-bottom:0">
      <?php foreach ($anak_list as $al): ?>
        <a class="btn btn-sm <?= ($anak && (int) $anak->id === (int) $al->id) ? '' : 'btn-soft' ?>"
           href="<?= site_url('orangtua/pilih_anak/' . $al->id) ?>">
          <?= html_escape($al->nama) ?> (<?= html_escape($al->kelas_nama) ?>)
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="m-qa-card">
      <a class="m-qa-btn" href="<?= site_url('orangtua/izin') ?>">
        <span class="qa-ico"><?= ic('send') ?></span>
        <span>Izin / Sakit</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('orangtua/kehadiran') ?>">
        <span class="qa-ico"><?= ic('clock') ?></span>
        <span>Kehadiran</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('orangtua/perkembangan') ?>">
        <span class="qa-ico"><?= ic('trend') ?></span>
        <span>6 Aspek</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('orangtua/hafalan') ?>">
        <span class="qa-ico"><?= ic('book') ?></span>
        <span>Hafalan</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('orangtua/dokumentasi') ?>">
        <span class="qa-ico"><?= ic('camera') ?></span>
        <span>Foto Kelas</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('orangtua/pengumuman') ?>">
        <span class="qa-ico"><?= ic('bell') ?></span>
        <span>Pengumuman</span>
      </a>
      <?php if ($anak): ?>
      <a class="m-qa-btn" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('orangtua/rapor/' . $anak->id) ?>">
        <span class="qa-ico"><?= ic('printer') ?></span>
        <span>Cetak Rapor</span>
      </a>
      <?php else: ?>
      <a class="m-qa-btn" href="<?= site_url('orangtua/profil') ?>">
        <span class="qa-ico"><?= ic('link') ?></span>
        <span>Tautkan Anak</span>
      </a>
      <?php endif; ?>
      <a class="m-qa-btn" href="<?= site_url('orangtua/profil') ?>">
        <span class="qa-ico"><?= ic('user') ?></span>
        <span>Profil &amp; Anak</span>
      </a>
    </div>

    <?php if ($anak):
      list($pred_kode_m) = predikat_bintang($rata_bintang);
    ?>
    <div class="m-kpi-strip">
      <a class="m-kpi-item" href="<?= site_url('orangtua/kehadiran') ?>">
        <span class="m-kpi-ico"><?= ic('checkc') ?></span>
        <b><?= (int) $rekap['persen_hadir'] ?>%</b>
        <span>Hadir</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('orangtua/izin') ?>">
        <span class="m-kpi-ico y"><?= ic('inbox') ?></span>
        <b><?= (int) $rekap['tidak_hadir'] ?></b>
        <span>Tak Hadir</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('orangtua/perkembangan') ?>">
        <span class="m-kpi-ico b"><?= ic('star') ?></span>
        <b><?= $rata_bintang !== NULL ? $rata_bintang . '★' : '-' ?></b>
        <span>Aspek <?= $rata_bintang !== NULL ? '(' . $pred_kode_m . ')' : '' ?></span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('orangtua/hafalan') ?>">
        <span class="m-kpi-ico v"><?= ic('book') ?></span>
        <b><?= (int) $hafalan_lancar ?>/<?= (int) $hafalan_total ?></b>
        <span>Hafalan</span>
      </a>
    </div>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Hafalan Sedang Dipelajari</h3>
        <a href="<?= site_url('orangtua/hafalan') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="m-card-box">
        <?php if ( ! empty($hafalan_belum)): ?>
        <ul class="m-clean-list">
          <?php foreach (array_slice($hafalan_belum, 0, 4) as $h):
            list($stcls, $stlbl) = hafalan_label($h->status);
          ?>
          <li>
            <span class="nico"><?= ic('book') ?></span>
            <div class="m-cl-body">
              <b><?= html_escape($h->judul) ?></b>
              <small><?= ! empty($h->target_murojaah) ? html_escape($h->target_murojaah) : html_escape($h->catatan ?: 'Latihan rutin di rumah') ?></small>
            </div>
            <span class="<?= $stcls ?>"><?= html_escape($stlbl) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="m-empty-mini">Semua materi hafalan Ananda sudah lancar!</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Observasi Terbaru</h3>
        <a href="<?= site_url('orangtua/perkembangan') ?>">Detail <?= ic('arrow_r') ?></a>
      </div>
      <div class="m-card-box">
        <?php if ( ! empty($perkembangan)): ?>
        <ul class="m-clean-list">
          <?php foreach (array_slice($perkembangan, 0, 4) as $p):
            $keg_m = trim((string) $p->kegiatan);
            $aspek_nm_m = aspek_label($p->aspek ?? 'nam');
          ?>
          <li>
            <span class="nico"><?= ic('trend') ?></span>
            <div class="m-cl-body">
              <b><?= html_escape(($keg_m !== '' && $keg_m !== 'Observasi Harian') ? $keg_m : $aspek_nm_m) ?></b>
              <small><?= aspek_inline($p->aspek ?? 'nam') ?> <span class="m-tgl-inline">&middot; <?= tgl_pendek($p->tanggal) ?></span></small>
            </div>
            <?= starsHtml($p->bintang) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="m-empty-mini">Belum ada catatan observasi terbaru.</div>
        <?php endif; ?>
      </div>
    </section>
    <?php else: ?>
    <a class="m-alert-pill" href="<?= site_url('orangtua/profil') ?>">
      <span class="m-alert-ico"><?= ic('link') ?></span>
      <div class="m-alert-body">
        <b>Belum ada data anak yang tertaut</b>
        <small>Masukkan 16 digit NIK anak di Profil untuk melihat perkembangan</small>
      </div>
      <span class="m-alert-chev"><?= ic('chev_r') ?></span>
    </a>
    <?php endif; ?>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Info &amp; Agenda Sekolah</h3>
        <a href="<?= site_url('orangtua/pengumuman') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="m-card-box">
        <?php if ( ! empty($kegiatan)): ?>
        <ul class="m-agenda-list">
          <?php foreach (array_slice($kegiatan, 0, 4) as $k):
            list($hari_k, $bln_k) = tgl_chip_parts($k->tanggal);
          ?>
          <li>
            <div class="m-tgl-box">
              <b><?= $hari_k ?></b>
              <small><?= $bln_k ?></small>
            </div>
            <div class="m-cl-body">
              <b><?= html_escape($k->judul) ?></b>
              <small><?= tgl_pendek($k->tanggal) ?></small>
            </div>
            <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="m-empty-mini">Belum ada pengumuman terbaru.</div>
        <?php endif; ?>
      </div>
    </section>
  </div><!-- /.m-sheet -->
</div><!-- /.m-beranda -->

<!-- ======================================================================
     TAMPILAN DESKTOP: hero emerald + 3 KPI + tiga baris panel sama tinggi
     ====================================================================== -->
<div class="d-only">

  <!-- Hero beranda orang tua: pola sama dengan admin & wali kelas (2026-11-16).
       Identitas anak aktif di baris kedua; dua aksi utama di kanan. -->
  <section class="d-hero">
    <div class="dh-greet">
      <h2><?= ic($ikon_o) ?> <?= $salam_o ?>, <?= html_escape($user['nama'] ?? 'Orang Tua') ?></h2>
      <p>
        <?= $anak ? 'Ananda ' . html_escape($anak->nama) . ' &middot; Kelas ' . html_escape($anak->kelas_nama) : 'Portal Orang Tua' ?>
        &middot; TA <?= html_escape($thn_o) ?> (<?= html_escape($smt_o) ?>)
      </p>
    </div>
    <?php if ($anak): ?>
    <div class="hrow">
      <a class="btn-hero" href="<?= site_url('orangtua/izin') ?>"><?= ic('send') ?> Ajukan Izin / Sakit</a>
      <a class="btn-hero ghost" data-cetak data-cetak-format="A4 &middot; Potret" target="_blank" rel="noopener" href="<?= site_url('orangtua/rapor/' . $anak->id) ?>"><?= ic('printer') ?> Cetak Rapor</a>
    </div>
    <?php endif; ?>
  </section>

  <?php if (count($anak_list) > 1 && $anak): ?>
  <div class="filterbar" style="margin-bottom:16px">
    <?php foreach ($anak_list as $al): ?>
      <a class="btn btn-sm <?= (int) $anak->id === (int) $al->id ? '' : 'btn-soft' ?>"
         href="<?= site_url('orangtua/pilih_anak/' . $al->id) ?>">
        <?= ic('users') ?> <?= html_escape($al->nama) ?> (<?= html_escape($al->kelas_nama) ?>)
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

<?php if ($anak):
  list($pred_kode, $pred_lbl, $pred_cls) = predikat_bintang($rata_bintang);
?>
  <!-- Tiga KPI orang tua: rekap bulan bukan kartu karena sudah menjadi isi
       panel Ringkasan Kehadiran (persen + rincian status + riwayat). -->
  <div class="stats three">
    <a class="stat stat-link" href="<?= site_url('orangtua/kehadiran') ?>">
      <div class="stat-ico"><?= ic('checkc') ?></div>
      <div class="stat-body">
        <small>Kehadiran Hari Ini</small>
        <b><?= $absen_hari_ini ? html_escape(ucfirst($absen_hari_ini->status)) : 'Belum tercatat' ?></b>
        <span class="stat-sub"><?= $absen_hari_ini ? 'Sudah dicatat guru' : 'Menunggu presensi kelas' ?></span>
      </div>
    </a>
    <a class="stat stat-link" href="<?= site_url('orangtua/perkembangan') ?>">
      <div class="stat-ico"><?= ic('trend') ?></div>
      <div class="stat-body">
        <small>Capaian 6 Aspek</small>
        <b><?= $rata_bintang !== NULL ? $rata_bintang . ' ★ (' . html_escape($pred_kode) . ')' : '-' ?></b>
        <span class="stat-sub"><?= $rata_bintang !== NULL ? 'Rata-rata observasi' : 'Belum ada observasi' ?></span>
      </div>
    </a>
    <a class="stat stat-link" href="<?= site_url('orangtua/hafalan') ?>">
      <div class="stat-ico"><?= ic('book') ?></div>
      <div class="stat-body">
        <small>Hafalan Lancar</small>
        <b><?= (int) $hafalan_total > 0 ? (int) $hafalan_lancar . ' / ' . (int) $hafalan_total : '-' ?></b>
        <span class="stat-sub"><?= (int) $hafalan_total > 0 ? 'Materi dikuasai' : 'Belum ada materi' ?></span>
      </div>
    </a>
  </div>

  <!-- Baris utama: kehadiran bulan ini sebagai fokus layar, capaian 6 aspek
       di sampingnya. Kedua panel sama tinggi (stretch). -->
  <div class="grid-2 stretch" style="margin-bottom:18px">

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Kehadiran Bulan Ini</h3>
          <small class="hint"><?= bulan_id(date('Y-m')) ?></small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('orangtua/kehadiran') ?>">Rekap Lengkap <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <div class="absen-bar-wrap">
          <div class="absen-summary">
            <div>
              <b class="absen-big"><?= (int) $rekap['persen_hadir'] ?><span>%</span></b>
              <small>Hadir bulan ini</small>
            </div>
            <?php if ($rekap['total'] > 0): ?>
              <span class="badge <?= $rekap['tidak_hadir'] > 0 ? 'y' : 'g' ?>"><?= (int) $rekap['tidak_hadir'] > 0 ? (int) $rekap['tidak_hadir'] . ' hari tidak hadir' : 'Tanpa ketidakhadiran' ?></span>
            <?php else: ?>
              <span class="badge n">Belum ada</span>
            <?php endif; ?>
          </div>
          <div class="pbar"><i style="width:<?= min(100, (int) $rekap['persen_hadir']) ?>%"></i></div>
          <!-- Sel tanpa data tampil netral: warna status hanya menyala saat angkanya ada -->
          <div class="absen-Grid">
            <div class="absen-cell <?= (int) $rekap['hadir'] > 0 ? 'g' : 'z' ?>"><b><?= (int) $rekap['hadir'] ?></b><small>Hadir</small></div>
            <div class="absen-cell <?= (int) $rekap['sakit'] > 0 ? 'y' : 'z' ?>"><b><?= (int) $rekap['sakit'] ?></b><small>Sakit</small></div>
            <div class="absen-cell <?= (int) $rekap['izin'] > 0 ? 'b' : 'z' ?>"><b><?= (int) $rekap['izin'] ?></b><small>Izin</small></div>
            <div class="absen-cell <?= (int) $rekap['alpa'] > 0 ? 'r' : 'z' ?>"><b><?= (int) $rekap['alpa'] ?></b><small>Alpa</small></div>
          </div>
        </div>

        <div class="sub-head">Kehadiran Terakhir</div>
        <?php if ( ! empty($absen_terakhir)): ?>
        <ul class="list compact">
          <?php foreach (array_slice($absen_terakhir, 0, 5) as $at): ?>
          <li>
            <span class="nico"><?= ic('clock') ?></span>
            <div class="n">
              <b><?= tgl_id($at->tanggal, FALSE) ?></b>
              <?php if ( ! empty($at->keterangan)): ?><small><?= html_escape($at->keterangan) ?></small><?php endif; ?>
            </div>
            <?= status_absen_badge($at->status) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('clock') ?><b>Belum ada catatan kehadiran</b>
          <small>Rekap tampil setelah wali kelas mengisi presensi kelas.</small></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Capaian 6 Aspek</h3>
          <small class="hint">Rata-rata observasi</small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('orangtua/perkembangan') ?>">Grafik &amp; Detail <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <!-- 2 kolom: panel ini setengah lebar, 3 kolom membuat badge predikat terpotong -->
        <div class="aspek-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));margin-bottom:0">
          <?php foreach ($aspek_ringkasan as $kode => $ar):
            list($pk, $pl, $pcls) = predikat_bintang($ar['rata']);
          ?>
          <a class="aspek-card" href="<?= site_url('orangtua/perkembangan?aspek=' . $kode) ?>" style="text-decoration:none;color:inherit">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
              <?= aspek_badge($kode) ?>
              <span class="badge <?= $pcls ?>" title="<?= html_escape($pl) ?>"><?= html_escape($pk) ?></span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:6px">
              <span><?= $ar['rata'] !== NULL ? 'Rata-rata ' . $ar['rata'] . ' ★' : 'Belum dinilai' ?></span>
              <small style="color:var(--muted);font-weight:600"><?= (int) $ar['jumlah'] ?> obs</small>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Baris kedua: pendampingan di rumah (murojaah) & kabar dari wali kelas -->
  <div class="grid-2 stretch">

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Hafalan &amp; Latihan</h3>
          <small class="hint">Materi yang sedang dipelajari</small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('orangtua/hafalan') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($hafalan_belum)): ?>
        <ul class="list compact">
          <?php foreach ($hafalan_belum as $h):
            list($stcls, $stlbl) = hafalan_label($h->status);
            list($kcls, $klbl) = hafalan_kategori_label($h->kategori ?? 'surat');
          ?>
          <li>
            <span class="nico"><?= ic('book') ?></span>
            <div class="n">
              <b><?= html_escape($h->judul) ?></b>
              <small><?= html_escape($klbl) ?></small>
              <?php if ( ! empty($h->target_murojaah)): ?>
                <small style="color:var(--brand);font-weight:700">Target: <?= html_escape($h->target_murojaah) ?></small>
              <?php endif; ?>
              <?php if ( ! empty($h->catatan)): ?>
                <small><?= html_escape($h->catatan) ?></small>
              <?php endif; ?>
            </div>
            <span class="<?= $stcls ?>"><?= html_escape($stlbl) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('checkc') ?><b>Semua hafalan sudah lancar!</b>
          <small>Pertahankan murojaah rutin bersama Ananda di rumah.</small></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Observasi Terbaru</h3>
          <small class="hint">Catatan guru kelas</small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('orangtua/perkembangan') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($perkembangan)): ?>
        <ul class="list compact">
          <?php foreach ($perkembangan as $p):
            $keg_d = trim((string) $p->kegiatan);
            $aspek_nm = aspek_label($p->aspek ?? 'nam');
          ?>
          <li>
            <span class="nico"><?= ic('trend') ?></span>
            <div class="n">
              <b><?= html_escape(($keg_d !== '' && $keg_d !== 'Observasi Harian') ? $keg_d : $aspek_nm) ?></b>
              <small><?= aspek_inline($p->aspek ?? 'nam') ?> &middot; <?= tgl_pendek($p->tanggal) ?><?= $p->catatan ? ' &middot; ' . html_escape(teks_ringkas($p->catatan, 60)) : '' ?></small>
            </div>
            <?= starsHtml($p->bintang) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('trend') ?><b>Belum ada catatan observasi</b>
          <small>Catatan wali kelas akan tampil di sini.</small></div>
        <?php endif; ?>
      </div>
    </div>

  </div>

<?php else: ?>
  <!-- Tanpa anak tertaut: hero tetap menyapa, satu panel empty state dengan aksi -->
  <div class="panel">
    <div class="panel-b">
      <div class="empty">
        <?= ic('users') ?>
        <b>Belum ada data anak yang tertaut ke akun Anda</b>
        <small>Masukkan 16 digit NIK anak yang terdaftar di sekolah pada menu Profil &amp; Tautkan Anak.</small>
        <div style="margin-top:12px">
          <a class="btn btn-sm" href="<?= site_url('orangtua/profil') ?>"><?= ic('link') ?> Tautkan Anak via NIK</a>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

  <!-- Baris ketiga: agenda resmi & kontak lembaga -->
  <div class="grid-2 stretch" style="margin-top:16px">

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Agenda Sekolah</h3>
          <small class="hint">Pengumuman resmi</small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('orangtua/pengumuman') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($kegiatan)): ?>
        <ul class="list compact">
          <?php foreach ($kegiatan as $k):
            list($hari_k, $bln_k) = tgl_chip_parts($k->tanggal);
          ?>
          <li>
            <div class="tgl-chip">
              <b><?= $hari_k ?></b>
              <small><?= $bln_k ?></small>
            </div>
            <div class="n">
              <b><?= html_escape($k->judul) ?></b>
              <small><?= ! empty($k->deskripsi) ? html_escape(teks_ringkas($k->deskripsi, 80)) : tgl_tahun($k->tanggal) ?></small>
            </div>
            <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('calendar') ?><b>Belum ada pengumuman terbaru</b>
          <small>Pengumuman sekolah akan tampil di sini.</small></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Informasi Lembaga</h3>
          <small class="hint">Kontak &amp; jam layanan</small>
        </div>
      </div>
      <div class="panel-b">
        <?php if ($anak && ! empty($anak->wali_kelas_nama)): ?>
        <div class="kv"><?= ic('user') ?><div><b>Wali Kelas Ananda</b><span><?= html_escape($anak->wali_kelas_nama) ?><?= ! empty($anak->wali_kelas_hp) ? ' (' . html_escape($anak->wali_kelas_hp) . ')' : '' ?></span></div></div>
        <?php endif; ?>
        <?php if ($anak && ! empty($anak->pendamping_nama)): ?>
        <div class="kv"><?= ic('user') ?><div><b>Guru Pendamping Kelas Ananda</b><span><?= html_escape($anak->pendamping_nama) ?></span></div></div>
        <?php endif; ?>
        <?php if ( ! empty($info['kepala_sekolah'])): ?>
        <div class="kv"><?= ic('award') ?><div><b>Kepala Sekolah</b><span><?= html_escape($info['kepala_sekolah']) ?></span></div></div>
        <?php endif; ?>
        <div class="kv"><?= ic('pin') ?><div><b>Alamat</b><span><?= html_escape($info['alamat'] ?? '-') ?></span></div></div>
        <div class="kv"><?= ic('phone') ?><div><b>Telepon / WhatsApp</b><span><?= html_escape($info['telepon'] ?? '-') ?></span></div></div>
        <div class="kv"><?= ic('clock') ?><div><b>Jam Operasional</b><span><?= html_escape($info['jam_operasional'] ?? '-') ?></span></div></div>
      </div>
    </div>

  </div>

</div><!-- /.d-only -->
