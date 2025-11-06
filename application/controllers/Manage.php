<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Manage extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }

    public function datapelapor()
    {

        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Data Pelapor";

        $data['pelapor'] = $this->db->get('pelapor')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('manage/data-pelapor', $data);
        $this->load->view('templates/footer');
    }

    public function datainsiden()
    {

        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Data Insiden";
        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan` ORDER BY `insiden`.`id_insiden` DESC";

        $data['insiden'] = $this->db->query($query)->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('manage/data-insiden', $data);
        $this->load->view('templates/footer');
    }

    public function editinsiden($id)
    {
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis,
        `pelapor`.`nama_pelapor` AS nama,
        `pelapor`.`foto_identitas` AS identitas
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan`
        LEFT JOIN `pelapor` ON `pelapor`.`nomor_identitas` = `insiden`.`pelapor` WHERE `insiden`.`id_insiden` = $id";

        $data['insiden'] = $this->db->query($query)->row_array();

        $data['title'] = "Detail Insiden";

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('manage/edit-insiden', $data);
        $this->load->view('templates/footer');
    }

    public function editdatainsiden()
    {
        $id = intval($this->input->post('id', true));
        $data['insiden'] = $this->db->get_where('insiden', ['id_insiden' => $id])->row_array();
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $status = intval($this->input->post('status', true));
        if ($status == 0) {
            $petugas = "";
            $new_image = "default.jpg";
        } else {
            $petugas = $data['user']['name'];
            if ($status == 3) {
                $upload_image = $_FILES['gambarBukti']['name'];

                if ($upload_image) {
                    $config['allowed_types'] = 'gif|png|jpg|jpeg';
                    $config['max_sizes'] = '2048';
                    $config['upload_path'] = './assets/user/img/insiden/';

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('gambarBukti')) {
                        $old_image = $data['insiden']['gambar'];

                        if ($old_image != 'default.jpg') {
                            unlink(FCPATH . 'assets/user/img/insiden/' . $old_image);
                        }

                        $new_image = $this->upload->data('file_name');
                    } else {
                        echo $this->upload->display_errors();
                    }
                }
            } else {
                $new_image = "default.jpg";
            }
        }

        $data = [
            'status' => $status,
            'gambar' => $new_image,
            'keterangan' => htmlspecialchars($this->input->post('keterangan', true)),
            'nama_petugas' => $petugas
        ];

        $this->db->set($data);
        $this->db->where('id_insiden', $id);
        $this->db->update('insiden');

        $this->session->set_flashdata('message', '
            <div class="alert alert-success" role="alert">Progress Kasus has been succesfully update!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
        redirect('manage/datainsiden');
    }

    public function deleteinsiden($id)
    {
        $where = ['id_insiden' => $id];
        $wherePelapor = $this->input->get('pelapor');

        $this->db->where($where);
        $this->db->delete('insiden');

        $this->db->where(['nomor_identitas' => $wherePelapor]);
        $this->db->delete('pelapor');

        $this->session->set_flashdata('message', '
            <div class="alert alert-danger" role"alert">Insiden has been deleted
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
        redirect('manage/datainsiden');
    }

    public function deleteinsidenselesai($id)
    {
        $where = ['id_insiden' => $id];
        $wherePelapor = $this->input->get('pelapor');

        $data = [
            'is_active' => 0
        ];

        $this->db->set($data);
        $this->db->where($where);
        $this->db->update('insiden');

        $this->db->where(['nomor_identitas' => $wherePelapor]);
        $this->db->delete('pelapor');

        $this->session->set_flashdata('message', '
            <div class="alert alert-danger" role"alert">Insiden has been deleted
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
        redirect('manage/datainsiden');
    }

    private function _dateIndonesia($tanggal)
    {
        $nama_bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

        $pisah_tanggal = explode("-", $tanggal);

        $bulan_baru = explode("0", $pisah_tanggal[1]);

        if ($bulan_baru[0] == 0) {
            $bulan = $bulan_baru[1];
        } else if ($bulan_baru[1] == 0) {
            $bulan = array('10');
        } else {
            $bulan = $bulan_baru;
        }

        $tanggal_baru = $pisah_tanggal[2] . " " . $nama_bulan[$bulan[0]] . " " . $pisah_tanggal[0];

        return $tanggal_baru;
    }
}
