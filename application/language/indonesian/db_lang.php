<?php
/**
 * Pesan error database dalam bahasa Indonesia (pengaman bila koneksi/error DB terjadi).
 */
defined('BASEPATH') OR exit('No direct script access allowed');

$lang['db_invalid_connection_str'] = 'Tidak dapat menentukan pengaturan basis data dari string koneksi yang diberikan.';
$lang['db_unable_to_connect'] = 'Tidak dapat terhubung ke server basis data dengan pengaturan yang diberikan.';
$lang['db_unable_to_select'] = 'Tidak dapat memilih basis data yang ditentukan: %s';
$lang['db_unable_to_create'] = 'Tidak dapat membuat basis data yang ditentukan: %s';
$lang['db_invalid_query'] = 'Kueri yang diberikan tidak valid.';
$lang['db_must_set_table'] = 'Anda harus menentukan tabel untuk digunakan pada kueri Anda.';
$lang['db_must_use_set'] = 'Anda harus menggunakan metode "set" untuk memperbarui entri.';
$lang['db_must_use_index'] = 'Anda harus menentukan indeks yang cocok untuk pembaruan batch.';
$lang['db_batch_missing_index'] = 'Satu atau lebih baris yang dikirim untuk pembaruan batch tidak memiliki indeks yang ditentukan.';
$lang['db_invalid_identifier'] = 'Kolom identifikasi tidak valid untuk digunakan.';
$lang['db_invalid_where'] = 'Kondisi WHERE tidak boleh kosong.';
$lang['db_invalid_orderby'] = 'Kata ORDER BY tidak boleh kosong.';
$lang['db_invalid_groupby'] = 'Kata GROUP BY tidak boleh kosong.';
$lang['db_invalid_like'] = 'Kata LIKE tidak boleh kosong.';
$lang['db_must_use_where'] = 'Pembaruan tidak diperbolehkan kecuali memakai kondisi WHERE.';
$lang['db_del_must_use_where'] = 'Penghapusan tidak diperbolehkan kecuali memakai kondisi WHERE.';
$lang['db_field_param_missing'] = 'Untuk mengambil kolom, diperlukan nama tabel sebagai parameter.';
$lang['db_unsupported_function'] = 'Fitur ini tidak tersedia untuk basis data yang Anda gunakan.';
$lang['db_transaction_failure'] = 'Kegagalan transaksi: rollback telah dilakukan.';
$lang['db_unable_to_drop'] = 'Tidak dapat menghapus (drop) basis data yang ditentukan.';
$lang['db_unsupported_feature'] = 'Fitur platform basis data yang digunakan tidak didukung.';
$lang['db_unsupported_compression'] = 'Format kompresi berkas yang Anda pilih tidak didukung oleh server Anda.';
$lang['db_filepath_error'] = 'Tidak dapat menulis data ke jalur berkas yang ditentukan.';
$lang['db_invalid_cache_path'] = 'Jalur cache yang ditentukan tidak valid.';
$lang['db_table_name_required'] = 'Nama tabel diperlukan untuk operasi tersebut.';
$lang['db_column_name_required'] = 'Nama kolom diperlukan untuk operasi tersebut.';
$lang['db_column_definition_required'] = 'Definisi kolom diperlukan untuk operasi tersebut.';
$lang['db_cannot_create_db_cache_file'] = 'Tidak dapat membuat berkas cache basis data pada jalur yang ditentukan.';
$lang['db_cache_directory_error'] = 'Jalur cache basis data tidak dapat ditulis atau tidak ada.';
$lang['db_cache_alias_collision'] = 'Terdapat dua alias cache sama untuk tabel yang berbeda: %s';
$lang['db_migrate_not_supported'] = 'Migrasi basis data tidak didukung.';
$lang['db_migrate_version_error'] = 'Berkas migrasi tidak memiliki versi yang valid.';
$lang['db_migrate_validation_failed'] = 'Validasi migrasi gagal.';
$lang['db_migrate_error'] = 'Kelas migrasi terdapat kesalahan pada berkas berikut: %s';
$lang['db_migrate_schema'] = 'Skema migrasi tidak ditemukan atau tidak valid.';
$lang['db_migration_namespace'] = 'Ruang nama (namespace) migrasi tidak valid.';
