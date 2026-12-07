-- ============================================================================
-- TKQ Binaul Iman - Upgrade: Guru Pendamping (1 kelas = 1 wali + N pendamping)
-- Aman dijalankan berulang (idempotent via INFORMATION_SCHEMA)
-- ============================================================================

SET NAMES utf8mb4;

-- 1. Kolom kelas_pendamping_id pada guru (kelas kedua tempat guru mendampingi).
--    Tanpa UNIQUE: satu kelas boleh punya lebih dari satu guru pendamping
--    (mis. saat ujian TK, pendamping PG ikut menolong kelas TK).
SET @col_guru_pendamping := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'guru' AND COLUMN_NAME = 'kelas_pendamping_id'
);
SET @sql_guru_pendamping := IF(@col_guru_pendamping = 0,
  'ALTER TABLE `guru`
     ADD COLUMN `kelas_pendamping_id` int(10) unsigned DEFAULT NULL COMMENT ''kelas pendampingan'' AFTER `kelas_id`,
     ADD KEY `idx_guru_pendamping` (`kelas_pendamping_id`),
     ADD CONSTRAINT `fk_guru_pendamping` FOREIGN KEY (`kelas_pendamping_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL',
  'SELECT 1');
PREPARE s1 FROM @sql_guru_pendamping; EXECUTE s1; DEALLOCATE PREPARE s1;

-- 2. Lepas UNIQUE uq_guru_pendamping dari upgrade versi awal (pendamping kini boleh N).
--    KEY biasa wajib ada lebih dulu agar FK tetap berpegangan.
SET @idx_guru_pendamping := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'guru' AND INDEX_NAME = 'idx_guru_pendamping'
);
SET @sql_idx_pendamping := IF(@idx_guru_pendamping = 0,
  'ALTER TABLE `guru` ADD KEY `idx_guru_pendamping` (`kelas_pendamping_id`)',
  'SELECT 1');
PREPARE s2 FROM @sql_idx_pendamping; EXECUTE s2; DEALLOCATE PREPARE s2;

SET @uq_guru_pendamping := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'guru' AND INDEX_NAME = 'uq_guru_pendamping'
);
SET @sql_hapus_uq := IF(@uq_guru_pendamping > 0,
  'ALTER TABLE `guru` DROP INDEX `uq_guru_pendamping`',
  'SELECT 1');
PREPARE s3 FROM @sql_hapus_uq; EXECUTE s3; DEALLOCATE PREPARE s3;

-- Catatan: uq_guru_kelas (kelas wali) TIDAK diubah; aturan 1 wali per kelas tetap berlaku.
