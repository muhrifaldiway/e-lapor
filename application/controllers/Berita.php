<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller {
    
	public function __construct()
	{
		parent::__construct();
		
		//$this->load->model('beranda_model');
		$this->load->library("form_validation"); 
		$this->load->library('upload');	
		$this->load->model('berita_model');	
		$this->load->model('Pejabat_model');
		$this->load->model('beranda_model');
	}
    public function index($id)
    {
        session_destroy();

        //$data['laporan'] = $this->beranda_model->getAllBeranda();
	//	$admin['title'] = 'Detail Berita';
	//$admin['user'] = $this->db->get_where('user', ['email' => 
	//$this->session->userdata('email')])->row_array();

	$data['berita'] = $this->berita_model->getBeritaById($id);
	
	$berita['Gallery'] = $this->beranda_model->Gallery();

	$berita['detail'] = $this->beranda_model->get1();
	//$data['berita'] = $berita[0];
	var_dump($data);

	$data['title'] = 'Ditlantas';
		$this->load->view('templates/user/header');
		//$this->load->view('templates/user/top_bar',$berita);
            $this->load->view('info/berita1',$data);

		//$this->load->view('templates/user/side',$berita);
			
		$this->load->view('templates/user/footer',$berita);      
}

public function detail_berita($id)
{
	$admin['title'] = 'Detail Berita';
	//$admin['user'] = $this->db->get_where('user', ['email' => 
	//$this->session->userdata('email')])->row_array();

	$data['berita'] = $this->berita_model->getBeritaById($id);
	
	$berita['Gallery'] = $this->beranda_model->Gallery();

	$berita['detail'] = $this->beranda_model->get1();
	//$data['berita'] = $berita[0];
	var_dump($data);

	$data['title'] = 'Ditlantas';
		$this->load->view('templates/user/header');
		//$this->load->view('templates/user/top_bar',$berita);
            $this->load->view('info/berita1',$data);

		//$this->load->view('templates/user/side',$berita);
			
		$this->load->view('templates/user/footer',$berita);      
}



}