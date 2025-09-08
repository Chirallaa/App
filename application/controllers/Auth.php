<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }
    public function index() {
        $this->load->view('login_view');
    }

    public function login() {
        if ($this->input->post()) {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password', TRUE);

           $user = $this->User_model->get_user($username, $password);

if ($user) {
    $this->session->set_userdata('user_id', $user->id);
    $this->session->set_userdata('username', $user->username);

    $this->load->view('dashboard_view', ['user' => $user]);

} else {
    $data['error'] = 'Username atau password salah';
    $this->load->view('login_view', $data);
}
        } else {
            $this->load->view('login_view');
        }
    }

    public function dashboard() {
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        echo "Selamat datang, Anda berhasil login!";
         echo "<br><a href='".site_url('produk')."'>Produk</a>";
          echo "<br><a href='".site_url('penjualan')."'>Penjualan</a>";
        echo "<br><a href='".site_url('auth/logout')."'>Logout</a>";
    }

    public function logout() {
        $this->session->unset_userdata('user_id');
        redirect('auth/login');
    }
}
