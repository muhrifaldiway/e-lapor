<?php
defined('BASEPATH') or exit('No direct script access allowed');

class daftar extends CI_Controller
{
    public function construct()
	{
		parent:: __construct();
		$this->load->model('login_model');
        $this->load->library('session');
		$this->load->library('form_validation');
	}


    


public function index()
    {
        //if ($this->input->post('finish')) {
            $this->form_validation->set_rules('name', 'Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

         // if ($this->form_validation->run() !== false) 
        {

                $data['title'] = 'Daftar';
                $data['jenis_kendaraan'] = $this->db->get('jenis_kendaraan')->result_array();
                $this->load->view('templates/auth_header', $data);
               
                $this->load->view('Login/daftar');
                $this->load->view('templates/auth_footer');
            } 
            
    }

}