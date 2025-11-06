<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class detail_berita extends CI_Controller {
	
    public function __construct()
	{
		parent::__construct();
		
		$this->load->model('beranda_model');
		$this->load->library("form_validation"); 
		$this->load->library('upload');	
		$this->load->model('berita_model');	
		$this->load->model('Pejabat_model');
	}

public function index()
    {
       
    
		$data['laporan'] = $this->beranda_model->getAllBeranda();
		$data['berita'] = $this->berita_model->getAllBerita();
		
		$berita['pejabat'] = $this->Pejabat_model->getAllPejabat();
		$berita['detail'] = $this->berita_model->get();
		$berita['detail1'] = $this->berita_model->detail1();
		$berita['Gallery'] = $this->berita_model->Gallery();


		$data['title'] = 'Ditlantas';
		$this->load->view('templates/user/header');
		$this->load->view('templates/user/top_bar',$berita);
			$this->load->view('info/berita',$data);
		//$this->load->view('templates/user/side',$berita);
			
		$this->load->view('templates/user/footer',$berita);    
                

	}

	public function detail($id)
	{
		$admin['title'] = 'Detail Berita';
		//$admin['user'] = $this->db->get_where('user', ['email' => 
		//$this->session->userdata('email')])->row_array();
	
		$data['berita'] = $this->berita_model->getBeritaById($id);
		
		//$data['berita'] = $berita[0];
			  
	
		$this->load->view('templates/admin/header_admin', $admin);
		$this->load->view('templates/admin/side_bar_admin', $admin);
		$this->load->view('templates/admin/top_bar_admin', $admin);
		
		$this->load->view('admin2/berita/detail', $data);
		
		$this->load->view('templates/admin/footer_admin', $admin);
	}

}
