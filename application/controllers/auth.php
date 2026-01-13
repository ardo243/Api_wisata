<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
use chriskacerguis\RestServer\RestController;

class Auth extends RestController {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('User_model'); 
        $this->load->library('session'); 
    }

    public function index_get() {
        $this->response([
            'status' => true,
            'message' => 'Auth API aktif'
        ], RestController::HTTP_OK);
    }

    // REGISTER
    public function register_post() {
        $username  = $this->post('username');
        $email     = $this->post('email');
        $password  = $this->post('password');
        $no_telpon = $this->post('no_telpon');

        if (empty($username) || empty($email) || empty($password) || empty($no_telpon)) {
            $this->response([
                'status'  => false,
                'message' => 'Username, email, password, dan no telepon harus diisi'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->response([
                'status'  => false,
                'message' => 'Format email tidak valid'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        if ($this->User_model->cekEmail($email) > 0) {
            $this->response([
                'status'  => false,
                'message' => 'Email sudah terdaftar'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $data_simpan = [
            'username'  => $username,
            'email'     => $email,
            'no_telpon' => $no_telpon,
            'password'  => $password 
        ];

        $insert_id = $this->User_model->register($data_simpan);

        if ($insert_id) {
            $this->response([
                'status'  => true,
                'message' => 'Registrasi berhasil',
                'data'    => [
                    'id_user'   => $insert_id,
                    'username'  => $username,
                    'email'     => $email,
                    'no_telpon' => $no_telpon
                ]
            ], RestController::HTTP_CREATED);

        } else {
            $this->response([
                'status'  => false,
                'message' => 'Gagal menyimpan data'
            ], RestController::HTTP_BAD_REQUEST);
        }
    }

    // LOGIN
    public function login_post() {
        $email    = $this->post('email');
        $password = $this->post('password');

        if (empty($email) || empty($password)) {
            $this->response([
                'status' => false,
                'message' => 'Email dan password harus diisi'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $user = $this->User_model->login($email);

        if (!$user || $password != $user->password) {
            $this->response([
                'status' => false,
                'message' => 'Email atau password salah'
            ], RestController::HTTP_UNAUTHORIZED);
            return;
        }

        // --- BAGIAN INI YANG SAYA PERBAIKI ---
        $session_data = [
            'id_user'   => $user->id_user,
            'username'  => $user->username,
            'email'     => $user->email,
            'no_telpon' => $user->no_telpon, // <--- INI PENTING!
            'logged_in' => TRUE
        ];
        // -------------------------------------
        
        $this->session->set_userdata($session_data);

        $this->response([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => $session_data
        ], RestController::HTTP_OK);
    }
}