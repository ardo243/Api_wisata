<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    public function index() {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }
        $this->load->view('admin/login');
    }

    public function auth() {
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $this->load->model('User_model');
        $user = $this->User_model->login($email);

        if ($user) {
            if ($password === $user->password) {
                
                if ($user->role === 'admin') {
                    $session_data = [
                        'admin_logged_in' => TRUE,
                        'admin_name'      => $user->username,
                        'role'            => $user->role
                    ];
                    $this->session->set_userdata($session_data);
                    redirect('admin/dashboard');
                } else {
                     $this->session->set_flashdata('error', 'Akun Anda bukan Admin!');
                     redirect('admin/login');
                }

            } else {
                $this->session->set_flashdata('error', 'Password salah!');
                redirect('admin/login');
            }
        } else {
            $this->session->set_flashdata('error', 'Email tidak terdaftar!');
            redirect('admin/login');
        }
    }

    public function logout() {
        $this->session->unset_userdata('admin_logged_in');
        $this->session->unset_userdata('admin_name');
        redirect('admin/login');
    }
}
