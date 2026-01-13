<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';

class Riwayat extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Riwayat_model');
    }

    public function index_get() {
        $email = $this->get('email');

        if (!$email) {
            $this->response([
                'status' => false,
                'message' => 'Email wajib diisi'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $data = $this->Riwayat_model->getByEmail($email);

        if ($data) {
            $this->response([
                'status' => true,
                'data' => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => true, // Tetap true tapi data kosong
                'message' => 'Belum ada riwayat transaksi',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
    }
}