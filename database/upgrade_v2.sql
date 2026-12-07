-- ============================================================
-- Upgrade v2 (2026-11-14): Peran Admin + fitur Perkembangan,
-- Dokumentasi, Laporan.
-- Jalankan SEKALI di database yang sudah ada:
--   phpMyAdmin: Import file ini pada database db_binaku
--   CLI: C:\xampp\mysql\bin\mysql.exe -u root db_binaku < database\upgrade_v2.sql
-- ============================================================
USE `db_binaku`;

-- 1. Tambah peran 'admin' pada tabel users
ALTER TABLE `users`
  MODIFY `role` ENUM('admin','guru','orangtua') NOT NULL DEFAULT 'orangtua';

-- 2. Tabel aktivitas kini bernama perkembangan (data ikut terbawa)
RENAME TABLE `aktivitas` TO `perkembangan`;

-- 3. Tabel baru: dokumentasi (foto kegiatan untuk galeri)
CREATE TABLE IF NOT EXISTS `dokumentasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `foto` varchar(100) NOT NULL COMMENT 'nama file di assets/img/dokumentasi',
  `guru_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_dok_guru` (`guru_user_id`),
  CONSTRAINT `fk_dok_guru` FOREIGN KEY (`guru_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Akun admin (ganti kata sandinya setelah masuk pertama kali)
--    Email: admin@binauliman.sch.id  Kata sandi: admin123
INSERT INTO `users` (`nama`, `email`, `password`, `role`, `aktif`)
SELECT 'Administrator', 'admin@binauliman.sch.id',
       '$2y$12$N.cz1OB2fwxqTVCUEQpko.a0f5ZHrKJXcN0gt9Z4LqSNTn9yHzkXy', 'admin', 1
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `role` = 'admin');

-- 5. Penamaan kelas: TK A, TK B1, TK B2, Playgroup Pagi, Playgroup Siang
--    (ID kelas tidak berubah sehingga data anak & kelas asuh guru tetap aman;
--     kelas C dan B menyesuaikan nama, Playgroup mengganti "Play Group")
UPDATE `kelas` SET `nama` = 'TK A',            `urutan` = 1 WHERE `id` = 3;
UPDATE `kelas` SET `nama` = 'TK B1',           `urutan` = 2 WHERE `id` = 4;
UPDATE `kelas` SET `nama` = 'TK B2',           `urutan` = 3 WHERE `id` = 5;
UPDATE `kelas` SET `nama` = 'Playgroup Pagi',  `urutan` = 4 WHERE `id` = 1;
UPDATE `kelas` SET `nama` = 'Playgroup Siang', `urutan` = 5 WHERE `id` = 2;
