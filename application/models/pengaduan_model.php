<?php

class pengaduan_model extends CI_Model {
    
    public function getAllPengaduan()
    {
                
            return $this->db->get('pengaduan')->result_array();
    }

    public function tambahDataPengaduan()
    {
        $data = [
            
            "nama" => $this->input->post('nama', true),
            "tema" => $this->input->post('tema', true),
            "pesan" => $this->input->post('pesan', true),
            "telepon" => $this->input->post('telepon', true),
           
            
        ];

        $this->db->insert('pengaduan', $data);

    }

    public function hapusDataPengaduan($id)
    {
        $this->db->where('id',$id);
        $this->db->delete('pengaduan');
    }

    public function getPengaduanById($id)
    {
        $this->db->where('id',$id);
        return $this->db->get('pengaduan')->result_array();
        
    }

    public function ubahDataPengaduan()
    {
        $data = [

             "nama" => $this->input->post('nama', true),
            "tema" => $this->input->post('tema', true),
            "pesan" => $this->input->post('pesan', true),
            "telepon" => $this->input->post('telepon', true),
            
            
        ];

        $this->db->where('id', $this->input->post('id'));
        $this->db->update('pengaduan', $data);

    }

   
}

    