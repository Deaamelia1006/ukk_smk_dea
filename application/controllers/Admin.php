<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $role = $this->session->userdata('role');
        if (!in_array($role, ['admin', 'superadmin'])) {
            redirect('auth');
        }
        // Load model untuk notifikasi peminjaman terlambat di semua halaman
        $this->load->model('M_peminjaman');
        
        // Update denda otomatis untuk peminjaman yang terlambat
        $this->M_peminjaman->update_denda_otomatis();
    }

    public function index()
    {
        $this->load->model('M_buku');
        $this->load->model('M_peminjaman');
        $this->load->model('M_user');

        $data['total_buku']       = $this->db->table_exists('buku') ? $this->db->count_all('buku') : 0;
        $data['total_peminjaman'] = $this->db->table_exists('peminjaman') ? $this->M_peminjaman->count_all_peminjaman() : 0;
        $data['total_user']       = $this->db->table_exists('users') ? $this->db->count_all('users') : 0;
        $data['peminjaman_aktif'] = $this->db->table_exists('peminjaman') ? $this->M_peminjaman->count_peminjaman_aktif() : 0;
        $data['peminjaman_terlambat'] = $this->db->table_exists('peminjaman') ? $this->M_peminjaman->count_peminjaman_terlambat() : 0;
        
        // Update denda otomatis dan hitung total denda
        $updated_count = $this->M_peminjaman->update_denda_otomatis();
        $data['denda_updated_count'] = $updated_count;

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function status()
    {
        $data['base_url'] = $this->config->item('base_url');
        $data['index_page'] = $this->config->item('index_page');
        $data['host'] = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $data['server'] = isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : 'unknown';
        $data['php_version'] = PHP_VERSION;
        $data['ci_version'] = defined('CI_VERSION') ? CI_VERSION : '3.x';
        $data['db_ok'] = $this->db->simple_query('SELECT 1');
        $data['tables'] = $this->db->list_tables();
        $data['has_buku'] = in_array('buku', $data['tables']);
        $data['has_users'] = in_array('users', $data['tables']);
        $data['has_peminjaman'] = in_array('peminjaman', $data['tables']);
        $data['mod_rewrite'] = function_exists('apache_get_modules') ? in_array('mod_rewrite', apache_get_modules()) : null;
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/status', $data);
        $this->load->view('templates/footer');
    }
    // --- Book Management ---

    public function buku()
    {
        $this->load->model('M_buku');
        $data['buku'] = $this->M_buku->get_all_buku();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/buku/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_buku()
    {
        $this->load->model('M_buku');
        $this->ensure_buku_meta_table();

        // Validation
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('pengarang', 'Pengarang', 'required');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $data = [];
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/buku/form', $data);
            $this->load->view('templates/footer');
        } else {
            $data = [
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'pengarang' => $this->input->post('pengarang'),
                'penerbit' => $this->input->post('penerbit'),
                'tahun_terbit' => $this->input->post('tahun_terbit'),
                'stok' => $this->input->post('stok'),
                'gambar' => 'default.jpg' // Placeholder for now
            ];
            $ok = $this->M_buku->insert_buku($data);
            $new_id = $ok ? $this->db->insert_id() : 0;
            $pdf_url = $this->input->post('pdf_url');
            $segera_hadir = $this->input->post('segera_hadir') ? 1 : 0;
            $isbn = $this->input->post('isbn');
            if ($new_id) {
                $this->upsert_buku_meta($new_id, $pdf_url, $segera_hadir, $isbn);
                $this->session->set_flashdata('success', 'Buku berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan buku');
            }
            redirect('admin/buku');
        }
    }

    public function edit_buku($id)
    {
        $this->load->model('M_buku');
        $this->ensure_buku_meta_table();
        $data['buku'] = $this->M_buku->get_buku_by_id($id);
        $data['meta'] = $this->db->get_where('buku_meta', ['id_buku' => $id])->row();

        if (!$data['buku']) redirect('admin/buku');

        $this->form_validation->set_rules('judul', 'Judul', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/buku/form', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = [
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'pengarang' => $this->input->post('pengarang'),
                'penerbit' => $this->input->post('penerbit'),
                'tahun_terbit' => $this->input->post('tahun_terbit'),
                'stok' => $this->input->post('stok'),
            ];
            $old_stok = (int)$data['buku']->stok;
            $old_segera = $data['meta'] ? (int)$data['meta']->segera_hadir : 0;
            $this->M_buku->update_buku($id, $update_data);
            $pdf_url = $this->input->post('pdf_url');
            $segera_hadir = $this->input->post('segera_hadir') ? 1 : 0;
            $isbn = $this->input->post('isbn');
            $this->upsert_buku_meta($id, $pdf_url, $segera_hadir, $isbn);
            $new_stok = (int)$this->input->post('stok');
            $trigger_available = ($old_stok <= 0 && $new_stok > 0) || ($old_segera == 1 && $segera_hadir == 0);
            if ($trigger_available) {
                $this->load->model('M_subscription');
                $this->load->model('M_notification');
                $users = $this->M_subscription->get_users_by_book($id);
                if (!empty($users)) {
                    $msg = 'Buku "' . $this->input->post('judul') . '" sekarang tersedia';
                    $link = base_url('user/detail/' . $id);
                    $this->M_notification->bulk_add($users, $msg, $link);
                }
            }
            $this->session->set_flashdata('success', 'Buku berhasil diupdate');
            redirect('admin/buku');
        }
    }

    private function ensure_buku_meta_table()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS buku_meta (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_buku INT NOT NULL UNIQUE,
                isbn VARCHAR(32) NULL,
                pdf_url TEXT NULL,
                segera_hadir TINYINT(1) DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
    }

    private function upsert_buku_meta($id_buku, $pdf_url = null, $segera_hadir = 0, $isbn = null)
    {
        $this->ensure_buku_meta_table();
        $row = $this->db->get_where('buku_meta', ['id_buku' => $id_buku])->row();
        $data = [
            'id_buku' => $id_buku,
            'isbn' => $isbn,
            'pdf_url' => $pdf_url,
            'segera_hadir' => (int)$segera_hadir
        ];
        if ($row) {
            $this->db->where('id_buku', $id_buku);
            $this->db->update('buku_meta', $data);
        } else {
            $this->db->insert('buku_meta', $data);
        }
    }

    public function hapus_buku($id)
    {
        $this->load->model('M_buku');
        $this->M_buku->delete_buku($id);
        $this->session->set_flashdata('success', 'Buku berhasil dihapus');
        redirect('admin/buku');
    }

    public function scan_buku()
    {
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/buku/scan');
        $this->load->view('templates/footer');
    }

    // --- Peminjaman Management ---

    public function peminjaman()
    {
        $this->load->model('M_peminjaman');
        // Gunakan fungsi baru yang menghitung denda otomatis
        $data['peminjaman'] = $this->M_peminjaman->get_all_peminjaman_with_denda();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/peminjaman/index', $data);
        $this->load->view('templates/footer');
    }
    public function tambah_peminjaman()
    {
        $this->load->model('M_peminjaman');
        $this->load->model('M_buku');
        $this->load->model('M_user');

        $data['buku']  = $this->M_buku->get_all_buku();
        $data['users'] = $this->M_user->get_all_users();

        $this->form_validation->set_rules('id_user', 'Peminjam', 'required');
        $this->form_validation->set_rules('id_buku', 'Buku', 'required');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/peminjaman/form', $data);
            $this->load->view('templates/footer');
        } else {
            $id_buku = $this->input->post('id_buku');
            $status = 'dipinjam';

            // Cek stok jika status dipinjam
            if ($status == 'dipinjam') {
                $stok = $this->M_buku->cek_stok($id_buku);
                if ($stok <= 0) {
                    $this->session->set_flashdata('error', 'Stok buku habis. Tidak bisa meminjamkan buku ini.');
                    redirect('admin/tambah_peminjaman');
                }
            }

            $insert = [
                'id_user'     => $this->input->post('id_user'),
                'id_buku'     => $id_buku,
                'tgl_pinjam'  => $this->input->post('tanggal_pinjam'),
                'jam_pinjam'  => $this->input->post('jam_pinjam') ?: date('H:i:s'),
                'tgl_kembali' => $this->input->post('tanggal_kembali'),
                'jam_kembali' => $this->input->post('jam_kembali'),
                'status'      => $status
            ];

            $this->M_peminjaman->insert_peminjaman($insert);

            // Kurangi stok jika status dipinjam
            if ($status == 'dipinjam') {
                $this->M_buku->kurangi_stok($id_buku);
            }

            $this->session->set_flashdata('success', 'Peminjaman berhasil ditambahkan');
            redirect('admin/peminjaman');
        }
    }

    public function edit_peminjaman($id)
    {
        $this->load->model('M_peminjaman');
        $this->load->model('M_buku');
        $this->load->model('M_user');

        $data['peminjaman'] = $this->M_peminjaman->get_peminjaman_by_id($id);
        if (!$data['peminjaman']) redirect('admin/peminjaman');

        $data['buku']  = $this->M_buku->get_all_buku();
        $data['users'] = $this->M_user->get_all_users();

        $this->form_validation->set_rules('id_user', 'Peminjam', 'required');
        $this->form_validation->set_rules('id_buku', 'Buku', 'required');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/peminjaman/form', $data);
            $this->load->view('templates/footer');
        } else {
            $status_lama = $data['peminjaman']->status;
            $status_baru = $this->input->post('status') ?: $status_lama;
            $id_buku = $this->input->post('id_buku');
            $id_buku_lama = $data['peminjaman']->id_buku;

            // Cek stok jika status berubah menjadi dipinjam
            if ($status_baru == 'dipinjam' && $status_lama != 'dipinjam') {
                $stok = $this->M_buku->cek_stok($id_buku);
                if ($stok <= 0) {
                    $this->session->set_flashdata('error', 'Stok buku habis. Tidak bisa mengubah status menjadi dipinjam.');
                    redirect('admin/edit_peminjaman/' . $id);
                }
            }

            $update = [
                'id_user'     => $this->input->post('id_user'),
                'id_buku'     => $id_buku,
                'tgl_pinjam'  => $this->input->post('tanggal_pinjam'),
                'jam_pinjam'  => $this->input->post('jam_pinjam') ?: ($data['peminjaman']->jam_pinjam ?: date('H:i:s')),
                'tgl_kembali' => $this->input->post('tanggal_kembali'),
                'jam_kembali' => $this->input->post('jam_kembali'),
                'status'      => $status_baru
            ];

            // Set jam_kembali otomatis jika status dikembalikan dan jam_kembali belum diisi
            if ($status_baru == 'dikembalikan' && empty($this->input->post('jam_kembali'))) {
                $update['jam_kembali'] = date('H:i:s');
            }

            // Hitung denda otomatis hanya ketika status BERUBAH jadi dikembalikan (bukan saat edit yang sudah dikembalikan)
            if ($status_baru == 'dikembalikan') {
                if ($status_lama != 'dikembalikan') {
                    // Baru saja dikembalikan: batas = tgl_kembali di DB (masih batas), actual = tanggal dari form
                    $tgl_batas_kembali = $data['peminjaman']->tgl_kembali;
                    $tgl_actual_kembali = $this->input->post('tanggal_kembali') ?: date('Y-m-d');
                    $denda_per_hari = (int) $this->config->item('denda_per_hari');
                    $update['denda'] = 0;
                    if (!empty($tgl_batas_kembali) && $denda_per_hari > 0) {
                        $batas = strtotime($tgl_batas_kembali);
                        $actual = strtotime($tgl_actual_kembali);
                        if ($actual > $batas) {
                            $hari_terlambat = (int) (($actual - $batas) / 86400);
                            // Jika terlambat, denda tetap 50000 (tidak per hari)
                            $update['denda'] = $denda_per_hari;
                        }
                    }
                } else {
                    // Jika sudah dikembalikan (edit lagi), jangan ubah denda yang sudah ada
                    unset($update['denda']);
                }
            } else {
                // Jika status bukan dikembalikan, set denda ke 0
                $update['denda'] = 0;
            }

            // Kelola stok berdasarkan perubahan status
            // Jika status lama dipinjam dan status baru dikembalikan, tambah stok
            if ($status_lama == 'dipinjam' && $status_baru == 'dikembalikan') {
                $this->M_buku->tambah_stok($id_buku_lama);
            }
            // Jika status lama bukan dipinjam dan status baru dipinjam, kurangi stok
            elseif ($status_lama != 'dipinjam' && $status_baru == 'dipinjam') {
                $this->M_buku->kurangi_stok($id_buku);
            }
            // Jika buku berubah dan status lama dipinjam, kembalikan stok buku lama dan kurangi stok buku baru
            elseif ($id_buku != $id_buku_lama && $status_lama == 'dipinjam') {
                $this->M_buku->tambah_stok($id_buku_lama);
                if ($status_baru == 'dipinjam') {
                    $this->M_buku->kurangi_stok($id_buku);
                }
            }
            // Jika buku berubah dan status baru dipinjam, kurangi stok buku baru
            elseif ($id_buku != $id_buku_lama && $status_baru == 'dipinjam' && $status_lama != 'dipinjam') {
                $this->M_buku->kurangi_stok($id_buku);
            }

            $this->M_peminjaman->update_peminjaman($id, $update);
            $this->session->set_flashdata('success', 'Peminjaman berhasil diupdate');
            redirect('admin/peminjaman');
        }
    }

    public function hapus_peminjaman($id)
    {
        $this->load->model('M_peminjaman');
        $this->load->model('M_buku');

        // Ambil data peminjaman sebelum dihapus
        $peminjaman = $this->M_peminjaman->get_peminjaman_by_id($id);

        // Jika status dipinjam, kembalikan stok buku
        if ($peminjaman && $peminjaman->status == 'dipinjam') {
            $this->M_buku->tambah_stok($peminjaman->id_buku);
        }

        $this->M_peminjaman->delete_peminjaman($id);
        $this->session->set_flashdata('success', 'Peminjaman berhasil dihapus');
        redirect('admin/peminjaman');
    }

    // --- User Management ---

    public function users()
    {
        $this->load->model('M_user');
        $data['users'] = $this->M_user->get_all_users();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/users/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_user()
    {
        $this->load->model('M_user');

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/users/form');
            $this->load->view('templates/footer');
        } else {
            $data = [
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => md5($this->input->post('password')), // MD5 for consistency with previous setup
                'role' => $this->input->post('role')
            ];
            $this->M_user->insert_user($data);
            $this->session->set_flashdata('success', 'User berhasil ditambahkan');
            redirect('admin/users');
        }
    }

    public function edit_user($id)
    {
        $this->load->model('M_user');
        $data['user'] = $this->M_user->get_user_by_id($id);

        if (!$data['user']) redirect('admin/users');

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/users/form', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = [
                'nama' => $this->input->post('nama'),
                'role' => $this->input->post('role')
            ];

            // Only update password if filled
            $password = $this->input->post('password');
            if (!empty($password)) {
                $update_data['password'] = md5($password);
            }

            $this->M_user->update_user($id, $update_data);
            $this->session->set_flashdata('success', 'User berhasil diupdate');
            redirect('admin/users');
        }
    }

    public function hapus_user($id)
    {
        $this->load->model('M_user');
        // Prevent deleting self (optional safety)
        if ($id == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Tidak bisa menghapus akun sendiri!');
            redirect('admin/users');
        }

        $this->M_user->delete_user($id);
        $this->session->set_flashdata('success', 'User berhasil dihapus');
        redirect('admin/users');
    }

    // --- Laporan ---
    public function laporan()
    {
        $this->load->model('M_peminjaman');
        $this->load->model('M_buku');
        $this->load->model('M_user');

        $data['peminjaman'] = $this->M_peminjaman->get_all_peminjaman();
        $data['total_buku'] = count($this->M_buku->get_all_buku());
        $data['total_user'] = count($this->M_user->get_all_users());
        $data['top_books'] = $this->M_peminjaman->top_books(5);
        $data['top_users'] = $this->M_peminjaman->top_users(5);
        $data['total_peminjaman'] = $data['peminjaman'] ? count($data['peminjaman']) : 0;

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/laporan', $data);
        $this->load->view('templates/footer');
    }
}
