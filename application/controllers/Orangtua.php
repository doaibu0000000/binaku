<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Orangtua: Portal pendampingan tumbuh kembang & tahfidz anak di rumah.
 * Mendukung akun orang tua dengan lebih dari 1 anak (kakak-adik),
 * pengajuan izin/sakit ke Wali Kelas, pemantauan 6 aspek perkembangan PAUD/TKQ,
 * cetak rapor semester anak, konfirmasi murojaah hafalan di rumah,
 * galeri dokumentasi kelas anak, serta agenda & pengumuman sekolah.
 */
class Orangtua extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_ortu();
	}

	// ===================== Pilih Anak Aktif (Multi-Anak) =====================

	public function pilih_anak($anak_id = 0)
	{
		$anak = $this->_wajib_anak_saya((int) $anak_id);
		if ($anak)
		{
			$this->session->set_userdata('ortu_anak_id', (int) $anak->id);
			$this->session->set_flashdata('flash_ok', 'Menampilkan data Ananda ' . $anak->nama . '.');
		}
		$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
		if ($ref && strpos($ref, base_url()) === 0)
		{
			redirect($ref);
			return;
		}
		redirect('orangtua');
	}

	// ===================== Beranda Anak =====================

	public function index()
	{
		$anak_list = ortu_anak_list_current();
		$anak = ortu_anak_aktif_current();
		$info = $this->Sekolah_model->info_all();

		$data['anak_list'] = $anak_list;
		$data['anak'] = $anak;
		$data['info'] = $info;
		$data['judul'] = nama_sekolah();
		$smt = ! empty($info['semester']) ? 'Semester ' . $info['semester'] : '';
		$data['subjudul'] = ($anak ? 'Kelas ' . $anak->kelas_nama : tgl_id(date('Y-m-d'))) . ($smt ? ' · ' . $smt : '');

		if ($anak)
		{
			$data['rekap'] = $this->Absensi_anak_model->rekap_anak($anak->id, date('Y-m'));
			$data['absen_hari_ini'] = $this->Absensi_anak_model->pada($anak->id, date('Y-m-d'));
			$data['absen_terakhir'] = $this->Absensi_anak_model->riwayat_anak($anak->id, 10);
			$data['aspek_ringkasan'] = $this->Perkembangan_model->ringkasan_aspek($anak->id);
			$data['rata_bintang'] = $this->Perkembangan_model->rata_bintang($anak->id);
			$data['perkembangan'] = $this->Perkembangan_model->of_anak($anak->id, 5);
			$data['hafalan_belum'] = $this->Hafalan_model->belum_lancar($anak->id);
			$data['hafalan_lancar'] = $this->Hafalan_model->jumlah_lancar($anak->id);
			$data['hafalan_total'] = $this->Hafalan_model->jumlah($anak->id);
			$data['izin_terakhir'] = $this->Izin_model->of_anak($anak->id, 4);
		}
		$data['kegiatan'] = $this->Sekolah_model->kegiatan(5, 'orangtua');
		$this->_render('orangtua/dashboard', $data);
	}

	// ===================== Kehadiran Anak =====================

	public function kehadiran()
	{
		$anak = ortu_anak_aktif_current();
		$bulan = valid_bulan($this->input->get('bulan', TRUE));

		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = $anak;
		$data['bulan'] = $bulan;
		$data['nama_bulan'] = bulan_id($bulan);
		$data['judul'] = 'Kehadiran';
		$data['subjudul'] = ($anak ? $anak->nama . ' · ' : '') . $data['nama_bulan'];
		$data['rekap'] = $anak ? $this->Absensi_anak_model->rekap_anak($anak->id, $bulan) : array();
		$data['riwayat'] = $anak ? $this->Absensi_anak_model->riwayat_anak($anak->id, 60, $bulan) : array();
		$this->_render('orangtua/kehadiran', $data);
	}

	// ===================== Pengajuan Izin & Sakit =====================

	public function izin()
	{
		$anak = ortu_anak_aktif_current();
		$hari_ini = date('Y-m-d');
		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = $anak;
		$data['hari_ini'] = $hari_ini;
		$data['izin_hari_ini'] = $anak ? $this->Izin_model->pada($anak->id, $hari_ini) : NULL;
		$data['absen_hari_ini'] = $anak ? $this->Absensi_anak_model->pada($anak->id, $hari_ini) : NULL;
		$data['judul'] = 'Izin & Sakit';
		$data['subjudul'] = $anak ? $anak->nama . ' · Kelas ' . $anak->kelas_nama : 'Pengajuan izin ketidakhadiran anak';
		$data['izin_list'] = $anak ? $this->Izin_model->of_anak($anak->id, 40) : array();
		$this->_render('orangtua/izin', $data);
	}

	public function izin_simpan()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('orangtua/izin');
			return;
		}
		$ajax = $this->input->is_ajax_request();
		$anak_id = (int) $this->input->post('anak_id');
		$anak = $anak_id ? $this->_wajib_anak_saya($anak_id) : ortu_anak_aktif_current();
		if ( ! $anak)
		{
			$pesan = 'Pilih data anak yang tertaut dengan akun Anda.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/izin');
			return;
		}

		$this->form_validation->set_rules('tanggal', 'Tanggal izin', 'required');
		$this->form_validation->set_rules('alasan', 'Keterangan / alasan', 'required|trim|max_length[255]');
		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/izin');
			return;
		}

		$tanggal = valid_tgl($this->input->post('tanggal', TRUE), FALSE);
		if ( ! $tanggal)
		{
			$pesan = 'Format tanggal izin tidak valid.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/izin');
			return;
		}

		$jenis = $this->input->post('jenis', TRUE);
		if ( ! in_array($jenis, array('sakit', 'izin'), TRUE)) $jenis = 'izin';
		$alasan = trim(strip_tags((string) $this->input->post('alasan', TRUE)));
		$user_id = current_user()['id'];

		$sudah_izin = $this->Izin_model->pada($anak->id, $tanggal);
		if ($sudah_izin)
		{
			$pesan = 'Pemberitahuan ' . $sudah_izin->jenis . ' Ananda ' . $anak->nama . ' pada ' . tgl_id($tanggal) . ' sudah terkirim. Izin hanya dapat dikirim 1 kali dalam sehari.';
			if ($ajax) return $this->_popup_json('err', 'Izin Sudah Terkirim', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/izin');
			return;
		}

		$sudah_absen = $this->Absensi_anak_model->pada($anak->id, $tanggal);
		if ($sudah_absen)
		{
			$pesan = 'Kehadiran Ananda ' . $anak->nama . ' pada ' . tgl_id($tanggal) . ' sudah tercatat (' . ucfirst($sudah_absen->status) . ') dan hanya dapat diisi 1 kali per hari.';
			if ($ajax) return $this->_popup_json('err', 'Presensi Sudah Tercatat', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/izin');
			return;
		}

		$ok_izin = $this->Izin_model->simpan_ortu(array(
			'anak_id'      => $anak->id,
			'tanggal'      => $tanggal,
			'jenis'        => $jenis,
			'alasan'       => $alasan,
			'status'       => 'disetujui',
			'ortu_user_id' => $user_id,
		), FALSE);
		if ( ! $ok_izin)
		{
			$pesan = 'Pemberitahuan izin Ananda ' . $anak->nama . ' pada ' . tgl_id($tanggal) . ' sudah terkirim dan hanya dapat dikirim 1 kali per hari.';
			if ($ajax) return $this->_popup_json('err', 'Izin Sudah Terkirim', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/izin');
			return;
		}

		// Langsung catat ke absensi kelas agar masuk ke guru tanpa perlu konfirmasi (1x per hari)
		$this->Absensi_anak_model->simpan(
			$anak->id,
			$tanggal,
			$jenis,
			$user_id,
			$alasan,
			FALSE
		);

		$pesan = 'Pemberitahuan ' . $jenis . ' Ananda ' . $anak->nama . ' pada ' . tgl_id($tanggal) . ' berhasil dikirim dan langsung tercatat ke Wali Kelas.';
		if ($ajax) return $this->_popup_json('ok', 'Terkirim & Tercatat!', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('orangtua/izin');
	}

	public function izin_hapus($id = 0)
	{
		require_same_origin();
		$this->session->set_flashdata('flash_err', 'Pemberitahuan izin yang sudah dikirim tidak dapat diubah atau dibatalkan.');
		redirect('orangtua/izin');
	}

	// ===================== Perkembangan 6 Aspek & Rapor Semester =====================

	public function perkembangan()
	{
		$anak = ortu_anak_aktif_current();
		$faspek = trim((string) $this->input->get('aspek', TRUE));
		if ($faspek !== '' && ! array_key_exists($faspek, aspek_opsi())) $faspek = '';

		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = $anak;
		$data['faspek'] = $faspek;
		$data['aspek_ringkasan'] = $anak ? $this->Perkembangan_model->ringkasan_aspek($anak->id) : array();
		$data['rata_total'] = $anak ? $this->Perkembangan_model->rata_bintang($anak->id) : NULL;
		$data['grafik_mingguan'] = $anak ? $this->Perkembangan_model->grafik_mingguan($anak->id, 8) : array();
		$data['grafik_bulanan'] = $anak ? $this->Perkembangan_model->grafik_bulanan($anak->id, 6) : array();
		$data['riwayat'] = $anak ? $this->Perkembangan_model->of_anak($anak->id, 60, $faspek ?: NULL) : array();
		$data['judul'] = 'Perkembangan';
		$data['subjudul'] = $anak ? $anak->nama . ' · Kelas ' . $anak->kelas_nama : 'Catatan perkembangan anak';
		$this->_render('orangtua/perkembangan', $data);
	}

	/** Cetak / Unduh PDF Rapor Semester Anak (khusus anak milik akun orang tua ini) */
	public function rapor($anak_id = 0)
	{
		$anak_aktif = $anak_id ? $this->_wajib_anak_saya((int) $anak_id) : ortu_anak_aktif_current();
		if ( ! $anak_aktif)
		{
			$this->session->set_flashdata('flash_err', 'Data anak tidak ditemukan.');
			redirect('orangtua/perkembangan');
			return;
		}
		$anak = $this->Anak_model->get($anak_aktif->id);
		$wali = (object) array('nama' => $anak_aktif->wali_kelas_nama ?: 'Wali Kelas');

		$data['anak'] = $anak;
		$data['guru'] = $wali;
		$data['info'] = $this->Sekolah_model->info_all();
		$data['aspek_ringkasan'] = $this->Perkembangan_model->ringkasan_aspek($anak->id);
		$data['rata_total'] = $this->Perkembangan_model->rata_bintang($anak->id);
		$data['hafalan_list'] = $this->Hafalan_model->of_anak($anak->id);
		$data['rekap_absen'] = $this->Absensi_anak_model->rekap_anak($anak->id);
		$this->load->view('guru/rapor_cetak', $data);
	}

	// ===================== Hafalan & Doa (Pantau Progres) =====================

	public function hafalan()
	{
		$anak = ortu_anak_aktif_current();
		$fkategori = trim((string) $this->input->get('kategori', TRUE));
		if ($fkategori !== '' && ! array_key_exists($fkategori, hafalan_kategori_opsi())) $fkategori = '';

		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = $anak;
		$data['fkategori'] = $fkategori;
		$data['hafalan_list'] = $anak ? $this->Hafalan_model->of_anak($anak->id, $fkategori ?: NULL) : array();
		$data['jml_lancar'] = $anak ? $this->Hafalan_model->jumlah_lancar($anak->id) : 0;
		$data['jml_total'] = $anak ? $this->Hafalan_model->jumlah($anak->id) : 0;
		$data['judul'] = 'Hafalan & Doa';
		$data['subjudul'] = $anak ? $anak->nama . ' · Surat pendek, doa, hadits, & Iqra' : 'Progres hafalan anak';
		$this->_render('orangtua/hafalan', $data);
	}

	/** Pengiriman murojaah oleh orang tua dinonaktifkan sesuai revisi */
	public function murojaah_simpan()
	{
		$ajax = $this->input->is_ajax_request();
		$pesan = 'Fitur pengiriman catatan murojaah oleh orang tua tidak digunakan.';
		if ($ajax) return $this->_popup_json('err', 'Tidak Tersedia', $pesan);
		$this->session->set_flashdata('flash_info', $pesan);
		redirect('orangtua/hafalan');
	}

	// ===================== Dokumentasi Kegiatan Kelas & Sekolah =====================

	public function dokumentasi()
	{
		$anak = ortu_anak_aktif_current();
		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = $anak;
		$data['judul'] = 'Foto Kegiatan';
		$data['subjudul'] = $anak ? 'Kelas ' . $anak->kelas_nama . ' & kegiatan sekolah' : 'Galeri foto sekolah';
		$data['galeri'] = $this->Dokumentasi_model->all(120, $anak ? $anak->kelas_id : NULL, TRUE);
		$this->_render('orangtua/dokumentasi', $data);
	}

	// ===================== Info & Pengumuman Sekolah =====================

	public function pengumuman()
	{
		$anak = ortu_anak_aktif_current();
		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = $anak;
		$data['judul'] = 'Info Sekolah';
		$data['subjudul'] = 'Agenda resmi & kontak lembaga';
		$data['kegiatan'] = $this->Sekolah_model->kegiatan(40, 'orangtua');
		$data['info'] = $this->Sekolah_model->info_all();
		$this->_render('orangtua/pengumuman', $data);
	}

	// ===================== Tautkan Anak Lain (Kakak / Adik via NIK) =====================

	public function tautan()
	{
		$ajax = $this->input->is_ajax_request();
		$this->form_validation->set_rules('nik', 'NIK anak', 'required|trim|numeric|exact_length[16]');
		$this->form_validation->set_message('exact_length', '{field} harus 16 digit.');
		$this->form_validation->set_message('numeric', '{field} hanya boleh angka.');

		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
			return;
		}

		$user = current_user();
		$anak = $this->Anak_model->find_by_nik($this->input->post('nik', TRUE));
		if ( ! $anak)
		{
			$pesan = 'NIK 16 digit tidak ditemukan pada data peserta didik aktif. Hubungi Admin Sekolah.';
			if ($ajax) return $this->_popup_json('err', 'NIK Tidak Ditemukan', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
			return;
		}

		if ((int) $anak->ortu_user_id === (int) $user['id'])
		{
			$pesan = 'Data Ananda "' . $anak->nama . '" sudah tertaut di akun Anda.';
			if ($ajax) return $this->_popup_json('err', 'Sudah Tertaut', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
			return;
		}

		if ($this->User_model->ortu_anak_terpakai($anak->id, $user['id']))
		{
			$pesan = 'NIK tersebut sudah tertaut ke akun orang tua lain. Hubungi Admin Sekolah bila ini adalah anak Anda.';
			if ($ajax) return $this->_popup_json('err', 'Tidak Dapat Ditautkan', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
			return;
		}

		$this->Anak_model->tautkan_ortu($anak->id, $user['id']);
		$this->session->set_userdata('ortu_anak_id', (int) $anak->id);
		$pesan = 'Ananda "' . $anak->nama . '" (Kelas ' . $anak->kelas_nama . ') berhasil ditautkan ke akun Anda.';
		if ($ajax) return $this->_popup_json('ok', 'Berhasil Ditautkan!', $pesan, $anak->id, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('orangtua');
	}

	// ===================== Profil, Tampilan & Kata Sandi Orang Tua =====================

	public function profil()
	{
		$data['judul'] = 'Profil & Anak';
		$data['subjudul'] = 'Kelola akun, anak tertaut, & tema';
		$data['user_row'] = $this->User_model->get(current_user()['id']);
		$data['anak_list'] = ortu_anak_list_current();
		$data['anak'] = ortu_anak_aktif_current();
		if ( ! $data['user_row'])
		{
			redirect('auth/logout');
			return;
		}
		$this->_render('orangtua/profil', $data);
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
			redirect('orangtua/profil');
			return;
		}

		$email = $this->input->post('email', TRUE);
		if ($this->User_model->email_terpakai($email, $user['id']))
		{
			$pesan = 'Email sudah dipakai akun lain.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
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
			redirect('orangtua/profil');
			return;
		}

		if ( ! empty($_FILES['foto']['name']))
		{
			$hasil = $this->_simpan_foto($user['id']);
			if (is_string($hasil) && ! is_file(FCPATH . 'assets/img/profil/' . $hasil))
			{
				if ($ajax) return $this->_popup_json('err', 'Gagal!', $hasil);
				$this->session->set_flashdata('flash_err', $hasil);
				redirect('orangtua/profil');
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
		$pesan = 'Profil berhasil disimpan.';
		if ($ajax) return $this->_popup_json('ok', 'Tersimpan!', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('orangtua/profil');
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
			redirect('orangtua/profil');
			return;
		}

		$akun = $this->User_model->get(current_user()['id']);
		if ( ! $akun || ! password_verify($this->input->post('sandi_lama'), $akun->password))
		{
			$pesan = 'Kata sandi saat ini salah.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
			return;
		}

		$baru = $this->input->post('sandi_baru');
		if (password_verify($baru, $akun->password))
		{
			$pesan = 'Kata sandi baru tidak boleh sama dengan yang lama.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('orangtua/profil');
			return;
		}

		$this->User_model->update($akun->id, array('password' => password_hash($baru, PASSWORD_DEFAULT)));
		$pesan = 'Kata sandi berhasil diubah.';
		// muat ulang agar dialog ganti sandi tertutup dan halaman segar setelah sukses
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('orangtua/profil');
	}

	// ===================== Helper Internal =====================

	/** Pastikan anak_id benar-benar tertaut ke akun orang tua yang sedang login */
	private function _wajib_anak_saya($anak_id)
	{
		if ( ! $anak_id) return NULL;
		foreach (ortu_anak_list_current() as $a)
		{
			if ((int) $a->id === (int) $anak_id) return $a;
		}
		return NULL;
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

	private function _popup_json($ikon, $judul, $pesan, $id = NULL, $muat = FALSE)
	{
		return $this->output
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode(array(
				'ikon'  => $ikon,
				'judul' => $judul,
				'pesan' => $pesan,
				'id'    => $id !== NULL ? (int) $id : NULL,
				'muat'  => (bool) $muat,
				'csrf'  => $this->security->get_csrf_hash(),
			), JSON_UNESCAPED_UNICODE));
	}

	private function _render($view, $data = array())
	{
		$data['user'] = isset($data['user']) ? $data['user'] : current_user();
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar_ortu', $data);
		$this->load->view($view, $data);
		$this->load->view('templates/footer', $data);
	}
}
