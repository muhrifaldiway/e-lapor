<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('Statistik_model', 'statistik');
    }

    public function insiden()
    {

        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['title'] = "Statistik Insiden";

        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan`
        ";
        $data['total'] = $this->db->query($query)->result_array();

        $data['sepeda_motor'] = $this->statistik->getData('Sepeda Motor');
        $data['mobil_penumpang'] = $this->statistik->getData('Mobil Penumpang');
        $data['mobil_bus'] = $this->statistik->getData('Mobil Bus');
        $data['mobil_barang'] = $this->statistik->getData('Mobil Barang');
        $data['kendaraan_khusus'] = $this->statistik->getData('Kendaraan Khusus');

        $data['sepeda_motor_proses'] = $this->statistik->getDataProses('Sepeda Motor');
        $data['mobil_penumpang_proses'] = $this->statistik->getDataProses('Mobil Penumpang');
        $data['mobil_bus_proses'] = $this->statistik->getDataProses('Mobil Bus');
        $data['mobil_barang_proses'] = $this->statistik->getDataProses('Mobil Barang');
        $data['kendaraan_khusus_proses'] = $this->statistik->getDataProses('Kendaraan Khusus');

        $data['sepeda_motor_selesai'] = $this->statistik->getDataSelesai('Sepeda Motor');
        $data['mobil_penumpang_selesai'] = $this->statistik->getDataSelesai('Mobil Penumpang');
        $data['mobil_bus_selesai'] = $this->statistik->getDataSelesai('Mobil Bus');
        $data['mobil_barang_selesai'] = $this->statistik->getDataSelesai('Mobil Barang');
        $data['kendaraan_khusus_selesai'] = $this->statistik->getDataSelesai('Kendaraan Khusus');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('laporan/statistik', $data);
        $this->load->view('templates/footer');
    }
}
