<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Detail_Transaksi_model extends CI_Model {

    // Sesuaikan nama tabel database Anda di sini
    private $table = 'detail_transaksi'; 

    public function __construct() {
        parent::__construct();
    }

    // 1. Ambil Semua Data
    public function get_all() {
        // Bisa di-join dengan tabel user/wisata jika perlu nama user/wisata
        return $this->db->get($this->table)->result_array();
    }

    // 2. Simpan Data Baru
    public function insert($data) {
        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    // 3. Ambil Detail Berdasarkan ID Transaksi
    public function getById($id_transaksi) {
        $this->db->where('id_transaksi', $id_transaksi); // Sesuaikan nama primary key (misal: id atau id_transaksi)
        return $this->db->get($this->table)->row_array();
    }

    // 4. Update Data
    public function update($id_transaksi, $data) {
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->update($this->table, $data);
    }

    // 5. Delete Data
    public function delete($id_transaksi) {
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->delete($this->table);
    }
}