<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Mindar extends CI_Model {

    public function get_all() {
        return $this->db->get('mindar_objek')->result();
    }

    public function insert($data) {
        return $this->db->insert('mindar_objek', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('mindar_objek', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('mindar_objek');
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get('mindar_objek')->row();
    }
}