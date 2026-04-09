<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_buku extends CI_Model
{

	public function __construct()
	{
		$this->ensure_table();
	}

	private function ensure_table()
	{
		$this->db->query("
            CREATE TABLE IF NOT EXISTS buku (
                id_buku INT AUTO_INCREMENT PRIMARY KEY,
                judul VARCHAR(255) NOT NULL,
                deskripsi TEXT NULL,
                pengarang VARCHAR(255) NOT NULL,
                penerbit VARCHAR(255) NULL,
                tahun_terbit INT NULL,
                stok INT DEFAULT 0,
                gambar VARCHAR(255) DEFAULT 'default.jpg'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");

		// Check if deskripsi column exists and add it if it doesn't
		$check_column = $this->db->query("SHOW COLUMNS FROM buku LIKE 'deskripsi'");
		$has_deskripsi = $check_column && $check_column->num_rows() > 0;

		if (!$has_deskripsi) {
			$this->db->query("
                ALTER TABLE buku 
                ADD COLUMN deskripsi TEXT NULL 
                AFTER judul
            ");
		}
	}

	public function get_all_buku()
	{
		return $this->db->get('buku')->result();
	}

	public function get_buku_by_id($id)
	{
		$this->db->where('id_buku', $id);
		return $this->db->get('buku')->row();
	}

	public function insert_buku($data)
	{
		return $this->db->insert('buku', $data);
	}

	public function update_buku($id, $data)
	{
		$this->db->where('id_buku', $id);
		return $this->db->update('buku', $data);
	}

	public function delete_buku($id)
	{
		$this->db->where('id_buku', $id);
		return $this->db->delete('buku');
	}

	public function kurangi_stok($id_buku)
	{
		$this->db->where('id_buku', $id_buku);
		$this->db->where('stok >', 0);
		$this->db->set('stok', 'stok - 1', FALSE);
		return $this->db->update('buku');
	}

	public function tambah_stok($id_buku)
	{
		$this->db->where('id_buku', $id_buku);
		$this->db->set('stok', 'stok + 1', FALSE);
		return $this->db->update('buku');
	}

	public function cek_stok($id_buku)
	{
		$this->db->select('stok');
		$this->db->where('id_buku', $id_buku);
		$result = $this->db->get('buku')->row();
		return $result ? $result->stok : 0;
	}
}
