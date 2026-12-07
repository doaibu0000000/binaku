<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Guru (Panel Wali Kelas): ruang kerja pedagogik khusus kelas asuh sendiri
 * (kelas wali, atau kelas pendampingan untuk guru pendamping).
 * Mengelola kehadiran murid kelas, verifikasi izin/sakit dari orang tua,
 * observasi 6 aspek perkembangan PAUD/TKQ, hafalan & target murojaah rumah,
 * dokumentasi kegiatan kelas, laporan bulanan kelas, rapor semester anak,
 * serta presensi pribadi guru.
 * Data induk (penambahan anak/NIK, mutasi kelas, akun guru, pengaturan sekolah)
 * sepenuhnya dikelola oleh Admin.
 */
class Guru extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_guru();
	}

	// ===================== Beranda Kelas Wali =====================

	public function index()
	{
		$hari_ini = date('Y-m-d');
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];
		$info = $this->Sekolah_model->info_all();

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['info'] = $info;
		$data['judul'] = nama_sekolah();
		$data['subjudul'] = tgl_id($hari_ini);

		$data['jml_anak'] = $kelas_id ? $this->Anak_model->jumlah_aktif($kelas_id) : 0;
		$data['kehadiran_hari_ini'] = $kelas_id
			? $this->Absensi_anak_model->rekap_tanggal($hari_ini, $kelas_id)
			: array('hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0);
		$data['absen_harian'] = $kelas_id ? $this->Absensi_anak_model->harian($hari_ini, $kelas_id) : array();
		$data['izin_masuk'] = $kelas_id ? $this->Izin_model->of_kelas($kelas_id, NULL, 8) : array();
		$data['jml_izin_hari_ini'] = $kelas_id ? $this->Izin_model->jumlah_tanggal_kelas($kelas_id, $hari_ini) : 0;
		$data['absen_saya'] = $this->Absensi_guru_model->pada($guru->id, $hari_ini);
		$data['grafik'] = $kelas_id
			? $this->Absensi_anak_model->grafik_rentang(date('Y-m-d', strtotime('-9 days')), $hari_ini, $kelas_id)
			: array();
		$data['perkembangan'] = $kelas_id ? $this->Perkembangan_model->latest(6, $kelas_id) : array();
		$data['jml_observasi_bulan'] = $kelas_id ? $this->Perkembangan_model->jumlah_kelas($kelas_id, date('Y-m')) : 0;
		$data['obs_ringkas'] = $kelas_id ? $this->Perkembangan_model->ringkasan_kelas($kelas_id) : array('total' => 0, 'rata' => NULL);
		$data['kegiatan'] = $this->Sekolah_model->kegiatan(5, 'guru');

		$this->_render('guru/dashboard', $data);
	}

	// ===================== Presensi Pribadi Guru =====================

	public function absen()
	{
		$guru = $this->_guru_saya();
		$data['guru'] = $guru;
		$data['judul'] = 'Presensi Saya';
		$data['subjudul'] = tgl_id(date('Y-m-d')) . ($guru->kelas_nama ? ' · ' . (($guru->peran ?? NULL) === 'pendamping' ? 'Guru Pendamping ' : 'Wali Kelas ') . $guru->kelas_nama : '');
		$data['absen_hari_ini'] = $this->Absensi_guru_model->pada($guru->id, date('Y-m-d'));
		$data['riwayat'] = $this->Absensi_guru_model->riwayat($guru->id, 30);
		$data['rekap'] = $this->Absensi_guru_model->rekap_bulan($guru->id, date('Y-m'));
		$this->_render('guru/absen', $data);
	}

	public function absen_simpan()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('guru/absen');
			return;
		}
		$guru = $this->_guru_saya();
		$ajax = $this->input->is_ajax_request();
		$hari_ini = date('Y-m-d');
		$sudah = $this->Absensi_guru_model->pada($guru->id, $hari_ini);
		if ($sudah)
		{
			$pesan = 'Presensi hari ini sudah tercatat (' . ucfirst($sudah->status) . '). Setiap guru hanya dapat mengisi presensi 1 kali dalam sehari.';
			if ($ajax) return $this->_popup_json('err', 'Sudah Absen Hari Ini', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/absen');
			return;
		}
		$status = $this->input->post('status', TRUE);
		if ( ! in_array($status, array('hadir', 'sakit', 'izin', 'alpa'), TRUE))
		{
			$pesan = 'Pilih status kehadiran terlebih dahulu.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/absen');
			return;
		}
		$ket = trim(strip_tags((string) $this->input->post('keterangan', TRUE)));
		$ok = $this->Absensi_guru_model->simpan($guru->id, $hari_ini, $status, $ket ?: NULL, FALSE);
		if ( ! $ok)
		{
			$pesan = 'Presensi hari ini sudah tercatat dan hanya bisa diisi 1 kali per hari.';
			if ($ajax) return $this->_popup_json('err', 'Sudah Absen Hari Ini', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/absen');
			return;
		}
		$pesan = 'Presensi hari ini berhasil disimpan: ' . ucfirst($status) . '.';
		if ($ajax) return $this->_popup_json('ok', 'Presensi Tersimpan', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('guru/absen');
	}

	// ===================== Data Murid Kelas Wali & Rapor Semester =====================

	public function anak()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];
		$q = trim((string) $this->input->get('q', TRUE));
		$bulan = date('Y-m');

		$anak_list = $kelas_id ? $this->Anak_model->daftar($q ?: NULL, $kelas_id, 'aktif') : array();
		foreach ($anak_list as $a)
		{
			$abs = $this->Absensi_anak_model->rekap_anak($a->id, $bulan);
			$a->persen_hadir = $abs['persen'];
			$a->rata_bintang = $this->Perkembangan_model->rata_bintang($a->id);
			$a->jml_perkembangan = $this->Perkembangan_model->jumlah($a->id);
			$a->hafalan_lancar = $this->Hafalan_model->jumlah_lancar($a->id);
			$a->hafalan_total = $this->Hafalan_model->jumlah($a->id);
		}

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['judul'] = 'Murid & Rapor';
		$data['subjudul'] = $kelas ? 'Kelas ' . $kelas->nama . ' · ' . count($anak_list) . ' murid aktif' : 'Belum ada penugasan kelas';
		$data['anak_list'] = $anak_list;
		$data['q'] = $q;
		$this->_render('guru/anak_list', $data);
	}

	/** Cetak / lihat Rapor Perkembangan & Tahfidz Anak (khusus murid kelas wali) */
	public function rapor($anak_id = 0)
	{
		$anak = $this->_wajib_anak_wali((int) $anak_id);
		if ( ! $anak)
		{
			$this->session->set_flashdata('flash_err', 'Data peserta didik tidak ditemukan di kelas Anda.');
			redirect('guru/anak');
			return;
		}
		$guru = $this->_guru_saya();
		$data['anak'] = $anak;
		$data['guru'] = $guru;
		$data['info'] = $this->Sekolah_model->info_all();
		$data['aspek_ringkasan'] = $this->Perkembangan_model->ringkasan_aspek($anak->id);
		$data['rata_total'] = $this->Perkembangan_model->rata_bintang($anak->id);
		$data['hafalan_list'] = $this->Hafalan_model->of_anak($anak->id);
		$data['rekap_absen'] = $this->Absensi_anak_model->rekap_anak($anak->id);
		$this->load->view('guru/rapor_cetak', $data);
	}

	// ===================== Kehadiran Harian Kelas Wali =====================

	public function kehadiran()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];
		$tanggal = valid_tgl($this->input->get('tanggal', TRUE));

		$baris = $kelas_id ? $this->Absensi_anak_model->harian($tanggal, $kelas_id) : array();
		$izin_map = array();
		if ($kelas_id)
		{
			foreach ($this->Izin_model->pada_tanggal_kelas($kelas_id, $tanggal) as $iz)
			{
				$izin_map[(int) $iz->anak_id] = $iz;
			}
		}

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['tanggal'] = $tanggal;
		$data['judul'] = 'Kehadiran Anak';
		$data['subjudul'] = ($kelas ? 'Kelas ' . $kelas->nama . ' · ' : '') . tgl_id($tanggal);
		$data['baris'] = $baris;
		$data['izin_map'] = $izin_map;
		$this->_render('guru/kehadiran', $data);
	}

	public function kehadiran_simpan()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('guru/kehadiran');
			return;
		}
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		$ajax = $this->input->is_ajax_request();
		if ( ! $kelas_id)
		{
			$pesan = 'Akun Anda belum ditugaskan ke kelas oleh Admin.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/kehadiran');
			return;
		}

		$tanggal = valid_tgl($this->input->post('tanggal', TRUE));

		$status_map = $this->input->post('status');
		$ket_map = $this->input->post('keterangan');
		$user = current_user();
		$simpan = 0;
		$terkunci = 0;

		if (is_array($status_map))
		{
			foreach ($status_map as $anak_id => $st)
			{
				if ( ! in_array($st, array('hadir', 'sakit', 'izin', 'alpa'), TRUE)) continue;
				$anak = $this->_wajib_anak_wali((int) $anak_id);
				if ( ! $anak) continue;
				$ket = isset($ket_map[$anak_id]) ? trim(strip_tags((string) $ket_map[$anak_id])) : NULL;
				if ($this->Absensi_anak_model->simpan($anak->id, $tanggal, $st, $user['id'], $ket, FALSE))
				{
					$simpan++;
				}
				else
				{
					$terkunci++;
				}
			}
		}

		if ($simpan > 0)
		{
			$pesan = 'Presensi ' . $simpan . ' murid pada ' . tgl_id($tanggal) . ' berhasil disimpan.';
			if ($terkunci > 0)
			{
				$pesan .= ' (' . $terkunci . ' murid sudah tercatat sebelumnya dan terkunci.)';
			}
			if ($ajax) return $this->_popup_json('ok', 'Presensi Tersimpan', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_ok', $pesan);
		}
		elseif ($terkunci > 0)
		{
			$pesan = 'Presensi murid pada tanggal ini sudah tercatat dan terkunci (1 kali per hari).';
			if ($ajax) return $this->_popup_json('err', 'Presensi Terkunci', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_err', $pesan);
		}
		else
		{
			$pesan = 'Pilih status kehadiran murid terlebih dahulu.';
			if ($ajax) return $this->_popup_json('err', 'Belum Ada Pilihan', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
		}
		redirect('guru/kehadiran?tanggal=' . urlencode($tanggal));
	}

	// ===================== Pemberitahuan Izin & Sakit Murid =====================

	public function izin()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];
		$fjenis = trim((string) $this->input->get('jenis', TRUE));
		if ( ! in_array($fjenis, array('sakit', 'izin', 'semua'), TRUE))
		{
			$fjenis = 'semua';
		}

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['fjenis'] = $fjenis;
		$data['judul'] = 'Izin & Sakit Murid';
		$data['subjudul'] = $kelas ? 'Kelas ' . $kelas->nama : 'Daftar izin & sakit murid';
		$data['izin_list'] = $kelas_id
			? $this->Izin_model->of_kelas($kelas_id, NULL, 80, $fjenis === 'semua' ? NULL : $fjenis)
			: array();
		$data['jml_hari_ini'] = $kelas_id ? $this->Izin_model->jumlah_tanggal_kelas($kelas_id, date('Y-m-d')) : 0;
		$this->_render('guru/izin', $data);
	}

	public function izin_proses()
	{
		$ajax = $this->input->is_ajax_request();
		$pesan = 'Izin murid dari orang tua langsung masuk dan tercatat otomatis pada presensi tanpa perlu konfirmasi guru.';
		if ($ajax) return $this->_popup_json('ok', 'Otomatis Tercatat', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_info', $pesan);
		redirect('guru/izin');
	}

	// ===================== Perkembangan 6 Aspek PAUD/TKQ =====================

	public function perkembangan()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];
		$anak_list = $kelas_id ? $this->Anak_model->aktif($kelas_id) : array();

		$anak_id = (int) $this->input->get('anak_id');
		$faspek = trim((string) $this->input->get('aspek', TRUE));
		if ($faspek !== '' && ! array_key_exists($faspek, aspek_opsi())) $faspek = '';

		$tanggal = valid_tgl($this->input->get('tanggal', TRUE));

		$mode_aspek = trim((string) $this->input->get('mode_aspek', TRUE));
		if ($mode_aspek !== '' && ! array_key_exists($mode_aspek, aspek_opsi())) $mode_aspek = '';

		$anak = $anak_id ? $this->_wajib_anak_wali($anak_id) : NULL;
		if ( ! $anak && ! empty($anak_list))
		{
			$anak = $this->Anak_model->get($anak_list[0]->id);
		}

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['anak_list'] = $anak_list;
		$data['anak'] = $anak;
		$data['faspek'] = $faspek;
		$data['tanggal'] = $tanggal;
		$data['mode_aspek'] = $mode_aspek;
		$data['penilaian_harian'] = $kelas_id ? $this->Perkembangan_model->harian_kelas($kelas_id, $tanggal) : array();
		$data['aspek_ringkasan'] = $anak ? $this->Perkembangan_model->ringkasan_aspek($anak->id) : array();
		$data['rata_total'] = $anak ? $this->Perkembangan_model->rata_bintang($anak->id) : NULL;
		$data['grafik_mingguan'] = $anak ? $this->Perkembangan_model->grafik_mingguan($anak->id, 8) : array();
		$data['grafik_bulanan'] = $anak ? $this->Perkembangan_model->grafik_bulanan($anak->id, 6) : array();
		$data['riwayat'] = $anak ? $this->Perkembangan_model->of_anak($anak->id, 60, $faspek ?: NULL) : array();
		$data['judul'] = 'Perkembangan Anak';
		$data['subjudul'] = $kelas ? 'Kelas ' . $kelas->nama . ' · Grafik & penilaian 6 aspek' : 'Grafik & penilaian 6 aspek';
		$this->_render('guru/perkembangan', $data);
	}

	public function perkembangan_simpan_kelas()
	{
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		$ajax = $this->input->is_ajax_request();
		if ( ! $kelas_id)
		{
			$pesan = 'Akun Anda belum ditugaskan ke kelas oleh Admin.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/perkembangan');
			return;
		}

		$tanggal = valid_tgl($this->input->post('tanggal', TRUE));

		$bintang_map = $this->input->post('bintang');
		$catatan_map = $this->input->post('catatan');
		$anak_fokus = (int) $this->input->post('anak_id');
		$aspek_opsi = aspek_opsi();
		$user_id = current_user()['id'];

		$jml_anak = 0;
		$jml_nilai = 0;
		$ada_hapus = FALSE;
		$kurang_bintang = array();

		if (is_array($bintang_map))
		{
			foreach ($bintang_map as $aid => $aspek_vals)
			{
				$anak = $this->_wajib_anak_wali((int) $aid);
				if ( ! $anak || ! is_array($aspek_vals)) continue;

				$catatan = isset($catatan_map[$aid]) ? trim(strip_tags((string) $catatan_map[$aid])) : '';
				$catatan = mb_substr($catatan, 0, 500);

				$skor_valid = array();
				foreach ($aspek_vals as $asp => $val)
				{
					if ( ! array_key_exists((string) $asp, $aspek_opsi)) continue;
					$b = (int) $val;
					if ($b >= 1 && $b <= 5)
					{
						$skor_valid[$asp] = $b;
					}
					elseif ($b === 0)
					{
						$ada_hapus = TRUE;
						$this->Perkembangan_model->hapus_harian_aspek($anak->id, $tanggal, $asp);
					}
				}

				if (empty($skor_valid))
				{
					if ($catatan !== '')
					{
						$kurang_bintang[] = $anak->nama;
					}
					continue;
				}

				$catatan_terpakai = FALSE;
				foreach ($skor_valid as $asp => $b)
				{
					$cat_simpan = ( ! $catatan_terpakai && $catatan !== '') ? $catatan : '';
					$this->Perkembangan_model->simpan_harian_aspek($anak->id, $tanggal, $asp, $b, $cat_simpan, $user_id);
					if ($cat_simpan !== '') $catatan_terpakai = TRUE;
					$jml_nilai++;
				}
				$jml_anak++;
			}
		}

		$redirect_url = 'guru/perkembangan?tanggal=' . urlencode($tanggal) . ($anak_fokus ? '&anak_id=' . $anak_fokus : '');

		if ( ! empty($kurang_bintang) && $jml_nilai === 0)
		{
			$pesan = 'Pilih minimal 1 bintang aspek untuk ' . implode(', ', $kurang_bintang) . ' sebelum menyimpan catatan.';
			if ($ajax) return $this->_popup_json('err', 'Bintang Belum Dipilih', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect($redirect_url);
			return;
		}

		if ($jml_nilai > 0)
		{
			$pesan = 'Penilaian ' . $jml_nilai . ' aspek untuk ' . $jml_anak . ' murid pada ' . tgl_id($tanggal) . ' berhasil disimpan.';
			if ( ! empty($kurang_bintang))
			{
				$pesan .= ' (Catatan untuk ' . implode(', ', $kurang_bintang) . ' dilewati karena bintang belum dipilih.)';
			}
			if ($ajax) return $this->_popup_json('ok', 'Penilaian Tersimpan!', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_ok', $pesan);
		}
		elseif ( ! empty($ada_hapus))
		{
			$pesan = 'Penilaian bintang yang dikosongkan pada ' . tgl_id($tanggal) . ' telah dihapus.';
			if ($ajax) return $this->_popup_json('ok', 'Penilaian Dihapus!', $pesan, NULL, TRUE);
			$this->session->set_flashdata('flash_ok', $pesan);
		}
		else
		{
			$pesan = 'Pilih bintang pada minimal satu murid terlebih dahulu.';
			if ($ajax) return $this->_popup_json('err', 'Belum Ada Bintang', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
		}
		redirect($redirect_url);
	}

	public function perkembangan_simpan()
	{
		$ajax = $this->input->is_ajax_request();
		$anak_id = (int) $this->input->post('anak_id');
		$anak = $this->_wajib_anak_wali($anak_id);
		if ( ! $anak)
		{
			$pesan = 'Anda hanya dapat mengisi penilaian untuk murid di kelas Anda.';
			if ($ajax) return $this->_popup_json('err', 'Akses Ditolak', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/perkembangan');
			return;
		}

		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
		$this->form_validation->set_rules('kegiatan', 'Kegiatan / Indikator', 'trim|max_length[255]');
		$this->form_validation->set_rules('perlu_diperbaiki', 'Stimulasi lanjutan', 'trim');
		$this->form_validation->set_rules('catatan', 'Catatan untuk orang tua', 'trim');

		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/perkembangan?anak_id=' . $anak->id);
			return;
		}

		$aspek = $this->input->post('aspek', TRUE);
		if ( ! array_key_exists((string) $aspek, aspek_opsi())) $aspek = 'nam';

		$fokus = $this->input->post('fokus', TRUE);
		if ( ! in_array($fokus, array('fokus', 'cukup', 'kurang'), TRUE)) $fokus = 'fokus';

		$bintang = max(1, min(5, (int) $this->input->post('bintang')));
		$tanggal = valid_tgl($this->input->post('tanggal', TRUE));
		$kegiatan = trim((string) $this->input->post('kegiatan', TRUE));
		if ($kegiatan === '') $kegiatan = 'Observasi Harian';

		$this->Perkembangan_model->create(array(
			'anak_id'          => $anak->id,
			'tanggal'          => $tanggal,
			'aspek'            => $aspek,
			'kegiatan'         => $kegiatan,
			'fokus'            => $fokus,
			'bintang'          => $bintang,
			'perlu_diperbaiki' => $this->input->post('perlu_diperbaiki', TRUE) ?: NULL,
			'catatan'          => $this->input->post('catatan', TRUE) ?: NULL,
			'guru_user_id'     => current_user()['id'],
		));

		$pesan = 'Observasi perkembangan ' . aspek_label($aspek) . ' untuk ' . $anak->nama . ' tersimpan.';
		if ($ajax) return $this->_popup_json('ok', 'Tersimpan!', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('guru/perkembangan?anak_id=' . $anak->id);
	}

	public function perkembangan_hapus($id = 0)
	{
		require_same_origin();
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		$row = $this->Perkembangan_model->get((int) $id);
		if ($row && $kelas_id && (int) $row->kelas_id === (int) $kelas_id)
		{
			$this->Perkembangan_model->delete($row->id);
			$this->session->set_flashdata('flash_ok', 'Catatan perkembangan berhasil dihapus.');
			redirect('guru/perkembangan?anak_id=' . $row->anak_id);
			return;
		}
		$this->session->set_flashdata('flash_err', 'Catatan tidak ditemukan atau di luar kelas Anda.');
		redirect('guru/perkembangan');
	}

	// ===================== Hafalan, Doa & Murojaah Rumah =====================

	public function hafalan()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];
		$anak_list = $kelas_id ? $this->Anak_model->aktif($kelas_id) : array();

		$anak_id = (int) $this->input->get('anak_id');
		$fkategori = trim((string) $this->input->get('kategori', TRUE));
		if ($fkategori !== '' && ! array_key_exists($fkategori, hafalan_kategori_opsi())) $fkategori = '';

		$anak = $anak_id ? $this->_wajib_anak_wali($anak_id) : NULL;
		if ( ! $anak && ! empty($anak_list))
		{
			$anak = $this->Anak_model->get($anak_list[0]->id);
		}

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['anak_list'] = $anak_list;
		$data['anak'] = $anak;
		$data['fkategori'] = $fkategori;
		$data['hafalan_list'] = $anak ? $this->Hafalan_model->of_anak($anak->id, $fkategori ?: NULL) : array();
		$data['judul'] = 'Hafalan & Doa';
		$data['subjudul'] = $kelas ? 'Kelas ' . $kelas->nama . ' · Surat pendek, doa, hadits, & Iqra' : 'Progres hafalan & murojaah';
		$this->_render('guru/hafalan', $data);
	}

	public function hafalan_simpan()
	{
		$ajax = $this->input->is_ajax_request();
		$anak_id = (int) $this->input->post('anak_id');
		$anak = $this->_wajib_anak_wali($anak_id);
		if ( ! $anak)
		{
			$pesan = 'Anda hanya dapat mengelola hafalan murid di kelas Anda.';
			if ($ajax) return $this->_popup_json('err', 'Akses Ditolak', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/hafalan');
			return;
		}

		$this->form_validation->set_rules('judul', 'Materi hafalan', 'required|trim|max_length[150]');
		$this->form_validation->set_rules('catatan', 'Catatan guru', 'trim|max_length[255]');
		$this->form_validation->set_rules('target_murojaah', 'Target murojaah rumah', 'trim|max_length[180]');

		if ($this->form_validation->run() === FALSE)
		{
			$pesan = trim(strip_tags(validation_errors(' ', ' ')));
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/hafalan?anak_id=' . $anak->id);
			return;
		}

		$kategori = $this->input->post('kategori', TRUE);
		if ( ! array_key_exists((string) $kategori, hafalan_kategori_opsi())) $kategori = 'surat';

		$status = $this->input->post('status', TRUE);
		if ( ! in_array($status, array('lancar', 'proses', 'belum_lancar'), TRUE)) $status = 'proses';

		$this->Hafalan_model->create(array(
			'anak_id'         => $anak->id,
			'kategori'        => $kategori,
			'judul'           => $this->input->post('judul', TRUE),
			'status'          => $status,
			'catatan'         => $this->input->post('catatan', TRUE) ?: NULL,
			'target_murojaah' => $this->input->post('target_murojaah', TRUE) ?: NULL,
			'guru_user_id'    => current_user()['id'],
			'tanggal'         => date('Y-m-d'),
		));

		$pesan = 'Hafalan "' . $this->input->post('judul', TRUE) . '" berhasil ditambahkan.';
		if ($ajax) return $this->_popup_json('ok', 'Tersimpan!', $pesan, NULL, TRUE);
		$this->session->set_flashdata('flash_ok', $pesan);
		redirect('guru/hafalan?anak_id=' . $anak->id);
	}

	public function hafalan_status($id = 0)
	{
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		$ajax = $this->input->is_ajax_request();
		if ($this->input->method() !== 'post')
		{
			redirect('guru/hafalan');
			return;
		}
		$row = $this->Hafalan_model->get((int) $id);
		if ( ! $row || ! $kelas_id || (int) $row->kelas_id !== (int) $kelas_id)
		{
			$pesan = 'Data hafalan tidak ditemukan di kelas Anda.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/hafalan');
			return;
		}

		$status = $this->input->post('status', TRUE);
		$upd = array('tanggal' => date('Y-m-d'), 'guru_user_id' => current_user()['id']);
		if (in_array($status, array('lancar', 'proses', 'belum_lancar'), TRUE))
		{
			$upd['status'] = $status;
		}
		if ($this->input->post('target_murojaah') !== NULL)
		{
			$t = trim(strip_tags((string) $this->input->post('target_murojaah', TRUE)));
			$upd['target_murojaah'] = $t !== '' ? $t : NULL;
		}
		if ($this->input->post('catatan') !== NULL)
		{
			$c = trim(strip_tags((string) $this->input->post('catatan', TRUE)));
			$upd['catatan'] = $c !== '' ? $c : NULL;
		}

		$this->Hafalan_model->update($row->id, $upd);
		// AJAX: tanpa muat ulang halaman; baris di portal dianimasikan turun
		// dari atas oleh JS, token CSRF ikut diperbarui dari balasan ini
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Status hafalan diperbarui.');
		$this->session->set_flashdata('flash_ok', 'Hafalan "' . $row->judul . '" berhasil diperbarui.');
		redirect('guru/hafalan?anak_id=' . $row->anak_id);
	}

	public function hafalan_hapus($id = 0)
	{
		require_same_origin();
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		$row = $this->Hafalan_model->get((int) $id);
		if ($row && $kelas_id && (int) $row->kelas_id === (int) $kelas_id)
		{
			$this->Hafalan_model->delete($row->id);
			$this->session->set_flashdata('flash_ok', 'Hafalan "' . $row->judul . '" dihapus.');
			redirect('guru/hafalan?anak_id=' . $row->anak_id);
			return;
		}
		$this->session->set_flashdata('flash_err', 'Data hafalan tidak ditemukan di kelas Anda.');
		redirect('guru/hafalan');
	}

	// ===================== Dokumentasi Kegiatan Kelas Wali =====================

	public function dokumentasi()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['judul'] = 'Foto Kegiatan';
		$data['subjudul'] = $kelas ? 'Kelas ' . $kelas->nama . ' · Dibagikan ke orang tua' : 'Galeri dokumentasi kegiatan';
		$data['galeri'] = $kelas_id ? $this->Dokumentasi_model->all(120, $kelas_id) : array();
		$this->_render('guru/dokumentasi', $data);
	}

	public function dokumentasi_form()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];

		$data['guru'] = $guru;
		$data['kelas'] = $kelas;
		$data['judul'] = 'Unggah Foto';
		$data['subjudul'] = $kelas ? 'Kelas ' . $kelas->nama . ' · Maks. 5 MB per foto' : 'Unggah foto kegiatan kelas';
		$this->_render('guru/dokumentasi_form', $data);
	}

	public function dokumentasi_simpan()
	{
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		if ( ! $kelas_id)
		{
			$this->session->set_flashdata('flash_err', 'Akun Anda belum ditugaskan ke kelas.');
			redirect('guru/dokumentasi');
			return;
		}

		$this->form_validation->set_rules('judul', 'Judul kegiatan', 'required|trim|max_length[150]');
		$tanggal = valid_tgl($this->input->post('tanggal', TRUE));

		$names = $_FILES['foto']['name'] ?? NULL;
		$has_file = is_array($names) ? ! empty($names[0]) : ! empty($names);
		if ($this->form_validation->run() === FALSE || ! $has_file)
		{
			$this->session->set_flashdata('flash_err', trim(strip_tags(validation_errors(' ', ' ')))
				?: 'Pilih minimal satu foto untuk diunggah.');
			redirect('guru/dokumentasi_form');
			return;
		}

		$judul = $this->input->post('judul', TRUE);
		$deskripsi = $this->input->post('deskripsi', TRUE) ?: NULL;
		$user_id = current_user()['id'];
		$dir = FCPATH . 'assets/img/dokumentasi/';
		if ( ! is_dir($dir)) @mkdir($dir, 0755, TRUE);

		$config = array(
			'upload_path'   => $dir,
			'allowed_types' => 'jpg|jpeg|png|webp',
			'max_size'      => 5120,
			'encrypt_name'  => TRUE,
		);
		$this->load->library('upload', $config);

		$ok = 0;
		$gagal = '';
		$f_names = is_array($names) ? $names : array($names);
		$f_types = is_array($_FILES['foto']['type']) ? $_FILES['foto']['type'] : array($_FILES['foto']['type']);
		$f_tmps  = is_array($_FILES['foto']['tmp_name']) ? $_FILES['foto']['tmp_name'] : array($_FILES['foto']['tmp_name']);
		$f_errs  = is_array($_FILES['foto']['error']) ? $_FILES['foto']['error'] : array($_FILES['foto']['error']);
		$f_sizes = is_array($_FILES['foto']['size']) ? $_FILES['foto']['size'] : array($_FILES['foto']['size']);
		$jumlah = count($f_names);
		for ($i = 0; $i < $jumlah; $i++)
		{
			if ($f_errs[$i] === UPLOAD_ERR_NO_FILE) continue;
			$_FILES['foto_satu'] = array(
				'name'     => $f_names[$i],
				'type'     => $f_types[$i] ?? '',
				'tmp_name' => $f_tmps[$i] ?? '',
				'error'    => $f_errs[$i],
				'size'     => $f_sizes[$i] ?? 0,
			);
			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('foto_satu'))
			{
				$gagal .= ($gagal ? '; ' : '') . $_FILES['foto_satu']['name'] . ': '
					. strip_tags($this->upload->display_errors(' ', ' '));
				continue;
			}
			$d = $this->upload->data();
			$nama = 'dok-' . $user_id . '-' . time() . '-' . $i . $d['file_ext'];
			if ( ! @rename($d['full_path'], $config['upload_path'] . $nama))
			{
				$nama = $d['file_name'];
			}
			$this->Dokumentasi_model->create(array(
				'kelas_id'     => $kelas_id,
				'judul'        => $judul,
				'deskripsi'    => $deskripsi,
				'tanggal'      => $tanggal,
				'foto'         => $nama,
				'guru_user_id' => $user_id,
			));
			$ok++;
		}

		if ($ok)
		{
			$this->session->set_flashdata('flash_ok', $ok . ' foto kegiatan berhasil diunggah ke galeri kelas.'
				. ($gagal ? ' Gagal: ' . $gagal : ''));
		}
		else
		{
			$this->session->set_flashdata('flash_err', 'Tidak ada foto yang berhasil diunggah. ' . $gagal);
		}
		redirect('guru/dokumentasi');
	}

	public function dokumentasi_hapus($id = 0)
	{
		require_same_origin();
		$asuh = $this->kelas_asuh();
		$kelas_id = $asuh['kelas_id'];
		$row = $this->Dokumentasi_model->get((int) $id);
		if ($row && $kelas_id && ((int) $row->kelas_id === (int) $kelas_id || (int) $row->guru_user_id === (int) current_user()['id']))
		{
			$jalur = FCPATH . 'assets/img/dokumentasi/' . $row->foto;
			if ($row->foto && is_file($jalur)) @unlink($jalur);
			$this->Dokumentasi_model->delete($row->id);
			$this->session->set_flashdata('flash_ok', 'Foto berhasil dihapus dari galeri kelas.');
		}
		else
		{
			$this->session->set_flashdata('flash_err', 'Foto tidak ditemukan di galeri kelas Anda.');
		}
		redirect('guru/dokumentasi');
	}

	// ===================== Laporan Bulanan Kelas Wali =====================

	public function laporan()
	{
		$data = $this->_laporan_data();
		$data['judul'] = 'Laporan Kelas';
		$data['subjudul'] = ($data['kelas'] ? 'Kelas ' . $data['kelas']->nama . ' · ' : '') . 'Rekap ' . $data['nama_bulan'];
		$this->_render('guru/laporan', $data);
	}

	public function laporan_cetak()
	{
		$data = $this->_laporan_data();
		$data['user'] = current_user();
		$this->load->view('guru/laporan_cetak', $data);
	}

	public function laporan_excel()
	{
		$data = $this->_laporan_data();
		$nama_kelas = $data['kelas'] ? $data['kelas']->nama : 'Kelas';
		$nama_file = 'Laporan-Kelas-' . str_replace(array('/', ' '), '-', $nama_kelas) . '-' . $data['bulan'] . '.xls';

		$this->output->set_header('Content-Type: application/vnd.ms-excel; charset=utf-8');
		$this->output->set_header('Content-Disposition: attachment; filename="' . $nama_file . '"');
		$this->output->set_header('Cache-Control: max-age=0');
		$this->load->view('guru/laporan_excel', $data);
	}

	private function _laporan_data()
	{
		$asuh = $this->kelas_asuh();
		$guru = $asuh['guru'];
		$kelas_id = $asuh['kelas_id'];
		$kelas = $asuh['kelas'];

		$bulan = valid_bulan($this->input->get('bulan', TRUE));
		$mulai = $bulan . '-01';
		$sampai = date('Y-m-t', strtotime($mulai));

		$rekap = $kelas_id ? $this->Absensi_anak_model->rekap_bulan($bulan, $kelas_id) : array();
		foreach ($rekap as $r)
		{
			$r->total_absen = (int) ($r->hadir + $r->sakit + $r->izin + $r->alpa);
			$r->persen = $r->total_absen ? round($r->hadir / $r->total_absen * 100) : NULL;
			$r->rata_bintang = $this->Perkembangan_model->rata_bintang($r->id, $mulai, $sampai);
			$r->jumlah_perkembangan = $this->Perkembangan_model->jumlah($r->id, $mulai, $sampai);
			$r->hafalan_lancar = $this->Hafalan_model->jumlah($r->id, 'lancar');
			$r->hafalan_total = $this->Hafalan_model->jumlah($r->id);
		}

		return array(
			'guru'       => $guru,
			'bulan'      => $bulan,
			'kelas'      => $kelas,
			'rekap'      => $rekap,
			'absen_saya' => $this->Absensi_guru_model->rekap_bulan($guru->id, $bulan),
			'info'       => $this->Sekolah_model->info_all(),
			'nama_bulan' => bulan_id($bulan),
		);
	}

	// ===================== Profil & Tampilan Wali Kelas =====================

	public function profil()
	{
		$user = current_user();
		$guru = $this->_guru_saya();
		$data['judul'] = 'Profil & Tampilan';
		$data['subjudul'] = 'Kelola akun, kata sandi, & tema';
		$data['user_row'] = $this->User_model->get($user['id']);
		$data['guru_profil'] = $guru;
		$data['info'] = $this->Sekolah_model->info_all();
		if ( ! $data['user_row'])
		{
			redirect('auth/logout');
			return;
		}
		$this->_render('guru/profil', $data);
	}

	public function pengaturan()
	{
		redirect('guru/profil');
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
			redirect('guru/profil');
			return;
		}

		$email = $this->input->post('email', TRUE);
		if ($this->User_model->email_terpakai($email, $user['id']))
		{
			$pesan = 'Email sudah dipakai akun lain.';
			if ($ajax) return $this->_popup_json('err', 'Gagal!', $pesan);
			$this->session->set_flashdata('flash_err', $pesan);
			redirect('guru/profil');
			return;
		}

		$baru = $this->User_model->get($user['id']);
		$fotoLama = $baru ? $baru->foto : NULL;

		if ($this->input->post('hapus_foto'))
		{
			if ($fotoLama) $this->_hapus_foto($fotoLama);
			$this->User_model->update($user['id'], array('foto' => NULL));
			$this->session->set_userdata('foto', NULL);
			if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Foto profil dihapus.', NULL, TRUE);
			$this->session->set_flashdata('flash_ok', 'Foto profil dihapus.');
			redirect('guru/profil');
			return;
		}

		if ( ! empty($_FILES['foto']['name']))
		{
			$hasil = $this->_simpan_foto($user['id']);
			if (is_string($hasil) && ! is_file(FCPATH . 'assets/img/profil/' . $hasil))
			{
				if ($ajax) return $this->_popup_json('err', 'Gagal!', $hasil);
				$this->session->set_flashdata('flash_err', $hasil);
				redirect('guru/profil');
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
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Profil wali kelas berhasil disimpan.', NULL, TRUE);
		$this->session->set_flashdata('flash_ok', 'Profil berhasil disimpan.');
		redirect('guru/profil');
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
			redirect('guru/profil');
			return;
		}

		$user = $this->User_model->get(current_user()['id']);
		if ( ! $user || ! password_verify((string) $this->input->post('sandi_lama', FALSE), $user->password))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Kata sandi saat ini salah.');
			$this->session->set_flashdata('flash_err', 'Kata sandi saat ini salah.');
			redirect('guru/profil');
			return;
		}

		$baru = (string) $this->input->post('sandi_baru', FALSE);
		if (password_verify($baru, $user->password))
		{
			if ($ajax) return $this->_popup_json('err', 'Gagal!', 'Kata sandi baru tidak boleh sama dengan yang lama.');
			$this->session->set_flashdata('flash_err', 'Kata sandi baru tidak boleh sama dengan yang lama.');
			redirect('guru/profil');
			return;
		}

		$this->User_model->update($user->id, array('password' => password_hash($baru, PASSWORD_DEFAULT)));
		if ($ajax) return $this->_popup_json('ok', 'Sukses!', 'Kata sandi berhasil diubah.');
		$this->session->set_flashdata('flash_ok', 'Kata sandi berhasil diubah.');
		redirect('guru/profil');
	}

	// ===================== Utilitas Internal & Guard Kelas Wali =====================

	private function _guru_saya()
	{
		$user = current_user();
		$guru = $this->Guru_model->get_by_user($user['id']);
		if ( ! $guru)
		{
			$this->Guru_model->create(array('user_id' => (int) $user['id'], 'jenis_kelamin' => 'P'));
			$guru = $this->Guru_model->get_by_user($user['id']);
		}
		return $guru;
	}

	/** Kelas asuh guru login: kelas wali, atau kelas pendampingan untuk guru pendamping */
	private function kelas_asuh()
	{
		$guru = $this->_guru_saya();
		$kelas_id = (int) ($guru->kelas_id ?: $guru->kelas_pendamping_id) ?: NULL;
		return array(
			'guru'     => $guru,
			'kelas_id' => $kelas_id,
			'kelas'    => $kelas_id ? $this->Kelas_model->get($kelas_id) : NULL,
			'peran'    => $guru->kelas_id ? 'wali' : ($guru->kelas_pendamping_id ? 'pendamping' : NULL),
		);
	}

	/** Pastikan peserta didik berada di kelas asuh guru yang sedang login */
	private function _wajib_anak_wali($anak_id)
	{
		$asuh = $this->kelas_asuh();
		if ( ! $asuh['guru'] || ! $asuh['kelas_id'] || ! $anak_id) return NULL;
		$anak = $this->Anak_model->get((int) $anak_id);
		if ( ! $anak || (int) $anak->kelas_id !== (int) $asuh['kelas_id']) return NULL;
		return $anak;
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
		$this->load->view('templates/sidebar_guru', $data);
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
				'id'    => $id ? (int) $id : NULL,
				'muat'  => (bool) $muat,
				'csrf'  => $this->security->get_csrf_hash(),
			)));
	}
}
