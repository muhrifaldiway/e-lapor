<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sub_menu_model extends CI_Model
{
    public function getMenuTitle($id)
    {
        $query = "SELECT `user_sub_menu`.* , `user_menu`.`menu`
                FROM `user_sub_menu` JOIN `user_menu`
                ON `user_sub_menu`.`menu_id` = `user_menu`.`id`
                WHERE `user_sub_menu`.`id` = $id
                ";
        return $this->db->query($query)->result_array();
    }

    public function editSubMenu($where, $table)
    {
        return $this->db->get_where($table, $where);
    }

    public function updateSubMenu($where, $data, $table)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    public function deleteSubMenu($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
