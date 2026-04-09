<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_favorite extends CI_Model {

    public function __construct() {
        $this->ensure_table();
    }

    private function ensure_table() {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS favorites (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_user INT NOT NULL,
                id_buku INT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_fav (id_user, id_buku)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    public function is_favorited($id_user, $id_buku) {
        return $this->db->get_where('favorites', ['id_user' => $id_user, 'id_buku' => $id_buku])->row() ? true : false;
    }

    public function add($id_user, $id_buku) {
        if (!$this->is_favorited($id_user, $id_buku)) {
            return $this->db->insert('favorites', ['id_user' => $id_user, 'id_buku' => $id_buku]);
        }
        return true;
    }

    public function remove($id_user, $id_buku) {
        return $this->db->delete('favorites', ['id_user' => $id_user, 'id_buku' => $id_buku]);
    }

    public function get_by_user($id_user) {
        $this->db->select('buku.*');
        $this->db->from('favorites');
        $this->db->join('buku', 'buku.id_buku = favorites.id_buku');
        $this->db->where('favorites.id_user', $id_user);
        return $this->db->get()->result();
    }
}
