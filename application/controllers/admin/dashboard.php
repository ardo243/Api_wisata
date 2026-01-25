<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function index()
    {
        $data = [
            'admin_name'    => 'Admin',
            'wisata'        => 10,
            'admin'         => 1,
            'users_count'   => 25,
            'bookings_count'=> 7
        ];

        $this->load->view('admin/Dashboard', $data);
    }
}
