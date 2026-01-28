<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Destinasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Destinasi_model');
        $this->load->library('session');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $data['destinasi'] = $this->Destinasi_model->getAll();
        $this->load->view('admin/destinasi/list', $data);
    }

    public function create() {
        $this->load->view('admin/destinasi/form');
    }

    public function store() {
        $gambar = $this->_uploadImage();

        $data = [
            'nama_wisata' => $this->input->post('nama_wisata'),
            'deskripsi'   => $this->input->post('deskripsi'),
            'jam_op'      => $this->input->post('jam_op'),
            'harga_masuk' => $this->input->post('harga_masuk'),
            'lokasi'      => $this->input->post('lokasi'),
            'gambar'      => $gambar
        ];

        if ($this->Destinasi_model->insert($data)) {
            redirect('admin/destinasi');
        } else {
            redirect('admin/destinasi/create');
        }
    }

    public function edit($id) {
        $data['destinasi'] = $this->Destinasi_model->getById($id);
        $this->load->view('admin/destinasi/form', $data);
    }

    public function update($id) {
        $gambar = $this->_uploadImage();
        
        if ($gambar == 'default.jpg') {
            $gambar = $this->input->post('old_gambar');
        }

        $data = [
            'nama_wisata' => $this->input->post('nama_wisata'),
            'deskripsi'   => $this->input->post('deskripsi'),
            'jam_op'      => $this->input->post('jam_op'),
            'harga_masuk' => $this->input->post('harga_masuk'),
            'lokasi'      => $this->input->post('lokasi'),
            'gambar'      => $gambar
        ];

        $this->Destinasi_model->update($id, $data);
        redirect('admin/destinasi');
    }

    public function delete($id) {
        $destinasi = $this->Destinasi_model->getById($id);
        if ($destinasi->gambar != "default.jpg") {
            $filename = explode(".", $destinasi->gambar)[0];
            array_map('unlink', glob(FCPATH . "gambar/$filename.*"));
        }
        
        $this->Destinasi_model->delete($id);
        redirect('admin/destinasi');
    }

    private function _uploadImage()
    {
        $config['upload_path']          = './gambar/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['file_name']            = 'destinasi_' . time(); 
        $config['overwrite']			= true;
        $config['max_size']             = 4096; // 4MB

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar_file')) {
            return $this->upload->data('file_name');
        }
        
        return "default.jpg";
    }
}
