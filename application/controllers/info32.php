<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Info32 extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('beranda_model');
        $this->load->library("form_validation"); 
        $this->load->library('upload'); 
        $this->load->model('berita_model'); 
        $this->load->model('Pejabat_model');
        $this->load->model('pengaduan_model');
    }

public function index()
    {
        session_destroy();

        $data['title'] = 'Ditlantas';

        $data['laporan'] = $this->beranda_model->getAllBeranda();
        $data['berita'] = $this->berita_model->getAllBerita();

        $data['pejabat'] = $this->Pejabat_model->getAllPejabat();
        $data['detail'] = $this->beranda_model->get1();
        $data['detail1'] = $this->beranda_model->detail1();
        $data['Gallery'] = $this->beranda_model->Gallery();
        $data['Pengaduan'] = $this->pengaduan_model->getAllPengaduan();
        
        //var_dump($berita);
        
        //$gambar['foto'] = $this->
		$this->form_validation->set_rules('nama','nama','required');
		$this->form_validation->set_rules('email','email','required');
		$this->form_validation->set_rules('tema','tema','required');
		$this->form_validation->set_rules('pesan','pesan','required');
				$this->form_validation->set_rules('telepon','telepon','required');


		if($this->form_validation->run() == FALSE) {

		 $konten['konten'] = $this->load->view('info32/index32',$data, TRUE);
         $this->load->view('info2/index2',$konten);   
			
	} else {
		$this->pengaduan_model->tambahDataPengaduan();
		$this->session->set_flashdata('flash','telah di tambahkan');
		redirect('detail32');
	}  
              
}


}