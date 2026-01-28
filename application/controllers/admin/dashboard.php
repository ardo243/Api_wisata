<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $this->load->model('Destinasi_model');
        $this->load->model('user_model');
        $this->load->model('Transaksi_model');

        $data = [
            'admin_name'    => 'Admin Diswist', 
            'wisata'        => $this->db->count_all('wisata'),
            'admin'         => 1, 
            'users_count'   => $this->db->count_all('akun'),
            'bookings_count'=> $this->db->count_all('transaksi'),
            'bookings'      => $this->Transaksi_model->getAll()
        ];

        $this->load->view('admin/Dashboard', $data);
    }
}
