<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';

class Transaksi extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Transaksi_model');
    }

    // ================= CREATE =================
    public function index_post() {

        $email      = $this->post('email');
        $jumlah_tic = $this->post('jumlah_tic');
        $harga      = $this->post('harga');

        // Validasi
        if (empty($email) || empty($jumlah_tic) || empty($harga)) {
            $this->response([
                'status' => false,
                'message' => 'Email, jumlah tiket, dan harga wajib diisi'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $data = [
            'email' => $email,
            'jumlah_tic' => $jumlah_tic,
            'harga' => $harga,
            'tanggal_pesan' => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->Transaksi_model->insert($data);

        if ($insert_id) {
            $data['id_detail'] = $insert_id;

            $this->response([
                'status' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => $data
            ], REST_Controller::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal menyimpan transaksi'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // ================= READ =================
    public function index_get() {
        $data = $this->Transaksi_model->getAll();

        $this->response([
            'status' => true,
            'total' => count($data),
            'data' => $data
        ], REST_Controller::HTTP_OK);
    }
}
