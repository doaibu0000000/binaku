<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sekolah_model extends CI_Model {

	/** Ambil satu info sekolah */
	public function info($kunci)
	{
		$row = $this->db->where('kunci', $kunci)->get('info_sekolah')->row();
		return $row ? $row->nilai : '';
	}

	/** Semua info sekolah sebagai array kunci => nilai */
	public function info_all()
	{
		$out = array();
		foreach ($this->db->get('info_sekolah')->result() as $r) $out[$r->kunci] = $r->nilai;
		return $out;
	}

	/** Simpan (upsert) satu info */
	public function set_info($kunci, $nilai)
	{
		$ada = $this->db->where('kunci', $kunci)->get('info_sekolah')->row();
		if ($ada)
		{
			return $this->db->where('kunci', $kunci)->update('info_sekolah', array('nilai' => $nilai));
		}
		return $this->db->insert('info_sekolah', array('kunci' => $kunci, 'nilai' => $nilai));
	}

	/** Kegiatan/pengumuman sekolah terbaru (opsional filter sasaran audiens: 'orangtua' | 'guru') */
	public function kegiatan($limit = 10, $untuk_role = NULL)
	{
		if ($untuk_role === 'orangtua')
		{
			$this->db->where_in('sasaran', array('semua', 'orangtua'));
		}
		elseif ($untuk_role === 'guru')
		{
			$this->db->where_in('sasaran', array('semua', 'guru'));
		}
		return $this->db->order_by('tanggal', 'DESC')->order_by('id', 'DESC')
			->limit((int) $limit)->get('kegiatan_sekolah')->result();
	}

	/** Semua kegiatan sekolah (utk admin, opsional filter kategori) */
	public function kegiatan_semua($kategori = NULL)
	{
		if ($kategori) $this->db->where('kategori', $kategori);
		return $this->db->order_by('tanggal', 'DESC')->order_by('id', 'DESC')
			->get('kegiatan_sekolah')->result();
	}

	/** Satu kegiatan sekolah */
	public function kegiatan_get($id)
	{
		return $this->db->where('id', (int) $id)->get('kegiatan_sekolah')->row();
	}

	public function kegiatan_simpan($data)
	{
		if ( ! empty($data['id']))
		{
			return $this->db->where('id', (int) $data['id'])->update('kegiatan_sekolah', $data);
		}
		unset($data['id']);
		return $this->db->insert('kegiatan_sekolah', $data);
	}

	public function kegiatan_hapus($id)
	{
		return $this->db->delete('kegiatan_sekolah', array('id' => (int) $id));
	}
}
