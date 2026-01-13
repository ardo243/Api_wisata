<?php
class user_model extends CI_Model {

    public function register($data) {
        return $this->db->insert('akun', $data);
    }

    public function login($email) {
        return $this->db->get_where('akun', ['email' => $email])->row();
    }

    public function cekEmail($email) {
        return $this->db->get_where('akun', ['email' => $email])->num_rows();
    }
}
