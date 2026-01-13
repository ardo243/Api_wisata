<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';

class Transaksi extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Transaksi_model');
    }

    // ================= 1. POST HEADER (Langkah Pertama Android) =================
    // Menyimpan Email & Tanggal buat dapat ID Transaksi
    public function index_post() {
        $data = [
            'email' => $this->post('email'),
            'tanggal_pesan' => date('Y-m-d H:i:s')
        ];

        // Validasi
        if (!$data['email']) {
            $this->response([
                'status' => false,
                'message' => 'Email wajib diisi'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $insert_id = $this->Transaksi_model->insert($data);

        if ($insert_id) {
            $data['id_detail'] = $insert_id; // Kembalikan ID untuk dipakai langkah 2
            $this->response([
                'status' => true,
                'message' => 'Pesanan berhasil disimpan',
                'data' => $data
            ], REST_Controller::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal menyimpan pesanan'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    // ================= 2. POST DETAIL (Langkah Kedua Android) =================
    // Menyimpan Rincian: Wisata Apa, Berapa Tiket, Harganya, Kapan
    // URL di Android: .../transaksi/postDetail
    public function postDetail_post() {
        
        $data = [
            // Pastikan nama key ini sama dengan yang dikirim Android
            'id_transaksi' => $this->post('id_transaksi'), 
            'id_wisata'    => $this->post('id_wisata'), // <--- INI KUNCI AGAR RIWAYAT MUNCUL
            'tanggal'      => $this->post('tanggal'),
            'jumlah_tiket' => $this->post('jumlah_tiket'),
            'total_harga'  => $this->post('total_harga')
        ];

        // Validasi Data Penting
        if (empty($data['id_transaksi']) || empty($data['id_wisata'])) {
             $this->response([
                'status' => false,
                'message' => 'Data tidak lengkap (id_transaksi atau id_wisata kosong)'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Panggil Model (Pastikan Transaksi_model punya fungsi insert_detail)
        $insert = $this->Transaksi_model->insert_detail($data);

        if ($insert) {
            $this->response([
                'status' => true,
                'message' => 'Detail Transaksi berhasil disimpan'
            ], REST_Controller::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal menyimpan detail ke database'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // ================= GET DATA =================
    public function index_get() {
        $data = $this->Transaksi_model->getAll();
        $this->response([
            'status' => true,
            'total' => count($data),
            'data' => $data
        ], REST_Controller::HTTP_OK);
    }
}