<div align="center">
  <img src="assets/img/logo.png" alt="Logo TKQ Binaul Iman" width="88" />
  <h1>TKQ Binaul Iman</h1>
  <p><strong>Sistem Informasi Akademik, Perkembangan PAUD &amp; Tahfidz (v5 RBAC)</strong></p>
  <p>
    Platform manajemen pendidikan PAUD/TKQ berbasis web (<strong>PHP + CodeIgniter 3.1.13 + MySQL</strong>) dengan pemisahan hak akses <strong>Role-Based Access Control (RBAC)</strong> yang terisolasi untuk <strong>Admin Lembaga</strong>, <strong>Wali Kelas (Guru)</strong>, dan <strong>Orang Tua / Wali Murid</strong>.
  </p>

  <p>
    <img src="https://img.shields.io/badge/PHP-7.4%2B%20%2F%208.x-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP" />
    <img src="https://img.shields.io/badge/CodeIgniter-3.1.13-EF4223?style=flat-square&logo=codeigniter&logoColor=white" alt="CodeIgniter 3.1.13" />
    <img src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" />
    <img src="https://img.shields.io/badge/Arsitektur-RBAC%203%20Peran-136841?style=flat-square" alt="RBAC 3 Peran" />
    <img src="https://img.shields.io/badge/Antarmuka-Desktop%20%26%20Mobile-1e2a23?style=flat-square" alt="Desktop & Mobile" />
  </p>

  <p>
    <a href="#ringkasan-sistem">Ringkasan</a> &bull;
    <a href="#tampilan-aplikasi">Tampilan Aplikasi</a> &bull;
    <a href="#peran--fitur-utama">Fitur Utama</a> &bull;
    <a href="#matriks-pemisahan-hak-akses-rbac">Matriks RBAC</a> &bull;
    <a href="#keamanan--tata-kelola-akses">Keamanan</a> &bull;
    <a href="#instalasi--menjalankan-aplikasi">Instalasi</a>
  </p>
</div>

<br />

<div align="center">
  <img src="docs/screenshots/05-guru-perkembangan-mingguan.webp" alt="Grafik Perkembangan 6 Aspek PAUD/TKQ - TKQ Binaul Iman" width="100%" />
  <br />
  <sub><em>Grafik perkembangan interaktif 6 aspek PAUD/TKQ (mingguan &amp; bulanan) dengan predikat otomatis (BSB, BSH, MB, BB) dan penilaian bintang kelas.</em></sub>
</div>

---

## Ringkasan Sistem

Sistem Informasi **TKQ Binaul Iman** dirancang untuk menyatukan pengelolaan administrasi sekolah, penilaian pedagogik harian guru di kelas, serta transparansi laporan tumbuh kembang anak kepada orang tua dalam satu aplikasi web yang ringan, aman, dan responsif di **Desktop maupun Mobile**.

### Nilai Tambah Utama
- **Isolasi Hak Akses Ketat (RBAC):** Tata kelola data induk terpusat di Admin Lembaga, ruang kerja guru terisolasi sesuai kelas asuh (`guru.kelas_id` &amp; `kelas_pendamping_id`), dan Portal Orang Tua hanya menampilkan anak yang tertaut via **NIK 16 digit**.
- **Pemantauan 6 Aspek Perkembangan PAUD/TKQ:** Visualisasi kurva perkembangan mingguan (8 minggu terakhir) dan bulanan (6 bulan terakhir) untuk *Nilai Agama &amp; Moral*, *Fisik-Motorik*, *Kognitif*, *Bahasa*, *Sosial-Emosional*, dan *Seni &amp; Kreativitas*.
- **Kolaborasi Rumah–Sekolah:** Guru menyusun target murojaah harian, sementara orang tua dapat memantau hafalan, mengonfirmasi latihan di rumah, serta mengirim permohonan izin/sakit daring yang langsung tersinkron ke absensi kelas.
- **Rapor Cetak Formal (A4) &amp; Ekspor Laporan:** Rapor capaian perkembangan &amp; tahfidz siap cetak/PDF format A4, serta rekap laporan bulanan lintas kelas ke format **Excel** dan **PDF**.
- **Desain Adaptif &amp; Dual Tema:** Mendukung **Light &amp; Dark Mode**, tipografi lokal *Plus Jakarta Sans* (tanpa ketergantungan internet/CDN), serta tampilan mobile ringkas untuk kemudahan akses orang tua dan guru.

---

## Tampilan Aplikasi

### 1. Halaman Masuk (Autentikasi)
Antarmuka login khusus lembaga dengan validasi formulir berbahasa Indonesia, proteksi **CAPTCHA** berbasis sesi, serta jalur pendaftaran mandiri orang tua terverifikasi NIK 16 digit.

<div align="center">
  <img src="docs/screenshots/01-login.webp" alt="Halaman Login TKQ Binaul Iman" width="540" />
</div>

---

### 2. Panel Administrator (Tata Kelola Lembaga)
Memantau kehadiran guru dan peserta didik lintas kelas (termasuk grafik tren kehadiran 7 hari terakhir), keterisian kapasitas kelas, status penautan akun orang tua, agenda resmi lembaga, dan laporan eksekutif bulanan.

<div align="center">
  <img src="docs/screenshots/02-admin-dashboard.webp" alt="Beranda Eksekutif Admin" width="100%" />
  <br />
  <sub><b>Beranda Eksekutif Admin</b> — Ringkasan KPI harian, tren kehadiran 7 hari, kapasitas kelas, penautan akun orang tua, dan agenda lembaga.</sub>
</div>

<br />

<div align="center">
  <img src="docs/screenshots/03-admin-laporan.webp" alt="Laporan Sekolah Lintas Kelas" width="100%" />
  <br />
  <sub><b>Laporan Sekolah Lintas Kelas</b> — Rekap kehadiran siswa, rata-rata asesmen bintang, capaian hafalan, presensi guru, serta ekspor Excel &amp; PDF.</sub>
</div>

---

### 3. Panel Wali Kelas / Guru (Pedagogik, Grafik &amp; Rapor)
Ruang kerja pedagogik terisolasi khusus kelas asuh untuk pencatatan presensi harian, penanganan izin/sakit murid, penilaian bintang 6 aspek, pengelolaan hafalan &amp; target murojaah, serta pencetakan rapor semester.

<div align="center">
  <img src="docs/screenshots/04-guru-dashboard.webp" alt="Beranda Wali Kelas" width="100%" />
  <br />
  <sub><b>Beranda Wali Kelas</b> — Ringkasan kehadiran kelas, tren mingguan, observasi terbaru, pemberitahuan izin murid, dan agenda lembaga.</sub>
</div>

<br />

<div align="center">
  <img src="docs/screenshots/06-guru-perkembangan-bulanan.webp" alt="Grafik Perkembangan 6 Bulan dan Penilaian Bintang Kelas" width="100%" />
  <br />
  <sub><b>Grafik 6 Bulan Terakhir &amp; Penilaian Bintang Kelas</b> — Visualisasi tren bulanan beserta input penilaian bintang 6 aspek seluruh murid dalam satu layar.</sub>
</div>

<br />

<div align="center">
  <img src="docs/screenshots/07-rapor-a4.webp" alt="Cetak Rapor Semester PAUD/TKQ Format A4" width="560" />
  <br />
  <sub><b>Rapor Semester Formal (Format A4 Siap Cetak / PDF)</b> — Identitas peserta didik, capaian 6 aspek beserta narasi stimulasi, rekap hafalan, kehadiran, dan kolom tanda tangan resmi.</sub>
</div>

---

### 4. Portal Orang Tua / Wali Murid (Desktop &amp; Mobile)
Dirancang intuitif di layar desktop maupun ponsel, mendukung **multi-anak (kakak-adik)** dalam satu akun dengan perpindahan profil anak aktif, pemantauan kehadiran, perkembangan 6 aspek, serta progres hafalan &amp; target murojaah rumah.

<table>
  <tr>
    <td width="66%" valign="top" align="center">
      <img src="docs/screenshots/08-orangtua-desktop.webp" alt="Portal Orang Tua Tampilan Desktop" width="100%" />
      <p align="center"><sub><b>Beranda Orang Tua (Desktop)</b> — Switcher multi-anak, kehadiran bulanan, ringkasan 6 aspek, hafalan, observasi &amp; informasi lembaga.</sub></p>
    </td>
    <td width="34%" valign="top" align="center">
      <img src="docs/screenshots/09-orangtua-mobile.webp" alt="Portal Orang Tua Tampilan Mobile" width="250" />
      <p align="center"><sub><b>Tampilan Mobile</b> — Kartu hero ringkas, grid aksi cepat 4&times;2, strip KPI &amp; navigasi bawah yang akrab di ponsel.</sub></p>
    </td>
  </tr>
</table>

<br />

<div align="center">
  <img src="docs/screenshots/10-hafalan-murojaah.webp" alt="Daftar Hafalan dan Target Murojaah Rumah" width="100%" />
  <br />
  <sub><b>Hafalan &amp; Target Murojaah Rumah</b> — Pantauan Surat Pendek, Doa Harian, Hadits Pilihan, dan Iqra dilengkapi catatan tajwid serta target latihan di rumah dari wali kelas.</sub>
</div>

---

## Peran &amp; Fitur Utama

1. **Admin Lembaga (Tata Usaha &amp; Kepala Sekolah)**
   - Kendali penuh atas tata kelola institusi dan data induk: **Manajemen Kelas &amp; Kapasitas**, **Manajemen Guru** (aturan 1 wali kelas per kelas + dukungan guru pendamping), **Data Induk Peserta Didik &amp; NIK 16 Digit**, serta **Manajemen Akun Orang Tua** (tautan kakak-adik &amp; reset sandi).
   - Mengelola **Presensi Kepegawaian Guru**, **Agenda &amp; Pengumuman Resmi** (dengan filter kategori &amp; sasaran audiens), **Laporan Eksekutif Lintas Kelas** (Excel &amp; PDF), serta **Pengaturan Lembaga, Tahun Ajaran, Semester, &amp; Kepala Sekolah**.
   - Tidak mencampuri input penilaian pedagogik harian milik Wali Kelas.

2. **Guru (Panel Wali Kelas — Terisolasi Khusus Kelas Asuh)**
   - Akses dibatasi ketat hanya untuk peserta didik pada kelas asuhnya (`guru.kelas_id` atau `guru.kelas_pendamping_id`).
   - Modul pedagogik lengkap sesuai standar PAUD/TKQ: **Presensi Harian Kelas**, **Penerimaan Izin &amp; Sakit Orang Tua** (tersinkron otomatis ke presensi kelas), **Asesmen 6 Aspek Perkembangan PAUD/TKQ** dengan predikat otomatis (`BSB`, `BSH`, `MB`, `BB`) dan grafik kurva interaktif, **Hafalan Surat Pendek, Doa, Hadits &amp; Iqra** beserta **Target Murojaah Rumah**, **Cetak Rapor Semester (A4)**, **Galeri Dokumentasi Kegiatan Kelas**, **Laporan Bulanan Kelas**, dan **Presensi Pribadi Guru**.

3. **Orang Tua / Wali Murid (Terisolasi Khusus Anak Tertaut)**
   - Pendaftaran mandiri diverifikasi melalui **16 digit NIK anak** yang terdaftar di Data Induk Sekolah.
   - Mendukung **Multi-Anak (Kakak-Adik)** dalam satu akun dengan pemilih anak aktif (`pilih_anak`).
   - Fitur kolaborasi rumah–sekolah: **Beranda Tumbuh Kembang Anak**, **Rekap Kehadiran Bulanan**, **Pengajuan Izin &amp; Sakit Daring**, **Pemantauan Grafik 6 Aspek &amp; Cetak Rapor Semester**, **Konfirmasi Murojaah Rumah**, **Galeri Foto Kelas**, dan **Pengumuman Resmi Sekolah**.

---

## Matriks Pemisahan Hak Akses (RBAC)

| Modul / Fitur | Admin Lembaga | Guru (Wali Kelas) | Orang Tua |
|---|:---:|:---:|:---:|
| Master Kelas, Kelompok Usia &amp; Kapasitas | CRUD Penuh | Hanya Kelas Asuh | Hanya Kelas Anak |
| Manajemen Akun Guru &amp; Penugasan Wali Kelas | CRUD + Reset Sandi | Tidak Ada | Kontak Wali Kelas |
| Data Induk Peserta Didik &amp; NIK 16 Digit | CRUD + Mutasi Kelas | Baca Murid Kelas Asuh | Baca Anak Tertaut |
| Manajemen Akun Orang Tua &amp; Tautan Anak | Kelola + Reset Sandi | Tidak Ada | Tautkan Adik/Kakak via NIK |
| Presensi Kepegawaian Seluruh Guru | Kelola &amp; Rekap Penuh | Hanya Presensi Pribadi | Tidak Ada |
| Ceklis Kehadiran Harian Anak | Pantau Rekap Lintas Kelas | Input Khusus Kelas Asuh | Lihat Riwayat Anak |
| Permohonan Izin &amp; Sakit Anak | — | Kelola &amp; Beri Balasan | Ajukan Izin/Sakit |
| Asesmen 6 Aspek Perkembangan PAUD/TKQ | Pantau Rata-rata | Input &amp; Kelola Kelas Asuh | Lihat Grafik &amp; Capaian Anak |
| Hafalan Surat, Doa, Hadits, Iqra &amp; Murojaah | Pantau Rekap | Input Materi &amp; Target Rumah | Kirim Konfirmasi Murojaah |
| Cetak Rapor Semester PAUD/TKQ (A4) | — | Cetak Rapor Murid Kelas | Cetak Rapor Anak Sendiri |
| Galeri Foto Kegiatan | — | Unggah &amp; Kelola Foto Kelas | Lihat Foto Kelas Anak |
| Agenda &amp; Pengumuman Resmi Sekolah | CRUD + Filter Sasaran | Lihat Info Guru/Semua | Lihat Info Ortu/Semua |
| Pengaturan Lembaga, TA, Semester, Kepsek | Kelola Penuh | Baca | Baca |

---

## Keamanan &amp; Tata Kelola Akses

- **Proteksi Autentikasi:** Form masuk dilindungi verifikasi **CAPTCHA** berbasis sesi, *hashing* kata sandi standar `password_hash` (`bcrypt`), dan regenerasi *session ID* saat login untuk mencegah *session fixation*.
- **Isolasi Peran &amp; Data:** Setiap *controller* dilindungi *guard* peran (`require_admin`, `require_guru`, `require_ortu`) serta validasi kepemilikan kelas/anak pada tingkat *query* dan *action*.
- **Proteksi Permintaan:** Dilengkapi token **CSRF** pada formulir serta pengecekan *same-origin* untuk aksi perubahan/penghapusan data.
- **Serah Terima Kredensial:** Demi menjaga keamanan lembaga, kredensial awal akun **Administrator**, **Wali Kelas**, dan **Orang Tua** tidak dicantumkan pada dokumentasi repositori. Kredensial diserahkan secara privat saat serah terima sistem dan wajib diperbarui sebelum digunakan di lingkungan produksi.

---

## Struktur Proyek

```text
binaku/
├── application/
│   ├── config/          # Konfigurasi database, routing, dan aplikasi CodeIgniter 3
│   ├── controllers/     # Auth.php, Admin.php, Guru.php, Orangtua.php
│   ├── helpers/         # auth_helper.php (guard RBAC) & app_helper.php (predikat, ikon, tanggal)
│   ├── models/          # Model data siswa, absensi, perkembangan, hafalan, izin, dokumentasi
│   └── views/           # Antarmuka Admin, Guru, Orang Tua, Auth, Rapor A4 & partials grafik
├── assets/
│   ├── css/             # app.css, login.css, register.css (Light & Dark tokens)
│   ├── fonts/           # Font lokal Plus Jakarta Sans (OFL)
│   ├── img/             # Logo lembaga, foto profil & dokumentasi kelas
│   └── js/              # app.js (grafik SVG interaktif, dropdown portal), login.js, vendor
├── database/
│   ├── db_binaku.sql                     # Skema lengkap + struktur awal database
│   ├── upgrade_v5_rbac_profesional.sql   # Skrip migrasi ke arsitektur RBAC v5
│   └── upgrade_guru_pendamping.sql       # Dukungan guru pendamping kelas
├── docs/screenshots/    # Dokumentasi visual antarmuka aplikasi (format WebP)
├── DESIGN.md            # Panduan sistem desain, palet warna & standar komponen UI
├── deploy.cmd           # Skrip deploy cepat ke C:\xampp\htdocs\binaku
├── export-db.cmd        # Skrip ekspor database db_binaku ke berkas SQL
└── sw.js                # Service Worker untuk dukungan PWA
```

---

## Instalasi &amp; Menjalankan Aplikasi

1. **Jalankan Layanan Server Lokal (XAMPP)**
   Buka **XAMPP Control Panel**, lalu aktifkan layanan **Apache** dan **MySQL**.

2. **Deploy ke Direktori Web (`htdocs`)**
   Jalankan `deploy.cmd` untuk menyalin proyek ke `C:\xampp\htdocs\binaku` (atau tautkan menggunakan *directory junction*).

3. **Konfigurasi &amp; Import Database**
   Buat database `db_binaku`, sesuaikan kredensial di `application/config/database.php` bila diperlukan, lalu import skema melalui **phpMyAdmin** atau **CLI**:
   - **Instalasi Baru:**
     ```bat
     C:\xampp\mysql\bin\mysql.exe -u root db_binaku < database\db_binaku.sql
     ```
   - **Upgrade dari Versi Sebelumnya:**
     Import `database/upgrade_v5_rbac_profesional.sql`, dilanjutkan `database/upgrade_guru_pendamping.sql`.

4. **Akses Aplikasi**
   Buka browser dan kunjungi **[http://localhost/binaku](http://localhost/binaku)**.

---

<div align="center">
  <sub>Dokumentasi sistem desain tersedia di <a href="DESIGN.md">DESIGN.md</a> &bull; Dikembangkan untuk <b>TKQ Binaul Iman</b></sub>
</div>
