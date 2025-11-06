<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('Menu_model', 'menu');
        $this->load->model('Sub_menu_model', 'submenu');
    }
    public function index()
    {
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Menu Management";
        $data['menu'] = $this->db->get('user_menu')->result_array();
        $this->form_validation->set_rules('menu', 'Menu', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/index', $data);
            $this->load->view('templates/footer');
        } else {
            $this->db->insert('user_menu', ['menu' => $this->input->post('menu')]);
            $this->session->set_flashdata('message', '
            <div class="alert alert-success" role"alert">New menu has been added
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            redirect('menu');
        }
    }

    public function submenu()
    {
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Submenu Management";
        $data['subMenu'] = $this->menu->getSubMenu();
        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('menu_id', 'Menu', 'required');
        $this->form_validation->set_rules('url', 'URL', 'required');
        $this->form_validation->set_rules('icon', 'Icon', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/submenu', $data);
            $this->load->view('templates/footer');
        } else {
            $data = [
                'title' => htmlspecialchars($this->input->post('title', true)),
                'menu_id' => $this->input->post('menu_id', true),
                'url' => htmlspecialchars($this->input->post('url', true)),
                'icon' => htmlspecialchars($this->input->post('icon', true)),
                'is_active' => $this->input->post('is_active', true)
            ];

            $this->db->insert('user_sub_menu', $data);
            $this->session->set_flashdata('message', '
            <div class="alert alert-success" role"alert">New sub menu has been added
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            redirect('menu/submenu');
        }
    }

    public function editmenu($id)
    {
        $where = ['id' => $id];
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Menu Management";
        $data['menu'] = $this->menu->editMenu($where, 'user_menu')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/editmenu', $data);
        $this->load->view('templates/footer');
    }

    public function editsubmenu($id)
    {
        $where = ['id' => $id];
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Submenu Management";
        $data['menu'] = $this->db->get('user_menu')->result_array();
        $data['menutitle'] = $this->submenu->getMenuTitle($id);
        $data['submenu'] = $this->submenu->editSubMenu($where, 'user_sub_menu')->result_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/editsubmenu', $data);
        $this->load->view('templates/footer');
    }

    public function updatemenu()
    {
        $id = $this->input->post('id', true);
        $data = [
            'id' => $id,
            'menu' => htmlspecialchars($this->input->post('menu', true))
        ];

        $where = ['id' => $id];

        $this->menu->updateMenu($where, $data, 'user_menu');

        $this->session->set_flashdata('message', '
        <div class="alert alert-success" role"alert">Menu has been edited
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>');
        redirect('menu');
    }

    public function updatesubmenu()
    {
        $id = $this->input->post('id', true);
        $data = [
            'title' => htmlspecialchars($this->input->post('title', true)),
            'menu_id' => $this->input->post('menu_id', true),
            'url' => htmlspecialchars($this->input->post('url', true)),
            'icon' => htmlspecialchars($this->input->post('icon', true)),
            'is_active' => $this->input->post('is_active', true)
        ];

        $where = ['id' => $id];

        $this->menu->updateMenu($where, $data, 'user_sub_menu');

        $this->session->set_flashdata('message', '
        <div class="alert alert-success" role"alert">Sub menu has been edited
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>');
        redirect('menu/submenu');
    }

    public function deletemenu($id)
    {
        $where = ['id' => $id];
        $this->menu->deleteMenu($where, 'user_menu');
        $this->session->set_flashdata('message', '
            <div class="alert alert-danger" role"alert">Menu has been deleted
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
        redirect('menu');
    }

    public function deletesubmenu($id)
    {
        $where = ['id' => $id];
        $this->submenu->deleteSubMenu($where, 'user_sub_menu');
        $this->session->set_flashdata('message', '
            <div class="alert alert-danger" role"alert">Sub menu has been deleted
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
        redirect('menu/submenu');
    }
}
