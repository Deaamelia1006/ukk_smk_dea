<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class User extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('role') !== 'user') {
			redirect('auth');
		}
		$this->load->model('M_notification');
	}

	public function index()
	{
		$this->load->model('M_buku');
		$this->load->model('M_peminjaman');
		$this->load->model('M_rating');

		$data['total_buku'] = count($this->M_buku->get_all_buku());
		$data['peminjaman_aktif'] = $this->M_peminjaman->get_peminjaman_by_user($this->session->userdata('id_user'));
		$data['total_pinjaman'] = count($data['peminjaman_aktif']);
		$data['rekomendasi'] = $this->db
			->select('buku.*, AVG(ratings.rating) as avg_rating, COUNT(ratings.id) as total_ulasan')
			->from('buku')
			->join('ratings', 'ratings.id_buku = buku.id_buku', 'left')
			->group_by('buku.id_buku')
			->order_by('avg_rating', 'DESC')
			->limit(5)
			->get()->result();

		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/dashboard', $data);
		$this->load->view('templates/footer');
	}

	// --- Buku ---
	public function buku()
	{
		$this->load->model('M_buku');
		$this->load->model('M_favorite');
		$this->load->model('M_rating');
		$this->load->model('M_buku_meta');
		$this->load->model('M_search');
		$q = $this->input->get('q');
		if ($q) {
			$this->db->like('judul', $q);
			$this->db->or_like('pengarang', $q);
			$this->db->or_like('penerbit', $q);
			$uid = $this->session->userdata('id_user');
			$this->M_search->log($uid, $q);
		}
		$data['buku'] = $this->M_buku->get_all_buku();
		$data['favorited'] = [];
		$uid = $this->session->userdata('id_user');
		if ($uid) {
			$fav = $this->M_favorite->get_by_user($uid);
			foreach ($fav as $f) {
				$data['favorited'][$f->id_buku] = true;
			}
		}
		$ids = array_map(function ($b) {
			return $b->id_buku;
		}, $data['buku']);
		$data['recent_q'] = $this->M_search->recent_by_user($uid, 5);
		$data['trending'] = $this->M_search->trending(5);
		$data['meta_map'] = $this->M_buku_meta->get_by_books($ids);

		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/buku', $data);
	}

	public function favorit($id_buku = null)
	{
		if ($id_buku === null) {
			redirect('user/daftar_favorit');
			return;
		}

		$this->load->model('M_favorite');
		$uid = $this->session->userdata('id_user');
		if (!$uid) {
			redirect('auth');
		}
		if ($this->M_favorite->is_favorited($uid, $id_buku)) {
			$this->M_favorite->remove($uid, $id_buku);
			$this->session->set_flashdata('success', 'Dihapus dari favorit');
		} else {
			$this->M_favorite->add($uid, $id_buku);
			$this->session->set_flashdata('success', 'Ditambahkan ke favorit');
		}
		redirect('user/buku');
	}

	public function rating($id_buku)
	{
		$this->load->model('M_rating');
		$uid = $this->session->userdata('id_user');
		if (!$uid) {
			redirect('auth');
		}
		$rating = (int)$this->input->post('rating');
		$komentar = $this->input->post('komentar');
		if ($rating >= 1 && $rating <= 5) {
			$this->M_rating->upsert($uid, $id_buku, $rating, $komentar);
			$this->session->set_flashdata('success', 'Terima kasih atas ratingnya!');
		} else {
			$this->session->set_flashdata('error', 'Rating tidak valid');
		}
		redirect('user/buku');
	}

	public function baca($id_buku)
	{
		$this->load->model('M_buku');
		$this->load->model('M_buku_meta');
		$data['buku'] = $this->M_buku->get_buku_by_id($id_buku);
		$meta = $this->M_buku_meta->get($id_buku);
		$data['pdf_url'] = $meta ? $meta->pdf_url : null;
		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/baca', $data);
		$this->load->view('templates/footer');
	}

	public function detail($id_buku)
	{
		$this->load->model('M_buku');
		$this->load->model('M_buku_meta');
		$this->load->model('M_rating');
		$data['buku'] = $this->M_buku->get_buku_by_id($id_buku);
		$data['meta'] = $this->M_buku_meta->get($id_buku);
		$data['avg'] = $this->M_rating->avg_for_book($id_buku);
		$data['ulasan'] = $this->M_rating->list_for_book($id_buku);
		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/detail', $data);
		$this->load->view('templates/footer');
	}

	public function search_suggest()
	{
		$term = $this->input->get('term');
		$this->db->select('id_buku, judul, pengarang, penerbit');
		if (!empty($term)) {
			$this->db->like('judul', $term);
			$this->db->or_like('pengarang', $term);
			$this->db->or_like('penerbit', $term);
		}
		$this->db->limit(8);
		$rows = $this->db->get('buku')->result();
		$sug = [];
		foreach ($rows as $r) {
			$sug[] = [
				'id_buku' => $r->id_buku,
				'text' => $r->judul . ' · ' . $r->pengarang
			];
		}
		header('Content-Type: application/json');
		echo json_encode($sug);
	}

	public function daftar_favorit()
	{
		$this->load->model('M_favorite');
		$list = $this->M_favorite->get_by_user($this->session->userdata('id_user'));
		$data['buku'] = $list;
		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/favorit', $data);
		$this->load->view('templates/footer');
	}

	public function segera()
	{
		$this->db->select('buku.*, buku_meta.segera_hadir, buku_meta.pdf_url');
		$this->db->from('buku');
		$this->db->join('buku_meta', 'buku_meta.id_buku = buku.id_buku');
		$this->db->where('buku_meta.segera_hadir', 1);
		$data['buku'] = $this->db->get()->result();

		// Load subscription data
		$this->load->model('M_subscription');
		$uid = $this->session->userdata('id_user');
		$data['subscriptions'] = [];
		if ($uid && !empty($data['buku'])) {
			$user_subs = $this->M_subscription->get_by_user($uid);
			foreach ($user_subs as $sub) {
				$data['subscriptions'][$sub->id_buku] = true;
			}
		}

		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/segera', $data);
		$this->load->view('templates/footer');
	}

	public function subscribe($id_buku)
	{
		$this->load->model('M_subscription');
		$this->M_subscription->add($this->session->userdata('id_user'), $id_buku);
		$this->session->set_flashdata('success', 'Pengingat berhasil diaktifkan');
		redirect('user/segera');
	}

	public function unsubscribe($id_buku)
	{
		$this->load->model('M_subscription');
		$this->M_subscription->remove($this->session->userdata('id_user'), $id_buku);
		$this->session->set_flashdata('success', 'Pengingat dibatalkan');
		redirect('user/segera');
	}

	public function notifications()
	{
		$this->load->model('M_notification');
		$data['items'] = $this->M_notification->list_by_user($this->session->userdata('id_user'));
		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/notifications', $data);
		$this->load->view('templates/footer');
	}

	public function read_notification($id)
	{
		$this->load->model('M_notification');
		$this->M_notification->mark_read($id, $this->session->userdata('id_user'));
		redirect('user/notifications');
	}

	public function mark_all_read()
	{
		$this->load->model('M_notification');
		$this->M_notification->mark_all_read($this->session->userdata('id_user'));
		redirect('user/notifications');
	}

	// --- Peminjaman ---
	public function peminjaman()
	{
		$this->load->model('M_peminjaman');
		$data['peminjaman'] = $this->M_peminjaman->get_peminjaman_by_user($this->session->userdata('id_user'));

		$this->load->view('templates/header');
		$this->load->view('templates/sidebar_user');
		$this->load->view('user/peminjaman', $data);
		$this->load->view('templates/footer');
	}

	public function ajukan_peminjaman()
	{
		$this->load->model('M_buku');
		$data['buku'] = $this->M_buku->get_all_buku();

		$this->form_validation->set_rules('id_buku', 'Buku', 'required');
		$this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('templates/header');
			$this->load->view('templates/sidebar_user');
			$this->load->view('user/ajukan_peminjaman', $data);
			$this->load->view('templates/footer');
		} else {
			$id_buku = $this->input->post('id_buku');

			// Cek stok buku
			$stok = $this->M_buku->cek_stok($id_buku);
			if ($stok <= 0) {
				$this->session->set_flashdata('error', 'Maaf, stok buku habis. Silakan menunggu stok tersedia lagi.');
				redirect('user/ajukan_peminjaman');
			}

			$this->load->model('M_peminjaman');
			$insert = [
				'id_user'     => $this->session->userdata('id_user'),
				'id_buku'     => $id_buku,
				'tgl_pinjam'  => $this->input->post('tanggal_pinjam'),
				'jam_pinjam'  => $this->input->post('jam_pinjam') ?: date('H:i:s'),
				'tgl_kembali' => $this->input->post('tanggal_kembali'),
				'jam_kembali' => $this->input->post('jam_kembali'),
				'status'      => 'diajukan'
			];
			$this->M_peminjaman->insert_peminjaman($insert);
			$this->session->set_flashdata('success', 'Pengajuan peminjaman berhasil dikirim!');
			redirect('user/peminjaman');
		}
	}
}
