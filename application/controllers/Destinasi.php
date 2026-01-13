<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';

class Destinasi extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Destinasi_model');
    }

    // ================= GET ALL =================
    public function index_get() {
        $data = $this->Destinasi_model->getAll();

        $this->response([
            'status' => true,
            'data' => $data
        ], REST_Controller::HTTP_OK);
    }

    // ================= GET BY ID =================
    public function detail_get($id = null) {
        if ($id == null) {
            $this->response([
                'status' => false,
                'message' => 'ID tidak ditemukan'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $data = $this->Destinasi_model->getById($id);

        if ($data) {
            $this->response([
                'status' => true,
                'data' => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Data tidak ada'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    // ================= CREATE =================
    public function index_post() {

        $data = [
            'nama_wisata' => $this->post('nama_wisata'),
            'deskripsi'      => $this->post('deskripsi'),
            'gambar'         => $this->post('gambar'),
            'jam_op'         => $this->post('jam_op'),
            'harga_masuk'    => $this->post('harga_masuk'),
            'lokasi'         => $this->post('lokasi')
        ];
       // ================= INSERT =================
    $insert_id = $this->Destinasi_model->insert($data);

    if ($insert_id) {

        // tambahkan ID ke response
        $data['id_wisata'] = $insert_id;

        $this->response([
            'status'  => true,
            'message' => 'Destinasi berhasil ditambahkan',
            'data'    => $data
        ], REST_Controller::HTTP_CREATED);

    } else {

        $this->response([
            'status'  => false,
            'message' => 'Gagal menambah destinasi'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }
}

// ================= UPDATE =================
public function index_put($id = null) {
    if ($id == null) {
        $this->response([
            'status'  => false,
            'message' => 'ID wajib'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }
    // ================= DATA SESUAI KOLOM DB =================
        $data = [
            'nama_wisata' => $this->put ('nama_wisata'),
            'deskripsi'      => $this->put('deskripsi'),
            'gambar'         => $this->put('gambar'),
            'jam_op'         => $this->put('jam_op'),
            'harga_masuk'    => $this->put('harga_masuk'),
            'lokasi'         => $this->put('lokasi')
        ];

    // ================= UPDATE =================
    $updated = $this->Destinasi_model->update($id, $data);
    if ($updated) {
      // tambahkan ID ke response
        $data['id_wisata'] = $id;

        $this->response([
            'status'  => true,
            'message' => 'Destinasi berhasil diupdate',
            'data'    => $data
        ], REST_Controller::HTTP_OK);
    } else {
        $this->response([
            'status'  => false,
            'message' => 'Gagal update'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }
}
    // ================= DELETE =================
    public function index_delete($id = null) {

        if ($id == null) {
            $this->response([
                'status' => false,
                'message' => 'ID wajib'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        if ($this->Destinasi_model->delete($id)) {
            $this->response([
                'status' => true,
                'message' => 'Destinasi dihapus'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal hapus'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}
