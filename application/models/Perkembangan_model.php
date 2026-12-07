<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Perkembangan_model: catatan perkembangan anak 6 aspek PAUD/TKQ.
 * Diinput oleh Wali Kelas, dilihat oleh Orang Tua.
 */
class Perkembangan_model extends CI_Model {

	protected $table = 'perkembangan';

	/** Riwayat perkembangan seorang anak (opsional filter aspek) */
	public function of_anak($anak_id, $limit = 100, $aspek = NULL)
	{
		$this->db->select('p.*, u.nama AS guru_nama')
			->from($this->table . ' p')
			->join('users u', 'u.id = p.guru_user_id', 'left')
			->where('p.anak_id', (int) $anak_id);
		if ($aspek) $this->db->where('p.aspek', $aspek);
		return $this->db->order_by('p.tanggal', 'DESC')->order_by('p.id', 'DESC')
			->limit((int) $limit)
			->get()->result();
	}

	/** Satu catatan beserta kelas anak */
	public function get($id)
	{
		return $this->db->select('p.*, a.kelas_id, a.nama AS anak_nama')
			->from($this->table . ' p')
			->join('anak a', 'a.id = p.anak_id')
			->where('p.id', (int) $id)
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

	/**
	 * Ambil isian penilaian seluruh murid di satu kelas pada tanggal tertentu
	 * untuk pre-fill form input bintang massal.
	 */
	public function harian_kelas($kelas_id, $tanggal)
	{
		if ( ! $kelas_id) return array();
		$rows = $this->db->select('p.id, p.anak_id, p.aspek, p.bintang, p.catatan')
			->from($this->table . ' p')
			->join('anak a', 'a.id = p.anak_id')
			->where('a.kelas_id', (int) $kelas_id)
			->where('p.tanggal', $tanggal)
			->order_by('p.id', 'ASC')
			->get()->result();

		$out = array();
		foreach ($rows as $r)
		{
			$aid = (int) $r->anak_id;
			if ( ! isset($out[$aid]))
			{
				$out[$aid] = array('bintang' => array(), 'catatan' => '');
			}
			$out[$aid]['bintang'][$r->aspek] = (int) $r->bintang;
			if ($out[$aid]['catatan'] === '' && ! empty($r->catatan))
			{
				$out[$aid]['catatan'] = (string) $r->catatan;
			}
		}
		return $out;
	}

	/** Simpan atau perbarui penilaian satu aspek anak pada tanggal tertentu */
	public function simpan_harian_aspek($anak_id, $tanggal, $aspek, $bintang, $catatan, $guru_user_id)
	{
		$ada = $this->db->where('anak_id', (int) $anak_id)
			->where('tanggal', $tanggal)
			->where('aspek', $aspek)
			->order_by('id', 'DESC')
			->limit(1)
			->get($this->table)->row();

		if ($ada)
		{
			return $this->db->where('id', $ada->id)->update($this->table, array(
				'bintang'      => (int) $bintang,
				'catatan'      => $catatan !== '' ? $catatan : NULL,
				'guru_user_id' => (int) $guru_user_id,
			));
		}

		return $this->create(array(
			'anak_id'          => (int) $anak_id,
			'tanggal'          => $tanggal,
			'aspek'            => $aspek,
			'kegiatan'         => 'Observasi Harian',
			'fokus'            => 'fokus',
			'bintang'          => (int) $bintang,
			'perlu_diperbaiki' => NULL,
			'catatan'          => $catatan !== '' ? $catatan : NULL,
			'guru_user_id'     => (int) $guru_user_id,
		));
	}

	/** Hapus penilaian satu aspek anak pada tanggal tertentu */
	public function hapus_harian_aspek($anak_id, $tanggal, $aspek)
	{
		return $this->db->where('anak_id', (int) $anak_id)
			->where('tanggal', $tanggal)
			->where('aspek', $aspek)
			->delete($this->table);
	}

	/** Data grafik perkembangan mingguan per aspek (N minggu terakhir sampai $sampai_tanggal) */
	public function grafik_mingguan($anak_id, $jumlah_minggu = 8, $sampai_tanggal = NULL)
	{
		$aspek_keys = array_keys(aspek_opsi());
		$akhir_ts = ($sampai_tanggal && ($tmp_ts = strtotime((string) $sampai_tanggal)) !== FALSE) ? $tmp_ts : strtotime(date('Y-m-d'));
		$dow = (int) date('N', $akhir_ts); // 1 = Senin .. 7 = Minggu
		$akhir_senin_ts = strtotime('-' . ($dow - 1) . ' days', $akhir_ts);
		$awal_senin_ts = strtotime('-' . ($jumlah_minggu - 1) . ' weeks', $akhir_senin_ts);
		$akhir_minggu_ts = strtotime('+6 days', $akhir_senin_ts);

		$rows = $this->db->select('tanggal, aspek, bintang')
			->where('anak_id', (int) $anak_id)
			->where('tanggal >=', date('Y-m-d', $awal_senin_ts))
			->where('tanggal <=', date('Y-m-d', $akhir_minggu_ts))
			->order_by('tanggal', 'ASC')
			->get($this->table)->result();

		$agg = array();
		foreach ($rows as $r)
		{
			$ts = strtotime($r->tanggal);
			if ($ts === FALSE) continue;
			$d = (int) date('N', $ts);
			$wk = date('Y-m-d', strtotime('-' . ($d - 1) . ' days', $ts));
			if ( ! isset($agg[$wk]))
			{
				$agg[$wk] = array('sum' => array(), 'cnt' => array(), 'all_sum' => 0, 'all_cnt' => 0);
			}
			$asp = $r->aspek;
			$agg[$wk]['sum'][$asp] = ($agg[$wk]['sum'][$asp] ?? 0) + (int) $r->bintang;
			$agg[$wk]['cnt'][$asp] = ($agg[$wk]['cnt'][$asp] ?? 0) + 1;
			$agg[$wk]['all_sum'] += (int) $r->bintang;
			$agg[$wk]['all_cnt'] += 1;
		}

		$out = array();
		for ($i = $jumlah_minggu - 1; $i >= 0; $i--)
		{
			$senin_ts = strtotime("-{$i} weeks", $akhir_senin_ts);
			$minggu_ts = strtotime('+6 days', $senin_ts);
			$k = date('Y-m-d', $senin_ts);
			$b = isset($agg[$k]) ? $agg[$k] : NULL;
			$aspek_vals = array();
			$jml_vals = array();
			foreach ($aspek_keys as $ak)
			{
				$cnt = $b && isset($b['cnt'][$ak]) ? $b['cnt'][$ak] : 0;
				$jml_vals[$ak] = $cnt;
				$aspek_vals[$ak] = $cnt > 0 ? round($b['sum'][$ak] / $cnt, 1) : NULL;
			}
			$total_obs = $b ? $b['all_cnt'] : 0;
			$out[] = array(
				'key'       => $k,
				'label'     => tgl_pendek($k),
				'rentang'   => tgl_pendek($k) . ' – ' . tgl_tahun(date('Y-m-d', $minggu_ts)),
				'aspek'     => $aspek_vals,
				'jml'       => $jml_vals,
				'rata'      => $total_obs > 0 ? round($b['all_sum'] / $total_obs, 1) : NULL,
				'total_obs' => $total_obs,
			);
		}
		return $out;
	}

	/** Data grafik perkembangan bulanan per aspek (N bulan terakhir sampai $sampai_bulan) */
	public function grafik_bulanan($anak_id, $jumlah_bulan = 6, $sampai_bulan = NULL)
	{
		$aspek_keys = array_keys(aspek_opsi());
		$akhir_ym = $sampai_bulan ? valid_bulan($sampai_bulan) : date('Y-m');
		$akhir_ts = strtotime($akhir_ym . '-01');
		$awal_ts = strtotime('-' . ($jumlah_bulan - 1) . ' months', $akhir_ts);
		$awal_tgl = date('Y-m-01', $awal_ts);
		$akhir_tgl = date('Y-m-t', $akhir_ts);

		$rows = $this->db->select('tanggal, aspek, bintang')
			->where('anak_id', (int) $anak_id)
			->where('tanggal >=', $awal_tgl)
			->where('tanggal <=', $akhir_tgl)
			->order_by('tanggal', 'ASC')
			->get($this->table)->result();

		$agg = array();
		foreach ($rows as $r)
		{
			$ym = substr((string) $r->tanggal, 0, 7);
			if ( ! isset($agg[$ym]))
			{
				$agg[$ym] = array('sum' => array(), 'cnt' => array(), 'all_sum' => 0, 'all_cnt' => 0);
			}
			$asp = $r->aspek;
			$agg[$ym]['sum'][$asp] = ($agg[$ym]['sum'][$asp] ?? 0) + (int) $r->bintang;
			$agg[$ym]['cnt'][$asp] = ($agg[$ym]['cnt'][$asp] ?? 0) + 1;
			$agg[$ym]['all_sum'] += (int) $r->bintang;
			$agg[$ym]['all_cnt'] += 1;
		}

		$bulan_singkat = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
		$out = array();
		for ($i = $jumlah_bulan - 1; $i >= 0; $i--)
		{
			$m_ts = strtotime("-{$i} months", $akhir_ts);
			$ym = date('Y-m', $m_ts);
			$b = isset($agg[$ym]) ? $agg[$ym] : NULL;
			$aspek_vals = array();
			$jml_vals = array();
			foreach ($aspek_keys as $ak)
			{
				$cnt = $b && isset($b['cnt'][$ak]) ? $b['cnt'][$ak] : 0;
				$jml_vals[$ak] = $cnt;
				$aspek_vals[$ak] = $cnt > 0 ? round($b['sum'][$ak] / $cnt, 1) : NULL;
			}
			$total_obs = $b ? $b['all_cnt'] : 0;
			$out[] = array(
				'key'       => $ym,
				'label'     => $bulan_singkat[(int) date('n', $m_ts)],
				'rentang'   => bulan_id($ym),
				'aspek'     => $aspek_vals,
				'jml'       => $jml_vals,
				'rata'      => $total_obs > 0 ? round($b['all_sum'] / $total_obs, 1) : NULL,
				'total_obs' => $total_obs,
			);
		}
		return $out;
	}

	/** Perkembangan terbaru (opsional difilter khusus kelas wali) */
	public function latest($limit = 6, $kelas_id = NULL)
	{
		$this->db->select('p.*, a.nama AS anak_nama, k.nama AS kelas_nama, u.nama AS guru_nama')
			->from($this->table . ' p')
			->join('anak a', 'a.id = p.anak_id')
			->join('kelas k', 'k.id = a.kelas_id', 'left')
			->join('users u', 'u.id = p.guru_user_id', 'left');
		if ($kelas_id) $this->db->where('a.kelas_id', (int) $kelas_id);
		return $this->db->order_by('p.tanggal', 'DESC')->order_by('p.id', 'DESC')
			->limit((int) $limit)
			->get()->result();
	}

	/** Normalisasi argumen bulan YYYY-MM menjadi rentang awal-akhir bulan */
	protected function _rentang($mulai = NULL, $sampai = NULL)
	{
		if ($sampai === NULL && $mulai && ($ym = valid_bulan($mulai, FALSE)))
		{
			$sampai = date('Y-m-t', strtotime($ym . '-01'));
			$mulai = $ym . '-01';
		}
		return array($mulai, $sampai);
	}

	/** Rata-rata bintang per aspek seorang anak (untuk Rapor Semester & Orang Tua) */
	public function ringkasan_aspek($anak_id, $mulai = NULL, $sampai = NULL)
	{
		list($mulai, $sampai) = $this->_rentang($mulai, $sampai);
		$this->db->select('aspek, COUNT(*) AS jml, ROUND(AVG(bintang), 1) AS rata', FALSE)
			->where('anak_id', (int) $anak_id);
		if ($mulai) $this->db->where('tanggal >=', $mulai);
		if ($sampai) $this->db->where('tanggal <=', $sampai);
		$rows = $this->db->group_by('aspek')->get($this->table)->result();
		$out = array();
		foreach (aspek_opsi() as $kode => $lbl)
		{
			$out[$kode] = array('label' => $lbl, 'jml' => 0, 'jumlah' => 0, 'rata' => NULL, 'terakhir' => NULL);
		}
		foreach ($rows as $r)
		{
			if (isset($out[$r->aspek]))
			{
				$out[$r->aspek]['jml'] = (int) $r->jml;
				$out[$r->aspek]['jumlah'] = (int) $r->jml;
				$out[$r->aspek]['rata'] = $r->rata !== NULL ? (float) $r->rata : NULL;
			}
		}
		// Ambil catatan terakhir per aspek untuk narasi rapor
		foreach (array_keys($out) as $kode)
		{
			$this->db->where('anak_id', (int) $anak_id)->where('aspek', $kode);
			if ($mulai) $this->db->where('tanggal >=', $mulai);
			if ($sampai) $this->db->where('tanggal <=', $sampai);
			$last = $this->db->order_by('tanggal', 'DESC')->order_by('id', 'DESC')->limit(1)->get($this->table)->row();
			if ($last) $out[$kode]['terakhir'] = $last;
		}
		return $out;
	}

	/** Rata-rata bintang seorang anak dalam rentang tanggal atau bulan YYYY-MM */
	public function rata_bintang($anak_id, $mulai = NULL, $sampai = NULL)
	{
		list($mulai, $sampai) = $this->_rentang($mulai, $sampai);
		$this->db->select_avg('bintang', 'rata')->where('anak_id', (int) $anak_id);
		if ($mulai) $this->db->where('tanggal >=', $mulai);
		if ($sampai) $this->db->where('tanggal <=', $sampai);
		$row = $this->db->get($this->table)->row();
		return $row && $row->rata !== NULL ? round((float) $row->rata, 1) : NULL;
	}

	/** Jumlah catatan seorang anak dalam rentang tanggal atau bulan YYYY-MM */
	public function jumlah($anak_id, $mulai = NULL, $sampai = NULL)
	{
		list($mulai, $sampai) = $this->_rentang($mulai, $sampai);
		$this->db->where('anak_id', (int) $anak_id);
		if ($mulai) $this->db->where('tanggal >=', $mulai);
		if ($sampai) $this->db->where('tanggal <=', $sampai);
		return (int) $this->db->count_all_results($this->table);
	}

	/** Alias jumlah() untuk pemanggilan dari panel Admin */
	public function jumlah_anak($anak_id, $mulai = NULL, $sampai = NULL)
	{
		return $this->jumlah($anak_id, $mulai, $sampai);
	}

	/** Jumlah catatan perkembangan seluruh murid di suatu kelas dalam rentang tanggal/bulan */
	public function jumlah_kelas($kelas_id, $mulai = NULL, $sampai = NULL)
	{
		if ( ! $kelas_id) return 0;
		list($mulai, $sampai) = $this->_rentang($mulai, $sampai);
		$this->db->from($this->table . ' p')
			->join('anak a', 'a.id = p.anak_id')
			->where('a.kelas_id', (int) $kelas_id);
		if ($mulai) $this->db->where('p.tanggal >=', $mulai);
		if ($sampai) $this->db->where('p.tanggal <=', $sampai);
		return (int) $this->db->count_all_results();
	}

	/** Ringkasan observasi seluruh murid di satu kelas: total catatan & rata-rata bintang */
	public function ringkasan_kelas($kelas_id)
	{
		if ( ! $kelas_id) return array('total' => 0, 'rata' => NULL);
		$row = $this->db->select('COUNT(*) AS total, ROUND(AVG(p.bintang), 1) AS rata', FALSE)
			->from($this->table . ' p')
			->join('anak a', 'a.id = p.anak_id')
			->where('a.kelas_id', (int) $kelas_id)
			->get()->row();
		return array(
			'total' => $row ? (int) $row->total : 0,
			'rata'  => ($row && $row->rata !== NULL) ? (float) $row->rata : NULL,
		);
	}
}
