-- Upgrade v4 (2026-11-14): Hapus fitur NIP / Kode Guru
-- Fitur NIP dihapus dari seluruh aplikasi: form guru, daftar guru,
-- pendaftaran akun guru, dan profil guru tidak lagi memakainya.
--
-- Cara pakai: import file ini di phpMyAdmin pada database db_binaku.
-- CATATAN: kolom `guru.nip` beserta isinya dihapus permanen. Simpan cadangan
-- database terlebih dahulu bila nilai NIP yang sudah terisi masih dibutuhkan.

ALTER TABLE `guru` DROP COLUMN `nip`;
