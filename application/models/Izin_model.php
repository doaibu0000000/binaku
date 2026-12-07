<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Izin_model: pemberitahuan izin/sakit anak oleh Orang Tua.
 * Pemberitahuan langsung masuk ke Wali Kelas dan otomatis tercatat ke absensi_anak
 * tanpa perlu konfirmasi setujui/tolak dari guru.
 */
class Izin_model extends CI_Model {

	protected $table = 'pengajuan_izin';

	public function get($id)
	{
		return $this->db->select('i.*, a.nama AS anak_nama, a.kelas_id, k.nama AS kelas_nama, u.nama AS ortu_nama')
			->from($this->table . ' i')
			->join('anak a', 'a.id = i.anak_id')
			->join('kelas k', 'k.id = a.kelas_id')
			->join('users u', 'u.id = i.ortu_user_id')
			->where('i.id', (int) $id)
			->get()->row();
	}

	/** Pengajuan izin seorang anak (untuk Orang Tua) */
	public function of_anak($anak_id, $limit = 40)
	{
		return $this->db->select('i.*, up.nama AS diproses_nama')
			->from($this->table . ' i')
			->join('users up', 'up.id = i.diproses_user_id', 'left')
			->where('i.anak_id', (int) $anak_id)
			->order_by('i.tanggal', 'DESC')->order_by('i.id', 'DESC')
			->limit((int) $limit)
			->get()->result();
	}

	/** Daftar pemberitahuan izin untuk satu kelas wali (opsional filter status & jenis) */
	public function of_kelas($kelas_id, $status = NULL, $limit = 60, $jenis = NULL)
	{
		$this->db->select('i.*, a.nama AS anak_nama, a.nik AS anak_nik, u.nama AS ortu_nama, u.no_hp AS ortu_hp, up.nama AS diproses_nama')
			->from($this->table . ' i')
			->join('anak a', 'a.id = i.anak_id')
			->join('users u', 'u.id = i.ortu_user_id')
			->join('users up', 'up.id = i.diproses_user_id', 'left')
			->where('a.kelas_id', (int) $kelas_id);
		if ($status) $this->db->where('i.status', $status);
		if ($jenis && in_array($jenis, array('sakit', 'izin'), TRUE)) $this->db->where('i.jenis', $jenis);
		return $this->db->order_by('i.tanggal', 'DESC')
			->order_by('i.id', 'DESC')
			->limit((int) $limit)
			->get()->result();
	}

	/** Daftar izin pada tanggal tertentu di kelas wali */
	public function pada_tanggal_kelas($kelas_id, $tanggal)
	{
		if ( ! $kelas_id) return array();
		return $this->db->select('i.*, a.nama AS anak_nama, u.nama AS ortu_nama')
			->from($this->table . ' i')
			->join('anak a', 'a.id = i.anak_id')
			->join('users u', 'u.id = i.ortu_user_id')
			->where('a.kelas_id', (int) $kelas_id)
			->where('i.tanggal', $tanggal)
			->order_by('i.id', 'DESC')
			->get()->result();
	}

	/** Jumlah pemberitahuan izin masuk pada tanggal tertentu di kelas wali */
	public function jumlah_tanggal_kelas($kelas_id, $tanggal)
	{
		if ( ! $kelas_id) return 0;
		return (int) $this->db->from($this->table . ' i')
			->join('anak a', 'a.id = i.anak_id')
			->where('a.kelas_id', (int) $kelas_id)
			->where('i.tanggal', $tanggal)
			->count_all_results();
	}

	/** Jumlah pengajuan menunggu konfirmasi pada kelas wali */
	public function jumlah_menunggu_kelas($kelas_id)
	{
		if ( ! $kelas_id) return 0;
		return (int) $this->db->from($this->table . ' i')
			->join('anak a', 'a.id = i.anak_id')
			->where('a.kelas_id', (int) $kelas_id)
			->where('i.status', 'menunggu')
			->count_all_results();
	}

	/** Cek apakah sudah ada pengajuan untuk anak & tanggal tertentu */
	public function pada($anak_id, $tanggal)
	{
		return $this->db->where('anak_id', (int) $anak_id)
			->where('tanggal', $tanggal)
			->get($this->table)->row();
	}

	public function simpan_ortu($data, $izinkan_ubah = TRUE)
	{
		$now = date('Y-m-d H:i:s');
		$ada = $this->pada($data['anak_id'], $data['tanggal']);
		if ($ada)
		{
			if ( ! $izinkan_ubah) return FALSE;
			return $this->db->where('id', $ada->id)->update($this->table, array(
				'jenis'            => $data['jenis'],
				'alasan'           => $data['alasan'],
				'status'           => 'disetujui',
				'catatan_guru'     => NULL,
				'diproses_user_id' => NULL,
				'diproses_at'      => $now,
			));
		}
		$data['status'] = 'disetujui';
		$data['diproses_at'] = $now;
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

	public function proses_guru($id, $status, $catatan_guru, $guru_user_id)
	{
		return $this->db->where('id', (int) $id)->update($this->table, array(
			'status'           => $status,
			'catatan_guru'     => $catatan_guru !== '' ? $catatan_guru : NULL,
			'diproses_user_id' => (int) $guru_user_id,
			'diproses_at'      => date('Y-m-d H:i:s'),
		));
	}

	public function delete($id)
	{
		return $this->db->delete($this->table, array('id' => (int) $id));
	}
}
