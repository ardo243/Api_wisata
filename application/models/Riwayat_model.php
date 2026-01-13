<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_model extends CI_Model {

    public function getByEmail($email) {
        $this->db->select('
            transaksi.id_detail as id_transaksi,
            transaksi.tanggal_pesan,
            detail_transaksi.tanggal as tanggal_wisata,
            detail_transaksi.jumlah_tiket,
            detail_transaksi.total_harga,
            wisata.nama_wisata,
            wisata.gambar,
            paket_wisata.nama_paket
        ');
        $this->db->from('transaksi');
        
        // Relasi Tabel
        $this->db->join('detail_transaksi', 'detail_transaksi.id_transaksi = transaksi.id_detail', 'left');
        $this->db->join('wisata', 'wisata.id_wisata = detail_transaksi.id_wisata', 'left');
        $this->db->join('paket_wisata', 'paket_wisata.id_wisata = detail_transaksi.id_wisata', 'left'); // <--- INI BARINYA
        
        $this->db->where('transaksi.email', $email);
        $this->db->order_by('transaksi.tanggal_pesan', 'DESC');
        
        return $this->db->get()->result();
    }
}