<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends CI_Model {

	protected $table = 'kelas';

	public function all()
	{
		return $this->db->order_by('urutan', 'ASC')->get($this->table)->result();
	}

	public function get($id)
	{
		return $this->db->select('k.*, u.nama AS wali_nama, g.id AS wali_guru_id,
			(SELECT GROUP_CONCAT(u2.nama ORDER BY u2.nama SEPARATOR \', \')
			   FROM guru g2 JOIN users u2 ON u2.id = g2.user_id
			   WHERE g2.kelas_pendamping_id = k.id) AS pendamping_nama', FALSE)
			->from($this->table . ' k')
			->join('guru g', 'g.kelas_id = k.id', 'left')
			->join('users u', 'u.id = g.user_id', 'left')
			->where('k.id', (int) $id)
			->get()->row();
	}

	/** Semua kelas + jumlah anak aktif + wali kelas + daftar guru pendamping (utk halaman admin) */
	public function with_jml_anak()
	{
		return $this->db->select("k.*,
			u.nama AS wali_nama,
			g.id AS wali_guru_id,
			(SELECT GROUP_CONCAT(u2.nama ORDER BY u2.nama SEPARATOR ', ')
			   FROM guru g2 JOIN users u2 ON u2.id = g2.user_id
			   WHERE g2.kelas_pendamping_id = k.id) AS pendamping_nama,
			(SELECT COUNT(*) FROM anak a WHERE a.kelas_id = k.id AND a.status = 'aktif') AS jml_anak", FALSE)
			->from($this->table . ' k')
			->join('guru g', 'g.kelas_id = k.id', 'left')
			->join('users u', 'u.id = g.user_id', 'left')
			->order_by('k.urutan', 'ASC')->get()->result();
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

	/** Kelas masih dipakai anak, wali kelas, atau guru pendamping? */
	public function dipakai($id)
	{
		$id = (int) $id;
		if ((int) $this->db->where('kelas_id', $id)->count_all_results('anak') > 0) return TRUE;
		if ((int) $this->db->where('kelas_id', $id)->count_all_results('guru') > 0) return TRUE;
		return (int) $this->db->where('kelas_pendamping_id', $id)->count_all_results('guru') > 0;
	}
}
