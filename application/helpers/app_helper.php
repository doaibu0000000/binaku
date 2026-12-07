<?php
/**
 * app_helper: utilitas tanggal Indonesia, usia, ikon SVG, dan label status PAUD/TKQ
 */
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('starsHtml'))
{
	/** Deret bintang 1-5 (setara fungsi starsHtml di app.js) */
	function starsHtml($n)
	{
		$n = max(0, min(5, (int) $n));
		$star = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.95-4.7 4.55 1.1 6.4L12 17.35 6.2 20.4l1.1-6.4L2.6 9.45l6.5-.95z"/></svg>';
		$h = '<span class="stars" role="img" aria-label="' . $n . ' dari 5 bintang">';
		for ($i = 0; $i < 5; $i++)
		{
			$h .= $i < $n ? str_replace('<svg ', '<svg class="f" ', $star) : $star;
		}
		return $h . '</span>';
	}
}

if ( ! function_exists('ic'))
{
	/**
	 * Ikon SVG inline (selaras dengan ICON di assets/js/app.js).
	 * Dipakai di view PHP: <?= ic('checkc') ?>
	 */
	function ic($nama)
	{
		static $icons = array(
			'dashboard'  => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
			'trend'      => '<path d="M3 17l5.5-5.5 4 4L21 7"/><path d="M15 7h6v6"/>',
			'report'     => '<path d="M6 3h8l5 5v13H6z"/><path d="M14 3v5h5"/><path d="M9.5 13h6M9.5 17h6"/>',
			'gear'       => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h.1a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
			'logout'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
			'search'     => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
			'sun'        => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
			'moon'       => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
			'menu'       => '<path d="M4 6h16M4 12h16M4 18h16"/>',
			'x'          => '<path d="M18 6 6 18M6 6l12 12"/>',
			'check'      => '<path d="M20 6 9 17l-5-5"/>',
			'checkc'     => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.3 2.4 2.4 4.6-4.9"/>',
			'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'users'      => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 3-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8"/><path d="M18 14.3c2.2.7 3.5 2.6 3.5 5.7"/>',
			'user'       => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/>',
			'alert'      => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4.5M12 16h.01"/>',
			'info'       => '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M12 11v5"/>',
			'book'       => '<path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>',
			'camera'     => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
			'pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
			'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'phone'      => '<path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
			'grid'       => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>',
			'calendar'   => '<rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M8 2.5v4M16 2.5v4M3 9.5h18"/>',
			'star'       => '<path d="M12 2.6l2.9 5.9 6.5.95-4.7 4.55 1.1 6.4L12 17.35 6.2 20.4l1.1-6.4L2.6 9.45l6.5-.95z"/>',
			'plus'       => '<path d="M12 5v14M5 12h14"/>',
			'trash'      => '<path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M10 11v6M14 11v6"/>',
			'edit'       => '<path d="M17 3a2.83 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/>',
			'download'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/>',
			'printer'    => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
			'eye'        => '<path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="2.6"/>',
			'copy'       => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
			'save'       => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/>',
			'user_x'     => '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3.5-7 7-7"/><path d="m17 11 5 5M22 11l-5 5"/>',
			'user_check' => '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3.5-7 7-7"/><path d="m16 14 2 2 4-4"/>',
			'link'       => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
			'chev_d'     => '<path d="m6 9 6 6 6-6"/>',
			'chev_r'     => '<path d="m9 18 6-6-6-6"/>',
			'arrow_l'    => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
			'arrow_r'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
			'graduation' => '<path d="m2 9.6 10-5 10 5-10 5z"/><path d="M6.5 12v3.9c0 1.6 2.5 2.9 5.5 2.9s5.5-1.3 5.5-2.9V12"/><path d="M22 9.6v4.9"/>',
			'shapes'     => '<path d="M7.3 3.8 11.6 10.5H3z"/><circle cx="17.3" cy="7.2" r="3.7"/><rect x="13.6" y="13.6" width="7" height="7" rx="1.2"/>',
			'clipboard'  => '<path d="M9 4h6a1 1 0 0 1 1 1v2H8V5a1 1 0 0 1 1-1z"/><path d="M8 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><path d="M9 12h6M9 16h4"/>',
			'bell'       => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
			'award'      => '<circle cx="12" cy="8" r="6"/><path d="M8.2 13.5 7 22l5-3 5 3-1.2-8.5"/>',
			'heart'      => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
			'sun_horizon'=> '<path d="M12 2v2M4.93 4.93l1.41 1.41M20 12h2M19.07 4.93l-1.41 1.41M15.947 12.65a4 4 0 0 0-7.894 0"/><path d="M2 16h20M6 20h12"/>',
			'sprout'     => '<path d="M7 20h10M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
			'moon_star'  => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/><path d="M19 3v4M21 5h-4"/>',
			'building'   => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
			'settings'   => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h.1a1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
			'print'      => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
			'ban'        => '<circle cx="12" cy="12" r="9"/><path d="m5.7 5.7 12.6 12.6"/>',
			'lock'       => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'shield'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
			'message'    => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
			'monitor'    => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
			'send'       => '<path d="M22 2 11 13"/><path d="m22 2-7 20-4-9-9-4z"/>',
			'school'     => '<path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/><path d="M10 10h4"/>',
			'inbox'      => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
		);
		$path = isset($icons[$nama]) ? $icons[$nama] : '';
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
	}
}

if ( ! function_exists('ikon_kelas'))
{
	function ikon_kelas($nama)
	{
		$n = strtolower((string) $nama);
		if (strpos($n, 'pagi') !== false) return 'sun';
		if (strpos($n, 'siang') !== false) return 'clock';
		if (strpos($n, 'b2') !== false || strpos($n, 'b 2') !== false) return 'graduation';
		if (strpos($n, 'b1') !== false || strpos($n, 'b 1') !== false || strpos($n, 'tk b') !== false) return 'shapes';
		if (strpos($n, 'playgroup') !== false) return 'users';
		if (strpos($n, 'tk') !== false) return 'book';
		return 'grid';
	}
}

if ( ! function_exists('valid_tgl'))
{
	/** Pastikan string tanggal berformat YYYY-MM-DD dan valid di kalender */
	function valid_tgl($tgl, $fallback = NULL)
	{
		if (is_string($tgl) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', trim($tgl), $m)
			&& checkdate((int) $m[2], (int) $m[3], (int) $m[1]))
		{
			return trim($tgl);
		}
		return func_num_args() >= 2 ? $fallback : date('Y-m-d');
	}
}

if ( ! function_exists('valid_bulan'))
{
	/** Pastikan string bulan berformat YYYY-MM dengan bulan 01..12 */
	function valid_bulan($bulan, $fallback = NULL)
	{
		if (is_string($bulan) && preg_match('/^(\d{4})-(\d{2})$/', trim($bulan), $m)
			&& checkdate((int) $m[2], 1, (int) $m[1]))
		{
			return trim($bulan);
		}
		return func_num_args() >= 2 ? $fallback : date('Y-m');
	}
}

if ( ! function_exists('teks_ringkas'))
{
	/** Potong teks UTF-8 dengan elipsis Unicode tanpa entitas HTML ganda */
	function teks_ringkas($str, $limit = 60)
	{
		$s = preg_replace('/\s+/', ' ', trim((string) $str));
		if ($s === '' || mb_strlen($s, 'UTF-8') <= $limit) return $s;
		return rtrim(mb_substr($s, 0, $limit, 'UTF-8')) . '…';
	}
}

if ( ! function_exists('tgl_chip_parts'))
{
	/** Mengembalikan array($hari, $bulan_singkat, $ts) secara aman untuk chip tanggal */
	function tgl_chip_parts($date)
	{
		$ts = $date ? strtotime((string) $date) : FALSE;
		if ($ts === FALSE) return array('--', '---', FALSE);
		return array(date('d', $ts), substr(bulan_id(date('Y-m', $ts)), 0, 3), $ts);
	}
}

if ( ! function_exists('tgl_id'))
{
	/** 2026-10-27 -> "Senin, 27 Oktober 2026" (atau tanpa hari bila $hari = FALSE) */
	function tgl_id($date, $hari = TRUE)
	{
		if ( ! $date) return '-';
		$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$hari_arr = array('Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu');
		$ts = strtotime((string) $date);
		if ($ts === FALSE) return $date;
		$h = $hari ? $hari_arr[date('l', $ts)] . ', ' : '';
		return $h . date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
	}
}

if ( ! function_exists('tgl_pendek'))
{
	/** 2026-10-27 -> "27 Okt" */
	function tgl_pendek($date)
	{
		if ( ! $date) return '-';
		$bulan = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
		$ts = strtotime((string) $date);
		return $ts !== FALSE ? date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] : $date;
	}
}

if ( ! function_exists('tgl_tahun'))
{
	/** 2026-11-03 -> "3 Nov 2026" */
	function tgl_tahun($date)
	{
		if ( ! $date) return '-';
		$ts = strtotime((string) $date);
		if ($ts === FALSE) return $date;
		return tgl_pendek($date) . ' ' . date('Y', $ts);
	}
}

if ( ! function_exists('hitung_usia'))
{
	/** Usia tahun-bulan dari tanggal lahir */
	function hitung_usia($tanggal_lahir)
	{
		$tgl = valid_tgl((string) $tanggal_lahir, FALSE);
		if ( ! $tgl) return '-';
		$lahir = date_create($tgl);
		$sekarang = date_create('today');
		if ( ! $lahir || ! $sekarang || $lahir > $sekarang) return '-';
		$selisih = $lahir->diff($sekarang);
		return $selisih->y . ' th ' . $selisih->m . ' bl';
	}
}

if ( ! function_exists('usia_tahun'))
{
	function usia_tahun($tanggal_lahir)
	{
		$tgl = valid_tgl((string) $tanggal_lahir, FALSE);
		if ( ! $tgl) return 0;
		$lahir = date_create($tgl);
		$sekarang = date_create('today');
		if ( ! $lahir || ! $sekarang || $lahir > $sekarang) return 0;
		return $lahir->diff($sekarang)->y;
	}
}

if ( ! function_exists('fokus_badge'))
{
	function fokus_badge($fokus)
	{
		$map = array(
			'fokus'  => array('g', 'Fokus'),
			'cukup'  => array('y', 'Cukup fokus'),
			'kurang' => array('r', 'Kurang fokus'),
		);
		$f = strtolower((string) $fokus);
		if ( ! isset($map[$f])) return '<span class="badge y">-</span>';
		return '<span class="badge ' . $map[$f][0] . '">' . $map[$f][1] . '</span>';
	}
}

if ( ! function_exists('aspek_opsi'))
{
	/** 6 Aspek Perkembangan PAUD/TKQ Standar Nasional */
	function aspek_opsi()
	{
		return array(
			'nam'      => 'Nilai Agama & Moral',
			'fisik'    => 'Fisik-Motorik',
			'kognitif' => 'Kognitif',
			'bahasa'   => 'Bahasa',
			'sosem'    => 'Sosial-Emosional',
			'seni'     => 'Seni & Kreativitas',
		);
	}
}

if ( ! function_exists('aspek_label'))
{
	function aspek_label($kode)
	{
		$opsi = aspek_opsi();
		$k = strtolower((string) $kode);
		return isset($opsi[$k]) ? $opsi[$k] : 'Nilai Agama & Moral';
	}
}

if ( ! function_exists('aspek_badge'))
{
	function aspek_badge($kode)
	{
		/* 6 aspek = 6 warna unik (termasuk palet kategori teal/violet/rose) agar
		   dapat dibedakan sekilas sesuai DESIGN.md; merah (Alpa) sengaja tidak dipakai */
		$warna = array(
			'nam'      => 'g',
			'fisik'    => 'b',
			'kognitif' => 'v',
			'bahasa'   => 'y',
			'sosem'    => 't',
			'seni'     => 'r',
		);
		$k = strtolower((string) $kode);
		$cls = isset($warna[$k]) ? $warna[$k] : 'g';
		return '<span class="badge ' . $cls . '">' . html_escape(aspek_label($k)) . '</span>';
	}
}

if ( ! function_exists('aspek_inline'))
{
	/** Label aspek ringkas bertitik warna tanpa kapsul badge (untuk baris daftar beranda) */
	function aspek_inline($kode)
	{
		$warna = array(
			'nam'      => 'var(--brand)',
			'fisik'    => 'var(--blue)',
			'kognitif' => 'var(--violet)',
			'bahasa'   => 'var(--gold-vivid)',
			'sosem'    => 'var(--teal)',
			'seni'     => 'var(--rose)',
		);
		$k = strtolower((string) $kode);
		$dot = isset($warna[$k]) ? $warna[$k] : 'var(--brand)';
		return '<span class="aspek-inline"><i style="background:' . $dot . '"></i>' . html_escape(aspek_label($k)) . '</span>';
	}
}

if ( ! function_exists('hafalan_kategori_opsi'))
{
	function hafalan_kategori_opsi()
	{
		return array(
			'surat'  => 'Surat Pendek',
			'doa'    => 'Doa Harian',
			'hadits' => 'Hadits Pilihan',
			'iqra'   => 'Tilawah / Iqra',
		);
	}
}

if ( ! function_exists('hafalan_kategori_label'))
{
	function hafalan_kategori_label($kat)
	{
		$map = array(
			'surat'  => array('g', 'Surat Pendek'),
			'doa'    => array('b', 'Doa Harian'),
			'hadits' => array('p', 'Hadits Pilihan'),
			'iqra'   => array('y', 'Tilawah / Iqra'),
		);
		$k = strtolower((string) $kat);
		return isset($map[$k]) ? $map[$k] : array('g', 'Surat Pendek');
	}
}

if ( ! function_exists('hafalan_label'))
{
	/** Label & kelas CSS status hafalan */
	function hafalan_label($status)
	{
		$map = array(
			'lancar'       => array('st-h', 'Lancar'),
			'proses'       => array('st-p', 'Sedang Dipelajari'),
			'belum_lancar' => array('st-b', 'Belum Lancar'),
		);
		$s = strtolower((string) $status);
		if ( ! isset($map[$s])) return array('st-p', '-');
		return $map[$s];
	}
}

if ( ! function_exists('izin_status_badge'))
{
	function izin_status_badge($status)
	{
		$map = array(
			'menunggu'  => array('y', 'Menunggu'),
			'disetujui' => array('g', 'Tercatat'),
			'ditolak'   => array('r', 'Ditolak'),
		);
		$s = strtolower((string) $status);
		if ( ! isset($map[$s])) return '<span class="badge g">Tercatat</span>';
		return '<span class="badge ' . $map[$s][0] . '">' . $map[$s][1] . '</span>';
	}
}

if ( ! function_exists('kegiatan_kategori_opsi'))
{
	function kegiatan_kategori_opsi()
	{
		return array(
			'kegiatan'   => 'Agenda Kegiatan',
			'pengumuman' => 'Pengumuman Resmi',
			'parenting'  => 'Pertemuan Orang Tua',
			'libur'      => 'Hari Libur',
		);
	}
}

if ( ! function_exists('kegiatan_kategori_badge'))
{
	function kegiatan_kategori_badge($kat)
	{
		$map = array(
			'kegiatan'   => array('n', 'Agenda'),
			'pengumuman' => array('b', 'Pengumuman'),
			'parenting'  => array('y', 'Parenting'),
			'libur'      => array('r', 'Hari Libur'),
		);
		$k = strtolower((string) $kat);
		if ( ! isset($map[$k])) return '<span class="badge n">Agenda</span>';
		return '<span class="badge ' . $map[$k][0] . '">' . $map[$k][1] . '</span>';
	}
}

if ( ! function_exists('kegiatan_sasaran_label'))
{
	function kegiatan_sasaran_label($sasaran)
	{
		$map = array(
			'semua'    => 'Seluruh Warga Sekolah',
			'orangtua' => 'Khusus Orang Tua',
			'guru'     => 'Internal Wali Kelas',
		);
		$s = strtolower((string) $sasaran);
		return isset($map[$s]) ? $map[$s] : 'Seluruh Warga Sekolah';
	}
}

if ( ! function_exists('status_absen_kode'))
{
	/** Singkatan status utk matriks rekap: H/S/I/A */
	function status_absen_kode($status)
	{
		$map = array('hadir' => 'H', 'sakit' => 'S', 'izin' => 'I', 'alpa' => 'A');
		$s = strtolower((string) $status);
		return isset($map[$s]) ? $map[$s] : '-';
	}
}

if ( ! function_exists('status_absen_label'))
{
	/** Alias kompatibel untuk chip rekap: H/S/I/A */
	function status_absen_label($status)
	{
		return status_absen_kode($status);
	}
}

if ( ! function_exists('status_absen_badge'))
{
	/** Badge HTML status kehadiran */
	function status_absen_badge($status)
	{
		$map = array(
			'hadir' => array('g', 'Hadir'),
			'sakit' => array('y', 'Sakit'),
			'izin'  => array('b', 'Izin'),
			'alpa'  => array('r', 'Alpa'),
		);
		$s = strtolower((string) $status);
		if ( ! isset($map[$s])) return '<span class="badge n">Belum dicatat</span>';
		return '<span class="badge ' . $map[$s][0] . '">' . $map[$s][1] . '</span>';
	}
}

if ( ! function_exists('predikat_bintang'))
{
	/**
	 * Predikat perkembangan PAUD/TKQ berdasarkan rata-rata bintang 1-5.
	 * Mengembalikan array($kode, $label, $kelas_badge)
	 */
	function predikat_bintang($rata)
	{
		if ($rata === NULL || (float) $rata <= 0) return array('-', 'Belum Dinilai', 'n');
		$r = (float) $rata;
		if ($r >= 3.6) return array('BSB', 'Berkembang Sangat Baik', 'g');
		if ($r >= 2.6) return array('BSH', 'Berkembang Sesuai Harapan', 'b');
		if ($r >= 1.6) return array('MB', 'Mulai Berkembang', 'y');
		return array('BB', 'Belum Berkembang', 'r');
	}
}

if ( ! function_exists('bulan_id'))
{
	/** "10" -> "Oktober", atau "2026-11" -> "November 2026" */
	function bulan_id($n)
	{
		$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$s = trim((string) $n);
		if (preg_match('/^(\d{4})-(\d{2})$/', $s, $m))
		{
			$idx = (int) $m[2];
			return (isset($bulan[$idx]) ? $bulan[$idx] : $m[2]) . ' ' . $m[1];
		}
		return isset($bulan[(int) $n]) ? $bulan[(int) $n] : $n;
	}
}

if ( ! function_exists('bulan_opsi'))
{
	/** Daftar 12 bulan terakhir berbahasa Indonesia (+ bulan terpilih jika di luar rentang) */
	function bulan_opsi($selected = '', $nama_selected = '')
	{
		$opsi = array();
		$base = strtotime(date('Y-m-01'));
		for ($i = 0; $i < 12; $i++)
		{
			$ym = date('Y-m', strtotime("-{$i} months", $base));
			$opsi[$ym] = bulan_id($ym);
		}
		$selected = trim((string) $selected);
		if ($selected !== '' && ! isset($opsi[$selected]))
		{
			$opsi[$selected] = trim((string) $nama_selected) !== '' ? $nama_selected : bulan_id($selected);
			krsort($opsi);
		}
		return $opsi;
	}
}

if ( ! function_exists('hadir_badge_cls'))
{
	/** Warna badge persentase hadir: nol/kosong netral agar tampilan tenang */
	function hadir_badge_cls($persen, $ambang_baik = 80)
	{
		if ($persen === NULL || (int) $persen <= 0) return 'n';
		return ((int) $persen >= $ambang_baik) ? 'g' : 'y';
	}
}

if ( ! function_exists('asset_v'))
{
	/** URL aset (css/js) dengan cache-busting ?v=<mtime> */
	function asset_v($path)
	{
		$full = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $path);
		$v = is_file($full) ? filemtime($full) : time();
		return base_url($path) . '?v=' . $v;
	}
}

if ( ! function_exists('initials'))
{
	/** Inisial nama: "Dafit Nur" -> "DN" */
	function initials($nama)
	{
		$w = preg_split('/\s+/', trim((string) $nama));
		if (empty($w) || $w[0] === '') return '?';
		$i = strtoupper(mb_substr($w[0], 0, 1));
		if (isset($w[1])) $i .= strtoupper(mb_substr($w[1], 0, 1));
		return $i;
	}
}

if ( ! function_exists('user_avatar'))
{
	/** Avatar user: foto bila ada, selain itu inisial */
	function user_avatar($nama, $foto = NULL, $kelas = 'av-0')
	{
		if ($foto && is_file(FCPATH . 'assets/img/profil/' . $foto))
		{
			return '<span class="av ' . $kelas . ' av-foto"><img src="' . base_url('assets/img/profil/' . rawurlencode($foto)) . '" alt="' . html_escape($nama) . '"></span>';
		}
		return '<span class="av ' . $kelas . '">' . html_escape(initials($nama)) . '</span>';
	}
}

if ( ! function_exists('nama_sekolah'))
{
	/** Nama lembaga dari info sekolah (cache per request) agar identitas tampil sama di judul tab, beranda, dan masuk */
	function nama_sekolah()
	{
		static $nama = NULL;
		if ($nama === NULL)
		{
			$nama = trim((string) get_instance()->Sekolah_model->info('nama_sekolah'));
			if ($nama === '') $nama = 'TKQ Binaul Iman';
		}
		return $nama;
	}
}
