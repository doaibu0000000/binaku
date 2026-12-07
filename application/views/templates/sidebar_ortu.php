<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* Portal Orang Tua: pemantauan tumbuh kembang anak tertaut, pengajuan izin, murojaah rumah & rapor */
$menu = array(
	array('url' => 'orangtua',              'label' => 'Beranda Anak',   'singkat' => 'Beranda',   'icon' => 'dashboard', 'match' => 'orangtua',              'bnav' => TRUE),
	array('url' => 'orangtua/kehadiran',    'label' => 'Kehadiran',      'singkat' => 'Presensi',  'icon' => 'clock',     'match' => 'orangtua/kehadiran',    'bnav' => TRUE),
	array('url' => 'orangtua/izin',         'label' => 'Izin & Sakit',   'singkat' => 'Izin',      'icon' => 'clipboard', 'match' => 'orangtua/izin',         'bnav' => TRUE),
	array('url' => 'orangtua/perkembangan', 'label' => 'Perkembangan',   'singkat' => 'Aspek',     'icon' => 'trend',     'match' => 'orangtua/perkembangan', 'bnav' => TRUE),
	array('url' => 'orangtua/hafalan',      'label' => 'Hafalan & Doa',  'singkat' => 'Hafalan',   'icon' => 'book',      'match' => 'orangtua/hafalan',      'bnav' => TRUE),
	array('url' => 'orangtua/dokumentasi',  'label' => 'Foto Kegiatan',  'singkat' => 'Foto',      'icon' => 'camera',    'match' => 'orangtua/dokumentasi',  'bnav' => FALSE),
	array('url' => 'orangtua/pengumuman',   'label' => 'Info Sekolah',   'singkat' => 'Info',      'icon' => 'bell',      'match' => 'orangtua/pengumuman',   'bnav' => FALSE),
	array('url' => 'orangtua/profil',       'label' => 'Profil & Anak',  'singkat' => 'Profil',    'icon' => 'user',      'match' => 'orangtua/profil',       'kelas' => 'only-mobile', 'bnav' => FALSE),
);
$this->load->vars(array('menu' => $menu));
$this->load->view('templates/shell', array(
	'menu'     => $menu,
	'user'     => isset($user) ? $user : current_user(),
	'judul'    => isset($judul) ? $judul : '',
	'subjudul' => isset($subjudul) ? $subjudul : '',
));
