<div align="center">
  <img src="assets/img/logo.png" alt="Logo TKQ Binaul Iman" width="88" />
  <h1>TKQ Binaul Iman — Sistem Informasi Akademik, Perkembangan PAUD &amp; Tahfidz</h1>
  <p>
    Aplikasi manajemen sekolah PAUD/TKQ berbasis <strong>PHP + CodeIgniter 3.1.13 + MySQL</strong> dengan pemisahan wewenang <strong>Role-Based Access Control (RBAC)</strong> yang tegas antara <strong>Admin Lembaga</strong>, <strong>Wali Kelas (Guru)</strong>, dan <strong>Orang Tua / Wali Murid</strong>.
  </p>

  <p>
    <img src="https://img.shields.io/badge/PHP-7.4%2B%20%2F%208.x-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP" />
    <img src="https://img.shields.io/badge/CodeIgniter-3.1.13-EF4223?style=flat-square&logo=codeigniter&logoColor=white" alt="CodeIgniter 3.1.13" />
    <img src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" />
    <img src="https://img.shields.io/badge/Arsitektur-RBAC%203%20Peran-136841?style=flat-square" alt="RBAC 3 Peran" />
    <img src="https://img.shields.io/badge/UI-Light%20%26%20Dark%20Mode-1e2a23?style=flat-square" alt="Dual Theme" />
  </p>

  <p>
    <a href="#tampilan-aplikasi">Tampilan Aplikasi</a> &bull;
    <a href="#peran--fitur-utama">Peran &amp; Fitur</a> &bull;
    <a href="#matriks-pemisahan-hak-akses-rbac">Matriks RBAC</a> &bull;
    <a href="#instalasi--menjalankan-aplikasi">Instalasi</a> &bull;
    <a href="#akun-demo">Akun Demo</a>
  </p>
</div>

<br />

<div align="center">
  <img src="docs/screenshots/05-guru-perkembangan-mingguan.webp" alt="Grafik Perkembangan 6 Aspek PAUD/TKQ - TKQ Binaul Iman" width="100%" />
  <br />
  <sub><em>Grafik perkembangan interaktif 6 aspek PAUD/TKQ (mingguan &amp; bulanan) dengan predikat otomatis (BSB, BSH, MB, BB) dan kartu penilaian bintang kelas.</em></sub>
</div>

---

## Ringkasan Sistem

**Binaku (TKQ Binaul Iman)** dirancang untuk menjembatani tata kelola administrasi sekolah, asesmen harian guru di kelas, dan pemantauan tumbuh kembang anak oleh orang tua secara real-time dalam satu platform web responsif (**Desktop &amp; Mobile**).

### Keunggulan Utama
- **Isolasi Hak Akses Ketat (RBAC):** Tata kelola data induk berada di tangan Admin, aktivitas pedagogik terisolasi per kelas wali (`guru.kelas_id` / `kelas_pendamping_id`), dan Portal Orang Tua hanya menampilkan anak kandung/asuh yang tertaut via **NIK 16 digit**.
- **Grafik Perkembangan 6 Aspek PAUD/TKQ:** Pemantauan kurva progres mingguan (8 minggu terakhir) dan bulanan (6 bulan terakhir) untuk *Nilai Agama &amp; Moral*, *Fisik-Motorik*, *Kognitif*, *Bahasa*, *Sosial-Emosional*, dan *Seni &amp; Kreativitas*.
- **Kolaborasi Rumah–Sekolah:** Guru menetapkan target murojaah harian; orang tua dapat mengonfirmasi latihan murojaah dari rumah serta mengajukan izin/sakit secara daring yang otomatis tersinkron ke buku absensi kelas.
- **Rapor Cetak A4 &amp; Ekspor Laporan:** Rapor perkembangan semester siap cetak/PDF format A4 beserta ekspor rekap kehadiran lintas kelas ke Excel &amp; PDF.
- **Desain Adaptif &amp; Dual Tema:** Mendukung **Light &amp; Dark Mode**, tipografi lokal *Plus Jakarta Sans*, serta antarmuka mobile khusus orang tua/guru dengan navigasi cepat.

---

## Tampilan Aplikasi

### 1. Halaman Masuk (Autentikasi &amp; Keamanan)
Halaman autentikasi dengan desain kartu arsip bertumpuk bernuansa emerald, validasi input berbahasa Indonesia, serta proteksi **CAPTCHA** acak berbasis sesi dan pendaftaran mandiri orang tua terverifikasi NIK 16 digit.

<div align="center">
  <img src="docs/screenshots/01-login.webp" alt="Halaman Login TKQ Binaul Iman" width="540" />
</div>

---

### 2. Panel Administrator (Tata Kelola Lembaga)
Memantau kehadiran guru dan siswa secara agregat (termasuk grafik tren kehadiran 7 hari terakhir), keterisian kapasitas kelas, penautan akun orang tua, agenda resmi, serta rekap eksekutif lintas kelas.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="docs/screenshots/02-admin-dashboard.webp" alt="Beranda Eksekutif Admin" width="100%" />
      <p align="center"><sub><b>Beranda Eksekutif Admin</b> — KPI guru hadir, tautan orang tua, grafik tren 7 hari, kapasitas kelas &amp; agenda.</sub></p>
    </td>
    <td width="50%" valign="top">
      <img src="docs/screenshots/03-admin-laporan.webp" alt="Laporan Eksekutif Sekolah" width="100%" />
      <p align="center"><sub><b>Laporan Sekolah Lintas Kelas</b> — Rekap kehadiran, rata-rata asesmen bintang, capaian hafalan &amp; ekspor Excel/PDF.</sub></p>
    </td>
  </tr>
</table>

---

### 3. Panel Wali Kelas / Guru (Pedagogik, Grafik &amp; Rapor)
Ruang kerja wali kelas untuk mencatat absensi harian murid, menerima notifikasi izin/sakit orang tua, memberi penilaian bintang 6 aspek, mengelola hafalan &amp; target murojaah, serta mencetak rapor semester.

<table>
  <tr>
    <td width="54%" valign="top">
      <img src="docs/screenshots/04-guru-dashboard.webp" alt="Beranda Wali Kelas" width="100%" />
      <p align="center"><sub><b>Beranda Wali Kelas</b> — Ringkasan kehadiran kelas, observasi terbaru, izin murid &amp; agenda lembaga.</sub></p>
    </td>
    <td width="46%" valign="top">
      <img src="docs/screenshots/06-guru-perkembangan-bulanan.webp" alt="Grafik Perkembangan 6 Bulan & Penilaian Bintang Kelas" width="100%" />
      <p align="center"><sub><b>Grafik 6 Bulan Terakhir &amp; Penilaian Bintang</b> — Input nilai bintang seluruh murid per aspek dalam satu layar.</sub></p>
    </td>
  </tr>
</table>

<div align="center">
  <img src="docs/screenshots/07-rapor-a4.webp" alt="Cetak Rapor Semester PAUD/TKQ A4" width="600" />
  <br />
  <sub><b>Rapor Semester Formal (A4 Siap Cetak / PDF)</b> — Memuat identitas peserta didik, deskripsi capaian 6 aspek, rekap hafalan surat/doa/hadits/Iqra, kehadiran &amp; kolom tanda tangan resmi.</sub>
</div>

---

### 4. Portal Orang Tua / Wali Murid (Desktop &amp; Mobile)
Dirancang akrab dan responsif baik di layar desktop maupun ponsel, mendukung **multi-anak (kakak-adik)** dalam satu akun dengan pemilih anak aktif, rekap kehadiran, pemantauan hafalan, dan galeri foto kegiatan kelas.

<table>
  <tr>
    <td width="67%" valign="top">
      <img src="docs/screenshots/08-orangtua-desktop.webp" alt="Portal Orang Tua Tampilan Desktop" width="100%" />
      <p align="center"><sub><b>Beranda Orang Tua (Desktop)</b> — Switcher multi-anak, persentase hadir bulanan, ringkasan 6 aspek &amp; target murojaah.</sub></p>
    </td>
    <td width="33%" valign="top" align="center">
      <img src="docs/screenshots/09-orangtua-mobile.webp" alt="Portal Orang Tua Tampilan Mobile" width="265" />
      <p align="center"><sub><b>Tampilan Mobile</b> — Hero ringkas, grid aksi cepat 4&times;2, strip KPI &amp; navigasi bawah.</sub></p>
    </td>
  </tr>
</table>

<div align="center">
  <img src="docs/screenshots/10-hafalan-murojaah.webp" alt="Daftar Hafalan dan Target Murojaah Rumah" width="88%" />
  <br />
  <sub><b>Hafalan &amp; Murojaah Rumah</b> — Progres Surat Pendek, Doa Harian, Hadits Pilihan &amp; Iqra beserta target latihan di rumah dari wali kelas.</sub>
</div>

---

## Peran &amp; Fitur Utama

1. **Admin Lembaga (Tata Usaha &amp; Kepala Sekolah)**
   - Memegang kendali penuh atas tata kelola institusi dan data induk (`Manajemen Kelas & Kapasitas`, `Manajemen Wali Kelas` dengan aturan 1 wali kelas per kelas + guru pendamping, `Data Induk Peserta Didik & NIK 16 Digit`, `Manajemen Akun Orang Tua` termasuk tautan kakak-adik &amp; reset sandi).
   - Mengelola `Presensi Kepegawaian Guru`, `Agenda & Pengumuman Resmi` dengan kategori &amp; sasaran audiens, `Laporan Eksekutif Lintas Kelas` (Excel &amp; PDF), serta `Pengaturan Lembaga, Tahun Ajaran, Semester, & Kepala Sekolah`.
   - Tidak mencampuri input penilaian pedagogik harian di dalam kelas.

2. **Guru (Panel Wali Kelas — Terisolasi Khusus Kelas Asuhnya)**
   - Setiap guru hanya mengelola murid pada kelas asuh yang ditugaskan kepadanya (`guru.kelas_id` atau `guru.kelas_pendamping_id`).
   - Fitur pedagogik lengkap sesuai standar PAUD/TKQ: **Ceklis Kehadiran Harian Kelas**, **Penerimaan &amp; Tanggapan Izin/Sakit Orang Tua** (otomatis tersinkron ke buku absensi kelas), **Observasi 6 Aspek Perkembangan PAUD/TKQ** (`NAM`, `Fisik-Motorik`, `Kognitif`, `Bahasa`, `Sosial-Emosional`, `Seni`) dengan grafik &amp; predikat otomatis (`BSB`, `BSH`, `MB`, `BB`), **Hafalan Surat Pendek, Doa Harian, Hadits &amp; Iqra** beserta **Target Murojaah Rumah**, **Cetak Rapor Semester (A4)**, **Galeri Foto Kegiatan Kelas**, **Laporan Bulanan Kelas**, dan **Presensi Pribadi Guru**.

3. **Orang Tua / Wali Murid (Terisolasi Khusus Anak yang Tertaut)**
   - Pendaftaran mandiri diverifikasi ketat menggunakan **16 digit NIK anak** yang terdaftar di Data Induk Sekolah.
   - Mendukung **Multi-Anak (Kakak-Adik)** dalam satu akun orang tua dengan pemilih anak aktif (`pilih_anak`).
   - Fitur kolaborasi rumah–sekolah: **Beranda Tumbuh Kembang Anak**, **Rekap Kehadiran Bulanan**, **Pengajuan Izin &amp; Sakit Online ke Wali Kelas**, **Pemantauan Grafik 6 Aspek &amp; Cetak Rapor Semester**, **Konfirmasi Latihan Murojaah di Rumah**, **Galeri Dokumentasi Kelas**, dan **Info &amp; Pengumuman Sekolah**.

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
│   ├── db_binaku.sql                     # Skema lengkap + data awal siap pakai
│   ├── upgrade_v5_rbac_profesional.sql   # Skrip migrasi ke arsitektur RBAC v5
│   └── upgrade_guru_pendamping.sql       # Dukungan guru pendamping kelas
├── docs/screenshots/    # Tangkapan layar aplikasi untuk dokumentasi
├── DESIGN.md            # Panduan arah desain, palet warna & standar komponen UI
├── deploy.cmd           # Skrip deploy cepat ke C:\xampp\htdocs\binaku
├── export-db.cmd        # Skrip ekspor database db_binaku ke SQL
└── sw.js                # Service Worker untuk dukungan PWA
```

---

## Instalasi &amp; Menjalankan Aplikasi

1. **Jalankan XAMPP**
   Buka **XAMPP Control Panel**, lalu klik **Start** pada layanan **Apache** dan **MySQL**.

2. **Deploy ke `htdocs` (jika folder proyek berada di luar XAMPP)**
   Jalankan `deploy.cmd` untuk menyalin proyek ke `C:\xampp\htdocs\binaku` (atau buat *directory junction*).

3. **Import Database**
   Buat database `db_binaku`, lalu import file SQL lewat **phpMyAdmin** atau **CLI**:
   - **Database Baru / Lengkap:**
     ```bat
     C:\xampp\mysql\bin\mysql.exe -u root db_binaku < database\db_binaku.sql
     ```
   - **Upgrade dari Versi Lama:**
     Import `database/upgrade_v5_rbac_profesional.sql` diikuti `database/upgrade_guru_pendamping.sql`.

4. **Buka di Browser**
   Akses **[http://localhost/binaku](http://localhost/binaku)** melalui browser.

---

## Akun Demo

Gunakan kredensial berikut untuk mencoba masing-masing peran setelah mengimpor `database/db_binaku.sql`:

| Peran | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@binauliman.sch.id` | `admin123` | Akses penuh tata kelola lembaga &amp; laporan lintas kelas |
| **Guru (Wali Kelas TK A)** | `guru@binauliman.sch.id` | `guru123` | Mengelola kelas asuh TK A (Bu Nur Aisyah) |
| **Orang Tua / Wali Murid** | `ortu.demo@gmail.com` | `ortu123` | Memantau tumbuh kembang anak tertaut (Bpk. Ahmad) |

---

<div align="center">
  <sub>Dokumentasi arah desain visual tersedia di <a href="DESIGN.md">DESIGN.md</a> &bull; Dibangun untuk <b>TKQ Binaul Iman</b></sub>
</div>
