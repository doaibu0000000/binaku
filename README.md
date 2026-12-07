<div align="center">
  <img src="assets/img/logo.png" alt="Logo TKQ Binaul Iman" width="84" />

  <h1>TKQ Binaul Iman</h1>
  <p><strong>Sistem Informasi Akademik, Perkembangan PAUD &amp; Tahfidz</strong></p>

  <p>
    Aplikasi web manajemen pendidikan untuk TKQ/PAUD yang menghubungkan Admin Lembaga, Wali Kelas,
    dan Orang Tua dalam satu tempat. Memudahkan pencatatan absensi, penilaian 6 aspek perkembangan anak,
    pantauan hafalan tahfidz, hingga cetak rapor semester A4.
  </p>

  <p>
    <img src="https://img.shields.io/badge/PHP-CodeIgniter%203-777BB4?style=flat-square" alt="PHP CodeIgniter 3" />
    <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square" alt="MySQL" />
    <img src="https://img.shields.io/badge/Hak%20Akses-3%20Peran%20Terpisah-136841?style=flat-square" alt="3 Peran" />
    <img src="https://img.shields.io/badge/Tampilan-Desktop%20%26%20Mobile-1E2A23?style=flat-square" alt="Desktop & Mobile" />
  </p>

  <p>
    <a href="#tentang-proyek">Tentang</a> &bull;
    <a href="#tampilan-aplikasi">Tampilan</a> &bull;
    <a href="#fitur-utama">Fitur</a> &bull;
    <a href="#teknologi--keamanan">Teknologi</a>
  </p>
</div>

<p align="center">
  <img src="docs/screenshots/05-guru-perkembangan-mingguan.webp" alt="Grafik Perkembangan 6 Aspek TKQ Binaul Iman" width="100%" />
  <br />
  <sub><em>Grafik pemantauan 6 aspek perkembangan anak mingguan dan bulanan beserta predikat capaian otomatis.</em></sub>
</p>

---

## Tentang Proyek

Sistem informasi **TKQ Binaul Iman** membantu sekolah mengelola administrasi siswa dan guru dengan rapi, sekaligus memberi orang tua kemudahan memantau kehadiran, hafalan, dan tumbuh kembang anak langsung dari HP tanpa harus menunggu pembagian rapor akhir semester.

---

## Tampilan Aplikasi

<table>
  <tr>
    <th width="66%">Portal Orang Tua (Desktop)</th>
    <th width="34%">Portal Orang Tua (Mobile)</th>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/screenshots/08-orangtua-desktop.webp" alt="Portal Orang Tua Desktop" width="100%" />
    </td>
    <td valign="top">
      <img src="docs/screenshots/09-orangtua-mobile.webp" alt="Portal Orang Tua Mobile" width="100%" />
    </td>
  </tr>
</table>

<table>
  <tr>
    <th width="50%">Dashboard Admin Lembaga</th>
    <th width="50%">Laporan Sekolah Lintas Kelas</th>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/screenshots/02-admin-dashboard.webp" alt="Dashboard Admin TKQ Binaul Iman" width="100%" />
    </td>
    <td valign="top">
      <img src="docs/screenshots/03-admin-laporan.webp" alt="Laporan Sekolah Lintas Kelas" width="100%" />
    </td>
  </tr>
</table>

<table>
  <tr>
    <th width="50%">Beranda Wali Kelas / Guru</th>
    <th width="50%">Grafik 6 Bulan &amp; Penilaian Kelas</th>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/screenshots/04-guru-dashboard.webp" alt="Beranda Wali Kelas" width="100%" />
    </td>
    <td valign="top">
      <img src="docs/screenshots/06-guru-perkembangan-bulanan.webp" alt="Grafik Perkembangan Bulanan" width="100%" />
    </td>
  </tr>
</table>

<table>
  <tr>
    <th width="50%">Cetak Rapor Semester (A4)</th>
    <th width="50%">Hafalan &amp; Target Murojaah Rumah</th>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/screenshots/07-rapor-a4.webp" alt="Rapor Semester Format A4" width="100%" />
    </td>
    <td valign="top">
      <img src="docs/screenshots/10-hafalan-murojaah.webp" alt="Hafalan dan Target Murojaah" width="100%" />
    </td>
  </tr>
</table>

---

## Fitur Utama

- **Pemantauan 6 Aspek Perkembangan PAUD** - Grafik mingguan dan bulanan untuk Nilai Agama &amp; Moral, Fisik-Motorik, Kognitif, Bahasa, Sosial-Emosional, dan Seni lengkap dengan predikat capaian (BSB, BSH, MB, BB).
- **Hafalan Tahfidz &amp; Murojaah Rumah** - Guru mencatat capaian surat pendek, doa harian, hadits, dan Iqra, sementara orang tua bisa mengonfirmasi latihan murojaah di rumah.
- **Presensi &amp; Izin Daring** - Pengajuan izin/sakit dari HP orang tua langsung terhubung ke absensi harian wali kelas.
- **Rapor Cetak A4 &amp; Rekap Laporan** - Cetak rapor semester siap print/PDF serta ekspor rekap bulanan sekolah ke Excel dan PDF.
- **Dukungan Multi-Anak &amp; Mode Gelap** - Satu akun orang tua bisa memantau lebih dari satu anak (kakak-adik) dengan tampilan terang maupun gelap.

| Peran | Akses Utama |
| :--- | :--- |
| **Admin Lembaga** | Data induk kelas, guru, siswa, akun orang tua, absensi guru, pengumuman, dan laporan sekolah |
| **Wali Kelas (Guru)** | Absensi kelas asuh, konfirmasi izin, penilaian 6 aspek, hafalan &amp; murojaah, galeri kelas, dan cetak rapor |
| **Orang Tua / Wali** | Pantau kehadiran, grafik perkembangan, progres hafalan, ajukan izin daring, dan unduh rapor anak sendiri |

---

## Teknologi &amp; Keamanan

Dibangun menggunakan **PHP (CodeIgniter 3)** dan **MySQL** dengan validasi CAPTCHA pada halaman masuk, enkripsi kata sandi standar, proteksi CSRF, serta pemisahan data ketat sesuai kelas dan anak yang tertaut via NIK.

> **Catatan Akses:** Demi keamanan data lembaga dan peserta didik, akun login awal administrator, guru, maupun konfigurasi database tidak dicantumkan secara publik dan diserahkan secara privat saat serah terima sistem.

---

<p align="center">
  <sub>TKQ Binaul Iman &middot; Sistem Informasi Akademik, PAUD &amp; Tahfidz</sub>
</p>
