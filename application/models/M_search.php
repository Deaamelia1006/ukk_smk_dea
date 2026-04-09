<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_search extends CI_Model
{

    public function __construct()
    {
        $this->ensure_table();
    }

    private function ensure_table()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS search_history (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_user INT DEFAULT NULL,
                query VARCHAR(255) NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    public function log($id_user, $query)
    {
        $q = trim($query);
        if ($q === '') return false;
        return $this->db->insert('search_history', [
            'id_user' => $id_user ?: null,
            'query' => $q
        ]);
    }

    public function recent_by_user($id_user, $limit = 5)
    {
        if (!$id_user) return [];
        $this->db->select('query');
        $this->db->from('search_history');
        $this->db->where('id_user', $id_user);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $rows = $this->db->get()->result();
        $unique = [];
        foreach ($rows as $r) {
            if (!in_array($r->query, $unique)) $unique[] = $r->query;
        }
        return $unique;
    }

    public function trending($limit = 5)
    {
        $this->db->select('query, COUNT(*) as total');
        $this->db->from('search_history');
        $this->db->group_by('query');
        $this->db->order_by('total', 'DESC');
        $this->db->limit($limit);
        $rows = $this->db->get()->result();
        return $rows;
    }
}
