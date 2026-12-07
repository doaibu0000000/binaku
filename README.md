# TKQ Binaul Iman: Sistem Informasi Akademik, Perkembangan PAUD & Tahfidz (v5 RBAC Profesional)

Aplikasi web berbasis **PHP + CodeIgniter 3.1.13 + MySQL** (dijalankan di XAMPP) dengan pemisahan wewenang (**Role-Based Access Control / RBAC**) yang tegas dan profesional antara **Admin Lembaga**, **Wali Kelas (Guru)**, dan **Orang Tua / Wali Murid**:

1. **Admin Lembaga (Tata Usaha & Kepala Sekolah)**:
   - Memegang kendali penuh atas tata kelola institusi dan data induk (`Manajemen Kelas & Kapasitas`, `Manajemen Wali Kelas` dengan aturan 1 wali kelas per kelas, `Data Induk Peserta Didik & NIK 16 Digit`, `Manajemen Akun Orang Tua` termasuk tautan kakak-adik & reset sandi, `Presensi Kepegawaian Guru`, `Agenda & Pengumuman Resmi` dengan kategori & sasaran audiens, `Laporan Eksekutif Lintas Kelas`, serta `Pengaturan Lembaga, Tahun Ajaran, Semester, & Kepala Sekolah`).
   - Tidak mencampuri input penilaian pedagogik harian di dalam kelas.
2. **Guru (Panel Wali Kelas — Terisolasi Khusus Kelas Asuhnya)**:
   - Setiap guru hanya mengelola murid pada kelas wali yang ditugaskan kepadanya (`guru.kelas_id`).
   - Fitur pedagogik lengkap sesuai standar PAUD/TKQ: **Ceklis Kehadiran Harian Kelas**, **Verifikasi Permohonan Izin & Sakit dari Orang Tua** (otomatis tersinkron ke buku absensi kelas saat disetujui), **Observasi 6 Aspek Perkembangan PAUD/TKQ** (`NAM`, `Fisik-Motorik`, `Kognitif`, `Bahasa`, `Sosial-Emosional`, `Seni`) dengan predikat otomatis (`BSB`, `BSH`, `MB`, `BB`), **Hafalan Surat Pendek, Doa Harian, Hadits & Iqra** beserta **Target Murojaah Rumah**, **Cetak Rapor Semester PAUD/TKQ (A4)**, **Galeri Foto Kegiatan Kelas**, **Laporan Bulanan Kelas Wali**, dan **Presensi Pribadi Guru**.
3. **Orang Tua / Wali Murid (Terisolasi Khusus Anak Kandung/Asori yang Tertaut)**:
   - Pendaftaran mandiri diverifikasi ketat menggunakan **16 digit NIK anak** yang terdaftar di Data Induk Sekolah.
   - Mendukung **Multi-Anak (Kakak-Adik)** dalam satu akun orang tua dengan pemilih anak aktif (`pilih_anak`).
   - Fitur kolaborasi rumah-sekolah: **Beranda Tumbuh Kembang Anak**, **Rekap Kehadiran Bulanan**, **Pengajuan Izin & Sakit Online ke Wali Kelas**, **Pemantauan 6 Aspek Perkembangan PAUD & Cetak Rapor Semester**, **Konfirmasi Latihan Murojaah di Rumah** (umpan balik langsung ke Wali Kelas), **Galeri Dokumentasi Kelas Anak**, dan **Info & Pengumuman Sekolah**.

---

## 1. Persiapan & Menjalankan Aplikasi

1. **Start XAMPP**: Buka XAMPP Control Panel -> **Start** Apache dan **Start** MySQL.
2. **Import Database**:
   - **Database Baru / Lengkap**: Import `database/db_binaku.sql` lewat phpMyAdmin atau CLI:
     ```bat
     C:\xampp\mysql\bin\mysql.exe -u root db_binaku < database\db_binaku.sql
     ```
   - **Upgrade dari Versi Lama**: Import `database/upgrade_v5_rbac_profesional.sql`.
3. **Buka Aplikasi**: **http://localhost/binaku**

---

## 2. Matriks Pemisahan Hak Akses (RBAC)

| Modul / Fitur | Admin Lembaga | Guru (Wali Kelas) | Orang Tua |
|---|:---:|:---:|:---:|
| Master Kelas, Kelompok Usia & Kapasitas | CRUD Penuh | Hanya Kelas Wali | Hanya Kelas Anak |
| Manajemen Akun Guru & Penugasan Wali Kelas | CRUD + Reset Sandi | Tidak Ada | Kontak Wali Kelas |
| Data Induk Peserta Didik & NIK 16 Digit | CRUD + Mutasi Kelas | Baca Murid Kelas Wali | Baca Anak Tertaut |
| Manajemen Akun Orang Tua & Tautan Anak | Kelola + Reset Sandi | Tidak Ada | Tautkan Adik/Kakak via NIK |
| Presensi Kepegawaian Seluruh Guru | Kelola & Rekap Penuh | Hanya Presensi Pribadi | Tidak Ada |
| Ceklis Kehadiran Harian Anak | Pantau Rekap Lintas Kelas | Input Khusus Kelas Wali | Lihat Riwayat Anak |
| Permohonan Izin & Sakit Anak | — | Setujui / Tolak + Balasan | Ajukan Izin/Sakit |
| Asesmen 6 Aspek Perkembangan PAUD/TKQ | Pantau Rata-rata | Input & Kelola Kelas Wali | Lihat Capaian Anak |
| Hafalan Surat, Doa, Hadits, Iqra & Murojaah | Pantau Rekap | Input Materi & Target Rumah | Kirim Konfirmasi Murojaah |
| Cetak Rapor Semester PAUD/TKQ (A4) | — | Cetak Rapor Murid Kelas | Cetak Rapor Anak Sendiri |
| Galeri Foto Kegiatan | — | Unggah & Kelola Foto Kelas | Lihat Foto Kelas Anak |
| Agenda & Pengumuman Resmi Sekolah | CRUD + Filter Sasaran | Lihat Info Guru/Semua | Lihat Info Ortu/Semua |
| Pengaturan Lembaga, TA, Semester, Kepsek | Kelola Penuh | Baca | Baca |
