<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Paket extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Paket_model');
    }

    // ================= GET ALL =================
    public function index_get() {
        $data = $this->Paket_model->getAll();

        $this->response([
            'status' => true,
            'data'   => $data
        ], REST_Controller::HTTP_OK);
    }

    // ================= GET BY ID =================
    public function detail_get($id = null) {

        if ($id == null) {
            $this->response([
                'status'  => false,
                'message' => 'ID tidak ditemukan'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $data = $this->Paket_model->getById($id);

        if ($data) {
            $this->response([
                'status' => true,
                'data'   => $data
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => false,
                'message' => 'Data tidak ada'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    // ================= CREATE =================
    public function index_post() {

        $data = [
            'nama_paket' => $this->post('nama_paket'),
            'durasi'     => $this->post('durasi'),
            'deskripsi'  => $this->post('deskripsi'),
            'fasilitas'  => $this->post('fasilitas'),
            'harga'      => $this->post('harga'),
            'gambar'     => $this->post('gambar')
        ];

        $insert_id = $this->Paket_model->insert($data);

        if ($insert_id) {

            $data['id_wisata'] = $insert_id;

            $this->response([
                'status'  => true,
                'message' => 'Paket wisata berhasil ditambahkan',
                'data'    => $data
            ], REST_Controller::HTTP_CREATED);

        } else {
            $this->response([
                'status'  => false,
                'message' => 'Gagal menambah paket wisata'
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

        $data = [
            'nama_paket' => $this->put('nama_paket'),
            'durasi'     => $this->put('durasi'),
            'deskripsi'  => $this->put('deskripsi'),
            'fasilitas'  => $this->put('fasilitas'),
            'harga'      => $this->put('harga'),
            'gambar'     => $this->put('gambar')
        ];

        $updated = $this->Paket_model->update($id, $data);

        if ($updated) {

            $data['id_wisata'] = $id;

            $this->response([
                'status'  => true,
                'message' => 'Paket wisata berhasil diupdate',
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
                'status'  => false,
                'message' => 'ID wajib'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        if ($this->Paket_model->delete($id)) {
            $this->response([
                'status'  => true,
                'message' => 'Paket wisata berhasil dihapus'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => false,
                'message' => 'Gagal hapus'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}
