<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Info27 extends CI_Controller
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
        $data['berita'] = $this->berita_model->getAllBerita();

        $data['pejabat'] = $this->Pejabat_model->getAllPejabat();
        $data['detail'] = $this->beranda_model->get1();
        $data['detail1'] = $this->beranda_model->detail1();
        $data['Gallery'] = $this->beranda_model->Gallery();
        
        //var_dump($berita);
        
        //$gambar['foto'] = $this->

        $konten['konten'] = $this->load->view('info27/index27',$data, TRUE);
        $this->load->view('info2/index2',$konten);    
                

}






}