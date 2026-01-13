<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kuliner_model extends CI_Model {

    private $table = 'kuliner';

    public function getAll() {
        return $this->db->get($this->table)->result();
    }

    public function getById($id) {
        return $this->db
            ->where('id_kuliner', $id)
            ->get($this->table)
            ->row();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db
            ->where('id_kuliner', $id)
            ->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db
            ->where('id_kuliner', $id)
            ->delete($this->table);
    }
}
