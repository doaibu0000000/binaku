<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin: panel tata kelola institusi TKQ Binaul Iman.
 * Mengelola data induk (kelas, wali kelas, peserta didik & NIK, akun orang tua),
 * kepegawaian & presensi guru, pengumuman/agenda sekolah lintas peran,
 * laporan eksekutif sekolah, dan pengaturan tahun ajaran/identitas lembaga.
 * Tidak mencampuri pengisian nilai/perkembangan/hafalan harian kelas milik Wali Kelas.
 */
class Admin extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_admin();
	}

	// ===================== Beranda Eksekutif =====================

	public function index()
	{
		$hari_ini = date('Y-m-d');
		$data['info'] = $this->Sekolah_model->info_all();
		// Nama sekolah sudah melekat di sidebar; topbar beranda memakai nama halaman
		// agar tidak mengulang identitas yang sama tiga kali di satu layar.
		$data['judul'] = 'Beranda';
		$data['subjudul'] = tgl_id($hari_ini);

		$data['jml_guru'] = $this->User_model->jumlah_role('guru', 1);
		$data['jml_anak'] = $this->Anak_model->jumlah_aktif();
		$data['jml_ortu'] = $this->User_model->jumlah_role('orangtua', 1);
		$data['kelas_list'] = $this->Kelas_model->with_jml_anak();
		$data['jml_kelas'] = count($data['kelas_list']);

		$data['kehadiran'] = $this->Absensi_anak_model->rekap_tanggal($hari_ini);
		$data['absen_harian'] = $this->Absensi_anak_model->harian($hari_ini);
		$data['absen_guru'] = $this->Absensi_guru_model->harian($hari_ini);
		// Tren nyata 7 hari untuk chart beranda (method sudah ada; dipakai laporan)
		$data['grafik_minggu'] = $this->Absensi_anak_model->grafik_rentang(date('Y-m-d', strtotime('-6 days')), $hari_ini);
		$data['belum_taut'] = $this->Anak_model->belum_taut();
		$data['guru_list'] = $this->Guru_model->all();
		$data['kegiatan'] = $this->Sekolah_model->kegiatan(5, 'semua');

		$this->_render('admin/dashboard', $data);
	}

	// ===================== Data Kelas & Kapasitas =====================

	public function kelas()
	{
		$edit = (int) $this->input->get('edit');
		$data['judul'] = 'Data Kelas';
		$data['subjudul'] = 'Kelompok usia, kapasitas, & wali kelas';
		$data['kelas_list'] = $this->Kelas_model->with_jml_anak();
		$data['edit_kelas'] = $edit ? $this->Kelas_model->get($edit) : NULL;
		$this->_render('admin/kelas', $data);
	}

	public function kelas_simpan()
	{
		$id = (int) $this->input->post('id');
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('nama', 'Nama kelas', 'required|trim|max_length[60]');
		$this->form_validation->set_rules('kelompok_usia', 'Kelompok usia', 'trim|max_length[40]');
		$this->form_validation->set_rules('kapasitas', 'Kapasitas', 'required|integer|greater_than[0]|less_than_equal_to[100]');
		$this->form_validation->set_rules('urutan', 'Urutan', 'required|integer');
		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan, $id);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('admin/kelas');
			return;
		}
		$kapasitas = (int) $this->input->post('kapasitas');
		$data = array(
			'nama'          => $this->input->post('nama', TRUE),
			'kelompok_usia' => $this->input->post('kelompok_usia', TRUE) ?: NULL,
			'kapasitas'     => $kapasitas > 0 ? $kapasitas : 20,
			'urutan'        => (int) $this->input->post('urutan'),
		);
		$pesan = 'Kelas baru berhasil ditambahkan.';
		if ($id)
		{
			$this->Kelas_model->update($id, $data);
			$pesan = 'Data kelas berhasil diperbarui.';
		}
		else
		{
			$id = $this->Kelas_model->create($data);
		}
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', $pesan, $id, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('admin/kelas');
	}

	public function kelas_hapus($id = 0)
	{
		require_same_origin();
		if ($this->Kelas_model->dipakai((int) $id))
		{
			$this->session->set_flashdata('flash_err', 'Kelas masih memiliki peserta didik atau wali kelas aktif. Pindahkan terlebih dahulu.');
		}
		else
		{
			$this->Kelas_model->delete((int) $id);
			$this->session->set_flashdata('flash_ok', 'Kelas berhasil dihapus.');
		}
		redirect('admin/kelas');
	}

	// ===================== Data Guru & Penugasan Wali Kelas =====================

	public function guru()
	{
		$data['judul'] = 'Data Guru';
		$data['subjudul'] = 'Akun pengajar & penugasan kelas';
		$data['guru_list'] = $this->Guru_model->all();
		$this->_render('admin/guru_list', $data);
	}

	public function guru_form($id = NULL)
	{
		$data['judul'] = $id ? 'Ubah Guru' : 'Tambah Guru';
		$data['subjudul'] = $id ? 'Perbarui akun & penugasan kelas' : 'Buat akun pengajar kelas';
		$data['guru'] = $id ? $this->Guru_model->get((int) $id) : NULL;
		if ($id && ! $data['guru'])
		{
			$this->session->set_flashdata('flash_err', 'Data guru tidak ditemukan.');
			redirect('admin/guru');
			return;
		}
		$data['kelas_list'] = $this->Kelas_model->with_jml_anak();
		$this->_render('admin/guru_form', $data);
	}

	public function guru_simpan()
	{
		$id = (int) $this->input->post('id');
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('nama', 'Nama lengkap', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]');
		$this->form_validation->set_rules('no_hp', 'No. HP', 'trim|max_length[25]');
		if ( ! $id)
		{
			$this->form_validation->set_rules('password', 'Kata sandi', 'required|min_length[6]');
		}
		else
		{
			$this->form_validation->set_rules('password', 'Kata sandi baru', 'min_length[6]');
		}

		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan, $id);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect($id ? 'admin/guru_form/' . $id : 'admin/guru_form');
			return;
		}

		$guru = NULL;
		if ($id)
		{
			$guru = $this->Guru_model->get($id);
			if ( ! $guru)
			{
				if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Data guru tidak ditemukan.');
				$this->session->set_flashdata('flash_err', 'Data guru tidak ditemukan.');
				redirect('admin/guru');
				return;
			}
		}

		$email = $this->input->post('email', TRUE);
		if ($this->User_model->email_terpakai($email, $guru ? (int) $guru->user_id : NULL))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Email sudah dipakai akun lain.', $id);
			$this->session->set_flashdata('flash_err', 'Email sudah dipakai akun lain.');
			redirect($id ? 'admin/guru_form/' . $id : 'admin/guru_form');
			return;
		}

		$kelas_id = (int) $this->input->post('kelas_id') ?: NULL;
		if ($kelas_id && ! $this->Kelas_model->get($kelas_id))
		{
			$pesan_kls = 'Kelas yang dipilih tidak ditemukan.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan_kls, $id);
			$this->session->set_flashdata('flash_err', $pesan_kls);
			redirect($id ? 'admin/guru_form/' . $id : 'admin/guru_form');
			return;
		}
		$peran = $this->input->post('peran', TRUE) === 'pendamping' ? 'pendamping' : 'wali';
		if ($kelas_id && $peran === 'wali' && $this->Guru_model->kelas_sudah_ada_wali($kelas_id, $id ?: NULL))
		{
			$pesan_wali = 'Kelas tersebut sudah memiliki wali kelas. Setiap kelas hanya memiliki satu wali kelas.';
			if ($ajax) return $this->_popup_json('err', 'Kelas Sudah Terisi', $pesan_wali, $id);
			$this->session->set_flashdata('flash_err', $pesan_wali);
			redirect($id ? 'admin/guru_form/' . $id : 'admin/guru_form');
			return;
		}
		// Pendamping sengaja tidak dibatasi: satu kelas boleh punya lebih dari satu
		// guru pendamping (mis. pendamping PG ikut menolong kelas TK saat ujian).

		$penugasan = array(
			'kelas_id'            => $kelas_id && $peran === 'wali' ? $kelas_id : NULL,
			'kelas_pendamping_id' => $kelas_id && $peran === 'pendamping' ? $kelas_id : NULL,
		);
		$label_peran = $kelas_id ? ($peran === 'pendamping' ? 'guru pendamping' : 'wali kelas') : 'guru';

		$sandi = (string) $this->input->post('password', FALSE);
		if ($id && $guru)
		{
			$u = array(
				'nama'  => $this->input->post('nama', TRUE),
				'email' => $email,
				'no_hp' => $this->input->post('no_hp', TRUE) ?: NULL,
			);
			if ($sandi !== '')
			{
				$u['password'] = password_hash($sandi, PASSWORD_DEFAULT);
			}
			$this->User_model->update($guru->user_id, $u);
			$this->Guru_model->update_by_user($guru->user_id, array(
				'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE) === 'L' ? 'L' : 'P',
			) + $penugasan);
			if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Data ' . $label_peran . ' berhasil diperbarui.', $id);
			$this->session->set_flashdata('flash_ok', 'Data ' . $label_peran . ' berhasil diperbarui.');
		}
		else
		{
			$user_id = $this->User_model->create(array(
				'nama'     => $this->input->post('nama', TRUE),
				'email'    => $email,
				'password' => password_hash($sandi, PASSWORD_DEFAULT),
				'role'     => 'guru',
				'no_hp'    => $this->input->post('no_hp', TRUE) ?: NULL,
				'aktif'    => 1,
			));
			$id = $this->Guru_model->create(array(
				'user_id'       => $user_id,
				'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE) === 'L' ? 'L' : 'P',
			) + $penugasan);
			if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Akun ' . $label_peran . ' baru berhasil ditambahkan.', $id);
			$this->session->set_flashdata('flash_ok', 'Akun ' . $label_peran . ' baru berhasil ditambahkan.');
		}
		redirect('admin/guru_form/' . $id);
	}

	public function guru_toggle($id = 0)
	{
		require_same_origin();
		$guru = $this->Guru_model->get((int) $id);
		if ($guru)
		{
			$this->User_model->update($guru->user_id, array('aktif' => $guru->aktif ? 0 : 1));
			$this->session->set_flashdata('flash_ok', $guru->aktif
				? 'Akun "' . $guru->nama . '" dinonaktifkan.'
				: 'Akun "' . $guru->nama . '" diaktifkan kembali.');
		}
		redirect('admin/guru');
	}

	// ===================== Data Peserta Didik & NIK =====================

	public function anak()
	{
		$q = trim((string) $this->input->get('q', TRUE));
		$kelas_id = (int) $this->input->get('kelas_id');
		$status = trim((string) $this->input->get('status', TRUE));
		if ( ! in_array($status, array('aktif', 'lulus', 'keluar', 'semua'), TRUE))
		{
			$status = 'semua';
		}
		$data['judul'] = 'Data Anak';
		$data['subjudul'] = 'Data induk siswa & penautan orang tua';
		$data['anak_list'] = $this->Anak_model->daftar($q ?: NULL, $kelas_id ?: NULL, $status === 'semua' ? NULL : $status);
		$data['kelas_list'] = $this->Kelas_model->all();
		$data['q'] = $q;
		$data['fkelas'] = $kelas_id;
		$data['fstatus'] = $status;
		$this->_render('admin/anak_list', $data);
	}

	public function anak_form($id = NULL)
	{
		$data['judul'] = $id ? 'Ubah Anak' : 'Tambah Anak';
		$data['subjudul'] = $id ? 'Perbarui data, kelas, & tautan ortu' : 'Daftarkan siswa & NIK 16 digit';
		$data['anak'] = $id ? $this->Anak_model->get((int) $id) : NULL;
		if ($id && ! $data['anak'])
		{
			$this->session->set_flashdata('flash_err', 'Data anak tidak ditemukan.');
			redirect('admin/anak');
			return;
		}
		$data['kelas_list'] = $this->Kelas_model->all();
		$data['ortu_list'] = $this->User_model->of_role('orangtua');
		$this->_render('admin/anak_form', $data);
	}

	public function anak_simpan()
	{
		$id = (int) $this->input->post('id');
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('nik', 'NIK', 'required|trim|numeric|exact_length[16]');
		$this->form_validation->set_rules('nama', 'Nama lengkap', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('tanggal_lahir', 'Tanggal lahir', 'required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[255]');
		$this->form_validation->set_rules('kelas_id', 'Kelas', 'required|integer');
		$this->form_validation->set_message('exact_length', '{field} harus 16 digit.');
		$this->form_validation->set_message('numeric', '{field} hanya boleh angka.');

		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan, $id);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect($id ? 'admin/anak_form/' . $id : 'admin/anak_form');
			return;
		}

		$nik = $this->input->post('nik', TRUE);
		if ($this->Anak_model->nik_terpakai($nik, $id ?: NULL))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'NIK sudah dipakai peserta didik lain.', $id);
			$this->session->set_flashdata('flash_err', 'NIK sudah dipakai peserta didik lain.');
			redirect($id ? 'admin/anak_form/' . $id : 'admin/anak_form');
			return;
		}

		$status = in_array($this->input->post('status'), array('aktif', 'lulus', 'keluar'), TRUE)
			? $this->input->post('status') : 'aktif';
		$tanggal_lahir = valid_tgl($this->input->post('tanggal_lahir', TRUE), FALSE);
		$kelas_id = (int) $this->input->post('kelas_id');
		if ( ! $tanggal_lahir)
		{
			$pesan_tgl = 'Format tanggal lahir tidak valid.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan_tgl, $id);
			$this->session->set_flashdata('flash_err', $pesan_tgl);
			redirect($id ? 'admin/anak_form/' . $id : 'admin/anak_form');
			return;
		}
		if ( ! $this->Kelas_model->get($kelas_id))
		{
			$pesan_kls = 'Kelas yang dipilih tidak ditemukan.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan_kls, $id);
			$this->session->set_flashdata('flash_err', $pesan_kls);
			redirect($id ? 'admin/anak_form/' . $id : 'admin/anak_form');
			return;
		}

		$data = array(
			'nik'           => $nik,
			'nama'          => $this->input->post('nama', TRUE),
			'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE) === 'P' ? 'P' : 'L',
			'tanggal_lahir' => $tanggal_lahir,
			'alamat'        => $this->input->post('alamat', TRUE) ?: NULL,
			'anak_ke'       => $this->input->post('anak_ke', TRUE) ?: NULL,
			'tahun_masuk'   => $this->input->post('tahun_masuk', TRUE) ?: NULL,
			'kelas_id'      => $kelas_id,
			'status'        => $status,
		);

		$ortu = $this->input->post('ortu_user_id');
		if ($ortu !== NULL && $ortu !== '')
		{
			$oid = (int) $ortu;
			if ($oid > 0)
			{
				$u_ortu = $this->User_model->get($oid);
				if ( ! $u_ortu || $u_ortu->role !== 'orangtua')
				{
					$pesan_o = 'Akun orang tua yang dipilih tidak valid.';
					if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan_o, $id);
					$this->session->set_flashdata('flash_err', $pesan_o);
					redirect($id ? 'admin/anak_form/' . $id : 'admin/anak_form');
					return;
				}
				$data['ortu_user_id'] = $oid;
			}
			else
			{
				$data['ortu_user_id'] = NULL;
			}
		}

		if ($id)
		{
			$this->Anak_model->update($id, $data);
			if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Data peserta didik berhasil diperbarui.', $id);
			$this->session->set_flashdata('flash_ok', 'Data peserta didik berhasil diperbarui.');
		}
		else
		{
			$id = $this->Anak_model->create($data);
			$info_nik = ! empty($data['ortu_user_id'])
				? 'Peserta didik baru berhasil ditambahkan dan ditautkan ke akun orang tua.'
				: 'Peserta didik baru berhasil ditambahkan. NIK "' . $nik . '" siap digunakan orang tua untuk registrasi akun.';
			if ($ajax) return $this->_popup_json('ok', 'Sukses!', $info_nik, $id);
			$this->session->set_flashdata('flash_ok', $info_nik);
		}
		redirect('admin/anak_form/' . $id);
	}

	public function anak_hapus($id = 0)
	{
		require_same_origin();
		$anak = $this->Anak_model->get((int) $id);
		if ($anak)
		{
			$this->Anak_model->delete($anak->id);
			$this->session->set_flashdata('flash_ok', 'Data "' . $anak->nama . '" beserta seluruh riwayatnya telah dihapus.');
		}
		redirect('admin/anak');
	}

	// ===================== Akun Orang Tua / Wali =====================

	public function orangtua()
	{
		$q = trim((string) $this->input->get('q', TRUE));
		$ortu_list = $this->User_model->daftar_orangtua($q ?: NULL);
		foreach ($ortu_list as $o)
		{
			$o->anak_list = $this->Anak_model->by_ortu($o->id);
		}
		$data['judul'] = 'Akun Orang Tua';
		$data['subjudul'] = 'Akses wali, tautan anak, & pemulihan sandi';
		$data['ortu_list'] = $ortu_list;
		$data['belum_taut'] = $this->Anak_model->belum_taut();
		$data['q'] = $q;
		$this->_render('admin/orangtua_list', $data);
	}

	public function orangtua_toggle($id = 0)
	{
		require_same_origin();
		$akun = $this->User_model->get((int) $id);
		if ($akun && $akun->role === 'orangtua')
		{
			$this->User_model->update($akun->id, array('aktif' => $akun->aktif ? 0 : 1));
			$this->session->set_flashdata('flash_ok', $akun->aktif
				? 'Akun orang tua "' . $akun->nama . '" dinonaktifkan.'
				: 'Akun orang tua "' . $akun->nama . '" diaktifkan kembali.');
		}
		redirect('admin/orangtua');
	}

	public function orangtua_reset_sandi()
	{
		$id = (int) $this->input->post('user_id');
		$ajax = $this->input->is_ajax_request();
		$akun = $this->User_model->get($id);
		if ( ! $akun || $akun->role !== 'orangtua')
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Akun orang tua tidak ditemukan.');
			$this->session->set_flashdata('flash_err', 'Akun orang tua tidak ditemukan.');
			redirect('admin/orangtua');
			return;
		}
		$sandi_baru = (string) $this->input->post('sandi_baru', FALSE);
		if (strlen($sandi_baru) < 6)
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Kata sandi baru minimal 6 karakter.');
			$this->session->set_flashdata('flash_err', 'Kata sandi baru minimal 6 karakter.');
			redirect('admin/orangtua');
			return;
		}
		$this->User_model->update($akun->id, array('password' => password_hash($sandi_baru, PASSWORD_DEFAULT)));
		$pesan = 'Kata sandi untuk "' . $akun->nama . '" berhasil diatur ulang.';
		if ($ajax) return $this->_popup_json('ok', 'Sandi Diperbarui', $pesan, $akun->id, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('admin/orangtua');
	}

	public function orangtua_taut_anak()
	{
		$ortu_id = (int) $this->input->post('ortu_user_id');
		$anak_id = (int) $this->input->post('anak_id');
		$ajax = $this->input->is_ajax_request();
		$akun = $this->User_model->get($ortu_id);
		$anak = $this->Anak_model->get($anak_id);
		if ( ! $akun || $akun->role !== 'orangtua' || ! $anak)
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Pilih akun orang tua dan peserta didik yang valid.');
			$this->session->set_flashdata('flash_err', 'Pilih akun orang tua dan peserta didik yang valid.');
			redirect('admin/orangtua');
			return;
		}
		$this->Anak_model->tautkan_ortu($anak->id, $akun->id);
		$pesan = 'Ananda "' . $anak->nama . '" berhasil ditautkan ke akun "' . $akun->nama . '".';
		if ($ajax) return $this->_popup_json('ok', 'Tautan Berhasil', $pesan, $akun->id, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('admin/orangtua');
	}

	public function orangtua_lepas_anak($anak_id = 0)
	{
		require_same_origin();
		$anak = $this->Anak_model->get((int) $anak_id);
		if ($anak)
		{
			$this->Anak_model->update($anak->id, array('ortu_user_id' => NULL));
			$this->session->set_flashdata('flash_ok', 'Tautan akun wali untuk "' . $anak->nama . '" telah dilepas.');
		}
		redirect('admin/orangtua');
	}

	// ===================== Kepegawaian: Presensi Guru =====================

	public function absensi_guru()
	{
		$tanggal = valid_tgl($this->input->get('tanggal', TRUE));
		$bulan = substr($tanggal, 0, 7);
		$nama_bulan = bulan_id($bulan);
		$data['judul'] = 'Absensi Guru';
		$data['subjudul'] = 'Kehadiran harian & rekap ' . $nama_bulan;
		$data['tanggal'] = $tanggal;
		$data['bulan'] = $bulan;
		$data['nama_bulan'] = $nama_bulan;
		$data['harian'] = $this->Absensi_guru_model->harian($tanggal);
		$data['rekap_bulanan'] = $this->Absensi_guru_model->rekap_semua_guru($bulan);
		$this->_render('admin/absensi_guru', $data);
	}

	public function absensi_guru_simpan()
	{
		$ajax = $this->input->is_ajax_request();
		if ($this->input->method() !== 'post')
		{
			redirect('admin/absensi_guru');
			return;
		}
		$tanggal = valid_tgl($this->input->post('tanggal', TRUE));
		$status_map = $this->input->post('status');
		$catatan_map = $this->input->post('catatan');
		$valid = array('hadir', 'sakit', 'izin', 'alpa');
		$simpan = 0;
		$terkunci = 0;

		if (is_array($status_map))
		{
			foreach ($status_map as $guru_id => $st)
			{
				$gid = (int) $guru_id;
				if ($gid > 0 && in_array($st, $valid, TRUE))
				{
					$cat = isset($catatan_map[$guru_id]) ? trim(strip_tags((string) $catatan_map[$guru_id])) : NULL;
					if ($this->Absensi_guru_model->simpan($gid, $tanggal, $st, $cat ?: NULL, FALSE))
					{
						$simpan++;
					}
					else
					{
						$terkunci++;
					}
				}
			}
		}
		if ($simpan > 0)
		{
			$pesan = 'Presensi ' . $simpan . ' guru tanggal ' . tgl_id($tanggal) . ' berhasil disimpan.';
			if ($terkunci > 0)
			{
				$pesan .= ' (' . $terkunci . ' guru sudah tercatat sebelumnya dan terkunci.)';
			}
			if ($ajax) return $this->_popup_json('ok', 'Tersimpan', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_ok', $pesan);
		}
		elseif ($terkunci > 0)
		{
			$pesan = 'Presensi guru pada tanggal ini sudah tercatat dan terkunci (1 kali per hari).';
			if ($ajax) return $this->_popup_json('err', 'Presensi Terkunci', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
		}
		else
		{
			$pesan = 'Pilih status kehadiran guru terlebih dahulu.';
			if ($ajax) return $this->_popup_json('err', 'Belum Ada Pilihan', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
		}
		redirect('admin/absensi_guru?tanggal=' . urlencode($tanggal));
	}

	// ===================== Kegiatan & Pengumuman Sekolah =====================

	public function kegiatan()
	{
		$edit = (int) $this->input->get('edit');
		$data['judul'] = 'Kegiatan & Info';
		$data['subjudul'] = 'Agenda resmi & pengumuman sekolah';
		$data['kegiatan_list'] = $this->Sekolah_model->kegiatan_semua();
		$data['edit_kegiatan'] = $edit ? $this->Sekolah_model->kegiatan_get($edit) : NULL;
		$this->_render('admin/kegiatan', $data);
	}

	public function kegiatan_simpan()
	{
		$id = (int) $this->input->post('id');
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('judul', 'Judul kegiatan', 'required|trim|max_length[150]');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim');
		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan, $id);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('admin/kegiatan');
			return;
		}
		$tanggal = valid_tgl($this->input->post('tanggal', TRUE), FALSE);
		if ( ! $tanggal)
		{
			$pesan = 'Format tanggal agenda tidak valid.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan, $id);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('admin/kegiatan');
			return;
		}
		$kategori_opsi = array_keys(kegiatan_kategori_opsi());
		$kategori = $this->input->post('kategori', TRUE);
		if ( ! in_array($kategori, $kategori_opsi, TRUE)) $kategori = 'kegiatan';

		$sasaran = $this->input->post('sasaran', TRUE);
		if ( ! in_array($sasaran, array('semua', 'orangtua', 'guru'), TRUE)) $sasaran = 'semua';

		$this->Sekolah_model->kegiatan_simpan(array(
			'id'        => $id ?: NULL,
			'judul'     => $this->input->post('judul', TRUE),
			'kategori'  => $kategori,
			'sasaran'   => $sasaran,
			'tanggal'   => $tanggal,
			'deskripsi' => $this->input->post('deskripsi', TRUE) ?: NULL,
		));
		$pesan = $id ? 'Agenda sekolah berhasil diperbarui.' : 'Agenda sekolah baru berhasil diterbitkan.';
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', $pesan, $id, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('admin/kegiatan');
	}

	public function kegiatan_hapus($id = 0)
	{
		require_same_origin();
		$this->Sekolah_model->kegiatan_hapus((int) $id);
		$this->session->set_flashdata('flash_ok', 'Agenda sekolah berhasil dihapus.');
		redirect('admin/kegiatan');
	}

	// ===================== Laporan Eksekutif Sekolah =====================

	public function laporan()
	{
		$d = $this->_siapkan_laporan();
		$d['judul'] = 'Laporan Sekolah';
		$d['subjudul'] = 'Rekap lintas kelas & guru · ' . $d['nama_bulan'];
		$this->_render('admin/laporan', $d);
	}

	public function laporan_cetak()
	{
		$d = $this->_siapkan_laporan();
		$d['user'] = current_user();
		$this->load->view('admin/laporan_cetak', $d);
	}

	public function laporan_excel()
	{
		$d = $this->_siapkan_laporan();
		$kls_slug = $d['kelas'] ? '-' . preg_replace('/[^a-z0-9\-]/', '', strtolower(str_replace(' ', '-', $d['kelas']->nama))) : '';
		$nama = 'laporan-sekolah-' . $d['bulan'] . $kls_slug . '.xls';
		header('Content-Type: application/vnd.ms-excel; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $nama . '"');
		$this->load->view('admin/laporan_excel', $d);
	}

	private function _siapkan_laporan()
	{
		$bulan = valid_bulan($this->input->get('bulan', TRUE));
		$fkelas = (int) $this->input->get('kelas_id') ?: NULL;

		$anak_list = $this->Anak_model->daftar(NULL, $fkelas, 'aktif');
		$rekap = array();
		foreach ($anak_list as $a)
		{
			$abs = $this->Absensi_anak_model->rekap_anak($a->id, $bulan);
			$rata = $this->Perkembangan_model->rata_bintang($a->id, $bulan);
			$jml_cat = $this->Perkembangan_model->jumlah_anak($a->id, $bulan);
			$r = (object) array(
				'id'                  => $a->id,
				'nik'                 => $a->nik,
				'nama'                => $a->nama,
				'kelas_nama'          => $a->kelas_nama,
				'hadir'               => $abs['hadir'],
				'sakit'               => $abs['sakit'],
				'izin'                => $abs['izin'],
				'alpa'                => $abs['alpa'],
				'persen'              => $abs['persen'],
				'rata_bintang'        => $rata,
				'jumlah_perkembangan' => $jml_cat,
				'hafalan_lancar'      => $this->Hafalan_model->jumlah_lancar($a->id),
				'hafalan_total'       => $this->Hafalan_model->jumlah($a->id),
			);
			$rekap[] = $r;
		}

		return array(
			'bulan'      => $bulan,
			'nama_bulan' => bulan_id($bulan),
			'fkelas'     => $fkelas,
			'kelas_list' => $this->Kelas_model->all(),
			'kelas'      => $fkelas ? $this->Kelas_model->get($fkelas) : NULL,
			'rekap'      => $rekap,
			'guru_rekap' => $this->Absensi_guru_model->rekap_semua_guru($bulan),
			'info'       => $this->Sekolah_model->info_all(),
		);
	}

	// ===================== Profil & Pengaturan Lembaga =====================

	public function profil()
	{
		$data['judul'] = 'Profil';
		$data['subjudul'] = 'Kelola akun & kata sandi';
		$data['user_row'] = $this->User_model->get(current_user()['id']);
		if ( ! $data['user_row'])
		{
			redirect('auth/logout');
			return;
		}
		$this->_render('admin/profil', $data);
	}

	public function profil_simpan()
	{
		$user = current_user();
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('nama', 'Nama lengkap', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('admin/profil');
			return;
		}

		$email = $this->input->post('email', TRUE);
		if ($this->User_model->email_terpakai($email, $user['id']))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Email sudah dipakai akun lain.');
			$this->session->set_flashdata('flash_err', 'Email sudah dipakai akun lain.');
			redirect('admin/profil');
			return;
		}

		$akun = $this->User_model->get($user['id']);
		$fotoLama = $akun ? $akun->foto : NULL;

		if ($this->input->post('hapus_foto'))
		{
			if ($fotoLama) $this->_hapus_foto($fotoLama);
			$this->User_model->update($user['id'], array('foto' => NULL));
			$this->session->set_userdata('foto', NULL);
			if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Foto profil dihapus.', NULL, TRUE);
			$this->session->set_flashdata('flash_ok', 'Foto profil dihapus.');
			redirect('admin/profil');
			return;
		}

		if ( ! empty($_FILES['foto']['name']))
		{
			$hasil = $this->_simpan_foto($user['id']);
			if (is_string($hasil) && ! is_file(FCPATH . 'assets/img/profil/' . $hasil))
			{
				if ($ajax) return $this->_popup_json('err', 'Gagal!', $hasil);
				$this->session->set_flashdata('flash_err', $hasil);
				redirect('admin/profil');
				return;
			}
		}

		$no_hp = $this->input->post('no_hp', TRUE) ?: NULL;
		$this->User_model->update($user['id'], array(
			'nama'  => $this->input->post('nama', TRUE),
			'email' => $email,
			'no_hp' => $no_hp,
		));
		$this->session->set_userdata(array(
			'nama'  => $this->input->post('nama', TRUE),
			'email' => $email,
			'no_hp' => $no_hp,
		));
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Profil berhasil disimpan.', NULL, TRUE);
		$this->session->set_flashdata('flash_ok', 'Profil berhasil disimpan.');
		redirect('admin/profil');
	}

	public function sandi_simpan()
	{
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('sandi_lama', 'Kata sandi saat ini', 'required');
		$this->form_validation->set_rules('sandi_baru', 'Kata sandi baru', 'required|min_length[6]');
		$this->form_validation->set_rules('sandi_baru2', 'Konfirmasi kata sandi baru', 'required|matches[sandi_baru]');
		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('admin/profil');
			return;
		}

		$akun = $this->User_model->get(current_user()['id']);
		if ( ! $akun || ! password_verify((string) $this->input->post('sandi_lama', FALSE), $akun->password))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Kata sandi saat ini salah.');
			$this->session->set_flashdata('flash_err', 'Kata sandi saat ini salah.');
			redirect('admin/profil');
			return;
		}

		$baru = (string) $this->input->post('sandi_baru', FALSE);
		if (password_verify($baru, $akun->password))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Kata sandi baru tidak boleh sama dengan yang lama.');
			$this->session->set_flashdata('flash_err', 'Kata sandi baru tidak boleh sama dengan yang lama.');
			redirect('admin/profil');
			return;
		}

		$this->User_model->update($akun->id, array('password' => password_hash($baru, PASSWORD_DEFAULT)));
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Kata sandi berhasil diubah.');
		$this->session->set_flashdata('flash_ok', 'Kata sandi berhasil diubah.');
		redirect('admin/profil');
	}

	public function pengaturan()
	{
		$data['judul'] = 'Pengaturan Sekolah';
		$data['subjudul'] = 'Identitas lembaga, tahun ajaran, & tema';
		$data['info'] = $this->Sekolah_model->info_all();
		$this->_render('admin/pengaturan', $data);
	}

	public function info_sekolah_simpan()
	{
		$ajax = $this->input->is_ajax_request();
		if ($this->input->method() !== 'post')
		{
			redirect('admin/pengaturan');
			return;
		}
		$map = array(
			'nama_sekolah', 'kepala_sekolah', 'tahun_ajaran', 'semester',
			'alamat', 'email', 'telepon', 'jam_operasional',
		);
		foreach ($map as $k)
		{
			$this->Sekolah_model->set_info($k, $this->input->post($k, TRUE));
		}
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Informasi sekolah & tahun ajaran tersimpan.', NULL, TRUE);
		$this->session->set_flashdata('flash_ok', 'Informasi sekolah & tahun ajaran tersimpan.');
		redirect('admin/pengaturan');
	}

	private function _simpan_foto($user_id)
	{
		$dir = FCPATH . 'assets/img/profil/';
		if ( ! is_dir($dir)) @mkdir($dir, 0755, TRUE);
		$config = array(
			'upload_path'   => $dir,
			'allowed_types' => 'jpg|jpeg|png|webp',
			'max_size'      => 2048,
			'encrypt_name'  => TRUE,
		);
		$this->load->library('upload', $config);
		if ( ! $this->upload->do_upload('foto'))
		{
			return strip_tags($this->upload->display_errors(' ', ' '));
		}

		$data = $this->upload->data();
		$baru = 'foto-' . (int) $user_id . '-' . time() . $data['file_ext'];
		if ( ! @rename($data['full_path'], $config['upload_path'] . $baru))
		{
			$baru = $data['file_name'];
		}

		$lama = $this->User_model->get($user_id);
		if ($lama && $lama->foto) $this->_hapus_foto($lama->foto);

		$this->User_model->update($user_id, array('foto' => $baru));
		$this->session->set_userdata('foto', $baru);
		return $baru;
	}

	private function _hapus_foto($nama)
	{
		$jalur = FCPATH . 'assets/img/profil/' . $nama;
		if ($nama && is_file($jalur)) @unlink($jalur);
	}

	private function _render($view, $data = array())
	{
		$data['user'] = isset($data['user']) ? $data['user'] : current_user();
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar_admin', $data);
		$this->load->view($view, $data);
		$this->load->view('templates/footer', $data);
	}

	private function _popup_json($ikon, $judul, $pesan, $id = NULL, $muat = FALSE)
	{
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'ikon'  => $ikon,
				'judul' => $judul,
				'pesan' => $pesan,
				'id'    => $id,
				'muat'  => (bool) $muat,
				'csrf'  => $this->security->get_csrf_hash(),
			), JSON_UNESCAPED_UNICODE));
	}
}
