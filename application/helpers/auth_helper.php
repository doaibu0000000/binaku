<?php
/**
 * auth_helper: sesi login, guard peran ketat, data user & konteks kelas/anak aktif
 */
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('is_logged_in'))
{
	function is_logged_in()
	{
		$CI =& get_instance();
		if ($CI->session->userdata('user_id'))
		{
			$CI->load->model('User_model');
			$u = $CI->User_model->get($CI->session->userdata('user_id'));
			if ( ! $u || $u->aktif != 1) return FALSE;
			return TRUE;
		}
		return FALSE;
	}
}

if ( ! function_exists('remember_clear'))
{
	/** Hapus sisa cookie "Ingat saya" */
	function remember_clear()
	{
		$CI =& get_instance();
		$CI->input->set_cookie(array('name' => 'bi_remember', 'value' => '', 'expire' => -1));
	}
}

if ( ! function_exists('current_user'))
{
	/** Akun yang sedang login (dari sesi) */
	function current_user()
	{
		$CI =& get_instance();
		return array(
			'id'     => $CI->session->userdata('user_id'),
			'nama'   => $CI->session->userdata('nama'),
			'email'  => $CI->session->userdata('email'),
			'role'   => $CI->session->userdata('role'),
			'no_hp'  => $CI->session->userdata('no_hp'),
			'foto'   => $CI->session->userdata('foto'),
			'guru_peran' => $CI->session->userdata('guru_peran'),
		);
	}
}

if ( ! function_exists('require_login'))
{
	/** Paksa login; redirect ke /auth bila belum */
	function require_login()
	{
		if ( ! is_logged_in())
		{
			$CI =& get_instance();
			$CI->session->set_flashdata('flash_err', 'Silakan masuk terlebih dahulu.');
			redirect('auth');
		}
	}
}

if ( ! function_exists('role_home'))
{
	/** URL beranda sesuai peran */
	function role_home($role)
	{
		if ($role === 'admin') return 'admin';
		if ($role === 'orangtua') return 'orangtua';
		return 'guru';
	}
}

if ( ! function_exists('require_role'))
{
	/** Paksa peran tertentu ('admin' | 'guru' | 'orangtua') */
	function require_role($role)
	{
		$CI =& get_instance();
		require_login();
		if ($CI->session->userdata('role') !== $role)
		{
			$CI->session->set_flashdata('flash_err', 'Anda tidak memiliki akses ke halaman tersebut.');
			redirect(role_home($CI->session->userdata('role')));
		}
	}
}

if ( ! function_exists('require_admin'))
{
	function require_admin() { require_role('admin'); }
}

if ( ! function_exists('require_guru'))
{
	function require_guru() { require_role('guru'); }
}

if ( ! function_exists('require_ortu'))
{
	function require_ortu() { require_role('orangtua'); }
}

if ( ! function_exists('role_label'))
{
	/** Label tampilan peran: admin/guru (peran sesi: wali/pendamping)/orangtua */
	function role_label($role)
	{
		if ($role === 'guru')
		{
			$g = guru_profil_current();
			if ($g)
			{
				if ( ! empty($g->kelas_id)) return 'Wali Kelas';
				if ( ! empty($g->kelas_pendamping_id)) return 'Guru Pendamping';
				return 'Guru';
			}
			$CI =& get_instance();
			return $CI->session->userdata('guru_peran') === 'pendamping' ? 'Guru Pendamping' : 'Wali Kelas';
		}
		$map = array('admin' => 'Admin', 'orangtua' => 'Orang Tua');
		return isset($map[$role]) ? $map[$role] : (string) $role;
	}
}

if ( ! function_exists('guru_id_current'))
{
	/** ID baris tabel guru milik user login (NULL bila bukan guru) */
	function guru_id_current()
	{
		$CI =& get_instance();
		return $CI->session->userdata('guru_id');
	}
}

if ( ! function_exists('guru_profil_current'))
{
	/** Baris profil guru aktif (di-cache dalam 1 request) */
	function guru_profil_current()
	{
		static $cached = FALSE;
		if ($cached !== FALSE) return $cached;
		$CI =& get_instance();
		if ($CI->session->userdata('role') !== 'guru')
		{
			$cached = NULL;
			return NULL;
		}
		$cached = $CI->Guru_model->get_by_user((int) $CI->session->userdata('user_id'));
		return $cached;
	}
}

if ( ! function_exists('guru_kelas_id_current'))
{
	/** ID kelas wali milik guru login (NULL bila belum ditugaskan) */
	function guru_kelas_id_current()
	{
		$g = guru_profil_current();
		$kid = $g ? ($g->kelas_id ?: $g->kelas_pendamping_id) : NULL;
		return $kid ? (int) $kid : NULL;
	}
}

if ( ! function_exists('ortu_anak_list_current'))
{
	/** Seluruh anak aktif yang tertaut ke akun orang tua login */
	function ortu_anak_list_current()
	{
		static $list = FALSE;
		if ($list !== FALSE) return $list;
		$CI =& get_instance();
		if ($CI->session->userdata('role') !== 'orangtua')
		{
			$list = array();
			return $list;
		}
		$list = $CI->Anak_model->of_ortu((int) $CI->session->userdata('user_id'));
		return $list;
	}
}

if ( ! function_exists('ortu_anak_aktif_current'))
{
	/** Anak aktif yang sedang dipilih orang tua (dari sesi ortu_anak_id atau anak pertama) */
	function ortu_anak_aktif_current()
	{
		$CI =& get_instance();
		$list = ortu_anak_list_current();
		if (empty($list)) return NULL;
		$pilih_id = (int) $CI->session->userdata('ortu_anak_id');
		foreach ($list as $a)
		{
			if ((int) $a->id === $pilih_id) return $a;
		}
		$CI->session->set_userdata('ortu_anak_id', (int) $list[0]->id);
		return $list[0];
	}
}

if ( ! function_exists('require_same_origin'))
{
	/**
	 * Tolak aksi yang mengubah/menghapus data lewat GET (hapus, toggle, lepas tautan)
	 * bila permintaan tidak berasal dari halaman aplikasi ini (mitigasi CSRF GET).
	 * Referer kosong juga ditolak agar tak mudah dilewati.
	 */
	function require_same_origin()
	{
		$CI =& get_instance();
		$ref = isset($_SERVER['HTTP_REFERER']) ? (string) $_SERVER['HTTP_REFERER'] : '';
		if ($ref !== '' && strpos($ref, base_url()) === 0)
		{
			return;
		}
		$CI->session->set_flashdata('flash_err', 'Permintaan tidak dapat diproses. Buka kembali halaman aplikasi, lalu ulangi aksinya.');
		$role = $CI->session->userdata('role');
		redirect($role ? role_home($role) : 'auth');
	}
}

if ( ! function_exists('csrf_field'))
{
	/** Hidden input CSRF untuk form manual */
	function csrf_field()
	{
		$CI =& get_instance();
		return '<input type="hidden" name="' . $CI->security->get_csrf_token_name() . '" value="' . $CI->security->get_csrf_hash() . '">';
	}
}

if ( ! function_exists('flash_render'))
{
	/** Cetak alert flash (dipanggil di header view). */
	function flash_render($popup = FALSE)
	{
		if ($popup) return '';
		$CI =& get_instance();
		$html = '';
		if ($CI->session->flashdata('flash_ok'))
		{
			$html .= '<div class="alert ok">' . ic('checkc') . '<span>' . html_escape($CI->session->flashdata('flash_ok')) . '</span></div>';
		}
		if ($CI->session->flashdata('flash_err'))
		{
			$html .= '<div class="alert err">' . ic('alert') . '<span>' . html_escape($CI->session->flashdata('flash_err')) . '</span></div>';
		}
		if ($CI->session->flashdata('flash_info'))
		{
			$html .= '<div class="alert info">' . ic('info') . '<span>' . html_escape($CI->session->flashdata('flash_info')) . '</span></div>';
		}
		return $html;
	}
}
