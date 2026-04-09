<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_auth');
    }

    public function index() {
        if ($this->session->userdata('role')) {
            $role = $this->session->userdata('role');
            redirect(in_array($role, ['admin', 'superadmin']) ? 'admin' : 'user');
        }
        $this->load->view('auth/login');
    }

    public function process_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->M_auth->get_user($username);

        // Check if user exists and password matches (MD5 for legacy/simple request)
        if ($user && $user->password === md5($password)) {
            $session_data = [
                'id_user' => $user->id_user,
                'nama' => $user->nama,
                'role' => $user->role,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($session_data);
            
            redirect(in_array($user->role, ['admin', 'superadmin']) ? 'admin' : 'user');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
