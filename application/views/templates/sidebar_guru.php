<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* Panel Wali Kelas (Guru): khusus pedagogik kelas wali sendiri & presensi pribadi */
$menu = array(
	array('url' => 'guru',              'label' => 'Beranda Kelas',   'singkat' => 'Beranda',   'icon' => 'dashboard', 'match' => 'guru',              'bnav' => TRUE),
	array('url' => 'guru/kehadiran',    'label' => 'Kehadiran Anak',  'singkat' => 'Presensi',  'icon' => 'clock',     'match' => 'guru/kehadiran',    'bnav' => TRUE),
	array('url' => 'guru/izin',         'label' => 'Izin Murid',      'singkat' => 'Izin',      'icon' => 'clipboard', 'match' => 'guru/izin',         'bnav' => TRUE),
	array('url' => 'guru/perkembangan', 'label' => 'Perkembangan',    'singkat' => 'Aspek',     'icon' => 'trend',     'match' => 'guru/perkembangan', 'bnav' => TRUE),
	array('url' => 'guru/hafalan',      'label' => 'Hafalan & Doa',   'singkat' => 'Hafalan',   'icon' => 'book',      'match' => 'guru/hafalan',      'bnav' => TRUE),
	array('url' => 'guru/anak',         'label' => 'Murid & Rapor',   'singkat' => 'Murid',     'icon' => 'users',     'match' => 'guru/anak',         'bnav' => FALSE),
	array('url' => 'guru/dokumentasi',  'label' => 'Foto Kegiatan',   'singkat' => 'Foto',      'icon' => 'camera',    'match' => 'guru/dokumentasi',  'bnav' => FALSE),
	array('url' => 'guru/laporan',      'label' => 'Laporan Kelas',   'singkat' => 'Laporan',   'icon' => 'report',    'match' => 'guru/laporan',      'bnav' => FALSE),
	array('url' => 'guru/absen',        'label' => 'Presensi Saya',   'singkat' => 'Absen',     'icon' => 'checkc',    'match' => 'guru/absen',        'bnav' => FALSE),
	array('url' => 'guru/profil',       'label' => 'Profil & Tampilan', 'icon' => 'user',       'match' => 'guru/profil',       'kelas' => 'only-mobile', 'bnav' => FALSE),
);
$this->load->vars(array('menu' => $menu));
$this->load->view('templates/shell', array(
	'menu'     => $menu,
	'user'     => isset($user) ? $user : current_user(),
	'judul'    => isset($judul) ? $judul : '',
	'subjudul' => isset($subjudul) ? $subjudul : '',
));
