<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* Tata Kelola Sekolah (Admin): khusus data induk, kepegawaian, kegiatan & laporan lintas kelas.
   Pengaturan sekolah hanya di dropdown akun & tombol "Pengaturan Lembaga" di beranda, tidak di sidebar. */
$menu = array(
	array('url' => 'admin',              'label' => 'Beranda',          'singkat' => 'Beranda',  'icon' => 'dashboard',  'match' => 'admin',              'bnav' => TRUE),
	array('url' => 'admin/guru',         'label' => 'Data Guru',        'singkat' => 'Guru',     'icon' => 'user',       'match' => 'admin/guru',         'bnav' => TRUE),
	array('url' => 'admin/anak',         'label' => 'Data Anak',        'singkat' => 'Anak',     'icon' => 'users',      'match' => 'admin/anak',         'bnav' => TRUE),
	array('url' => 'admin/orangtua',     'label' => 'Akun Orang Tua',   'singkat' => 'Wali',     'icon' => 'user_check', 'match' => 'admin/orangtua',     'bnav' => FALSE),
	array('url' => 'admin/kelas',        'label' => 'Data Kelas',       'singkat' => 'Kelas',    'icon' => 'grid',       'match' => 'admin/kelas',        'bnav' => FALSE),
	array('url' => 'admin/absensi_guru', 'label' => 'Absensi Guru',     'singkat' => 'Presensi', 'icon' => 'checkc',     'match' => 'admin/absensi_guru', 'bnav' => TRUE),
	array('url' => 'admin/kegiatan',     'label' => 'Kegiatan & Info',  'singkat' => 'Info',     'icon' => 'calendar',   'match' => 'admin/kegiatan',     'bnav' => FALSE),
	array('url' => 'admin/laporan',      'label' => 'Laporan Sekolah',  'singkat' => 'Laporan',  'icon' => 'report',     'match' => 'admin/laporan',      'bnav' => TRUE),
	array('url' => 'admin/profil',       'label' => 'Profil',           'icon' => 'user',        'match' => 'admin/profil',       'kelas' => 'only-mobile', 'bnav' => FALSE),
);
$this->load->vars(array('menu' => $menu));
$this->load->view('templates/shell', array(
	'menu'     => $menu,
	'user'     => isset($user) ? $user : current_user(),
	'judul'    => isset($judul) ? $judul : '',
	'subjudul' => isset($subjudul) ? $subjudul : '',
));
