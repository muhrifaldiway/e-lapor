<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Beranda extends CI_Controller
{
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

        $data['title'] = 'Ditlantas';
		$data['laporan'] = $this->beranda_model->getAllBeranda();
		//$data['berita'] = $this->berita_model->getAllBerita();

		$data['pejabat'] = $this->Pejabat_model->getAllPejabat();
		$data['detail'] = $this->beranda_model->get1();
		$data['detail1'] = $this->beranda_model->detail1();
		$data['Gallery'] = $this->beranda_model->Gallery();


		
		$konten['konten'] = $this->load->view('beranda/Laporan',$data, TRUE);
		$this->load->view('beranda/index',$konten);


}



public function detail_berita($id)
{
	$data['title'] = 'Ditlantas';

	$data['pejabat'] = $this->Pejabat_model->getAllPejabat();

	$data['berita'] = $this->berita_model->getBeritaById($id);

	$data['Gallery'] = $this->beranda_model->Gallery();

	$data['detail'] = $this->beranda_model->get1();
	//$data['berita'] = $berita[0];
	//var_dump($data);


	
		$konten['konten'] = $this->load->view('beranda/detail_berita',$data, TRUE);
		$this->load->view('beranda/index2',$konten);

	}



}