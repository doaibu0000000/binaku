<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Beranda Eksekutif Admin: tata kelola lembaga, sebaran kapasitas kelas,
 * kehadiran siswa & guru hari ini, penautan orang tua, serta agenda resmi.
 * Data: $info, $jml_guru, $jml_anak, $jml_ortu, $jml_kelas, $kelas_list,
 *       $kehadiran, $absen_harian, $absen_guru, $belum_taut, $guru_list, $kegiatan
 */
$hari_ini = date('Y-m-d');
$total_absen = (int) ($kehadiran['total'] ?? 0);
$jml_hadir   = (int) ($kehadiran['hadir'] ?? 0);
$jml_sakit   = (int) ($kehadiran['sakit'] ?? 0);
$jml_izin    = (int) ($kehadiran['izin'] ?? 0);
$jml_alpa    = (int) ($kehadiran['alpa'] ?? 0);
$persen_hadir = $jml_anak > 0 ? (int) round(($jml_hadir / $jml_anak) * 100) : 0;

$jml_belum_taut = count($belum_taut);
$jml_tertaut = max(0, $jml_anak - $jml_belum_taut);
$persen_taut = $jml_anak > 0 ? (int) round(($jml_tertaut / $jml_anak) * 100) : 0;

$guru_hadir = 0;
foreach ($absen_guru as $ag) {
  if (($ag->status ?? '') === 'hadir') $guru_hadir++;
}

$jam = (int) date('G');
if ($jam >= 4 && $jam < 11)      { $salam_waktu = 'Selamat Pagi';  $ikon_waktu = 'sun_horizon'; }
elseif ($jam >= 11 && $jam < 15) { $salam_waktu = 'Selamat Siang'; $ikon_waktu = 'sun'; }
elseif ($jam >= 15 && $jam < 18) { $salam_waktu = 'Selamat Sore';  $ikon_waktu = 'sun_horizon'; }
else                             { $salam_waktu = 'Selamat Malam'; $ikon_waktu = 'moon_star'; }

$nama_sapaan = trim((string) ($user['nama'] ?? 'Admin'));
$thn_ajaran = ! empty($info['tahun_ajaran']) ? $info['tahun_ajaran'] : '2026/2027';
$semester_aktif = ! empty($info['semester']) ? $info['semester'] : 'Ganjil';

$agenda_mendatang = array();
foreach ($kegiatan as $k) {
  if ($k->tanggal >= $hari_ini) $agenda_mendatang[] = $k;
}
$agenda_tampil = ! empty($agenda_mendatang) ? array_slice($agenda_mendatang, 0, 4) : array_slice($kegiatan, 0, 4);

$absen_perlu_perhatian = array();
foreach ($absen_harian as $ab) {
  if ($ab->status && $ab->status !== 'hadir') $absen_perlu_perhatian[] = $ab;
}

// Chart 7 hari: data nyata dari tabel absensi; tanggal tanpa catatan tampil nol
$gmap = array();
foreach ($grafik_minggu as $gm) {
  $gmap[$gm->tanggal] = (int) $gm->hadir;
}
$nm_hari_penuh  = array('Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu', 'Sun' => 'Ahad');
$nm_hari_singkat = array('Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Aha');
$grafik_7 = array();
$total_hadir_minggu = 0;
for ($i = 6; $i >= 0; $i--) {
  $d = date('Y-m-d', strtotime("-{$i} days"));
  $hadir = isset($gmap[$d]) ? $gmap[$d] : 0;
  $total_hadir_minggu += $hadir;
  $grafik_7[] = array(
    'singkat'  => $nm_hari_singkat[date('D', strtotime($d))],
    'penuh'    => $nm_hari_penuh[date('D', strtotime($d))],
    'tgl'      => tgl_id($d),
    'hadir'    => $hadir,
    'hari_ini' => $d === $hari_ini,
    'pct'      => $jml_anak > 0 ? (int) round(($hadir / $jml_anak) * 100) : 0,
  );
}

// Agregat kapasitas sekolah utk kaki panel Kapasitas Kelas (data nyata)
$total_kursi = 0;
$total_isi = 0;
$kelas_tanpa_wali = 0;
foreach ($kelas_list as $kl) {
  $total_kursi += max(1, (int) ($kl->kapasitas ?? 20));
  $total_isi += (int) $kl->jml_anak;
  if (empty($kl->wali_nama)) $kelas_tanpa_wali++;
}
$persen_okupansi = $total_kursi > 0 ? (int) round(($total_isi / $total_kursi) * 100) : 0;
?>

<!-- ======================================================================
     TAMPILAN MOBILE / ANDROID (.m-beranda, terinspirasi struktur GoPay)
     ====================================================================== -->
<div class="m-only m-beranda">

  <section class="m-hero">
    <div class="m-hero-greet">
      <small class="m-hero-time"><?= ic($ikon_waktu) ?> <?= $salam_waktu ?> &middot; TA <?= html_escape($thn_ajaran) ?> (<?= html_escape($semester_aktif) ?>)</small>
      <h2><?= html_escape($nama_sapaan) ?></h2>
    </div>

    <div class="m-hero-presensi">
      <div class="m-presensi-head">
        <div>
          <span class="m-presensi-lbl">Kehadiran Sekolah Hari Ini</span>
          <div class="m-presensi-val">
            <?php if ($total_absen > 0): ?>
              <b><?= $jml_hadir ?></b><span>/ <?= $jml_anak ?> siswa hadir (<?= $persen_hadir ?>%)</span>
            <?php else: ?>
              <b>Belum diisi</b><span>dari <?= $jml_anak ?> siswa aktif</span>
            <?php endif; ?>
          </div>
        </div>
        <a class="m-presensi-cta" href="<?= site_url('admin/laporan') ?>">
          <?= ic('report') ?> <span>Laporan</span>
        </a>
      </div>
      <div class="m-presensi-bar"><i style="width:<?= $total_absen > 0 ? $persen_hadir : 0 ?>%"></i></div>
      <div class="m-presensi-pills">
        <span><i class="dot g"></i>Hadir <b><?= $jml_hadir ?></b></span>
        <span><i class="dot y"></i>Sakit <b><?= $jml_sakit ?></b></span>
        <span><i class="dot b"></i>Izin <b><?= $jml_izin ?></b></span>
        <span><i class="dot r"></i>Alpa <b><?= $jml_alpa ?></b></span>
      </div>
    </div>
  </section>

  <div class="m-sheet">

    <!-- Grid menu 4x2 terpadu ala GoPay (seluruh fitur Admin 1 ketuk dari Beranda) -->
    <div class="m-qa-card">
      <a class="m-qa-btn" href="<?= site_url('admin/anak_form') ?>">
        <span class="qa-ico"><?= ic('plus') ?></span>
        <span>Tambah Anak</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/guru_form') ?>">
        <span class="qa-ico"><?= ic('user') ?></span>
        <span>Tambah Guru</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/absensi_guru') ?>">
        <span class="qa-ico"><?= ic('checkc') ?></span>
        <span>Presensi Guru</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/orangtua') ?>">
        <span class="qa-ico"><?= ic('heart') ?></span>
        <span>Akun Orang Tua</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/kelas') ?>">
        <span class="qa-ico"><?= ic('grid') ?></span>
        <span>Data Kelas</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/kegiatan') ?>">
        <span class="qa-ico"><?= ic('calendar') ?></span>
        <span>Agenda &amp; Info</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/laporan') ?>">
        <span class="qa-ico"><?= ic('report') ?></span>
        <span>Laporan</span>
      </a>
      <a class="m-qa-btn" href="<?= site_url('admin/pengaturan') ?>">
        <span class="qa-ico"><?= ic('settings') ?></span>
        <span>Pengaturan</span>
      </a>
    </div>

    <!-- Ringkasan lembaga 4 kolom bersekat garis tipis -->
    <div class="m-kpi-strip">
      <a class="m-kpi-item" href="<?= site_url('admin/anak') ?>">
        <span class="m-kpi-ico"><?= ic('users') ?></span>
        <b><?= $jml_anak ?></b>
        <span>Siswa</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('admin/absensi_guru') ?>">
        <span class="m-kpi-ico"><?= ic('check') ?></span>
        <b><?= $guru_hadir ?>/<?= $jml_guru ?></b>
        <span>Guru Hadir</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('admin/orangtua') ?>">
        <span class="m-kpi-ico"><?= ic('heart') ?></span>
        <b><?= $jml_ortu ?></b>
        <span>Akun Ortu</span>
      </a>
      <a class="m-kpi-item" href="<?= site_url('admin/kelas') ?>">
        <span class="m-kpi-ico"><?= ic('grid') ?></span>
        <b><?= $jml_kelas ?></b>
        <span>Kelas</span>
      </a>
    </div>

    <?php if ($jml_belum_taut > 0): ?>
    <a class="m-alert-pill" href="<?= site_url('admin/orangtua') ?>">
      <span class="m-alert-ico"><?= ic('alert') ?></span>
      <div class="m-alert-body">
        <b><?= $jml_belum_taut ?> dari <?= $jml_anak ?> siswa belum tertaut</b>
        <small><?= $persen_taut ?>% terhubung ke Portal Orang Tua &middot; Tautkan</small>
      </div>
      <span class="m-alert-chev"><?= ic('chev_r') ?></span>
    </a>
    <?php endif; ?>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Keterisian Kelas &amp; Wali</h3>
        <a href="<?= site_url('admin/kelas') ?>">Kelola <?= ic('arrow_r') ?></a>
      </div>
      <div class="m-card-box">
        <ul class="m-clean-list">
          <?php foreach ($kelas_list as $kl):
            $kap = max(1, (int) ($kl->kapasitas ?? 20));
            $isi = (int) $kl->jml_anak;
          ?>
          <li>
            <span class="nico"><?= ic(ikon_kelas($kl->nama)) ?></span>
            <div class="m-cl-body">
              <b><?= html_escape($kl->nama) ?><?= ! empty($kl->kelompok_usia) ? ' &middot; ' . html_escape($kl->kelompok_usia) : '' ?></b>
              <small>Wali: <?= html_escape($kl->wali_nama ?: 'Belum ditetapkan') ?><?= ! empty($kl->pendamping_nama) ? ' &middot; Pendamping: ' . html_escape($kl->pendamping_nama) : '' ?></small>
            </div>
            <span class="badge <?= $isi > 0 ? 'g' : 'n' ?> m-badge-xs"><?= $isi ?>/<?= $kap ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>

    <section class="m-sec">
      <div class="m-sec-h">
        <h3>Agenda &amp; Pengumuman</h3>
        <a href="<?= site_url('admin/kegiatan') ?>">Semua <?= ic('arrow_r') ?></a>
      </div>
      <div class="m-card-box">
        <?php if ( ! empty($agenda_tampil)): ?>
        <ul class="m-agenda-list">
          <?php foreach ($agenda_tampil as $k):
            list($hari_k, $bln_k, $ts) = tgl_chip_parts($k->tanggal);
            $akan = ($ts !== FALSE && $k->tanggal >= $hari_ini);
          ?>
          <li>
            <div class="m-tgl-box <?= $akan ? 'up' : '' ?>">
              <b><?= $hari_k ?></b>
              <small><?= $bln_k ?></small>
            </div>
            <div class="m-cl-body">
              <b><?= html_escape($k->judul) ?></b>
              <small><?= html_escape(kegiatan_sasaran_label($k->sasaran ?? 'semua')) ?></small>
            </div>
            <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="m-empty-mini">
          <span>Belum ada agenda sekolah.</span>
          <a class="btn btn-sm" href="<?= site_url('admin/kegiatan') ?>"><?= ic('plus') ?> Buat Agenda</a>
        </div>
        <?php endif; ?>
      </div>
    </section>

  </div><!-- /.m-sheet -->

</div><!-- /.m-beranda -->


<!-- ======================================================================
     TAMPILAN DESKTOP
     ====================================================================== -->
<div class="d-only">

  <!-- Hero beranda: satu momen identitas emerald, menyatu dengan hero mobile.
       Perluasan motif kertas titik ke desktop disetujui pemilik (2026-11-15). -->
  <section class="d-hero">
    <div class="dh-greet">
      <h2><?= ic($ikon_waktu) ?> <?= $salam_waktu ?>, <?= html_escape($nama_sapaan) ?></h2>
      <p>Tahun Ajaran <?= html_escape($thn_ajaran) ?> &middot; Semester <?= html_escape($semester_aktif) ?></p>
    </div>
    <div class="hrow">
      <a class="btn-hero" href="<?= site_url('admin/absensi_guru') ?>"><?= ic('checkc') ?> Presensi Guru</a>
      <a class="btn-hero ghost" href="<?= site_url('admin/laporan') ?>"><?= ic('report') ?> Laporan Eksekutif</a>
    </div>
  </section>

  <!-- Tiga KPI eksekutif: setiap fakta muncul sekali di layar. Total peserta didik
       sengaja bukan kartu terpisah karena sudah menjadi pembagi yang jelas di
       panel kehadiran (0/9) dan kaki kapasitas (9/92). -->
  <div class="stats three">
    <a class="stat stat-link" href="<?= site_url('admin/absensi_guru') ?>">
      <div class="stat-ico"><?= ic('user') ?></div>
      <div class="stat-body">
        <small>Guru Hadir</small>
        <b><?= $guru_hadir ?> / <?= $jml_guru ?></b>
        <span class="stat-sub">Dari <?= $jml_guru ?> guru aktif</span>
      </div>
    </a>
    <a class="stat stat-link" href="<?= site_url('admin/orangtua') ?>">
      <div class="stat-ico"><?= ic('heart') ?></div>
      <div class="stat-body">
        <small>Orang Tua Terhubung</small>
        <b><?= $persen_taut ?>%</b>
        <span class="stat-sub"><?= $jml_tertaut ?> dari <?= $jml_anak ?> siswa &middot; <?= $jml_ortu ?> akun</span>
      </div>
    </a>
    <a class="stat stat-link" href="<?= site_url('admin/kelas') ?>">
      <div class="stat-ico"><?= ic('grid') ?></div>
      <div class="stat-body">
        <small>Wali Belum Ditetapkan</small>
        <b><?= $kelas_tanpa_wali ?></b>
        <span class="stat-sub">Dari <?= $jml_kelas ?> kelas aktif</span>
      </div>
    </a>
  </div>

  <!-- Baris utama: Kehadiran hari ini sebagai fokus layar, kapasitas kelas di sampingnya.
       Rasio kolom 50/50 sama dengan baris kedua agar garis pemisah vertikal lurus;
       stretch: kedua panel sama tinggi agar tidak ada rongaa kosong antar baris. -->
  <div class="grid-2 stretch" style="margin-bottom:18px">

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Kehadiran Siswa</h3>
          <small class="hint"><?= tgl_id($hari_ini) ?></small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('admin/laporan') ?>">Rekap Bulanan <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <div class="absen-bar-wrap">
          <div class="absen-summary">
            <div>
              <b class="absen-big"><?= $jml_hadir ?><span>/<?= $jml_anak ?></span></b>
              <small>Hadir hari ini</small>
            </div>
            <span class="badge <?= $total_absen > 0 ? 'g' : 'n' ?>"><?= $total_absen > 0 ? $persen_hadir . '% hadir' : 'Belum tercatat' ?></span>
          </div>
          <div class="pbar"><i style="width:<?= $total_absen > 0 ? $persen_hadir : 0 ?>%"></i></div>
          <!-- Sel tanpa data tampil netral: warna status hanya menyala saat angkanya ada -->
          <div class="absen-Grid">
            <div class="absen-cell <?= $jml_hadir > 0 ? 'g' : 'z' ?>"><b><?= $jml_hadir ?></b><small>Hadir</small></div>
            <div class="absen-cell <?= $jml_sakit > 0 ? 'y' : 'z' ?>"><b><?= $jml_sakit ?></b><small>Sakit</small></div>
            <div class="absen-cell <?= $jml_izin > 0 ? 'b' : 'z' ?>"><b><?= $jml_izin ?></b><small>Izin</small></div>
            <div class="absen-cell <?= $jml_alpa > 0 ? 'r' : 'z' ?>"><b><?= $jml_alpa ?></b><small>Alpa</small></div>
          </div>
        </div>

          <!-- Chart 7 hari: jawaban visual atas "apakah kehadiran minggu ini sehat?" -->
          <div class="mchart-wrap">
            <div class="mchart-head">
              <b>Kehadiran 7 Hari Terakhir</b>
              <small>Total <?= $total_hadir_minggu ?> kehadiran</small>
            </div>
            <div class="mchart" role="img" aria-label="Grafik batang jumlah peserta didik hadir per hari, tujuh hari terakhir">
              <?php foreach ($grafik_7 as $g): ?>
              <div class="mchart-col<?= $g['hari_ini'] ? ' today' : '' ?><?= $g['hadir'] === 0 ? ' zero' : '' ?>">
                <div class="bar-slot">
                  <i style="height:<?= $g['pct'] ?>%" title="<?= $g['penuh'] ?>, <?= $g['tgl'] ?>: <?= $g['hadir'] ?> hadir"></i>
                </div>
                <small><?= $g['singkat'] ?></small>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

        <?php if ( ! empty($absen_perlu_perhatian)): ?>
        <div class="sub-head">Siswa Tidak Hadir Hari Ini</div>
        <ul class="list compact">
          <?php foreach (array_slice($absen_perlu_perhatian, 0, 4) as $ab): ?>
          <li>
            <span class="nico"><?= ic('user') ?></span>
            <div class="n">
              <b><?= html_escape($ab->nama) ?></b>
              <small>Kelas <?= html_escape($ab->kelas_nama) ?><?= ! empty($ab->keterangan) ? ' · ' . html_escape($ab->keterangan) : '' ?></small>
            </div>
            <?= status_absen_badge($ab->status) ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="note-strip">
          <?= ic('check') ?>
          <span><?= $total_absen > 0 ? 'Seluruh peserta didik yang tercatat hari ini hadir.' : 'Presensi tampil otomatis setelah wali kelas mengisi kehadiran pagi ini.' ?></span>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Kapasitas Kelas</h3>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('admin/kelas') ?>">Kelola <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b kelas-b">
        <div class="tabel-wrap">
          <table class="tabel">
            <thead>
              <tr>
                <th>Kelas</th>
                <th>Kelompok Usia</th>
                <th>Wali Kelas</th>
                <th>Terisi</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($kelas_list as $kl):
              $kap = max(1, (int) ($kl->kapasitas ?? 20));
              $isi = (int) $kl->jml_anak;
            ?>
            <tr>
              <td><b><?= html_escape($kl->nama) ?></b></td>
              <td><?= html_escape($kl->kelompok_usia ?: '-') ?></td>
              <td>
                <?php if ( ! empty($kl->wali_nama)): ?>
                  <?= html_escape($kl->wali_nama) ?>
                <?php else: ?>
                  <span class="badge y">Belum ditetapkan</span>
                <?php endif; ?>
                <?php if ( ! empty($kl->pendamping_nama)): ?>
                  <div class="t-sub">Pendamping: <?= html_escape($kl->pendamping_nama) ?></div>
                <?php endif; ?>
              </td>
              <td><span class="badge <?= $isi > 0 ? 'b' : 'n' ?>"><?= $isi ?> / <?= $kap ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <!-- Kaki panel: ringkasan eksekutif sekolah, sekaligus penyeimbang tinggi panel.
             Jumlah wali belum ditetapkan tidak diulang di sini karena sudah jadi KPI. -->
        <div class="kelas-foot">
          <div class="kf-item">
            <b><?= $total_isi ?> / <?= $total_kursi ?></b>
            <small>Kursi terisi</small>
          </div>
          <div class="kf-bar">
            <div class="kf-bar-head"><small>Okupansi sekolah</small><b><?= $persen_okupansi ?>%</b></div>
            <div class="pbar"><i style="width:<?= $persen_okupansi ?>%"></i></div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Baris kedua: Penautan Orang Tua & Agenda Sekolah -->
  <div class="grid-2 stretch">

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Akun Orang Tua</h3>
          <small class="hint"><?= $jml_belum_taut > 0 ? $jml_belum_taut . ' siswa belum tertaut' : 'Semua siswa aktif tertaut' ?></small>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('admin/orangtua') ?>">Kelola <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($belum_taut)): ?>
        <ul class="list compact">
          <?php foreach (array_slice($belum_taut, 0, 5) as $a): ?>
          <li>
            <?= user_avatar($a->nama, NULL, 'av-' . ((int) $a->id % 6)) ?>
            <div class="n">
              <b><?= html_escape($a->nama) ?></b>
              <small><?= html_escape($a->kelas_nama) ?> &middot; <span class="mono">NIK: <?= html_escape($a->nik ?: '-') ?></span></small>
            </div>
            <?php if ($a->nik): ?>
            <button type="button" class="btn btn-sm btn-ghost salin-nik" data-nik="<?= html_escape($a->nik) ?>" title="Salin NIK untuk dibagikan ke orang tua">
              <?= ic('copy') ?> Salin NIK
            </button>
            <?php endif; ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('check') ?><b>Semua Terhubung</b>
          <small>Seluruh peserta didik aktif sudah terhubung dengan akun orang tua masing-masing.</small></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-h">
        <div>
          <h3>Agenda &amp; Pengumuman</h3>
        </div>
        <a class="btn btn-sm btn-soft" href="<?= site_url('admin/kegiatan') ?>">Kelola Agenda <?= ic('arrow_r') ?></a>
      </div>
      <div class="panel-b">
        <?php if ( ! empty($agenda_tampil)): ?>
        <ul class="list compact">
          <?php foreach ($agenda_tampil as $k):
            list($hari_k, $bln_k) = tgl_chip_parts($k->tanggal);
          ?>
          <li>
            <div class="tgl-chip">
              <b><?= $hari_k ?></b>
              <small><?= $bln_k ?></small>
            </div>
            <div class="n">
              <b><?= html_escape($k->judul) ?></b>
              <small><?= html_escape(kegiatan_sasaran_label($k->sasaran ?? 'semua')) ?></small>
            </div>
            <?= kegiatan_kategori_badge($k->kategori ?? 'kegiatan') ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty mini"><?= ic('calendar') ?><b>Belum Ada Agenda</b>
          <small>Tambahkan pengumuman, kegiatan parenting, atau jadwal libur sekolah.</small></div>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div><!-- /.d-only -->
