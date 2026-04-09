<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class M_notification extends CI_Model
{

    public function __construct()
    {
        $this->ensure_table();
    }

    private function ensure_table()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_user INT NOT NULL,
                message VARCHAR(255) NOT NULL,
                link VARCHAR(255) NULL,
                is_read TINYINT(1) DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    public function add($id_user, $message, $link = null)
    {
        return $this->db->insert('notifications', [
            'id_user' => $id_user,
            'message' => $message,
            'link' => $link
        ]);
    }

    public function bulk_add($user_ids, $message, $link = null)
    {
        foreach ($user_ids as $uid) {
            $this->add($uid, $message, $link);
        }
        return true;
    }

    public function list_by_user($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('notifications')->result();
    }

    public function mark_read($id, $id_user)
    {
        $this->db->where('id', $id);
        $this->db->where('id_user', $id_user);
        return $this->db->update('notifications', ['is_read' => 1]);
    }

    public function count_unread($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('is_read', 0);
        return $this->db->count_all_results('notifications');
    }

    public function mark_all_read($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->update('notifications', ['is_read' => 1]);
    }
}
