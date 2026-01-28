<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kuliner extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Kuliner_model');
        $this->load->library('session');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $data['kuliner'] = $this->Kuliner_model->getAll();
        $this->load->view('admin/kuliner/list', $data);
    }

    public function create() {
        $this->load->view('admin/kuliner/form');
    }

    public function store() {
        $gambar = $this->_uploadImage();

        $data = [
            'nama_tempat' => $this->input->post('nama_tempat'),
            'deskripsi'   => $this->input->post('deskripsi'),
            'jam_op'      => $this->input->post('jam_op'),
            'lokasi'      => $this->input->post('lokasi'),
            'gambar'      => $gambar
        ];

        $this->Kuliner_model->insert($data);
        redirect('admin/kuliner');
    }

    public function edit($id) {
        $data['kuliner'] = $this->Kuliner_model->getById($id);
        $this->load->view('admin/kuliner/form', $data);
    }

    public function update($id) {
        $gambar = $this->_uploadImage();
        
        if ($gambar == 'default.jpg') {
            $gambar = $this->input->post('old_gambar');
        }

        $data = [
            'nama_tempat' => $this->input->post('nama_tempat'),
            'deskripsi'   => $this->input->post('deskripsi'),
            'jam_op'      => $this->input->post('jam_op'),
            'lokasi'      => $this->input->post('lokasi'),
            'gambar'      => $gambar
        ];

        $this->Kuliner_model->update($id, $data);
        redirect('admin/kuliner');
    }

    public function delete($id) {

        $item = $this->Kuliner_model->getById($id);
        if ($item->gambar != "default.jpg") {
            $filename = explode(".", $item->gambar)[0];
            array_map('unlink', glob(FCPATH . "gambar/$filename.*"));
        }

        $this->Kuliner_model->delete($id);
        redirect('admin/kuliner');
    }

    private function _uploadImage()
    {
        $config['upload_path']          = './gambar/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['file_name']            = 'kuliner_' . time();
        $config['overwrite']			= true;
        $config['max_size']             = 4096; 

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar_file')) {
            return $this->upload->data('file_name');
        }
        
        return "default.jpg";
    }
}
