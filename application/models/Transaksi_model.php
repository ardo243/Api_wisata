<?php
class Transaksi_model extends CI_Model {

    private $table = 'transaksi';

    public function insert($data) {
        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function getAll() {
        return $this->db
            ->order_by('id_detail', 'DESC')
            ->get($this->table)
            ->result();
    }
}
