<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Paket_model');
        $this->load->library('session');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $data['paket'] = $this->Paket_model->getAll();
        $this->load->view('admin/paket/list', $data);
    }

    public function create() {
        $this->load->view('admin/paket/form');
    }

    public function store() {
        $gambar = $this->_uploadImage();

        $data = [
            'nama_paket' => $this->input->post('nama_paket'),
            'durasi'     => $this->input->post('durasi'),
            'deskripsi'  => $this->input->post('deskripsi'),
            'fasilitas'  => $this->input->post('fasilitas'),
            'harga'      => $this->input->post('harga'),
            'gambar'     => $gambar
        ];

        $this->Paket_model->insert($data);
        redirect('admin/paket');
    }

    public function edit($id) {
        $data['paket'] = $this->Paket_model->getById($id);
        $this->load->view('admin/paket/form', $data);
    }

    public function update($id) {
        $gambar = $this->_uploadImage();

        if ($gambar == 'default.jpg') {
            $gambar = $this->input->post('old_gambar');
        }

        $data = [
            'nama_paket' => $this->input->post('nama_paket'),
            'durasi'     => $this->input->post('durasi'),
            'deskripsi'  => $this->input->post('deskripsi'),
            'fasilitas'  => $this->input->post('fasilitas'),
            'harga'      => $this->input->post('harga'),
            'gambar'     => $gambar
        ];

        $this->Paket_model->update($id, $data);
        redirect('admin/paket');
    }

    public function delete($id) {
        $item = $this->Paket_model->getById($id);
        if ($item->gambar != "default.jpg") {
            $filename = explode(".", $item->gambar)[0];
            array_map('unlink', glob(FCPATH . "gambar/$filename.*"));
        }

        $this->Paket_model->delete($id);
        redirect('admin/paket');
    }

    private function _uploadImage()
    {
        $config['upload_path']          = './gambar/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['file_name']            = 'paket_' . time();
        $config['overwrite']			= true;
        $config['max_size']             = 4096; // 4MB

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar_file')) {
            return $this->upload->data('file_name');
        }
        
        return "default.jpg";
    }
}
