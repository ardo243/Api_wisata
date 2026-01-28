<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Transaksi_model');
        $this->load->library('session');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $data['transaksi'] = $this->Transaksi_model->getAll();
        $this->load->view('admin/transaksi/list', $data);
    }

    public function detail($id) {
        $data['transaksi'] = $this->Transaksi_model->getById($id);
        $this->load->view('admin/transaksi/detail', $data);
    }

    public function update_status() {
        $id = $this->input->post('id_detail');
        $status = $this->input->post('status');

        if ($this->Transaksi_model->updateStatus($id, $status)) {
            $this->session->set_flashdata('success', 'Status transaksi berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status');
        }
        redirect('admin/transaksi/detail/'.$id);
    }
}
