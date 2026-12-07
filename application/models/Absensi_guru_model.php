<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Absensi_guru_model: absen harian guru (tabel absensi_guru) */
class Absensi_guru_model extends CI_Model {

	protected $table = 'absensi_guru';

	/** Absen seorang guru pada satu tanggal */
	public function pada($guru_id, $tanggal)
	{
		return $this->db->where('guru_id', (int) $guru_id)->where('tanggal', $tanggal)
			->get($this->table)->row();
	}

	/** Simpan (upsert) absen satu guru pada satu tanggal. Bila $izinkan_ubah = FALSE, tolak jika sudah ada. */
	public function simpan($guru_id, $tanggal, $status, $keterangan = NULL, $izinkan_ubah = TRUE)
	{
		$data = array(
			'guru_id'    => (int) $guru_id,
			'tanggal'    => $tanggal,
			'status'     => $status,
			'keterangan' => $keterangan ? $keterangan : NULL,
		);
		$ada = $this->pada($guru_id, $tanggal);
		if ($ada)
		{
			if ( ! $izinkan_ubah) return FALSE;
			return $this->db->where('id', $ada->id)->update($this->table, $data);
		}
		if ( ! $izinkan_ubah)
		{
			$dbg = $this->db->db_debug;
			$this->db->db_debug = FALSE;
			$ok = $this->db->insert($this->table, $data);
			$this->db->db_debug = $dbg;
			return (bool) $ok;
		}
		return $this->db->insert($this->table, $data);
	}

	/** Seluruh guru aktif beserta absennya pada satu tanggal (khusus Admin) */
	public function harian_semua($tanggal)
	{
		return $this->db->select("g.id AS guru_id, u.nama, u.no_hp, u.foto, k.nama AS kelas_wali, k.nama AS kelas_nama,
			CASE WHEN g.kelas_id IS NOT NULL THEN 'wali' WHEN g.kelas_pendamping_id IS NOT NULL THEN 'pendamping' ELSE NULL END AS peran,
			ag.status AS absen_status, ag.status AS status, ag.keterangan AS absen_ket, ag.keterangan AS catatan, DATE_FORMAT(ag.created_at, '%H:%i') AS waktu_masuk", FALSE)
			->from('guru g')
			->join('users u', 'u.id = g.user_id')
			->join('kelas k', 'k.id = COALESCE(g.kelas_id, g.kelas_pendamping_id)', 'left')
			->join($this->table . ' ag', 'ag.guru_id = g.id AND ag.tanggal = ' . $this->db->escape($tanggal), 'left')
			->where('u.aktif', 1)
			->order_by('u.nama', 'ASC')
			->get()->result();
	}

	/** Alias harian_semua untuk pemanggilan dari panel Admin */
	public function harian($tanggal)
	{
		return $this->harian_semua($tanggal);
	}

	/** Rekap seluruh guru pada bulan YYYY-mm (khusus Admin) */
	public function rekap_semua_bulan($bulan)
	{
		return $this->db->select("g.id AS guru_id, u.nama, MAX(k.nama) AS kelas_wali, MAX(k.nama) AS kelas_nama,
			CASE WHEN g.kelas_id IS NOT NULL THEN 'wali' WHEN g.kelas_pendamping_id IS NOT NULL THEN 'pendamping' ELSE NULL END AS peran,
			COALESCE(SUM(ag.status = 'hadir'), 0) AS hadir,
			COALESCE(SUM(ag.status = 'sakit'), 0) AS sakit,
			COALESCE(SUM(ag.status = 'izin'), 0) AS izin,
			COALESCE(SUM(ag.status = 'alpa'), 0) AS alpa,
			COUNT(ag.id) AS total", FALSE)
			->from('guru g')
			->join('users u', 'u.id = g.user_id')
			->join('kelas k', 'k.id = COALESCE(g.kelas_id, g.kelas_pendamping_id)', 'left')
			->join($this->table . ' ag', "ag.guru_id = g.id AND DATE_FORMAT(ag.tanggal, '%Y-%m') = " . $this->db->escape($bulan), 'left')
			->where('u.aktif', 1)
			->group_by('g.id, u.nama, g.kelas_id, g.kelas_pendamping_id')
			->order_by('u.nama', 'ASC')
			->get()->result();
	}

	/** Alias rekap_semua_bulan untuk pemanggilan dari panel Admin */
	public function rekap_semua_guru($bulan)
	{
		return $this->rekap_semua_bulan($bulan);
	}

	/** Rekap jumlah status guru pada satu tanggal (untuk KPI Admin) */
	public function rekap_tanggal($tanggal)
	{
		$rows = $this->db->select('ag.status, COUNT(*) AS jml')
			->from($this->table . ' ag')
			->join('guru g', 'g.id = ag.guru_id')
			->join('users u', 'u.id = g.user_id')
			->where('ag.tanggal', $tanggal)
			->where('u.aktif', 1)
			->group_by('ag.status')->get()->result();
		$out = array('hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0);
		foreach ($rows as $r) $out[$r->status] = (int) $r->jml;
		$out['total'] = array_sum($out);
		return $out;
	}

	/** Riwayat absen guru terbaru */
	public function riwayat($guru_id, $limit = 30)
	{
		return $this->db->where('guru_id', (int) $guru_id)
			->order_by('tanggal', 'DESC')->limit((int) $limit)
			->get($this->table)->result();
	}

	/** Rekap status sebulan (format YYYY-mm) */
	public function rekap_bulan($guru_id, $bulan)
	{
		$rows = $this->db->select('status, COUNT(*) AS jml')
			->where('guru_id', (int) $guru_id)
			->where("DATE_FORMAT(tanggal, '%Y-%m') =", $bulan)
			->group_by('status')->get($this->table)->result();
		$out = array('hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0);
		foreach ($rows as $r) $out[$r->status] = (int) $r->jml;
		$out['total'] = $out['hadir'] + $out['sakit'] + $out['izin'] + $out['alpa'];
		return $out;
	}

	/** Absen guru tertentu dalam rentang tanggal (utk laporan) */
	public function rekap_rentang($guru_id, $mulai, $sampai)
	{
		$rows = $this->db->select('status, COUNT(*) AS jml')
			->where('guru_id', (int) $guru_id)
			->where('tanggal >=', $mulai)->where('tanggal <=', $sampai)
			->group_by('status')->get($this->table)->result();
		$out = array('hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0);
		foreach ($rows as $r) $out[$r->status] = (int) $r->jml;
		$out['total'] = $out['hadir'] + $out['sakit'] + $out['izin'] + $out['alpa'];
		return $out;
	}
}
