-- Upgrade v3 (2026-11-14): Hapus fitur NIS
-- Fitur NIS (nomor induk siswa opsional) dihapus dari seluruh aplikasi:
-- form data anak, daftar anak, pencarian, dan laporan tidak lagi memakainya.
--
-- Cara pakai: import file ini di phpMyAdmin pada database db_binaku.
-- CATATAN: kolom `anak.nis` beserta isinya dihapus permanen. Simpan cadangan
-- database terlebih dahulu bila nilai NIS yang sudah terisi masih dibutuhkan.

ALTER TABLE `anak` DROP COLUMN `nis`;
