<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ulasan_model extends CI_Model {

    private $table = 'ulasan_wisata';

    // FUNGSI GET: Mengambil ulasan beserta Username dari tabel akun
    public function getByWisata($id_wisata, $tipe) {
        // 1. Pilih semua kolom ulasan, DAN kolom username dari tabel akun
        $this->db->select('ulasan_wisata.*, akun.username');
        
        $this->db->from($this->table);
        
        // 2. JOIN: Hubungkan tabel ulasan dengan tabel akun berdasarkan id_user
        // (Sesuai gambar relasi database Anda: akun -> ulasan_wisata)
        $this->db->join('akun', 'akun.id_user = ulasan_wisata.id_user');
        
        // 3. Filter berdasarkan wisata dan tipe (wisata/kuliner)
        $this->db->where('id_wisata', $id_wisata);
        $this->db->where('tipe', $tipe);
        
        // 4. Urutkan dari yang terbaru
        $this->db->order_by('id_ulasan', 'DESC');
        
        return $this->db->get()->result();
    }

    // FUNGSI INSERT: Menyimpan ulasan baru
    public function insert($data) {
        // Cek jika created_at belum ada, isi dengan waktu sekarang
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}