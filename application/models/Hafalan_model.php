<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hafalan_model extends CI_Model {

	protected $table = 'hafalan';

	/** Semua hafalan seorang anak */
	public function of_anak($anak_id, $kategori = NULL)
	{
		$this->db->where('anak_id', (int) $anak_id);
		if ($kategori) $this->db->where('kategori', $kategori);
		return $this->db->order_by('kategori', 'ASC')
			->order_by('status', 'ASC')
			->order_by('judul', 'ASC')
			->get($this->table)->result();
	}

	/** Hafalan yang belum lancar seorang anak (utk murojaah di rumah) */
	public function belum_lancar($anak_id)
	{
		return $this->db->where('anak_id', (int) $anak_id)
			->where_in('status', array('proses', 'belum_lancar'))
			->order_by('status', 'DESC')->order_by('judul', 'ASC')
			->get($this->table)->result();
	}

	/** Satu baris hafalan beserta info anak & kelasnya */
	public function get($id)
	{
		return $this->db->select('h.*, a.kelas_id, a.ortu_user_id, a.nama AS anak_nama')
			->from($this->table . ' h')
			->join('anak a', 'a.id = h.anak_id')
			->where('h.id', (int) $id)
			->get()->row();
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

	/** Jumlah hafalan seorang anak (status opsional) */
	public function jumlah($anak_id, $status = NULL)
	{
		$this->db->where('anak_id', (int) $anak_id);
		if ($status) $this->db->where('status', $status);
		return (int) $this->db->count_all_results($this->table);
	}

	/** Jumlah hafalan berstatus lancar seorang anak */
	public function jumlah_lancar($anak_id)
	{
		return $this->jumlah($anak_id, 'lancar');
	}
}
