<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class admin2 extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		
        $this->load->model('Berita_model');

		$this->load->model('beranda_model');
		
		$this->load->library("form_validation"); 

		$this->load->model('Pejabat_model');
	}
    
	public function index()
	{
		$admin['title'] = 'Admin';
		//$admin['user'] = $this->db->get_where('user', ['email' => 
		//$this->session->userdata('email')])->row_array();

		//$data['pasien'] = $this->Pasien_model->getAllPasien();

		$this->load->view('templates/admin/header_admin', $admin);
		$this->load->view('templates/admin/side_bar_admin', $admin);
		$this->load->view('templates/admin/top_bar_admin', $admin);

		$this->load->view('admin2/index');
		
		$this->load->view('templates/admin/footer_admin', $admin);
	}
    
	public function berita()
	{
		$admin['title'] = 'Admin';
		//$admin['user'] = $this->db->get_where('user', ['email' => 
		//$this->session->userdata('email')])->row_array();

		$data['berita'] = $this->Berita_model->getAllBerita();

		$this->load->view('templates/admin/header_admin', $admin);
		$this->load->view('templates/admin/side_bar_admin', $admin);
		$this->load->view('templates/admin/top_bar_admin', $admin);

		$this->load->view('admin2/berita/index',$data);
		
		$this->load->view('templates/admin/footer_admin', $admin);
	}

public function tambah()
	{
		$admin['title'] = 'tambah data Berita';

		$data['berita'] = $this->Berita_model->getAllBerita();


		$admin['user'] = $this->db->get_where('user', ['email' => 
		$this->session->userdata('email')])->row_array();
	
		$this->form_validation->set_rules('judul','judul','required');
		$this->form_validation->set_rules('gambar','gambar','required');
		$this->form_validation->set_rules('tanggal','tanggal','required');
		$this->form_validation->set_rules('isi','isi','required');

		if($this->form_validation->run() == FALSE) {

			$this->load->view('templates/admin/header_admin', $admin);
			$this->load->view('templates/admin/side_bar_admin', $admin);
			$this->load->view('templates/admin/top_bar_admin', $admin);
			
			$this->load->view('admin2/berita/tambah',$data);

			$this->load->view('templates/admin/footer_admin', $admin);
			
	} else {
		$this->Berita_model->tambahDataBerita();
		$this->session->set_flashdata('flash','telah di tambahkan');
		redirect('admin2/Berita');
	}

}

public function detail_berita($id)
{
	$admin['title'] = 'Detail Berita';
	//$admin['user'] = $this->db->get_where('user', ['email' => 
	//$this->session->userdata('email')])->row_array();

	$data['berita'] = $this->Berita_model->getBeritaById($id);
	
	//$data['berita'] = $berita[0];
	var_dump($data);

	$this->load->view('templates/admin/header_admin', $admin);
	$this->load->view('templates/admin/side_bar_admin', $admin);
	$this->load->view('templates/admin/top_bar_admin', $admin);
	
	$this->load->view('admin2/berita/detail', $data);
	
	$this->load->view('templates/admin/footer_admin', $admin);
}

public function ubah_berita($id)
		{
		//echo $id;
		
		$admin['title'] = 'Ubah Berita';
		//$admin['user'] = $this->db->get_where('user', ['email' => 
		//$this->session->userdata('email')])->row_array();

		
		$berita = $this->Berita_model->getBeritaById($id);

		$data['berita'] = $berita[0];

		//$data['dokter'] = $this->Dokter_model->getAllDokter($id);
		

		//$data['jenis_kelamin'] = ['( L ) Laki-Laki','( P ) Perempuan'];

		$this->load->library("form_validation"); 

		$this->form_validation->set_rules('judul','judul','required');

		$this->form_validation->set_rules('alamat','alamat','required');
		
		$this->form_validation->set_rules('isi','isi','required');

		if($this->form_validation->run() == FALSE) {

			$this->load->view('templates/admin/header_admin', $admin);
			$this->load->view('templates/admin/side_bar_admin', $admin);
			$this->load->view('templates/admin/top_bar_admin', $admin);
			
			$this->load->view('admin2/berita/ubah', $data);
			
			$this->load->view('templates/admin/footer_admin', $admin);

	} else {
		$this->Berita_model->ubahDataBerita($id);
		$this->session->set_flashdata('ubah','telah di ubah');
		redirect('Admin2/berita');
	}

}

public function hapus_berita($id)
		{
		
		$this->Berita_model->hapusDataBerita($id);
		$this->session->set_flashdata('hapus','telah di hapus');
		redirect('admin2/Berita');
		
	}

public function Laporan()
	{
		$admin['title'] = 'Admin';
		//$admin['user'] = $this->db->get_where('user', ['email' => 
		//$this->session->userdata('email')])->row_array();

		$data['Laporan'] = $this->beranda_model->getAllBeranda();

		$this->load->view('templates/admin/header_admin', $admin);
		$this->load->view('templates/admin/side_bar_admin', $admin);
		$this->load->view('templates/admin/top_bar_admin', $admin);

		$this->load->view('auth2/beranda2',$data);
		
		$this->load->view('templates/admin/footer_admin', $admin);
	}

	public function tambah_laporan()
	{
		$admin['title'] = 'tambah data Laporan';

		$data['laporan'] = $this->beranda_model->getAllBeranda();


		$admin['user'] = $this->db->get_where('user', ['email' => 
		$this->session->userdata('email')])->row_array();
	
		$this->form_validation->set_rules('no_mesin','no_mesin','required');
		$this->form_validation->set_rules('no_rangka','no_rangka','required');
		$this->form_validation->set_rules('merek','merek','required');
		$this->form_validation->set_rules('warna','warna','required');
		

		if($this->form_validation->run() == FALSE) {

			$this->load->view('templates/admin/header_admin', $admin);
			$this->load->view('templates/admin/side_bar_admin', $admin);
			$this->load->view('templates/admin/top_bar_admin', $admin);
			
			$this->load->view('auth2/tambah',$data);

			$this->load->view('templates/admin/footer_admin', $admin);
			
	} else {
		$this->Beranda_model->tambahDataBeranda();
		$this->session->set_flashdata('flash','telah di tambahkan');
		redirect('admin2/Laporan');
	}

}

public function detail_laporan($id)
{
	$admin['title'] = 'Detail Berita';
	//$admin['user'] = $this->db->get_where('user', ['email' => 
	//$this->session->userdata('email')])->row_array();

	$data['laporan'] = $this->beranda_model->getBerandaById($id);
	
	//$data['berita'] = $berita[0];
		  

	$this->load->view('templates/admin/header_admin', $admin);
	$this->load->view('templates/admin/side_bar_admin', $admin);
	$this->load->view('templates/admin/top_bar_admin', $admin);
	
	$this->load->view('admin2/berita/detail', $data);
	
	$this->load->view('templates/admin/footer_admin', $admin);
}

public function ubah_laporan($id)
		{
		//echo $id;
		
		$admin['title'] = 'Ubah Berita';
		$admin['user'] = $this->db->get_where('user', ['email' => 
		$this->session->userdata('email')])->row_array();

		
		$laporan = $this->beranda_model->getLaporById($id);

		$data['laporan'] = $laporan[0];

		//$data['dokter'] = $this->Dokter_model->getAllDokter($id);
		

		//$data['jenis_kelamin'] = ['( L ) Laki-Laki','( P ) Perempuan'];

		$this->load->library("form_validation"); 

		$this->form_validation->set_rules('no_mesin','no_mesin','required');
		$this->form_validation->set_rules('no_rangka','no_rangka','required');
		$this->form_validation->set_rules('merek','merek','required');
		$this->form_validation->set_rules('warna','warna','required');

		if($this->form_validation->run() == FALSE) {

			$this->load->view('templates/admin/header_admin', $admin);
			$this->load->view('templates/admin/side_bar_admin', $admin);
			$this->load->view('templates/admin/top_bar_admin', $admin);
			
			$this->load->view('auth2/ubah', $data);
			
			$this->load->view('templates/admin/footer_admin', $admin);

	} else {
		$this->beranda_model->ubahDataLapor($id);
		$this->session->set_flashdata('ubah','telah di ubah');
		redirect('Admin2/Laporan');
	}

	}

public function hapus_laporan($id)
		{
		
		$this->beranda_model->hapusDataBeranda($id);
		$this->session->set_flashdata('hapus','telah di hapus');
		redirect('admin2/Laporan');
		
	}


	public function Pejabat()
	{
		$admin['title'] = 'Admin';
		$admin['user'] = $this->db->get_where('user', ['email' => 
		$this->session->userdata('email')])->row_array();

		$data['Pejabat'] = $this->Pejabat_model->getAllPejabat();

		$this->load->view('templates/admin/header_admin', $admin);
		$this->load->view('templates/admin/side_bar_admin', $admin);
		$this->load->view('templates/admin/top_bar_admin', $admin);

		$this->load->view('admin2/pejabat/index',$data);
		
		$this->load->view('templates/admin/footer_admin', $admin);
	}

	public function tambah_pejabat()
	{
		$admin['title'] = 'tambah data Pejabat';

		$data['pejabat'] = $this->Pejabat_model->getAllPejabat();

	var_dump($data);

		$admin['user'] = $this->db->get_where('user', ['email' => 
		$this->session->userdata('email')])->row_array();
	
		$this->form_validation->set_rules('nama','nama','required');
		$this->form_validation->set_rules('alamat','alamat','required');
		$this->form_validation->set_rules('jabatan','jabatan','required');
		$this->form_validation->set_rules('suku','suku','required');
		$this->form_validation->set_rules('kesatuan','kesatuan','required');
		$this->form_validation->set_rules('agama','agama','required');

		if($this->form_validation->run() == FALSE) {

			$this->load->view('templates/admin/header_admin', $admin);
			$this->load->view('templates/admin/side_bar_admin', $admin);
			$this->load->view('templates/admin/top_bar_admin', $admin);
			
			$this->load->view('admin2/pejabat/tambah',$data);

			$this->load->view('templates/admin/footer_admin', $admin);
			
	} else {
		$this->Pejabat_model->tambahDataPejabat();
		$this->session->set_flashdata('flash','telah di tambahkan');
		redirect('admin2/Pejabat');
	}

}

public function detail_pejabat($id)
{
	$admin['title'] = 'Detail Pejabat';
	//$admin['user'] = $this->db->get_where('user', ['email' => 
	//$this->session->userdata('email')])->row_array();

	$data['pejabat'] = $this->Pejabat_model->getPejabatById($id);
	
	//$data['berita'] = $berita[0];
		  

	$this->load->view('templates/admin/header_admin', $admin);
	$this->load->view('templates/admin/side_bar_admin', $admin);
	$this->load->view('templates/admin/top_bar_admin', $admin);
	
	$this->load->view('admin2/pejabat/detail', $data);
	
	$this->load->view('templates/admin/footer_admin', $admin);
}

public function ubah_pejabat($id)
		{
		//echo $id;
		
		$admin['title'] = 'Ubah Pejabat';
		$admin['user'] = $this->db->get_where('user', ['email' => 
		$this->session->userdata('email')])->row_array();

		$data['agama'] = ['Islam','Kristen','Hindu','Budha'];
		$pejabat = $this->Pejabat_model->getPejabatById($id);

		$data['pejabat'] = $pejabat[0];

		//$data['dokter'] = $this->Dokter_model->getAllDokter($id);
		

		//$data['jenis_kelamin'] = ['( L ) Laki-Laki','( P ) Perempuan'];

		$this->load->library("form_validation"); 

		$this->form_validation->set_rules('nama','nama','required');
		$this->form_validation->set_rules('alamat','alamat','required');
		$this->form_validation->set_rules('jabatan','jabatan','required');
		$this->form_validation->set_rules('suku','suku','required');
		$this->form_validation->set_rules('kesatuan','kesatuan','required');

		if($this->form_validation->run() == FALSE) {

			$this->load->view('templates/admin/header_admin', $admin);
			$this->load->view('templates/admin/side_bar_admin', $admin);
			$this->load->view('templates/admin/top_bar_admin', $admin);
			
			$this->load->view('admin2/pejabat/ubah', $data);
			
			$this->load->view('templates/admin/footer_admin', $admin);

	} else {
		$this->Pejabat_model->ubahDataPejabat($id);
		$this->session->set_flashdata('ubah','telah di ubah');
		redirect('Admin2/Pejabat');
	}

	}

public function hapus_pejabat($id)
		{
		
		$this->Pejabat_model->hapusDataPejabat($id);
		$this->session->set_flashdata('hapus','telah di hapus');
		redirect('admin2/Pejabat');
		
	}

}
