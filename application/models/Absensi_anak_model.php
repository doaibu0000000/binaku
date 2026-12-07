<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_anak_model extends CI_Model {

	protected $table = 'absensi_anak';

	/** Rekap jumlah per status utk seorang anak (seluruh riwayat, bulan YYYY-MM, atau rentang) */
	public function rekap_anak($anak_id, $mulai = NULL, $sampai = NULL)
	{
		if ($sampai === NULL && $mulai && ($ym = valid_bulan($mulai, FALSE)))
		{
			$sampai = date('Y-m-t', strtotime($ym . '-01'));
			$mulai = $ym . '-01';
		}
		$this->db->select('status, COUNT(*) AS jml')->where('anak_id', (int) $anak_id);
		if ($mulai) $this->db->where('tanggal >=', $mulai);
		if ($sampai) $this->db->where('tanggal <=', $sampai);
		$rows = $this->db->group_by('status')->get($this->table)->result();
		$out = array('hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0);
		foreach ($rows as $r) $out[$r->status] = (int) $r->jml;
		$out['total'] = array_sum($out);
		$out['persen_hadir'] = $out['total'] > 0 ? (int) round($out['hadir'] / $out['total'] * 100) : NULL;
		$out['persen'] = $out['persen_hadir'];
		$out['tidak_hadir'] = $out['sakit'] + $out['izin'] + $out['alpa'];
		return $out;
	}

	/** Riwayat absen seorang anak (opsional filter bulan YYYY-MM) */
	public function riwayat_anak($anak_id, $limit = 60, $bulan = NULL)
	{
		$this->db->where('anak_id', (int) $anak_id);
		if ($bulan && ($ym = valid_bulan($bulan, FALSE)))
		{
			$this->db->where("DATE_FORMAT(tanggal, '%Y-%m') =", $ym);
		}
		return $this->db->order_by('tanggal', 'DESC')->limit((int) $limit)
			->get($this->table)->result();
	}

	/** Absen satu anak pada satu tanggal */
	public function pada($anak_id, $tanggal)
	{
		return $this->db->where('anak_id', (int) $anak_id)->where('tanggal', $tanggal)
			->get($this->table)->row();
	}

	/** Simpan absen satu anak. Bila $izinkan_ubah = FALSE, tolak jika sudah tercatat. */
	public function simpan($anak_id, $tanggal, $status, $user_id, $keterangan = NULL, $izinkan_ubah = TRUE)
	{
		$ada = $this->pada($anak_id, $tanggal);
		$payload = array(
			'status'          => $status,
			'dicatat_user_id' => (int) $user_id,
		);
		if ($keterangan !== NULL)
		{
			$payload['keterangan'] = $keterangan !== '' ? $keterangan : NULL;
		}
		if ($ada)
		{
			if ( ! $izinkan_ubah) return FALSE;
			return $this->db->where('id', $ada->id)->update($this->table, $payload);
		}
		$payload['anak_id'] = (int) $anak_id;
		$payload['tanggal'] = $tanggal;
		if ( ! $izinkan_ubah)
		{
			$dbg = $this->db->db_debug;
			$this->db->db_debug = FALSE;
			$ok = $this->db->insert($this->table, $payload);
			$this->db->db_debug = $dbg;
			return (bool) $ok;
		}
		return $this->db->insert($this->table, $payload);
	}

	/** Semua anak (aktif, opsional per kelas) beserta status absen & keterangan pada satu tanggal */
	public function harian($tanggal, $kelas_id = NULL)
	{
		$this->db->select('a.id, a.nik, a.nama, a.jenis_kelamin, k.nama AS kelas_nama, abs.status AS absen_status, abs.status AS status, abs.keterangan AS absen_ket, abs.keterangan AS absen_keterangan, abs.keterangan AS keterangan')
			->from('anak a')
			->join('kelas k', 'k.id = a.kelas_id')
			->join($this->table . ' abs', 'abs.anak_id = a.id AND abs.tanggal = ' . $this->db->escape($tanggal), 'left')
			->where('a.status', 'aktif');
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		return $this->db->order_by('a.nama', 'ASC')->get()->result();
	}

	/** Rekap jumlah per status pada satu tanggal (opsional per kelas) */
	public function rekap_tanggal($tanggal, $kelas_id = NULL)
	{
		$this->db->select('abs.status, COUNT(*) AS jml')
			->from($this->table . ' abs')
			->join('anak a', 'a.id = abs.anak_id')
			->where('abs.tanggal', $tanggal)
			->where('a.status', 'aktif');
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		$rows = $this->db->group_by('abs.status')->get()->result();
		$out = array('hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0);
		foreach ($rows as $r) $out[$r->status] = (int) $r->jml;
		$out['total'] = array_sum($out);
		return $out;
	}

	/** Kehadiran per tanggal dalam rentang (opsional per kelas) */
	public function grafik_rentang($mulai, $sampai, $kelas_id = NULL)
	{
		$this->db->select("abs.tanggal, SUM(abs.status = 'hadir') AS hadir, SUM(abs.status = 'sakit') AS sakit, SUM(abs.status = 'izin') AS izin, SUM(abs.status = 'alpa') AS alpa", FALSE)
			->from($this->table . ' abs')
			->join('anak a', 'a.id = abs.anak_id')
			->where('abs.tanggal >=', $mulai)->where('abs.tanggal <=', $sampai)
			->where('a.status', 'aktif');
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		return $this->db->group_by('abs.tanggal')->order_by('abs.tanggal', 'ASC')
			->get()->result();
	}

	/** Rekap per anak utk laporan bulanan (format YYYY-mm, opsional per kelas) */
	public function rekap_bulan($bulan, $kelas_id = NULL)
	{
		$this->db->select("a.id, a.nik, a.nama, k.nama AS kelas_nama,
			COALESCE(SUM(abs.status = 'hadir'), 0) AS hadir, COALESCE(SUM(abs.status = 'sakit'), 0) AS sakit,
			COALESCE(SUM(abs.status = 'izin'), 0) AS izin, COALESCE(SUM(abs.status = 'alpa'), 0) AS alpa", FALSE)
			->from('anak a')
			->join('kelas k', 'k.id = a.kelas_id')
			->join($this->table . ' abs', "abs.anak_id = a.id AND DATE_FORMAT(abs.tanggal, '%Y-%m') = " . $this->db->escape($bulan), 'left')
			->where('a.status', 'aktif');
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		return $this->db->group_by('a.id, a.nik, a.nama, k.nama, k.urutan')->order_by('k.urutan', 'ASC')->order_by('a.nama', 'ASC')->get()->result();
	}
}
