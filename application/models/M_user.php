<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

    public function __construct() {
        $this->ensure_table();
    }

    private function ensure_table() {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS users (
                id_user INT AUTO_INCREMENT PRIMARY KEY,
                nama VARCHAR(255) NOT NULL,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin','user','superadmin') NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        $col = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'")->row();
        if ($col && strpos($col->Type, 'superadmin') === false) {
            $this->db->query("ALTER TABLE users MODIFY COLUMN role ENUM('admin','user','superadmin') NOT NULL");
        }
    }

    public function get_all_users() {
        return $this->db->get('users')->result();
    }

    public function get_user_by_id($id) {
        $this->db->where('id_user', $id);
        return $this->db->get('users')->row();
    }

    public function insert_user($data) {
        return $this->db->insert('users', $data);
    }

    public function update_user($id, $data) {
        $this->db->where('id_user', $id);
        return $this->db->update('users', $data);
    }

    public function delete_user($id) {
        $this->db->where('id_user', $id);
        return $this->db->delete('users');
    }
}
