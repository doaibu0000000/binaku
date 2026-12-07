<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru_model extends CI_Model {

	protected $table = 'guru';

	/** Profil guru milik user login (kelas asuh = kelas wali atau kelas pendampingan) */
	public function get_by_user($user_id)
	{
		return $this->db->select("g.*, k.nama AS kelas_nama, k.nama AS kelas_wali, k.nama AS kelas_asuh, k.kelompok_usia, k.kapasitas,
			CASE WHEN g.kelas_id IS NOT NULL THEN 'wali' WHEN g.kelas_pendamping_id IS NOT NULL THEN 'pendamping' ELSE NULL END AS peran, u.nama, u.email, u.no_hp, u.foto", FALSE)
			->from($this->table . ' g')
			->join('users u', 'u.id = g.user_id')
			->join('kelas k', 'k.id = COALESCE(g.kelas_id, g.kelas_pendamping_id)', 'left')
			->where('g.user_id', (int) $user_id)
			->get()->row();
	}

	/** Satu baris guru + data akunnya (utk admin) */
	public function get($id)
	{
		return $this->db->select("g.*, k.nama AS kelas_nama, k.nama AS kelas_wali, k.nama AS kelas_asuh, k.kelompok_usia, k.kapasitas,
			CASE WHEN g.kelas_id IS NOT NULL THEN 'wali' WHEN g.kelas_pendamping_id IS NOT NULL THEN 'pendamping' ELSE NULL END AS peran, u.nama, u.email, u.no_hp, u.aktif, u.foto", FALSE)
			->from($this->table . ' g')
			->join('users u', 'u.id = g.user_id')
			->join('kelas k', 'k.id = COALESCE(g.kelas_id, g.kelas_pendamping_id)', 'left')
			->where('g.id', (int) $id)
			->get()->row();
	}

	/** Cek apakah kelas sudah punya wali kelas (selain guru $kecuali_id) */
	public function kelas_sudah_ada_wali($kelas_id, $kecuali_guru_id = NULL)
	{
		if ( ! $kelas_id) return NULL;
		$this->db->select('g.id, u.nama')
			->from($this->table . ' g')
			->join('users u', 'u.id = g.user_id')
			->where('g.kelas_id', (int) $kelas_id);
		if ($kecuali_guru_id) $this->db->where('g.id !=', (int) $kecuali_guru_id);
		return $this->db->get()->row();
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

	public function update_by_user($user_id, $data)
	{
		return $this->db->where('user_id', (int) $user_id)->update($this->table, $data);
	}

	/** Semua guru + nama + kelas asuh (utk laporan & admin) */
	public function all()
	{
		return $this->db->select("g.*, u.nama, u.email, u.no_hp, u.aktif, u.foto, k.nama AS kelas_nama, k.nama AS kelas_wali, k.nama AS kelas_asuh, k.kelompok_usia,
			CASE WHEN g.kelas_id IS NOT NULL THEN 'wali' WHEN g.kelas_pendamping_id IS NOT NULL THEN 'pendamping' ELSE NULL END AS peran", FALSE)
			->from($this->table . ' g')
			->join('users u', 'u.id = g.user_id')
			->join('kelas k', 'k.id = COALESCE(g.kelas_id, g.kelas_pendamping_id)', 'left')
			->order_by('u.nama', 'ASC')
			->get()->result();
	}
}
