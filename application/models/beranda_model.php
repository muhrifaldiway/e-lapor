<?php

class beranda_model extends CI_Model {
	
	public function getAllBeranda()
	{
				
			return $this->db->get('laporan')->result_array();
	}

	public function tambahDataLapor()
	{
		$data = [
			
			"no_mesin" => $this->input->post('no_mesin', true),
			"no_rangka" => $this->input->post('no_rangka', true),
			"merek" => $this->input->post('merek', true),
			"warna" => $this->input->post('warna', true),
			"foto" => $this->input->post('foto'),
			"tahun" => $this->input->post('tahun', true),
			
		];

		$this->db->insert('laporan', $data);

	}

	public function hapusDataLapor($id)
	{
		$this->db->where('id',$id);
		$this->db->delete('laporan');
	}

	public function getLaporById($id)
	{
		$this->db->where('id',$id);
		return $this->db->get('laporan')->result_array();
		
	}

	public function ubahDataLapor()
	{
		$data = [

			"no_mesin" => $this->input->post('no_mesin', true),
			"no_rangka" => $this->input->post('no_rangka', true),
			"merek" => $this->input->post('merek', true),
			"warna" => $this->input->post('warna'),
			"foto" => $this->input->post('foto'),
			"tahun" => $this->input->post('tahun', true),
			
			
		];

		$this->db->where('id', $this->input->post('id'));
		$this->db->update('laporan', $data);

	}

	public function get($batas=NULL,$offset=NULL,$cari=NULL)
	{
		if ($batas != NULL) {
			$this->db->limit($batas,$offset);
		}
		if ($cari != NULL) {
			$this->db->or_like($cari);
		}
		$this->db->from('laporan');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function jumlah_row($search)
	{
		$this->db->or_like($search);
		$query = $this->db->get('laporan');

		return $query->num_rows();
	}

	public function getAllBerita()
	{
				
			return $this->db->get('berita')->result_array();
	}

	
	public function getBeritaById($id)
	{
		$this->db->where('id',$id);
		return $this->db->get('berita')->result_array();
		
	}

	public function get1()
	{
		
		return $this->db->get('berita',3,6)->result_array();

	}

	public function get_d1($id)
	{
		$this->db->where('id',$id);
		return $this->db->get('berita',3,6)->result_array();
		
	}

	public function detail1()
	{
		
		return $this->db->get('berita',4,1)->result_array();

	}

	public function Gallery()
	{
		
		return $this->db->get('berita',10,0)->result_array();

	}
}

    