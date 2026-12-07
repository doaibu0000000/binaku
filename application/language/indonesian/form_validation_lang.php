<?php
/**
 * Pesan validasi form dalam bahasa Indonesia.
 * Aktif karena $config['language'] = 'indonesian' pada application/config/config.php
 */
defined('BASEPATH') OR exit('No direct script access allowed');

$lang['required']			= 'Kolom %s wajib diisi.';
$lang['isset']				= 'Kolom %s harus memiliki nilai.';
$lang['valid_email']		= 'Kolom %s harus berisi alamat email yang valid.';
$lang['valid_emails']		= 'Kolom %s harus berisi semua alamat email yang valid.';
$lang['valid_url']			= 'Kolom %s harus berisi URL yang valid.';
$lang['valid_ip']			= 'Kolom %s harus berisi alamat IP yang valid.';
$lang['valid_base64']		= 'Kolom %s hanya boleh berisi karakter Base64 yang valid.';
$lang['valid_json']			= 'Kolom %s harus berisi JSON yang valid.';
$lang['min_length']			= 'Kolom %s minimal %s karakter.';
$lang['max_length']			= 'Kolom %s maksimal %s karakter.';
$lang['exact_length']		= 'Kolom %s harus tepat %s karakter.';
$lang['alpha']				= 'Kolom %s hanya boleh berisi huruf.';
$lang['alpha_numeric']		= 'Kolom %s hanya boleh berisi huruf dan angka.';
$lang['alpha_numeric_spaces']	= 'Kolom %s hanya boleh berisi huruf, angka, dan spasi.';
$lang['alpha_dash']			= 'Kolom %s hanya boleh berisi huruf, angka, garis bawah, dan tanda hubung.';
$lang['numeric']			= 'Kolom %s harus berisi angka.';
$lang['is_numeric']			= 'Kolom %s hanya boleh berisi karakter angka.';
$lang['integer']			= 'Kolom %s harus berisi bilangan bulat.';
$lang['decimal']			= 'Kolom %s harus berisi bilangan desimal.';
$lang['less_than']			= 'Kolom %s harus berisi angka kurang dari %s.';
$lang['less_than_equal_to']	= 'Kolom %s harus berisi angka kurang dari atau sama dengan %s.';
$lang['greater_than']		= 'Kolom %s harus berisi angka lebih besar dari %s.';
$lang['greater_than_equal_to']	= 'Kolom %s harus berisi angka lebih besar dari atau sama dengan %s.';
$lang['regex_match']		= 'Kolom %s tidak sesuai dengan format yang diminta.';
$lang['matches']			= 'Kolom %s tidak sama dengan kolom %s.';
$lang['differs']			= 'Kolom %s harus berbeda dari kolom %s.';
$lang['is_unique']			= 'Kolom %s harus berisi nilai yang belum pernah dipakai.';
$lang['is_natural']			= 'Kolom %s hanya boleh berisi angka.';
$lang['is_natural_no_zero']	= 'Kolom %s hanya boleh berisi angka dan harus lebih besar dari nol.';
$lang['in_list']			= 'Kolom %s harus berupa salah satu dari: %s.';
