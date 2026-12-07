<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Dokumentasi_model: foto kegiatan kelas untuk galeri wali kelas & orang tua */
class Dokumentasi_model extends CI_Model {

	protected $table = 'dokumentasi';

	/** Galeri terbaru (opsional difilter per kelas wali; untuk orang tua menampilkan kelas anak + kegiatan umum NULL) */
	public function all($limit = 60, $kelas_id = NULL, $sertakan_umum = FALSE)
	{
		$this->db->select('d.*, u.nama AS guru_nama, k.nama AS kelas_nama')
			->from($this->table . ' d')
			->join('users u', 'u.id = d.guru_user_id', 'left')
			->join('kelas k', 'k.id = d.kelas_id', 'left');
		if ($kelas_id)
		{
			if ($sertakan_umum)
			{
				$this->db->group_start()
					->where('d.kelas_id', (int) $kelas_id)
					->or_where('d.kelas_id IS NULL', NULL, FALSE)
				->group_end();
			}
			else
			{
				$this->db->where('d.kelas_id', (int) $kelas_id);
			}
		}
		elseif ($sertakan_umum)
		{
			$this->db->where('d.kelas_id IS NULL', NULL, FALSE);
		}
		return $this->db->order_by('d.tanggal', 'DESC')->order_by('d.id', 'DESC')
			->limit((int) $limit)
			->get()->result();
	}

	public function get($id)
	{
		return $this->db->where('id', (int) $id)->get($this->table)->row();
	}

	public function create($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function delete($id)
	{
		return $this->db->delete($this->table, array('id' => (int) $id));
	}

	public function jumlah($kelas_id = NULL)
	{
		if ($kelas_id) $this->db->where('kelas_id', (int) $kelas_id);
		return (int) $this->db->count_all_results($this->table);
	}
}
