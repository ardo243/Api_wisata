<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Kuliner extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Kuliner_model');
    }

    // ================= GET ALL =================
    public function index_get() {
        $data = $this->Kuliner_model->getAll();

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

        $data = $this->Kuliner_model->getById($id);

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
            'nama_tempat' => $this->post('nama_tempat'),
            'lokasi'      => $this->post('lokasi'),
            'jam_op'      => $this->post('jam_op'),
            'deskripsi'   => $this->post('deskripsi'),
            'gambar'      => $this->post('gambar')
        ];

        $insert_id = $this->Kuliner_model->insert($data);

        if ($insert_id) {

            $data['id_kuliner'] = $insert_id;

            $this->response([
                'status'  => true,
                'message' => 'Kuliner berhasil ditambahkan',
                'data'    => $data
            ], REST_Controller::HTTP_CREATED);

        } else {
            $this->response([
                'status'  => false,
                'message' => 'Gagal menambah kuliner'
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
            'nama_tempat' => $this->put('nama_tempat'),
            'lokasi'      => $this->put('lokasi'),
            'jam_op'      => $this->put('jam_op'),
            'deskripsi'   => $this->put('deskripsi'),
            'gambar'      => $this->put('gambar')
        ];

        $updated = $this->Kuliner_model->update($id, $data);

        if ($updated) {

            $data['id_kuliner'] = $id;

            $this->response([
                'status'  => true,
                'message' => 'Kuliner berhasil diupdate',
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

        if ($this->Kuliner_model->delete($id)) {
            $this->response([
                'status'  => true,
                'message' => 'Kuliner berhasil dihapus'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => false,
                'message' => 'Gagal hapus'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}
