<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class detail_berita1 extends CI_Controller {
	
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
       
    
        session_destroy();

        $data['laporan'] = $this->beranda_model->getAllBeranda();
		$data['berita'] = $this->berita_model->getAllBerita();
		
		$berita['pejabat'] = $this->Pejabat_model->getAllPejabat();
		$berita['detail'] = $this->berita_model->get();
		$berita['detail1'] = $this->berita_model->detail1();
		$berita['Gallery'] = $this->berita_model->Gallery();
		
		//var_dump($berita);
		
		//$gambar['foto'] = $this->

		$data['title'] = 'Ditlantas';
		$this->load->view('beranda/header');
		$this->load->view('beranda/top_bar',$berita);
            $this->load->view('info/cek',$data);
			
		$this->load->view('beranda/footer');        
                

	}
}
