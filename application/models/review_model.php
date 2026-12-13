<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Daftar ulasan produk
	public function listing($id_produk, $id_pelanggan = NULL)
	{
		$this->db->select('review.*, pelanggan.nama_pelanggan');
		$this->db->from('review');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = review.id_pelanggan', 'left');
		$this->db->where('review.id_produk', $id_produk);
		if ($id_pelanggan) {
			$this->db->group_start();
			$this->db->where('review.status_review', 'Approve');
			$this->db->or_where('review.id_pelanggan', $id_pelanggan);
			$this->db->group_end();
		} else {
			$this->db->where('review.status_review', 'Approve');
		}
		$this->db->order_by('review.id_review', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Daftar semua ulasan untuk admin
	public function listing_admin()
	{
		$this->db->select('review.*, produk.nama_produk, produk.slug_produk, pelanggan.nama_pelanggan');
		$this->db->from('review');
		$this->db->join('produk', 'produk.id_produk = review.id_produk', 'left');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = review.id_pelanggan', 'left');
		$this->db->order_by('review.tanggal_review', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Cek pelanggan sudah memberi ulasan atau belum
	public function is_exists($id_pelanggan, $id_produk)
	{
		$this->db->select('*');
		$this->db->from('review');
		$this->db->where('id_pelanggan', $id_pelanggan);
		$this->db->where('id_produk', $id_produk);
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah ulasan
	public function tambah($data)
	{
		$this->db->insert('review', $data);
	}

	// Hapus ulasan
	public function hapus($id_review)
	{
		$this->db->where('id_review', $id_review);
		$this->db->delete('review');
	}

	// Rating rata-rata produk
	public function rating_rata($id_produk)
	{
		$this->db->select('AVG(rating) AS rata, COUNT(*) AS total');
		$this->db->from('review');
		$this->db->where('id_produk', $id_produk);
		$this->db->where('status_review', 'Approve');
		$query = $this->db->get();
		return $query->row();
	}

	// Setujui ulasan
	public function approve($id_review)
	{
		$this->db->where('id_review', $id_review);
		$this->db->update('review', array('status_review' => 'Approve'));
	}

	// Ulasan produk milik toko (untuk admin toko / marketplace)
	public function by_toko($id_toko)
	{
		$this->db->select('review.*, produk.nama_produk, pelanggan.nama_pelanggan, toko.nama_toko');
		$this->db->from('review');
		$this->db->join('produk', 'produk.id_produk = review.id_produk', 'left');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = review.id_pelanggan', 'left');
		$this->db->join('toko', 'toko.id_toko = produk.id_toko', 'left');
		$this->db->where('produk.id_toko', $id_toko);
		$this->db->order_by('review.tanggal_review', 'desc');
		$this->db->limit(10);
		$query = $this->db->get();
		return $query->result();
	}

}
