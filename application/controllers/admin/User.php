<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('session');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $data['users'] = $this->user_model->getAll();
        $this->load->view('admin/user/list', $data);
    }

    public function delete($id) {
        $this->user_model->delete($id);
        redirect('admin/user');
    }
}
