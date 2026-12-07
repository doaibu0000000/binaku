<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anak_model extends CI_Model {

	protected $table = 'anak';

	public function get($id)
	{
		return $this->db->select('a.*, k.nama AS kelas_nama, k.kelompok_usia, u.nama AS ortu_nama, u.email AS ortu_email, u.no_hp AS ortu_hp')
			->from($this->table . ' a')
			->join('kelas k', 'k.id = a.kelas_id')
			->join('users u', 'u.id = a.ortu_user_id', 'left')
			->where('a.id', (int) $id)
			->get()->row();
	}

	public function find_by_nik($nik)
	{
		return $this->db->select('a.*, k.nama AS kelas_nama')
			->from($this->table . ' a')
			->join('kelas k', 'k.id = a.kelas_id')
			->where('a.nik', $nik)
			->where('a.status', 'aktif')
			->get()->row();
	}

	/** Daftar anak utk admin & guru: filter pencarian nama/NIK + kelas + status */
	public function daftar($q = NULL, $kelas_id = NULL, $status = NULL)
	{
		$this->db->select('a.*, k.nama AS kelas_nama, k.kelompok_usia, u.nama AS ortu_nama, u.email AS ortu_email, u.no_hp AS ortu_hp')
			->from($this->table . ' a')
			->join('kelas k', 'k.id = a.kelas_id')
			->join('users u', 'u.id = a.ortu_user_id', 'left');
		if ($q)
		{
			$this->db->group_start()
				->like('a.nama', $q)->or_like('a.nik', $q)->or_like('u.nama', $q)
			->group_end();
		}
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		if ($status) $this->db->where('a.status', $status);
		return $this->db->order_by('k.urutan', 'ASC')->order_by('a.nama', 'ASC')->get()->result();
	}

	/** Semua anak aktif utk dropdown/form */
	public function aktif($kelas_id = NULL)
	{
		$this->db->select('a.*, k.nama AS kelas_nama, k.kelompok_usia')
			->from($this->table . ' a')
			->join('kelas k', 'k.id = a.kelas_id')
			->where('a.status', 'aktif');
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		return $this->db->order_by('a.nama', 'ASC')->get()->result();
	}

	/** Anak aktif yang belum ditautkan akun orang tua */
	public function belum_taut($kelas_id = NULL)
	{
		$this->db->select('a.id, a.nik, a.nama, k.nama AS kelas_nama')
			->from($this->table . ' a')
			->join('kelas k', 'k.id = a.kelas_id')
			->where('a.status', 'aktif')
			->where('a.ortu_user_id IS NULL', NULL, FALSE);
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		return $this->db->order_by('a.nama', 'ASC')->get()->result();
	}

	public function create($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update($this->table, $data);
	}

	public function delete($id)
	{
		return $this->db->delete($this->table, array('id' => (int) $id));
	}

	/** NIK sudah dipakai anak lain? */
	public function nik_terpakai($nik, $kecuali_id = NULL)
	{
		$this->db->where('nik', $nik);
		if ($kecuali_id) $this->db->where('id !=', (int) $kecuali_id);
		return $this->db->count_all_results($this->table) > 0;
	}

	public function jumlah_aktif($kelas_id = NULL)
	{
		$this->db->where('status', 'aktif');
		if ($kelas_id) $this->db->where('kelas_id', (int) $kelas_id);
		return (int) $this->db->count_all_results($this->table);
	}

	/** Jumlah anak aktif per kelas + kapasitas, wali kelas & daftar guru pendamping */
	public function per_kelas()
	{
		return $this->db->select('k.id, k.nama, k.kelompok_usia, k.kapasitas, MAX(u.nama) AS wali_nama,
			(SELECT GROUP_CONCAT(u2.nama ORDER BY u2.nama SEPARATOR \', \')
			   FROM guru g2 JOIN users u2 ON u2.id = g2.user_id
			   WHERE g2.kelas_pendamping_id = k.id) AS pendamping_nama,
			COUNT(a.id) AS jml', FALSE)
			->from('kelas k')
			->join($this->table . ' a', "a.kelas_id = k.id AND a.status = 'aktif'", 'left')
			->join('guru g', 'g.kelas_id = k.id', 'left')
			->join('users u', 'u.id = g.user_id', 'left')
			->group_by('k.id, k.nama, k.kelompok_usia, k.kapasitas, k.urutan')->order_by('k.urutan', 'ASC')->get()->result();
	}

	/** Anak-anak milik akun orang tua tertentu */
	public function of_ortu($user_id)
	{
		return $this->db->select('a.*, k.nama AS kelas_nama, k.kelompok_usia, uw.nama AS wali_kelas_nama, uw.no_hp AS wali_kelas_hp,
			(SELECT GROUP_CONCAT(u2.nama ORDER BY u2.nama SEPARATOR \', \')
			   FROM guru g2 JOIN users u2 ON u2.id = g2.user_id
			   WHERE g2.kelas_pendamping_id = k.id) AS pendamping_nama')
			->from($this->table . ' a')
			->join('kelas k', 'k.id = a.kelas_id')
			->join('guru g', 'g.kelas_id = k.id', 'left')
			->join('users uw', 'uw.id = g.user_id', 'left')
			->where('a.ortu_user_id', (int) $user_id)
			->where('a.status', 'aktif')
			->order_by('a.nama', 'ASC')
			->get()->result();
	}

	/** Alias of_ortu untuk pemanggilan dari panel Admin */
	public function by_ortu($user_id)
	{
		return $this->of_ortu($user_id);
	}

	/** Tautkan atau lepas akun orang tua pada data peserta didik */
	public function tautkan_ortu($anak_id, $ortu_user_id)
	{
		return $this->update((int) $anak_id, array(
			'ortu_user_id' => $ortu_user_id ? (int) $ortu_user_id : NULL,
		));
	}
}
