<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_auth extends CI_Model {

    public function get_user($username) {
        $this->db->where('username', $username);
        return $this->db->get('users')->row();
    }
}
