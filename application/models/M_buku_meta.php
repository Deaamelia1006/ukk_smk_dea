<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_buku_meta extends CI_Model {

    public function __construct() {
        $this->ensure_table();
    }

    private function ensure_table() {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS buku_meta (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_buku INT NOT NULL UNIQUE,
                isbn VARCHAR(32) NULL,
                pdf_url VARCHAR(255) NULL,
                segera_hadir TINYINT(1) DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    public function get($id_buku) {
        return $this->db->get_where('buku_meta', ['id_buku' => $id_buku])->row();
    }

    public function get_by_books($book_ids) {
        if (empty($book_ids)) {
            return [];
        }
        
        $this->db->where_in('id_buku', $book_ids);
        $result = $this->db->get('buku_meta')->result();
        
        $meta_map = [];
        foreach ($result as $meta) {
            $meta_map[$meta->id_buku] = $meta;
        }
        
        return $meta_map;
    }

    public function insert($data) {
        return $this->db->insert('buku_meta', $data);
    }

    public function update($id_buku, $data) {
        $this->db->where('id_buku', $id_buku);
        return $this->db->update('buku_meta', $data);
    }

    public function upsert($id_buku, $pdf_url = null, $segera_hadir = 0, $isbn = null) {
        $row = $this->get($id_buku);
        $data = [
            'id_buku' => $id_buku,
            'isbn' => $isbn,
            'pdf_url' => $pdf_url,
            'segera_hadir' => $segera_hadir
        ];
        
        if ($row) {
            return $this->update($id_buku, $data);
        } else {
            return $this->insert($data);
        }
    }

    public function delete($id_buku) {
        $this->db->where('id_buku', $id_buku);
        return $this->db->delete('buku_meta');
    }
}
