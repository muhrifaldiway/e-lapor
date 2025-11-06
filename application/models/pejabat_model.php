<?php

class Pejabat_model extends CI_Model {
	
	public function getAllPejabat()
	{
				
			return $this->db->get('pejabat')->result_array();
	}

	public function tambahDataPejabat()
	{
		$data = [

			"nama" => $this->input->post('nama', true),
			"alamat" => $this->input->post('alamat', true),
			"tanggal" => $this->input->post('tanggal', true),
			"foto" => $this->input->post('foto'),
			"jabatan" => $this->input->post('jabatan', true),
			"suku" => $this->input->post('suku', true),
            "kesatuan" => $this->input->post('kesatuan', true),
            "agama" => $this->input->post('agama'),
		];

		$this->db->insert('pejabat', $data);

	}

	public function hapusDataPejabat($id)
	{
		$this->db->where('id',$id);
		$this->db->delete('pejabat');
	}

	public function getPejabatById($id)
	{
		$this->db->where('id',$id);
		return $this->db->get('pejabat')->result_array();
		
	}

	public function ubahDataPejabat()
	{
		$data = [

			
			"nama" => $this->input->post('nama', true),
			"alamat" => $this->input->post('alamat', true),
			"tanggal" => $this->input->post('tanggal', true),
			"foto" => $this->input->post('foto', true),
			"jabatan" => $this->input->post('jabatan', true),
			"suku" => $this->input->post('suku', true),
            "kesatuan" => $this->input->post('kesatuan', true),
            "agama" => $this->input->post('agama')
			
		];

		$this->db->where('id', $this->input->post('id'));
		$this->db->update('pejabat', $data);

	}
}
    