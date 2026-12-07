<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Beranda Kelas Wali (Guru).
 * Data: $guru, $kelas, $info, $jml_anak, $kehadiran_hari_ini, $absen_harian,
 *       $izin_masuk, $jml_izin_hari_ini, $absen_saya, $grafik, $perkembangan,
 *       $jml_observasi_bulan, $obs_ringkas, $kegiatan
 */
$hari_ini = date('Y-m-d');
$kh = $kehadiran_hari_ini;
$persen = $kh['total'] ? round($kh['hadir'] / $kh['total'] * 100) : NULL;
$status_saya = $absen_saya ? $absen_saya->status : NULL;
$status_map = array('hadir' => 'g', 'sakit' => 'y', 'izin' => 'b', 'alpa' => 'r');
$jam_g = (int) date('G');
if ($jam_g >= 4 && $jam_g < 11)      { $salam_g = 'Selamat Pagi';  $ikon_g = 'sun_horizon'; }
elseif ($jam_g >= 11 && $jam_g < 15) { $salam_g = 'Selamat Siang'; $ikon_g = 'sun'; }
elseif ($jam_g >= 15 && $jam_g < 18) { $salam_g = 'Selamat Sore';  $ikon_g = 'sprout'; }
else                                 { $salam_g = 'Selamat Malam'; $ikon_g = 'moon_star'; }
$thn_g = ! empty($info['tahun_ajaran']) ? $info['tahun_ajaran'] : '2026/2027';
$smt_g = ! empty($info['semester']) ? $info['semester'] : 'Ganjil';

// Murid kelas yang hari ini tercatat tidak hadir (data harian sudah dari controller)
$tidak_hadir_g = array();
foreach ($absen_harian as $ab) {
  if ($ab->status && $ab->status !== 'hadir') $tidak_hadir_g[] = $ab;
}

// Chart 7 hari: dari grafik_rentang kelas; tanggal tanpa catatan tampil nol
$gmap_g = array();
foreach ($grafik as $gm) $gmap_g[$gm->tanggal] = (int) $gm->hadir;
$nm_hari_g = array('Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Aha');
$grafik_7g = array();
$total_minggu_g = 0;
for ($i = 6; $i >= 0; $i--) {
  $d = date('Y-m-d', strtotime("-{$i} days"));
  $hadir = isset($gmap_g[$d]) ? $gmap_g[$d] : 0;
  $total_minggu_g += $hadir;
  $grafik_7g[] = array(
    'nm'    => $nm_hari_g[date('D', strtotime($d))],
    'tgl'   => tgl_id($d),
    'hadir' => $hadir,
    'ini'   => $d === $hari_ini,
    'pct'   => $jml_anak > 0 ? (int) round(($hadir / $jml_anak) * 100) : 0,
  );
}
?>

<!-- ======================================================================
     TAMPILAN MOBILE WALI KELAS (.m-beranda, struktur GoPay)
     ====================================================================== -->
<div class="m-only m-beranda">

  <section class="m-hero">
    <div class="m-hero-top">
      <div class="m-hero-greet">
        <small class="m-hero-time"><?= ic($ikon_g) ?> <?= $salam_g ?> &middot; TA <?= html_escape($thn_g) ?></small>
        <h2><?= html_escape($guru->nama) ?></h2>
      </div>
      <a class="m-presensi-cta" href="<?= site_url('guru/absen') ?>" style="min-height:36px;padding:0 11px;font-size:11.5px;border-radius:999px">
        <?= ic('checkc') ?> <span><?= $status_saya ? 'Saya: ' . ucfirst(html_escape($status_saya)) : 'Absen Saya' ?></span>
      </a>
    </div>

    <div class="m-hero-presensi">
      <div class="m-presensi-head">
        <div>
          <span class="m-presensi-lbl"><?= $kelas ? 'Kehadiran Kelas ' . html_escape($kelas->nama) : 'Kehadiran Murid' ?></span>
          <div class="m-presensi-val">
            <?php if ($persen !== NULL): ?>
              <b><?= (int) $kh['hadir'] ?></b><span>/ <?= (int) $kh['total'] ?> hadir (<?= $persen ?>%)</span>
            <?php else: ?>
              <b>Belum diabsen</b><span>dari <?= (int) $jml_anak ?> murid aktif</span>
            <?php endif; ?>
          </div>
        </div>
        <a class="m-presensi-cta" href="<?= site_url('guru/kehadiran') ?>">
          <?= ic('check') ?> <span>Absen Kelas</span>
        </a>
      </div>
      <div class="m-presensi-bar"><i style="width:<?= $persen !== NULL ? $persen : 0 ?>%"></i></div>
      <div class="m-presensi-pills">
        <span><i class="dot g"></i>Hadir <b><?= (int) ($kh['hadir'] ?? 0) ?></b></span>
        <span><i class="dot y"></i>Sakit <b><?= (int) ($kh['sakit'] ?? 0) ?></b></span>
        <span><i class="dot b"></i>Izin <b><?= (int) ($kh['izin'] ?? 0) ?></b></span>
        <span><i class="dot r"></i>Alpa <b><?= (int) ($kh['alpa'] ?? 0) ?></b></span>
      </div>
    </div>
  </section>

  <div class="m-sheet">

    <div class="m-qa-card">
      <a class="m-qa-btn" href="<?= site_url('guru/kehadiran') ?>">
        <span class="qa-ico"><?= ic('check') ?></span>
        <span>Kehadiran</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/izin') ?>">
        <span class="qa-ico"><?= ic('clipboard') ?></span>
        <span>Izin Murid</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/perkembangan') ?>">
        <span class="qa-ico"><?= ic('star') ?></span>
        <span>Nilai Aspek</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/hafalan') ?>">
        <span class="qa-ico"><?= ic('book') ?></span>
        <span>Hafalan</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/anak') ?>">
        <span class="qa-ico"><?= ic('users') ?></span>
        <span>Murid &amp; Rapor</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/dokumentasi_form') ?>">
        <span class="qa-ico"><?= ic('camera') ?></span>
        <span>Foto Kelas</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/laporan') ?>">
        <span class="qa-ico"><?= ic('report') ?></span>
        <span>Laporan</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('guru/absen') ?>">
        <span class="qa-ico"><?= ic('checkc') ?></span>
        <span>Presensi Saya</span>
      </a>
    </div>

    <div class="m-kpi-strip">
      <a class="m-kpi-item" href="<?= site_url('guru/anak') ?>">
        <span class="m-kpi-ico"><?= ic('users') ?></span>
        <b><?= (int) $jml_anak ?></b>
        <span>Murid</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('guru/kehadiran') ?>">
        <span class="m-kpi-ico"><?= ic('checkc') ?></span>
        <b><?= $persen !== NULL ? $persen . '%' : '-' ?></b>
        <span>Hadir</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('guru/izin') ?>">
        <span class="m-kpi-ico"><?= ic('inbox') ?></span>
        <b><?= (int) $jml_izin_hari_ini ?></b>
        <span>Izin</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('guru/perkembangan') ?>">
        <span class="m-kpi-ico"><?= ic('trend') ?></span>
        <b><?= (int) ($jml_observasi_bulan ?? count($perkembangan)) ?></b>
        <span>Observasi</span>
      </a>
    </div>

    <?php if ( ! $kelas): ?>
    <div class="m-alert-pill">
      <span class="m-alert-ico"><?= ic('alert') ?></span>
      <div class="m-alert-body">
        <b>Belum ditugaskan ke kelas</b>
        <small>Hubungi Admin Lembaga untuk menugaskan akun Anda ke kelas.</small>
      </div>
    </div>
    <?php elseif ($jml_izin_hari_ini > 0): ?>
    <a class="m-alert-pill ok" href="<?= site_url('guru/izin') ?>">
      <span class="m-alert-ico"><?= ic('inbox') ?></span>
      <div class="m-alert-body">
        <b><?= (int) $jml_izin_hari_ini ?> pemberitahuan izin/sakit hari ini</b>
        <small>Otomatis tercatat di presensi kelas, ketuk untuk melihat alasan</small>
      </div>
      <span class="m-alert-chev"><?= ic('chev_r') ?></span>
    </a>
    <?php endif; ?>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Observasi Terbaru</h3>
        <a href="<?= site_url('guru/perkembangan') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="m-card-box">
        <?php if ( ! empty($perkembangan)): ?>
        <ul class="m-clean-list">
          <?php foreach (array_slice($perkembangan, 0, 4) as $p): ?>
          <li>
            <span class="av av-sm av-<?= ($p->anak_id % 6) ?>"><?= html_escape(initials($p->anak_nama)) ?></span>
            <div class="m-cl-body">
              <b><?= html_escape($p->anak_nama) ?></b>
              <small><?= aspek_inline($p->aspek ?? 'nam') ?> <span class="m-tgl-inline">&middot; <?= tgl_pendek($p->tanggal) ?></span></small>
            </div>
            <?= starsHtml($p->bintang) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="m-empty-mini">Belum ada asesmen perkembangan terbaru.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Agenda Lembaga</h3>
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
              <small class="m-desc-1"><?= ! empty($k->deskripsi) ? html_escape(teks_ringkas($k->deskripsi, 60)) : tgl_pendek($k->tanggal) ?></small>
            </div>
            <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="m-empty-mini">Belum ada agenda sekolah.</div>
        <?php endif; ?>
      </div>
    </section>

  </div><!-- /.m-sheet -->

</div><!-- /.m-beranda -->

<!-- ======================================================================
     TAMPILAN DESKTOP: hero emerald + 3 KPI + dua baris panel sama tinggi
     ====================================================================== -->
<div class="d-only">

<?php if ( ! $kelas): ?>
<div class="alert-banner warn">
  <?= ic('alert') ?>
  <div class="n">
    <b>Akun Anda belum ditugaskan ke kelas</b>
    <small>Hubungi Admin Lembaga untuk menugaskan akun Anda ke kelas di menu Data Guru.</small>
  </div>
</div>
<?php endif; ?>

  <!-- Hero beranda wali kelas: satu momen identitas emerald, menyatu dengan
       hero mobile & beranda admin (motif kertas titik). Identitas kelas dan
       tahun ajaran di baris kedua, dua aksi utama di kanan. -->
  <section class="d-hero">
    <div class="dh-greet">
      <h2><?= ic($ikon_g) ?> <?= $salam_g ?>, <?= html_escape($guru->nama) ?></h2>
      <p>
        <?= $kelas ? (($guru->peran ?? NULL) === 'pendamping' ? 'Guru Pendamping ' : 'Wali Kelas ') . html_escape($kelas->nama) : 'Panel Wali Kelas' ?>
        &middot; TA <?= html_escape($thn_g) ?> (<?= html_escape($smt_g) ?>)
      </p>
    </div>
    <div class="hrow">
      <?php if ($kelas): ?>
      <a class="btn-hero" href="<?= site_url('guru/kehadiran') ?>"><?= ic('check') ?> Absen Kelas</a>
      <?php endif; ?>
      <?php if ($status_saya): ?>
      <a class="btn-hero ghost" href="<?= site_url('guru/absen') ?>"><?= ic('checkc') ?> Presensi Saya: <?= html_escape(ucfirst($status_saya)) ?></a>
      <?php else: ?>
      <a class="btn-hero ghost" href="<?= site_url('guru/absen') ?>"><?= ic('clock') ?> Isi Presensi Saya</a>
      <?php endif; ?>
    </div>
  </section>

  <!-- Tiga KPI wali kelas: ringkasan angka kelas yang seragam dan ringkas. -->
  <div class="stats three">
    <a class="stat stat-link" href="<?= site_url('guru/anak') ?>">
      <div class="stat-ico"><?= ic('users') ?></div>
      <div class="stat-body">
        <small>Murid Aktif</small>
        <b><?= (int) $jml_anak ?></b>
        <span class="stat-sub"><?= $kelas ? 'Peserta didik' : 'Belum ada kelas' ?></span>
      </div>
    </a>
    <a class="stat stat-link" href="<?= site_url('guru/izin') ?>">
      <div class="stat-ico<?= $jml_izin_hari_ini > 0 ? ' y' : '' ?>"><?= ic('inbox') ?></div>
      <div class="stat-body">
        <small>Izin &amp; Sakit Hari Ini</small>
        <b><?= (int) $jml_izin_hari_ini ?></b>
        <span class="stat-sub"><?= $jml_izin_hari_ini > 0 ? 'Tercatat ke presensi' : 'Tidak ada pengajuan' ?></span>
      </div>
    </a>
    <a class="stat stat-link" href="<?= site_url('guru/perkembangan') ?>">
      <div class="stat-ico"><?= ic('trend') ?></div>
      <div class="stat-body">
        <small>Observasi Bulan Ini</small>
        <b><?= (int) ($jml_observasi_bulan ?? count($perkembangan)) ?></b>
        <span class="stat-sub">Catatan perkembangan</span>
      </div>
    </a>
  </div>

  <!-- Baris utama: kehadiran murid sebagai fokus layar, observasi di sampingnya.
       Kedua panel sama tinggi (stretch) agar tidak ada rongga kosong antar baris. -->
  <div class="grid-2 stretch" style="margin-bottom:18px">

    <div class="panel">
      <div class="panel-h">
        <h3>Kehadiran Hari Ini</h3>
        <?php if ($kelas): ?><a class="btn btn-sm btn-soft" href="<?= site_url('guru/laporan') ?>">Rekap Bulanan <?= ic('arrow_r') ?></a><?php endif; ?>
      </div>
      <div class="panel-b">
        <div class="absen-bar-wrap">
          <div class="absen-summary">
            <div>
              <b class="absen-big"><?= (int) $kh['hadir'] ?><span>/<?= (int) $jml_anak ?></span></b>
              <small>Hadir hari ini</small>
            </div>
            <span class="badge <?= $kh['total'] > 0 ? 'g' : 'n' ?>"><?= $kh['total'] > 0 ? $persen . '% hadir' : 'Belum tercatat' ?></span>
          </div>
          <div class="pbar"><i style="width:<?= $kh['total'] > 0 ? $persen : 0 ?>%"></i></div>
          <!-- Sel tanpa data tampil netral: warna status hanya menyala saat angkanya ada -->
          <div class="absen-Grid">
            <div class="absen-cell <?= (int) $kh['hadir'] > 0 ? 'g' : 'z' ?>"><b><?= (int) $kh['hadir'] ?></b><small>Hadir</small></div>
            <div class="absen-cell <?= (int) $kh['sakit'] > 0 ? 'y' : 'z' ?>"><b><?= (int) $kh['sakit'] ?></b><small>Sakit</small></div>
            <div class="absen-cell <?= (int) $kh['izin'] > 0 ? 'b' : 'z' ?>"><b><?= (int) $kh['izin'] ?></b><small>Izin</small></div>
            <div class="absen-cell <?= (int) $kh['alpa'] > 0 ? 'r' : 'z' ?>"><b><?= (int) $kh['alpa'] ?></b><small>Alpa</small></div>
          </div>
        </div>

        <?php if ($kelas): ?>
        <!-- Chart 7 hari: jawaban visual atas "apakah kehadiran kelas minggu ini sehat?" -->
        <div class="mchart-wrap">
          <div class="mchart-head">
            <b>Tren 7 Hari</b>
            <small><?= $total_minggu_g ?> hadir</small>
          </div>
          <div class="mchart" role="img" aria-label="Grafik batang jumlah murid hadir per hari, tujuh hari terakhir">
            <?php foreach ($grafik_7g as $g): ?>
            <div class="mchart-col<?= $g['ini'] ? ' today' : '' ?><?= $g['hadir'] === 0 ? ' zero' : '' ?>">
              <div class="bar-slot">
                <i style="height:<?= $g['pct'] ?>%" title="<?= $g['tgl'] ?>: <?= $g['hadir'] ?> hadir"></i>
              </div>
              <small><?= $g['nm'] ?></small>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if ($kh['total'] > 0): ?>
          <?php if ( ! empty($tidak_hadir_g)): ?>
          <div class="sub-head">Murid Belum Hadir Hari Ini</div>
          <ul class="list compact">
            <?php foreach (array_slice($tidak_hadir_g, 0, 4) as $ab): ?>
            <li>
              <span class="av av-<?= ((int) $ab->id % 6) ?>"><?= html_escape(initials($ab->nama)) ?></span>
              <div class="n">
                <b><?= html_escape($ab->nama) ?></b>
                <?php if ( ! empty($ab->keterangan)): ?><small><?= html_escape($ab->keterangan) ?></small><?php endif; ?>
              </div>
              <?= status_absen_badge($ab->status) ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php else: ?>
          <div class="note-strip">
            <?= ic('check') ?>
            <span>Seluruh murid yang tercatat hari ini hadir.</span>
          </div>
          <?php endif; ?>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <h3>Observasi Terbaru</h3>
        <a class="btn btn-sm btn-soft" href="<?= site_url('guru/perkembangan') ?>"><?= ic('plus') ?> Nilai</a>
      </div>
      <div class="panel-b kelas-b">
        <?php if ( ! empty($perkembangan)):
          $obs_r = $obs_ringkas ?? array('total' => count($perkembangan), 'rata' => NULL);
          list($obs_pk, $obs_pl, $obs_pcls) = predikat_bintang($obs_r['rata']);
        ?>
        <div style="flex:1">
          <ul class="list compact">
            <?php foreach ($perkembangan as $p):
              $keg_d = trim((string) $p->kegiatan);
            ?>
            <li>
              <span class="av av-<?= ($p->anak_id % 6) ?>"><?= html_escape(initials($p->anak_nama)) ?></span>
              <div class="n">
                <b><?= html_escape($p->anak_nama) ?></b>
                <small><?= aspek_inline($p->aspek ?? 'nam') ?><?= ($keg_d !== '' && $keg_d !== 'Observasi Harian') ? ' &middot; ' . html_escape($keg_d) : '' ?> &middot; <?= tgl_pendek($p->tanggal) ?></small>
              </div>
              <?= starsHtml($p->bintang) ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="kelas-foot">
          <div class="kf-item">
            <b><?= $obs_r['rata'] !== NULL ? $obs_r['rata'] . ' &#9733;' : '-' ?></b>
            <small>Rata-rata<?= $obs_pk !== '-' ? ' &middot; ' . html_escape($obs_pk) : '' ?></small>
          </div>
          <div class="kf-item">
            <b><?= (int) $obs_r['total'] ?></b>
            <small>Catatan</small>
          </div>
          <a class="btn btn-sm btn-soft" href="<?= site_url('guru/perkembangan') ?>" style="margin-left:auto">Grafik <?= ic('arrow_r') ?></a>
        </div>
        <?php else: ?>
        <div class="empty"><?= ic('trend') ?><b>Belum ada asesmen perkembangan</b>
          <small>Mulai catat observasi 6 aspek PAUD/TKQ murid Anda.</small></div>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Baris kedua: pemberitahuan izin orang tua & agenda resmi lembaga -->
  <div class="grid-2 stretch">

    <div class="panel">
      <div class="panel-h">
        <h3>Izin &amp; Sakit Murid</h3>
        <a class="btn btn-sm btn-soft" href="<?= site_url('guru/izin') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($izin_masuk)): ?>
        <ul class="list compact">
          <?php foreach ($izin_masuk as $iz): ?>
          <li>
            <span class="av av-<?= ($iz->anak_id % 6) ?>"><?= html_escape(initials($iz->anak_nama)) ?></span>
            <div class="n">
              <b><?= html_escape($iz->anak_nama) ?></b>
              <small><?= tgl_tahun($iz->tanggal) ?> &middot; <?= html_escape($iz->alasan) ?></small>
            </div>
            <?= status_absen_badge($iz->jenis) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('inbox') ?><b>Belum ada pemberitahuan izin murid</b>
          <small>Izin atau sakit dari orang tua akan langsung tampil di sini.</small></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <h3>Agenda Lembaga</h3>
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
        <div class="empty mini"><?= ic('calendar') ?><b>Belum ada agenda sekolah</b>
          <small>Pengumuman dari Kepala Sekolah / Admin akan tampil di sini.</small></div>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div><!-- /.d-only -->
