<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Destinasi_model extends CI_Model {

    private $table = 'wisata';
    public function getAll() {
        return $this->db->get($this->table)->result();
    }
    public function getById($id) {
        return $this->db->get_where($this->table, ['id_wisata' => $id])->row();
    }
    public function insert($data) {
        return $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    public function update($id, $data) {
        return $this->db->where('id_wisata', $id)
                        ->update($this->table, $data);
    }
    public function delete($id) {
        return $this->db->where('id_wisata', $id)
                        ->delete($this->table);
    }
}