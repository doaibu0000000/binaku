# DESIGN.md - Arah Desain Binaku (TKQ Binaul Iman)

Dokumen ini adalah sumber arah desain. Filter antislop (`antislop.md`) diterapkan
DI ATAS dokumen ini, bukan sebagai penggantinya. Setiap keputusan visual baru
wajib bisa ditulis alasannya satu baris (R-31) dan tidak boleh melanggar
pasangan kontras / istilah yang tercantum di sini.

## Identitas

Sistem informasi PAUD/TKQ yang dipakai tiga audiens dengan kebutuhan berbeda:
admin lembaga (desktop, sehari-hari), wali kelas (mobile & desktop), orang tua
(mobile, sekali-sekali, sering baru pertama kali pakai aplikasi sekolah).
Karena itu: desktop boleh padat data, mobile wajib akrab dan tanpa keraguan.

Pola mobile sengaja meniru keakraban aplikasi dompet digital GoPay/DANA
(kartu hero hijau, baris aksi cepat, bottom nav) - dipilih pemilik produk
supaya orang tua tidak belajar pola navigasi baru. Ini arahan pemilik, bukan
klon visual: warna, tipografi, dan komponen tetap milik aplikasi ini.

## Dial (wajib konsisten dari awal sampai akhir layar)

- ENERGY 2 (seimbang): sapaan hangat di hero, sisanya tenang dan kerja.
- RHYTHM 2 (konsisten dengan beberapa variasi): panel seragam, hero dan
  strip aksi cepat sebagai jeda komposisi.
- MOTION 1 (hover/aktif saja): transisi 0.1-0.3 detik pada hover, tekan,
  dan buka-tutup dialog; tanpa loop tanpa henti, tanpa reveal berjalan.

## Palet (R-29: maksimal 2-3 inti + aksen; kategori di luar hitungan ini)

Warna = makna, bukan dekorasi. Semua pasangan teks wajib lulus WCAG AA
4.5:1 (cek: `node anti-slop/contrast-check.js`).

- **Emerald (inti, `--brand`)**: identitas sekolah Islam; dipakai untuk
  aksi utama, tautan, ikon aksi cepat & tile KPI (satu warna seragam),
  status Hadir, dan hero mobile.
- **Emas (aksen, `--gold-vivid`)**: satu-satunya warna aksen bebas, dipakai
  hemat pada momen kunci (angka sorotan di hero, kategori pengumuman);
  juga status Sakit (`--gold` pekat untuk teks).
- **Status presensi (makna tetap)**: emerald = Hadir, emas = Sakit,
  biru = Izin, merah = Alpa. Warna ini TIDAK boleh dipakai sebagai
  dekorasi di luar makna statusnya.
- **Palet kategori 6 aspek & kategori hafalan/kegiatan** (teal, violet,
  rose): kode warna kategoris fungsional agar 6 aspek/genre bisa dibedakan
  sekilas; hanya di badge kategori, tidak pernah di tombol atau ikon aksi.
- Tema terang: abu-abu netral yang digelapkan dari putih (`--bg #d4d7d6`,
  `--surface #e3e7e5`) - permukaan sengaja tidak mendekati putih penuh
  (dulu `#f5f7f4`) dan TANPA corak kuning/hangat (arah pemilik: cukup
  digelapkan, bukan diubah warnanya). Aksen emerald menyatu dengan
  gradient hero (`--brand #136841`, dulu `#17794b`); chip tint hijau
  (`--brand-soft #cbe6d3`, dulu `#e2f3ea`) cukup pekat agar tetap hidup
  di atas permukaan abu-abu dan tidak tampak pudar. Tinta teks memakai
  hijau-abu gelap (`--text #1e2a23`, dulu hitam `#141b17`).
  Tema gelap: arang hijau. Teks tema gelap dibatasi puncaknya (`--text
  #dbe1e6`, bukan putih penuh); teks & tombol hero desktop juga dibatasi
  (`#e8efe9`, latar tombol `#e9f1ec`, bukan putih penuh). Kontras semua
  pasangan diverifikasi lewat `node anti-slop/contrast-check.js`.
  Default aplikasi mengikuti sistem (`system`);
  tombol ganti tema di topbar (desktop & beranda mobile; topbar halaman
  mobile selain beranda hanya judul). Panel pemilih tema di Profil Orang
  Tua dihapus (2026-11-16) karena duplikat tombol topbar (satu kontrol satu
  tempat); orang tua cukup tombol topbar, dan di mobile dari Beranda.
  Pemilih tema tetap ada di Pengaturan Admin dan Profil/Pengaturan Guru.

## Tipografi

- **Plus Jakarta Sans** (400/500/600/700/800) untuk seluruh aplikasi DAN
  halaman masuk/daftar. Alasan: humanis, ramah untuk konteks taman kanak-
  kanak tetapi punya bobot 800 yang tegas untuk angka KPI; mendukung
  bahasa Indonesia dengan baik; bukan font bawaan generik. Ditatahagikan
  sejak 2026-11-16 (`assets/fonts/`, subset latin, satu berkas variabel
  200-800, lisensi OFL) menggantikan Google Fonts: muat deterministik
  dari server sendiri sehingga teks tidak berkedip menukar bentuk saat
  pindah halaman, dan aplikasi tetap utuh tanpa internet.
- Angka selalu `tabular-nums` agar kolom statistik sejajar.
- Label kelompok kecil (MENU, RINGKASAN PER KELAS, header kolom tabel)
  memakai uppercase 10.5-11.5px dengan tracking 0.06-0.1em. Alasan:
  pemisah struktur yang harus terbaca sebagai "furnitur", bukan konten;
  dipakai hemat hanya pada label pengelompok.

## Motif identitas

- **Kertas titik emerald**: tekstur titik 20px + satu pantulan emas lembut
  di pojok, pada permukaan hero emerald (beranda mobile, beranda desktop
  admin & wali kelas, & panel masuk). Alasan: menghadirkan kesan buku titik
  sekolah pada momen pertama aplikasi; tidak pernah di panel biasa.
  Perluasan ke beranda desktop disetujui pemilik (2026-11-15) mengikuti
  referensi dashboard sekolah (kartu sambutan berwarna di puncak);
  perluasan ke beranda wali kelas menyusul keseragaman (2026-11-16,
  saat penataan ulang beranda guru mengikuti beranda admin).
- **Tumpukan kertas miring** pada kartu masuk/daftar (dua lembar gelap
  terputar di belakang kartu). Alasan: kesan arsip/berkas sekolah, membedai
  layar masuk dari kartu formulir biasa.

## Komponen: keputusan baku

- **Tabel kontrol desktop** (presensi guru dkk): teks & tombol TIDAK pernah
  menumpuk ke bawah di lebar desktop (semua satu baris; dulu tombol status
  menumpuk 2x2 dan sub check-in menggulung 3 baris). Bila lebar panel tak
  cukup, tabel menggulir horizontal dengan scrollbar tipis yang selalu
  terlihat (arah pemilik: munculkan scrollbar, bukan lipat konten).
- **Hero beranda admin** (desktop & mobile): salam + tahun ajaran + dua aksi
  utama (Presensi Guru, Laporan Eksekutif). Baris aksi cepat desktop dihapus
  karena aksinya sudah terwakili hero & sidebar; satu fakta satu tempat.
- **Hero beranda wali kelas** (desktop, pola sama dengan admin, 2026-11-16):
  salam + identitas kelas & TA + dua aksi utama (Absen Kelas, Presensi Saya).
  kelas-banner dan baris aksi cepat (qa-bar) desktop dihapus, alasannya sama:
  isinya sudah terwakili hero & sidebar; satu fakta satu tempat.
- **KPI beranda admin** (3 kartu): Guru Hadir, Orang Tua Terhubung, Wali
  Belum Ditetapkan. Total peserta didik sengaja bukan kartu terpisah karena
  sudah menjadi pembagi yang jelas (0/9 kehadiran, 9/92 kursi); satu angka
  hanya tampil sebagai angka utama di satu tempat (anti-duplikasi).
- **KPI beranda wali kelas** (3 kartu, pola sama dengan admin): Presensi
  Saya (status, bukan angka karena sifatnya keadaan harian), Izin Ortu
  Menunggu, Observasi Terbaru. Jumlah murid sengaja bukan kartu karena
  sudah menjadi pembagi panel kehadiran (x/y hadir); banner izin terpisah
  dihapus karena KPI sudah mengangkat fakta yang sama (anti-duplikasi).
- **Hero & KPI beranda orang tua** (desktop, pola sama, 2026-11-16): hero
  menyapa + identitas anak aktif; dua aksi utama (Ajukan Izin/Sakit, Cetak
  Rapor). kelas-banner, baris aksi cepat desktop, dan kartu "Hadir Bulan
  Ini" dihapus, alasannya sama: isinya terwakili hero, panel Ringkasan
  Kehadiran (persen + rincian status + riwayat), dan sidebar. KPI tiga
  kartu: Kehadiran Hari Ini (status), Capaian 6 Aspek, Hafalan Lancar.
  NIK & usia anak tidak lagi di beranda (cukup di Profil); kontak Wali
  Kelas pindah ke panel Informasi Lembaga bersama kontak resmi lain.
- **Mini chart kehadiran 7 hari** (beranda admin & wali kelas): bar harian
  dari tabel absensi nyata (grafik_rentang), hari ini disorot, tanggal
  tanpa catatan tampil nol. Alasan: menjawab "apakah kehadiran minggu ini
  sehat?" secara visual; tidak ada chart tanpa pertanyaan.
- **Panel sebaris sama tinggi** (grid stretch) dengan kaki panel kapasitas
  berisi agregat nyata (kursi terisi, wali belum ditetapkan, okupansi).
  Alasan: rongaa kosong antar baris terlihat seperti halaman belum selesai;
  whitespace hanya terasa disengaja bila berhenti di dalam kartu.
  Aturan yang sama diterapkan pada set-grid halaman Profil Orang Tua lewat
  varian opt-in `set-grid stretch` (2026-11-16); rongga yang tersisa diisi
  konten yang benar-benar berguna, bukan dekorasi.
- **Panduan langkah bernomor (`.langkah`)**: untuk alur yang orang tua
  kerjakan sekali saja (menautkan anak via NIK): 3 langkah berbahasa
  sehari-hari + catatan aturan nyata (satu NIK satu akun orang tua; NIK
  tak ditemukan = hubungi Admin). Alasan: banyak orang tua baru pertama
  kali memakai aplikasi sekolah; panduan singkat mengurangi kebingungan
  tanpa mengubah fungsi form. Semua isi langkah berasal dari perilaku
  controller, bukan karangan.
- **Aksi jarang hidup di balik dialog, bukan panel permanen** (2026-11-16):
  ganti sandi di profil orang tua jadi tombol "Ganti Kata Sandi" berdampingan
  dengan "Simpan Perubahan"; dialog memakai varian `popup-lapis.saja`
  (SELALU overlay di semua ukuran layar, beda dari popup kelas & kegiatan
  yang di desktop tampil inline). Alasan: hierarki frekuensi - form edit
  profil dipakai rutin, ganti sandi jarang; aksi jarang tidak boleh menempati
  panel permanen dan dialog membuat momen penggantian terasa sengaja (aman).
  Setelah sukses, halaman dimuat ulang (reload) agar dialog tertutup sendiri.
- **Radius**: input & tombol 8-12px (`--r-s`/`--r-m`); panel 18-20px;
  pill 999px HANYA untuk badge status dan chip kapsul. Alasan: bentuk
  kapsul menandai "label status", bukan alat isi.
- **Panah (arrow_r)** hanya pada tautan navigasi section ("Kelola Kelas >",
  "Semua >", "Laporan >") sebagai isyarat "ada halaman lanjutan"; tidak
  pernah di tombol aksi, tile KPI, atau tombol simpan.
- **Bayangan**: panel mendapat `--shadow-1` tipis; hanya hero (semua
  beranda) dan dialog yang boleh naik (`--shadow-2`). Tidak ada glow
  selain pantulan emas hero (satu elemen).
- **Ikon**: set SVG inline milik aplikasi ini, dipilih per relevansi isi
  (bintang untuk penilaian bintang, buku untuk hafalan). Tidak memakai
  ikon generik AI (sparkle/robot/orb).
- **Empty/loading/error**: setiap tampilan data wajib punya empty state
  yang menjelaskan penyebab + satu aksi pengisinya (pola sudah berlaku,
  pertahankan).
- **Validasi form**: pesan kesalahan tampil sebagai teks merah kecil di
  bawah kolom yang gagal + kolom disorot merah (`.input.gagal`,
  `.pesan-salah`), bukan bubble bawaan browser yang tak bisa distyling.
  Pesan berasal dari `data-pesan`; hilang otomatis saat pengguna mengetik.
- **Dropdown pilihan (`.sel-dd`, 2026-11-16)**: semua `<select>` dirender
  sebagai trigger kotak input + panel opsi yang di-portal ke akhir `body`
  (posisi fixed mengikuti trigger; balik ke atas saat ruang bawah habis;
  tinggi maksimum dengan gulir internal). Alasan: panel yang menempel di
  dalam kartu dulu terpotong `overflow:hidden` panel sehingga opsi teratas
  tak terjangkau. Opsi memakai hierarki dua baris (nama sebagai teks utama,
  metadata NIK/kelas/email sebagai baris kecil lewat `data-sub`) agar nomor
  16 digit tidak menenggelamkan nama; opsi aktif diberi latar brand-soft +
  tanda centang. Saat terbuka, trigger memakai bahasa fokus `.input`
  (border brand + ring tipis) yang sama dengan kolom aktif lain, bukan
  ring ganda tebal. Panel membuka memudar-masuk dan menutup langsung
  tegas (transisi hanya di keadaan `.buka`): dulu menutup ikut memudar
  sehingga saat berpindah dropdown, bayangan opsi panel lama tampil
  bersama panel baru dan teks terlihat merayap menimpa konten. Lebar kotak
  saat select native masih tampil (mengikuti opsi terpanjang) dipertahankan
  sebagai `min-width`: pertukaran ke trigger custom saat halaman pertama
  tampil tidak menggeser ukuran, dan kotak tidak berkedip menyusut-membesar
  tiap kali nilai berganti - perilaku sama dengan select native (2026-11-16).
- **Anti-himpit di lebar menengah (2026-11-16)**: teks tidak boleh melipat
  satu kata per baris. (1) Baris `.list` yang punya `.aksi`: di desktop
  (>=641px) teks `.n` berhenti di lebar minimum terbaca (220px) dan `.aksi`
  turun ke baris sendiri rata kanan saat tak muat - dipicu kekurangan ruang,
  bukan viewport; baris berbadge tanpa aksi tak terpengaruh (`:has(.aksi)`).
  Alasan: kolom kanan `.set-grid` di lebar 1081-1350px dulu menyusutkan teks
  hafalan/riwayat jadi kolom koran rusak. (2) Tabel izin `.t-izin`: lebar
  minimum per kolom (tanggal 115, murid 190, alasan 230, status 145,
  tindakan 205) sehingga `.tabel-wrap` menggulir horizontal saat panel tak
  cukup - mengikuti arah pemilik untuk tabel kontrol: scrollbar tipis
  terlihat, bukan konten yang melipat rusak. Tombol hapus di list riwayat
  observasi & izin orang tua kini dibungkus `.aksi` agar ikut pola ini dan
  mendapat gaya borderless mobile yang sama.
- **Form guru: peran penugasan terpisah (2026-11-17)**: dropdown kelas tidak lagi
  meng-disable kelas berwali; label kelas terisi jadi info ("Wali: X" /
  "Pendamping: Y" berisi daftar seluruh pendamping kelas itu), peran dipilih lewat
  select tersendiri (Wali Kelas / Guru Pendamping), dan server menentukan kolom
  tujuan (`kelas_id` UNIQUE tetap 1 wali per kelas; `kelas_pendamping_id` tanpa
  UNIQUE karena pendamping boleh lebih dari satu, diputus bersama klien 2026-11-17).
  Alasan: aturan "1 kelas 1 wali" diperluas menjadi "1 wali + N pendamping".
  Label peran di panel guru mengikuti sesi login (hero, profil, ttd rapor).
- **Kolom tanggal izin = kartu waktu (arah pemilik, 2026-11-16)**: jam
  pengajuan tebal di atas, hari izin kecil di bawah (`jam-izin`), selalu
  dua baris tanpa label tambahan; tanggal verbal panjang tidak dipakai
  lagi. Tanggal yang tampil selalu hari izin (acuan kehadiran kelas),
  bukan hari pengajuan. Alasan: rapat seperti cap waktu; satu fakta
  satu tempat.

## Istilah baku (temuan audit #9)

- Akun orang tua: **"Akun Orang Tua"** (bukan "Akun Wali").
- Guru pemegang kelas: **"Wali Kelas"**.
- Guru kedua satu kelas: **"Guru Pendamping"** (2026-11-17, permintaan sekolah:
  1 kelas = 1 wali + N pendamping, semuanya akses penuh panel; jumlah pendamping
  tak dibatasi karena pendamping PG bisa ikut menolong kelas TK saat ujian).
- Kelas yang diampu: **"Kelas Wali"** (bukan "kelas asuh").
- Peserta didik: "Peserta Didik" (label resmi admin), "murid" (konteks
  kelas guru), "siswa" (statistik). Satu istilah per konteks, jangan
  dicampur dalam satu kalimat.
- Konjungsi pada label UI: "dan" pada kalimat penuh, "&" hanya pada judul
  panel pendek ("Hafalan & Doa").

## Aset

- Logo sekolah (`assets/img/logo.png`) dan logo YPI sudah ada dan dipakai;
  tidak ada aset karangan. Avatar selalu inisial atau foto asli pengguna.
- Angka di KPI/laporan selalu dari database; tidak boleh ada angka contoh
  yang tampak nyata.
