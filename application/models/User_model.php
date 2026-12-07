<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	protected $table = 'users';

	public function cek_email($email)
	{
		return $this->db->where('email', $email)->get($this->table)->row();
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

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update($this->table, $data);
	}

	public function delete($id)
	{
		return $this->db->delete($this->table, array('id' => (int) $id));
	}

	/** Email sudah dipakai user lain? */
	public function email_terpakai($email, $kecuali_id = NULL)
	{
		$this->db->where('email', $email);
		if ($kecuali_id) $this->db->where('id !=', (int) $kecuali_id);
		return $this->db->count_all_results($this->table) > 0;
	}

	/** Daftar akun sesuai peran */
	public function of_role($role)
	{
		return $this->db->where('role', $role)
			->order_by('nama', 'ASC')->get($this->table)->result();
	}

	/** Daftar akun orang tua beserta jumlah & daftar anak yang ditautkan (khusus Admin) */
	public function daftar_orangtua($q = NULL)
	{
		$this->db->select("u.*,
			(SELECT COUNT(*) FROM anak a2 WHERE a2.ortu_user_id = u.id AND a2.status = 'aktif') AS jml_anak,
			(SELECT GROUP_CONCAT(CONCAT(a3.nama, ' (', k3.nama, ')') ORDER BY a3.nama SEPARATOR ', ')
			   FROM anak a3 JOIN kelas k3 ON k3.id = a3.kelas_id
			   WHERE a3.ortu_user_id = u.id AND a3.status = 'aktif') AS daftar_anak", FALSE)
			->from($this->table . ' u')
			->where('u.role', 'orangtua');
		if ($q)
		{
			$this->db->distinct()
				->join('anak a', "a.ortu_user_id = u.id AND a.status = 'aktif'", 'left')
				->group_start()
					->like('u.nama', $q)
					->or_like('u.email', $q)
					->or_like('u.no_hp', $q)
					->or_like('a.nama', $q)
				->group_end();
		}
		return $this->db->order_by('u.nama', 'ASC')->get()->result();
	}

	/** Jumlah akun sesuai peran */
	public function jumlah_role($role, $aktif = NULL)
	{
		$this->db->where('role', $role);
		if ($aktif !== NULL) $this->db->where('aktif', (int) $aktif);
		return (int) $this->db->count_all_results($this->table);
	}

	/** Verifikasi login: kembalikan baris user bila email+password cocok & aktif */
	public function login($email, $password)
	{
		$user = $this->cek_email($email);
		if ($user && $user->aktif == 1 && password_verify($password, $user->password))
		{
			return $user;
		}
		return NULL;
	}

	/** Sudah pernah ada akun orang tua yang menautkan anak ini? */
	public function ortu_anak_terpakai($anak_id)
	{
		return $this->db->select('u.id, u.nama, u.email')
			->from('anak a')
			->join('users u', 'u.id = a.ortu_user_id')
			->where('a.id', (int) $anak_id)
			->get()->row();
	}
}
