<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Statistik_model extends CI_Model
{
    public function getData($where)
    {
        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan` 
        WHERE `jenis_kendaraan`.`jenis_kendaraan` = '$where'";

        $result = $this->db->query($query);

        return $result->num_rows();;
    }

    public function getDataProses($where)
    {
        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan` 
        WHERE `jenis_kendaraan`.`jenis_kendaraan` = '$where' AND `insiden`.`is_active` = 1";

        $result = $this->db->query($query);

        return $result->num_rows();;
    }

    public function getDataSelesai($where)
    {
        $query = "SELECT * , `jenis_kendaraan`.`jenis_kendaraan` AS jenis
        FROM `insiden` 
        LEFT JOIN `jenis_kendaraan` ON `jenis_kendaraan`.`id_jeniskendaraan` = `insiden`.`id_jeniskendaraan` 
        WHERE `jenis_kendaraan`.`jenis_kendaraan` = '$where' AND `insiden`.`is_active` = 0";

        $result = $this->db->query($query);

        return $result->num_rows();;
    }
}
