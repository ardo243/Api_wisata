<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Detail_Transaksi extends REST_Controller {

    public function __construct($config = 'rest') {
        parent::__construct($config);
        $this->load->model('Detail_Transaksi_model');
        $this->load->library('session');
    }

    // ================= 1. GET ALL TRANSAKSI =================
    // Method: GET 
    // URL: http://localhost/api/transaksi
    public function index_get() {
        $data = $this->Detail_Transaksi_model->get_all();

        if ($data) {
            $this->response([
                'status' => true,
                'data' => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Data transaksi kosong'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

        // ================= 2. CREATE TRANSAKSI =================
    // Method: POST
    // URL: http://localhost/api/transaksi
    public function index_post() {
        // [PERBAIKAN 1]: Hapus pengecekan session ketat untuk API Android
        // atau jika ingin aman, cek apakah email dikirim
        
        // Ambil data dari POST (Kiriman Android)
        $tanggal = $this->post('tanggal', TRUE);
        if (empty($tanggal)) {
            $tanggal = date('Y-m-d H:i:s');  // Set tanggal otomatis jika tidak dikirim
        }

        $data = [
            'id_transaksi'  => $this->post('id_transaksi', TRUE),
            'tanggal'       => $tanggal,
            'jumlah_tiket'  => $this->post('jumlah_tiket', TRUE),
            'total_harga'   => $this->post('total_harga', TRUE),
            'id_wisata'     => $this->post('id_wisata', TRUE)  // Tambah id_wisata
            // Email dihapus karena sudah di tabel transaksi
        ];

        // VALIDASI INPUT
        // Pastikan id_transaksi dan email juga dicek
        $fields_to_check = ['id_transaksi', 'tanggal', 'jumlah_tiket', 'total_harga', 'id_wisata'];
        foreach ($fields_to_check as $field) {
            if (empty($data[$field])) {
                $this->response([
                    'status' => false,
                    'message' => 'Data tidak lengkap. Field ' . $field . ' harus diisi (dikirim dari Android).'
                ], REST_Controller::HTTP_BAD_REQUEST);
                return;
            }
        }

        // SIMPAN KE DATABASE
        $insert_id = $this->Detail_Transaksi_model->insert($data);
        
        if ($insert_id) {
            // Tambahkan ID baru ke data response
            $data['id_detail'] = $insert_id;
            
            $this->response([
                'status' => true,
                'message' => 'Detail Transaksi berhasil disimpan',
                'data' => $data
            ], REST_Controller::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal menyimpan transaksi ke database'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // ================= 3. DETAIL TRANSAKSI =================
    // Method: GET
    // URL: http://localhost/api/transaksi/detail/5
    public function detail_get($id = null) {
        if ($id === null) {
            $id = $this->get('id');
        }

        if (!$id) {
            $this->response([
                'status' => false,
                'message' => 'ID Transaksi diperlukan'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $data = $this->Detail_Transaksi_model->getById($id);

        if ($data) {
            $this->response([
                'status' => true,
                'data' => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Data transaksi tidak ditemukan'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    // ================= 4. UPDATE TRANSAKSI =================
    // Method: PUT
    // URL: http://localhost/api/transaksi/5
    public function index_put($id = null) {
        if ($id === null) {
            $this->response([
                'status' => false,
                'message' => 'ID Transaksi diperlukan'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $data = [
            'tanggal'       => $this->put('tanggal', TRUE),
            'jumlah_tiket'  => $this->put('jumlah_tiket', TRUE),
            'total_harga'   => $this->put('total_harga', TRUE)
        ];

        // VALIDASI INPUT
        if (in_array(null, $data, true) || in_array('', $data, true)) {
            $this->response([
                'status' => false,
                'message' => 'Data tidak lengkap. Semua field harus diisi.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        if ($this->Transaksi_model->update($id, $data)) {
            $this->response([
                'status' => true,
                'message' => 'Transaksi berhasil diupdate'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal update transaksi'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    // ================= 5. DELETE TRANSAKSI =================
    // Method: DELETE
    // URL: http://localhost/api/transaksi/5
    public function index_delete($id = null) {
        if ($id === null) {
            $this->response([
                'status' => false,
                'message' => 'ID Transaksi diperlukan'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        if ($this->Detail_Transaksi_model->delete($id)) {
            $this->response([
                'status' => true,
                'message' => 'Transaksi berhasil dihapus'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal hapus transaksi'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}