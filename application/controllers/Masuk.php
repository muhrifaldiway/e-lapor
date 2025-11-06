<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Masuk extends CI_Controller
{
    public function construct()
	{
		parent:: __construct();
		$this->load->model('login_model');
		
	}
    public function index()
    {
        $this->load->library('form_validation');
        $Masuk['user'] = $this->db->get_where('user', ['email' =>
        $this->session->userdata('email')])->row_array();

                $Masuk['title'] = 'Login';
               
                $this->load->view('templates_user/header', $Masuk);
                $this->load->view('templates_user/navbar');
                $this->load->view('Login/Login');
                $this->load->view('templates_user/footer');
            



}

}