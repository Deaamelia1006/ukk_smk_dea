<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_rating extends CI_Model
{

    public function __construct()
    {
        $this->ensure_table();
    }

    private function ensure_table()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS ratings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_user INT NOT NULL,
                id_buku INT NOT NULL,
                rating TINYINT NOT NULL,
                komentar TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_rate (id_user, id_buku)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    public function upsert($id_user, $id_buku, $rating, $komentar = null)
    {
        $exists = $this->db->get_where('ratings', ['id_user' => $id_user, 'id_buku' => $id_buku])->row();
        $data = ['id_user' => $id_user, 'id_buku' => $id_buku, 'rating' => (int)$rating, 'komentar' => $komentar];
        if ($exists) {
            $this->db->where('id', $exists->id);
            return $this->db->update('ratings', $data);
        }
        return $this->db->insert('ratings', $data);
    }

    public function avg_for_book($id_buku)
    {
        $this->db->select('AVG(rating) as avg_rating, COUNT(*) as count');
        $this->db->where('id_buku', $id_buku);
        $row = $this->db->get('ratings')->row();
        return $row ? $row : (object)['avg_rating' => null, 'count' => 0];
    }

    public function list_for_book($id_buku)
    {
        $this->db->select('ratings.*, users.nama');
        $this->db->from('ratings');
        $this->db->join('users', 'users.id_user = ratings.id_user', 'left');
        $this->db->where('ratings.id_buku', $id_buku);
        $this->db->order_by('ratings.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
