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
        $this->db->select('transaksi.*, akun.username');
        $this->db->join('akun', 'transaksi.email = akun.email', 'left');
        return $this->db
            ->order_by('transaksi.id_detail', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function getById($id) {
        $this->db->select('transaksi.*, akun.username');
        $this->db->join('akun', 'transaksi.email = akun.email', 'left');
        return $this->db->get_where($this->table, ['transaksi.id_detail' => $id])->row();
    }

    public function updateStatus($id, $status) {
        $this->db->where('id_detail', $id);
        return $this->db->update($this->table, ['status' => $status]);
    }
}
