<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	/** Halaman login (juga default) */
	public function index()
	{
		if (is_logged_in())
		{
			$this->_redirect_home();
			return;
		}
		$data['judul'] = 'Masuk';
		$data['kode_captcha'] = $this->_buat_captcha();
		$this->load->view('auth/login', $data);
	}

	/** Proses login (POST) */
	public function login()
	{
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('password', 'Kata sandi', 'required');
		$this->form_validation->set_rules('captcha', 'Captcha', 'required|trim|callback_cek_captcha');

		if ($this->form_validation->run() === FALSE)
		{
			$this->session->set_flashdata('flash_err', trim(validation_errors(' ', ' ')));
			$this->session->set_flashdata('login_email', $this->input->post('email', TRUE));
			redirect('auth');
			return;
		}

		$this->session->unset_userdata('captcha_kode');

		$email = $this->input->post('email', TRUE);
		$password = (string) $this->input->post('password', FALSE);
		$user = $this->User_model->cek_email($email);

		$pesanSalah = 'Email atau kata sandi salah.';
		if ($user && $user->aktif != 1)
		{
			$pesanSalah = 'Akun Anda sedang dinonaktifkan oleh Admin Sekolah.';
		}
		elseif ($user && ! password_verify($password, $user->password))
		{
			$pesanSalah = 'Kata sandi salah.';
		}

		if ( ! $user || $user->aktif != 1 || ! password_verify($password, $user->password))
		{
			$this->session->set_flashdata('flash_err', $pesanSalah);
			$this->session->set_flashdata('login_email', $email);
			redirect('auth');
			return;
		}

		// Regenerasi ID sesi agar identitas sesi lama tidak bisa dipakai pihak lain (anti session fixation)
		$this->session->sess_regenerate(TRUE);
		$this->_set_session($user);
		remember_clear();
		$this->session->set_flashdata('flash_ok', 'Login berhasil');
		$this->_redirect_home();
	}

	/** Validasi captcha terhadap kode yang tersimpan di sesi */
	public function cek_captcha($str = '')
	{
		$kode = (string) $this->session->userdata('captcha_kode');
		$bersih = trim((string) $str);
		if ($bersih !== '' && $kode !== '' && strcasecmp($bersih, $kode) === 0)
		{
			return TRUE;
		}
		$this->form_validation->set_message('cek_captcha', 'Captcha tidak sesuai.');
		return FALSE;
	}

	/** AJAX: kode captcha baru untuk tombol perbarui */
	public function captcha_baru()
	{
		header('Content-Type: application/json');
		echo json_encode(array('kode' => $this->_buat_captcha()));
	}

	private function _buat_captcha()
	{
		$kode = '';
		for ($i = 0; $i < 6; $i++)
		{
			$kode .= (string) random_int(0, 9);
		}
		$this->session->set_userdata('captcha_kode', $kode);
		return $kode;
	}

	/** Halaman pendaftaran mandiri khusus Orang Tua (verifikasi NIK anak 16 digit) */
	public function register()
	{
		if (is_logged_in())
		{
			$this->_redirect_home();
			return;
		}
		$data['judul'] = 'Daftar Akun Orang Tua';
		$this->load->view('auth/register', $data);
	}

	/** Proses pendaftaran mandiri Orang Tua (POST) — akun Wali Kelas & Admin hanya dibuat oleh Admin */
	public function daftar()
	{
		$this->form_validation->set_rules('child_id', 'Anak', 'required|integer');
		$this->form_validation->set_rules('nik_anak', 'NIK anak', 'required|trim|numeric|exact_length[16]');
		$this->form_validation->set_rules('nama', 'Nama lengkap', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('no_hp', 'No. HP', 'trim|max_length[25]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]');
		$this->form_validation->set_rules('password', 'Kata sandi', 'required|min_length[6]');
		$this->form_validation->set_rules('password2', 'Konfirmasi kata sandi', 'required|matches[password]');
		$this->form_validation->set_message('exact_length', '{field} harus 16 digit.');
		$this->form_validation->set_message('numeric', '{field} hanya boleh angka.');

		if ($this->form_validation->run() === FALSE)
		{
			$this->session->set_flashdata('flash_err', trim(validation_errors(' ', ' ')));
			$this->session->set_flashdata('reg_nama', $this->input->post('nama', TRUE));
			$this->session->set_flashdata('reg_email', $this->input->post('email', TRUE));
			$this->session->set_flashdata('reg_hp', $this->input->post('no_hp', TRUE));
			redirect('auth/register');
			return;
		}

		$email = $this->input->post('email', TRUE);
		if ($this->User_model->cek_email($email))
		{
			$this->session->set_flashdata('flash_err', 'Email sudah terdaftar. Silakan masuk.');
			redirect('auth/register');
			return;
		}

		$anak = $this->Anak_model->get((int) $this->input->post('child_id'));
		$nik_input = preg_replace('/\D/', '', (string) $this->input->post('nik_anak', TRUE));
		if ( ! $anak || $anak->status !== 'aktif' || $nik_input === '' || $anak->nik !== $nik_input)
		{
			$this->session->set_flashdata('flash_err', 'Data anak tidak ditemukan. Periksa kembali 16 digit NIK anak.');
			redirect('auth/register');
			return;
		}
		if ($this->User_model->ortu_anak_terpakai($anak->id))
		{
			$this->session->set_flashdata('flash_err', 'Anak "' . $anak->nama . '" sudah tertaut ke akun Orang Tua. Hubungi Admin Sekolah bila membutuhkan bantuan.');
			redirect('auth/register');
			return;
		}

		$user_id = $this->User_model->create(array(
			'nama'     => $this->input->post('nama', TRUE),
			'email'    => $email,
			'password' => password_hash($this->input->post('password', FALSE), PASSWORD_DEFAULT),
			'role'     => 'orangtua',
			'no_hp'    => $this->input->post('no_hp', TRUE),
			'aktif'    => 1,
		));

		$this->Anak_model->update($anak->id, array('ortu_user_id' => $user_id));
		$this->session->set_flashdata('flash_ok', 'Akun Orang Tua berhasil dibuat dan tertaut ke ananda "' . $anak->nama . '". Silakan masuk.');
		redirect('auth');
	}

	/** AJAX: cek 16 digit NIK anak (dipakai form pendaftaran Orang Tua) */
	public function cek_nik()
	{
		header('Content-Type: application/json');
		$nik = preg_replace('/\D/', '', (string) $this->input->post('nik', TRUE));
		$csrf_hash = $this->security->get_csrf_hash();
		$anak = strlen($nik) === 16 ? $this->Anak_model->find_by_nik($nik) : NULL;
		if ($anak)
		{
			if ($this->User_model->ortu_anak_terpakai($anak->id))
			{
				echo json_encode(array('found' => FALSE, 'msg' => 'sudah_ditautkan', 'csrf' => $csrf_hash));
				return;
			}
			echo json_encode(array(
				'found' => TRUE,
				'id'    => (int) $anak->id,
				'nama'  => $anak->nama,
				'kelas' => $anak->kelas_nama,
				'csrf'  => $csrf_hash,
			));
			return;
		}
		echo json_encode(array('found' => FALSE, 'msg' => 'tidak_ditemukan', 'csrf' => $csrf_hash));
	}

	/** Keluar */
	public function logout()
	{
		remember_clear();
		$this->session->sess_destroy();
		redirect('auth');
	}

	private function _set_session($user)
	{
		$sess = array(
			'user_id' => (int) $user->id,
			'nama'    => $user->nama,
			'email'   => $user->email,
			'role'    => $user->role,
			'no_hp'   => $user->no_hp,
			'foto'    => $user->foto,
		);
		if ($user->role === 'guru')
		{
			$guru = $this->Guru_model->get_by_user($user->id);
			$sess['guru_id'] = $guru ? (int) $guru->id : NULL;
			$sess['guru_peran'] = $guru ? ($guru->peran ?? NULL) : NULL;
		}
		$this->session->set_userdata($sess);
	}

	private function _redirect_home()
	{
		redirect(role_home(current_user()['role']));
	}
}
