-- ============================================================================
-- TKQ Binaul Iman - Upgrade v5: RBAC Profesional & Isolasi Peran Penuh
-- Aman dijalankan berulang (idempotent via INFORMATION_SCHEMA)
-- ============================================================================

SET NAMES utf8mb4;

-- 1. Bersihkan kolom usang nis (anak) dan nip (guru)
SET @col_nis := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'anak' AND COLUMN_NAME = 'nis'
);
SET @sql_nis := IF(@col_nis > 0, 'ALTER TABLE `anak` DROP COLUMN `nis`', 'SELECT 1');
PREPARE s1 FROM @sql_nis; EXECUTE s1; DEALLOCATE PREPARE s1;

SET @col_nip := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'guru' AND COLUMN_NAME = 'nip'
);
SET @sql_nip := IF(@col_nip > 0, 'ALTER TABLE `guru` DROP COLUMN `nip`', 'SELECT 1');
PREPARE s2 FROM @sql_nip; EXECUTE s2; DEALLOCATE PREPARE s2;

-- 2. Pastikan pembagian Kelas Wali tidak bentrok (1 guru maksimal 1 kelas wali)
UPDATE `guru` SET `kelas_id` = 3 WHERE `id` = 1;
UPDATE `guru` SET `kelas_id` = 4 WHERE `id` = 5 AND `kelas_id` IS NULL;
UPDATE `guru` SET `kelas_id` = 5 WHERE `id` = 21 AND `kelas_id` = 3;

-- Bersihkan duplikat kelas_id lain bila ada
UPDATE `guru` g1
JOIN (
  SELECT MIN(id) AS keep_id, kelas_id
  FROM `guru`
  WHERE kelas_id IS NOT NULL
  GROUP BY kelas_id
  HAVING COUNT(*) > 1
) dup ON dup.kelas_id = g1.kelas_id AND g1.id <> dup.keep_id
SET g1.kelas_id = NULL;

SET @idx_guru_kls := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'guru' AND INDEX_NAME = 'uq_guru_kelas'
);
SET @sql_guru_kls := IF(@idx_guru_kls = 0,
  'ALTER TABLE `guru` MODIFY COLUMN `kelas_id` int(10) unsigned DEFAULT NULL COMMENT ''kelas wali'', ADD UNIQUE KEY `uq_guru_kelas` (`kelas_id`)',
  'SELECT 1');
PREPARE s3 FROM @sql_guru_kls; EXECUTE s3; DEALLOCATE PREPARE s3;

-- 3. Lengkapi atribut profesional tabel kelas (kelompok usia & kapasitas)
SET @col_kls_usia := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'kelas' AND COLUMN_NAME = 'kelompok_usia'
);
SET @sql_kls := IF(@col_kls_usia = 0,
  'ALTER TABLE `kelas` ADD COLUMN `kelompok_usia` varchar(30) DEFAULT NULL AFTER `nama`, ADD COLUMN `kapasitas` smallint(5) unsigned NOT NULL DEFAULT 20 AFTER `kelompok_usia`',
  'SELECT 1');
PREPARE s4 FROM @sql_kls; EXECUTE s4; DEALLOCATE PREPARE s4;

UPDATE `kelas` SET `kelompok_usia` = '3 - 4 Tahun', `kapasitas` = 16 WHERE `id` IN (1, 2) AND (`kelompok_usia` IS NULL OR `kelompok_usia` = '');
UPDATE `kelas` SET `kelompok_usia` = '4 - 5 Tahun', `kapasitas` = 20 WHERE `id` = 3 AND (`kelompok_usia` IS NULL OR `kelompok_usia` = '');
UPDATE `kelas` SET `kelompok_usia` = '5 - 6 Tahun', `kapasitas` = 20 WHERE `id` IN (4, 5) AND (`kelompok_usia` IS NULL OR `kelompok_usia` = '');

-- 4. Tambah kolom keterangan pada absensi_anak
SET @col_abs_ket := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'absensi_anak' AND COLUMN_NAME = 'keterangan'
);
SET @sql_abs := IF(@col_abs_ket = 0,
  'ALTER TABLE `absensi_anak` ADD COLUMN `keterangan` varchar(255) DEFAULT NULL AFTER `status`',
  'SELECT 1');
PREPARE s5 FROM @sql_abs; EXECUTE s5; DEALLOCATE PREPARE s5;

-- 5. Tambah aspek perkembangan PAUD/TKQ pada perkembangan
SET @col_pk_aspek := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'perkembangan' AND COLUMN_NAME = 'aspek'
);
SET @sql_pk := IF(@col_pk_aspek = 0,
  'ALTER TABLE `perkembangan` ADD COLUMN `aspek` enum(''nam'',''fisik'',''kognitif'',''bahasa'',''sosem'',''seni'') NOT NULL DEFAULT ''nam'' COMMENT ''6 aspek tumbuh kembang PAUD/TKQ'' AFTER `tanggal`',
  'SELECT 1');
PREPARE s6 FROM @sql_pk; EXECUTE s6; DEALLOCATE PREPARE s6;

UPDATE `perkembangan` SET `aspek` = 'nam' WHERE `id` IN (1, 2, 4);
UPDATE `perkembangan` SET `aspek` = 'fisik', `guru_user_id` = 6 WHERE `id` = 3;
UPDATE `perkembangan` SET `guru_user_id` = 6 WHERE `id` = 4;
UPDATE `perkembangan` SET `aspek` = 'sosem', `guru_user_id` = 13 WHERE `id` = 5;

-- 6. Lengkapi hafalan untuk fitur Murojaah Rumah (kolaborasi Guru & Orang Tua)
SET @col_hf_kat := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'hafalan' AND COLUMN_NAME = 'kategori'
);
SET @sql_hf := IF(@col_hf_kat = 0,
  'ALTER TABLE `hafalan`
     ADD COLUMN `kategori` enum(''surat'',''doa'',''hadits'',''iqra'') NOT NULL DEFAULT ''surat'' AFTER `anak_id`,
     ADD COLUMN `target_murojaah` varchar(180) DEFAULT NULL AFTER `catatan`,
     ADD COLUMN `catatan_ortu` varchar(255) DEFAULT NULL AFTER `target_murojaah`,
     ADD COLUMN `murojaah_at` datetime DEFAULT NULL AFTER `catatan_ortu`',
  'SELECT 1');
PREPARE s7 FROM @sql_hf; EXECUTE s7; DEALLOCATE PREPARE s7;

UPDATE `hafalan` SET `kategori` = 'iqra' WHERE `judul` LIKE 'Iqra%';
UPDATE `hafalan` SET `kategori` = 'doa' WHERE `judul` LIKE 'Doa%';
UPDATE `hafalan` SET `kategori` = 'hadits' WHERE `judul` LIKE 'Hadits%';
UPDATE `hafalan` SET `target_murojaah` = 'Ulang ayat 4-6 sebanyak 3 kali selepas Maghrib' WHERE `id` = 3 AND `target_murojaah` IS NULL;
UPDATE `hafalan` SET `target_murojaah` = 'Dibaca bersama orang tua sebelum tidur' WHERE `id` = 5 AND `target_murojaah` IS NULL;
UPDATE `hafalan` SET `guru_user_id` = 6 WHERE `anak_id` IN (3, 4);
UPDATE `hafalan` SET `guru_user_id` = 13 WHERE `anak_id` = 5;

-- 7. Isolasi dokumentasi per kelas wali
SET @col_dok_kls := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'dokumentasi' AND COLUMN_NAME = 'kelas_id'
);
SET @sql_dok := IF(@col_dok_kls = 0,
  'ALTER TABLE `dokumentasi` ADD COLUMN `kelas_id` int(10) unsigned DEFAULT NULL AFTER `id`, ADD KEY `fk_dok_kelas` (`kelas_id`), ADD CONSTRAINT `fk_dok_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL',
  'SELECT 1');
PREPARE s8 FROM @sql_dok; EXECUTE s8; DEALLOCATE PREPARE s8;

UPDATE `dokumentasi` d
JOIN `guru` g ON g.user_id = d.guru_user_id
SET d.kelas_id = g.kelas_id
WHERE d.kelas_id IS NULL AND g.kelas_id IS NOT NULL;

-- 8. Lengkapi kegiatan_sekolah (kategori & sasaran audiens)
SET @col_keg_kat := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'kegiatan_sekolah' AND COLUMN_NAME = 'kategori'
);
SET @sql_keg := IF(@col_keg_kat = 0,
  'ALTER TABLE `kegiatan_sekolah`
     ADD COLUMN `kategori` enum(''kegiatan'',''pengumuman'',''libur'',''parenting'') NOT NULL DEFAULT ''kegiatan'' AFTER `judul`,
     ADD COLUMN `sasaran` enum(''semua'',''orangtua'',''guru'') NOT NULL DEFAULT ''semua'' AFTER `kategori`',
  'SELECT 1');
PREPARE s9 FROM @sql_keg; EXECUTE s9; DEALLOCATE PREPARE s9;

UPDATE `kegiatan_sekolah` SET `kategori` = 'parenting', `sasaran` = 'orangtua' WHERE `id` = 3;

-- 9. Buat tabel pengajuan_izin (alur kolaborasi Orang Tua -> Wali Kelas)
CREATE TABLE IF NOT EXISTS `pengajuan_izin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` int(10) unsigned NOT NULL,
  `ortu_user_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('sakit','izin') NOT NULL DEFAULT 'sakit',
  `alasan` varchar(255) NOT NULL,
  `status` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `catatan_guru` varchar(255) DEFAULT NULL,
  `diproses_user_id` int(10) unsigned DEFAULT NULL,
  `diproses_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_izin_anak_tgl` (`anak_id`,`tanggal`),
  KEY `fk_izin_ortu` (`ortu_user_id`),
  KEY `fk_izin_guru` (`diproses_user_id`),
  CONSTRAINT `fk_izin_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_izin_ortu` FOREIGN KEY (`ortu_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_izin_guru` FOREIGN KEY (`diproses_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed contoh pengajuan izin yang realistis untuk akun demo orang tua (Dafit Nur Holik, anak_id=1)
INSERT IGNORE INTO `pengajuan_izin` (`id`, `anak_id`, `ortu_user_id`, `tanggal`, `jenis`, `alasan`, `status`, `catatan_guru`, `diproses_user_id`, `diproses_at`)
VALUES
  (1, 1, 2, '2026-11-10', 'sakit', 'Demam ringan dan batuk, sedang istirahat di rumah.', 'disetujui', 'Semoga ananda Dafit lekas sembuh.', 1, '2026-11-10 07:20:00');

INSERT INTO `absensi_anak` (`anak_id`, `tanggal`, `status`, `keterangan`, `dicatat_user_id`)
VALUES (1, '2026-11-10', 'sakit', 'Demam ringan dan batuk, sedang istirahat di rumah.', 1)
ON DUPLICATE KEY UPDATE `status` = VALUES(`status`), `keterangan` = VALUES(`keterangan`);

-- 10. Lengkapi info_sekolah (tahun ajaran, semester, kepala sekolah)
INSERT INTO `info_sekolah` (`kunci`, `nilai`) VALUES
  ('kepala_sekolah', 'Ustadzah Hj. Siti Maryam, S.Pd.I'),
  ('tahun_ajaran', '2026/2027'),
  ('semester', 'Ganjil')
ON DUPLICATE KEY UPDATE `nilai` = `nilai`;
