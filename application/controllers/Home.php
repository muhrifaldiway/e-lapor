<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
     public function __construct()
    {
        parent::__construct();
        //is_logged_in();
        
        
    }
    public function index()
    {
       
        if ($this->input->post('finish')) {
            if ($this->form_validation->run() !== false) {
                $this->session->sess_destroy();
                
                $data['title'] = 'Lapor Ditlantas';
                $data['jenis_kendaraan'] = $this->db->get('jenis_kendaraan')->result_array();
                $this->load->view('templates_user/header', $data);
                $this->load->view('templates_user/navbar');
                $this->load->view('pelapor/beranda');
                $this->load->view('templates_user/footer');
            } else {

                $upload_image = $_FILES['image']['name'];

                if ($upload_image) {
                    $config['allowed_types'] = 'gif|png|jpg|jpeg';
                    $config['max_sizes'] = '2048';
                    $config['upload_path'] = './assets/user/img/identitas/';

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('image')) {

                        $new_image = $this->upload->data('file_name');
                    } else {
                        echo $this->upload->display_errors();
                    }
                }

                date_default_timezone_set("Asia/Bangkok");
                $dataPelapor = [
                    'nomor_identitas' => htmlspecialchars($this->input->post('nomor_pelapor', true)),
                    'nama_pelapor' => htmlspecialchars($this->input->post('fullname_pelapor', true)),
                    'nomor_telepon' => htmlspecialchars($this->input->post('telp', true)),
                    'tempat_lahir' => htmlspecialchars($this->input->post('tempat_lahir_pelapor', true)),
                    'tanggal_lahir' => $this->input->post('tanggal_lahir_pelapor', true),
                    'jenis_kelamin' => htmlspecialchars($this->input->post('jenis_kelamin_pelapor', true)),
                    'pekerjaan' => htmlspecialchars($this->input->post('pekerjaan', true)),
                    'kewarganegaraan' => htmlspecialchars($this->input->post('kewarganegaraan', true)),
                    'alamat' => htmlspecialchars($this->input->post('alamat_pelapor', true)),
                    'foto_identitas' => $new_image
                ];

                $query = "SELECT nomor_surat FROM insiden ORDER BY nomor_surat DESC";

                $data['nomor_surat'] = $this->db->query($query)->row_array();

                if ($data['nomor_surat'] > 0) {
                    $tambah = intval($data['nomor_surat']['nomor_surat']) + 1;
                } else {
                    $tambah = 001;
                }

                $dataInsiden = [
                    'nama_stnk' => htmlspecialchars($this->input->post('nama_stnk', true)),
                    'nomor_surat' => "00{$tambah}",
                    'tanggal_lapor' => time(),
                    'jam_lapor' => date("h:i:sa"),
                    'hari_lapor' => date("l"),
                    'jenis_kasus' => htmlspecialchars($this->input->post('jenis_kasus', true)),
                    'nomor_polisi' => htmlspecialchars($this->input->post('nomor_polisi', true)),
                    'tahun_kendaraan' => htmlspecialchars($this->input->post('tahun_kendaraan', true)),
                    'nomor_rangka' => htmlspecialchars($this->input->post('nomor_rangka', true)),
                    'nomor_mesin' => htmlspecialchars($this->input->post('nomor_mesin', true)),
                    'warna_kendaraan' => htmlspecialchars($this->input->post('warna', true)),
                    'merek_kendaraan' => htmlspecialchars($this->input->post('merek', true)),
                    'tanggal_insiden' => $this->input->post('tanggal_insiden', true),
                    'jam_insiden' => htmlspecialchars($this->input->post('jam_insiden', true)),
                    'hari_insiden' => $this->_dayIndonesia(date("D", strtotime($this->input->post('tanggal_insiden', true)))),
                    'tempat_insiden' => htmlspecialchars($this->input->post('tempat_insiden', true)),
                    'nomor_bpkb' => htmlspecialchars($this->input->post('nomor_bpkb', true)),
                    'id_jeniskendaraan' => $this->input->post('jenis_kendaraan', true),
                    'pelapor' => htmlspecialchars($this->input->post('nomor_pelapor', true)),
                    'status' => 0,
                    'gambar' => 'default.jpg',
                    'is_active' => 1
                ];

                $this->db->insert('pelapor', $dataPelapor);
                $this->db->insert('insiden', $dataInsiden);
                $this->session->set_flashdata('message', '
                <div class="alert alert-success" role="alert">Berhasil Mengirim Data, Silahkan Tunggu Proses Pengecekan Berkas 1x24 Jam!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                ');
                redirect('');
            }
        } else {
            $data['title'] = 'Lapor Ditlantas';
            $data['jenis_kendaraan'] = $this->db->get('jenis_kendaraan')->result_array();
            $this->load->view('templates_user/header', $data);
            $this->load->view('templates_user/navbar');
            $this->load->view('pelapor/beranda');
            $this->load->view('templates_user/footer');
        }
    }

    public function coba()
    {
        if (isset($_POST['identitas'])) {
            $id = $this->input->post('identitas');

            $query = $this->db->query("SELECT * FROM pelapor WHERE nomor_identitas = '$id'");
            $total = $query->num_rows();

            if ($total > 0) {
                echo "nomor identitas sudah terdaftar";
            } else {
                echo "nomor identitas belum terdaftar";
            }
        }
    }

    public function cekprogress()
    {
        if (isset($_POST['identitas'])) {
            $id = $this->input->post('identitas');

            $data['progres'] = $this->db->get_where('insiden', ['pelapor' => $id, 'is_active' => 1])->row_array();

            echo $data['progres']['status'];
        }
    }

    public function showdatainsiden($id)
    {
        $data['datainsiden'] = $this->db->get_where('insiden', ['pelapor' => $id, 'is_active' => 1])->row_array();

        $this->load->view('pelapor/data-insiden', $data);
    }

    public function suratproses($id)
    {
        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis,
        `pelapor`.`nama_pelapor` AS nama
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan`
        LEFT JOIN `pelapor` ON `pelapor`.`nomor_identitas` = `insiden`.`pelapor` 
        WHERE `insiden`.`pelapor` = $id AND `insiden`.`is_active` = 1";

        $data['datainsiden'] = $this->db->query($query)->row_array();
        $bulan_explode = explode("-", $data['datainsiden']['tanggal_insiden']);

        $bulan_baru = explode("0", $bulan_explode[1]);

        if ($bulan_baru[0] == 0) {
            $data['bulan_surat_dua'] = $bulan_baru[1];
        } else if ($bulan_baru[1] == 0) {
            $data['bulan_surat_dua'] = array('10');
        } else {
            $data['bulan_surat_dua'] = $bulan_baru;
        }

        $this->load->library('dompdf_gen');

        $this->load->view('pdf/surat-proses', $data);

        $paper_size = 'A4';
        $orientation = 'portrait';
        $html = $this->output->get_output();
        $this->dompdf->set_paper($paper_size, $orientation);

        $this->dompdf->load_html($html);
        $this->dompdf->render();
        $this->dompdf->stream("Surat_Keterangan_Proses.pdf", array('Attachment' => 0));
    }

    public function suratselesai($id)
    {
        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis,
        `pelapor`.`nama_pelapor` AS nama
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan`
        LEFT JOIN `pelapor` ON `pelapor`.`nomor_identitas` = `insiden`.`pelapor`
        WHERE `insiden`.`pelapor` = $id AND `insiden`.`is_active` = 1";

        $data['datainsiden'] = $this->db->query($query)->row_array();

        $this->load->library('dompdf_gen');

        $this->load->view('pdf/surat-proses', $data);

        $paper_size = 'A4';
        $orientation = 'portrait';
        $html = $this->output->get_output();
        $this->dompdf->set_paper($paper_size, $orientation);

        $this->dompdf->load_html($html);
        $this->dompdf->render();
        $this->dompdf->stream("Surat_Keterangan_Selesai.pdf", array('Attachment' => 0));
    }

    public function getDate()
    {
        date_default_timezone_set("Asia/Jakarta");

        $waktu_lengkap = date('Y-12-j');
        $hari = date('D');
        echo $this->_dateIndonesia($waktu_lengkap);
        // echo $this->_dayIndonesia($hari);

        die();
    }

    private function _dateIndonesia($tanggal)
    {
        $nama_bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

        $pisah_tanggal = explode("-", $tanggal);

        $bulan_baru = explode("0", $pisah_tanggal[1]);

        var_dump($bulan_baru);

        if ($bulan_baru[0] == 0) {
            $bulan = $bulan_baru[1];
        } else if ($pisah_tanggal[1] == 10) {
            $bulan = array('10');
        } else {
            $bulan = $bulan_baru;
        }

        $coba = array($bulan[0] + 1);
        if ($coba[0] == 13) {
            $coba[0] = 1;
            $tahun = $pisah_tanggal[0] + 1;
        } else {
            $tahun = $pisah_tanggal[0];
        }

        var_dump($coba);

        $tanggal_baru = $pisah_tanggal[2] . " " . $nama_bulan[$coba[0]] . " " . $tahun;

        return $tanggal_baru;
    }

    private function _dayIndonesia($hari)
    {
        switch ($hari) {
            case 'Sun':
                $hari_ini = "Minggu";
                break;

            case 'Mon':
                $hari_ini = "Senin";
                break;

            case 'Tue':
                $hari_ini = "Selasa";
                break;

            case 'Wed':
                $hari_ini = "Rabu";
                break;

            case 'Thu':
                $hari_ini = "Kamis";
                break;

            case 'Fri':
                $hari_ini = "Jumat";
                break;

            case 'Sat':
                $hari_ini = "Sabtu";
                break;

            default:
                $hari_ini = "Tidak di ketahui";
                break;
        }

        return $hari_ini;
    }
}
