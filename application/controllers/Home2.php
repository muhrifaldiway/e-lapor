<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home2 extends CI_Controller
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
            $this->load->view('Home2/Home2',$data);
			
		$this->load->view('beranda/footer',$berita);        
                

}

public function tambah()
    {
        $admin['title'] = 'tambah data Lapor';

		$data['laporan'] = $this->beranda_model->getAllBeranda();

		

        $this->load->library("form_validation"); 

		$this->form_validation->set_rules('no_mesin','no_mesin','required|is_unique[laporan.no_mesin]',

			[

				'is_unique' => 'Nomor Mesin ini sudah ada !'

			]);

        $this->form_validation->set_rules('no_rangka','no_rangka','required');
		$this->form_validation->set_rules('merek','Merek_motor','required');
        $this->form_validation->set_rules('warna','warna','required');
        
		

       if ($this->form_validation->run() == FALSE) {

                $data['title'] = 'Laporan kendaraan hilang';
                $this->load->view('templates/auth_header2', $admin);
                $this->load->view('templates_user/navbar3');
                $this->load->view('auth2/tambah',$data);
                $this->load->view('templates/auth_footer');
            } else {
                $this->beranda_model->tambahDataLapor();
                $this->session->set_flashdata('flash','telah di tambahkan');
                redirect('Home2');
            } 
}



public function hapus_lapor($id)

		{
		
		$this->beranda_model->hapusDataLapor($id);
		$this->session->set_flashdata('hapus','telah di hapus');
		redirect('Home2');
		
	}

    public function ubah_lapor($id)
		{
		//echo $id;
		
        $admin['title'] = 'ubah data Lapor';

		$laporan = $this->beranda_model->getLaporById($id);

		$data['laporan'] = $laporan[0];

		//$data['dokter'] = $this->Dokter_model->getAllDokter($id);
		
		$this->load->library("form_validation"); 

		$this->form_validation->set_rules('no_rangka','No_rangka','required');
		$this->form_validation->set_rules('merek','Merek_motor','required');

        

		if($this->form_validation->run() == FALSE) {

			$data['title'] = 'Laporan kendaraan hilang';
                $this->load->view('templates/auth_header2', $admin);
                $this->load->view('templates_user/navbar3');
                $this->load->view('auth2/ubah',$data);
                $this->load->view('templates/auth_footer');

	} else {
		$this->beranda_model->ubahDataLapor($id);
		$this->session->set_flashdata('ganti','telah di ubah');
		redirect('Home2');
	}

	}


	



}