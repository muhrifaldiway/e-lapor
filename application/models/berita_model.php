<?php

class berita_model extends CI_Model {
	
	public function getAllBerita()
	{
				
			return $this->db->get('berita')->result_array();
	}

	public function tambahDataberita()
	{
		$data = [

			"JUDUL" => $this->input->post('judul', true),
			"GAMBAR" => $this->input->post('gambar', true),
			"ALAMAT" => $this->input->post('alamat', true),
			"TANGGAL" => $this->input->post('tanggal', true),
			"ISI" => $this->input->post('isi', true),
			
		];

		$this->db->insert('berita', $data);

	}

	public function hapusDataBerita($id)
	{
		$this->db->where('id',$id);
		$this->db->delete('berita');
	}

	public function getBeritaById($id)
	{
		$this->db->where('id',$id);
		return $this->db->get('berita')->result_array();
		
	}

	public function ubahDataBerita()
	{
		$data = [

			
			"JUDUL" => $this->input->post('judul', true),
			"GAMBAR" => $this->input->post('gambar', true),
			"ALAMAT" => $this->input->post('alamat', true),
			"TANGGAL" => $this->input->post('tanggal', true),
			"ISI" => $this->input->post('isi', true),
			
		];

		$this->db->where('id', $this->input->post('id'));
		$this->db->update('berita', $data);

	}

	public function detail1()
	{
		
		return $this->db->get('berita',4,1)->result_array();

	}

	public function Gallery()
	{
		
		return $this->db->get('berita',10,0)->result_array();

	}

	public function get()
	{
		
		return $this->db->get('berita',3,6)->result_array();

	}

	
	
}

    