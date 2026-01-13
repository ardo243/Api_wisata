<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';

class Ulasan extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Ulasan_model');
        // Set timezone agar waktu created_at sesuai waktu lokal (WIB)
        date_default_timezone_set('Asia/Jakarta'); 
    }

    // GET ulasan
    public function index_get() {
        $id_wisata = $this->get('id_wisata');
        $tipe      = $this->get('tipe');

        // Validasi input
        if (!$id_wisata || !$tipe) {
            $this->response([
                'status' => false,
                'message' => 'Parameter id_wisata dan tipe wajib diisi'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Panggil Model
        $data = $this->Ulasan_model->getByWisata($id_wisata, $tipe);

        // Kirim Response JSON
        $this->response([
            'status' => true,
            'total'  => count($data),
            'data'   => $data
        ], REST_Controller::HTTP_OK);
    }

    // POST ulasan
    public function index_post() {
        // Siapkan data untuk disimpan
        $data = [
            'id_user'   => $this->post('id_user'),
            'id_wisata' => $this->post('id_wisata'),
            'komentar'  => $this->post('komentar'),
            'tipe'      => $this->post('tipe'),
            'created_at'=> date('Y-m-d H:i:s') // Isi waktu otomatis
        ];

        // Validasi kelengkapan data
        if (!$data['id_user'] || !$data['id_wisata'] || !$data['komentar'] || !$data['tipe']) {
            $this->response([
                'status' => false,
                'message' => 'Data tidak lengkap. id_user, id_wisata, komentar, dan tipe harus diisi.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Simpan ke Database via Model
        $insert_id = $this->Ulasan_model->insert($data);

        if ($insert_id) {
            // Berhasil
            $data['id_ulasan'] = $insert_id; // Sertakan ID baru di response
            
            $this->response([
                'status' => true,
                'message' => 'Ulasan berhasil ditambahkan',
                'data' => $data
            ], REST_Controller::HTTP_CREATED);
        } else {
            // Gagal
            $this->response([
                'status' => false,
                'message' => 'Gagal menyimpan data ke database'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}