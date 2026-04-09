<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_subscription extends CI_Model
{

    public function __construct()
    {
        $this->ensure_table();
    }

    private function ensure_table()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS book_subscriptions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_user INT NOT NULL,
                id_buku INT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_sub (id_user, id_buku)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    public function is_subscribed($id_user, $id_buku)
    {
        return $this->db->get_where('book_subscriptions', ['id_user' => $id_user, 'id_buku' => $id_buku])->row() ? true : false;
    }

    public function add($id_user, $id_buku)
    {
        if (!$this->is_subscribed($id_user, $id_buku)) {
            return $this->db->insert('book_subscriptions', ['id_user' => $id_user, 'id_buku' => $id_buku]);
        }
        return true;
    }

    public function remove($id_user, $id_buku)
    {
        return $this->db->delete('book_subscriptions', ['id_user' => $id_user, 'id_buku' => $id_buku]);
    }

    public function get_users_by_book($id_buku)
    {
        $this->db->select('id_user');
        $rows = $this->db->get_where('book_subscriptions', ['id_buku' => $id_buku])->result();
        $ids = [];
        foreach ($rows as $r) {
            $ids[] = $r->id_user;
        }
        return $ids;
    }

    public function get_by_user($id_user)
    {
        $this->db->select('buku.*');
        $this->db->from('book_subscriptions');
        $this->db->join('buku', 'buku.id_buku = book_subscriptions.id_buku');
        $this->db->where('book_subscriptions.id_user', $id_user);
        return $this->db->get()->result();
    }
}
