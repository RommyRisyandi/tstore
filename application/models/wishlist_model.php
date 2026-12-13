<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wishlist_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Daftar wishlist pelanggan
	public function listing($id_pelanggan)
	{
		$this->db->select('wishlist.*, produk.nama_produk, produk.slug_produk, produk.harga, produk.gambar');
		$this->db->from('wishlist');
		$this->db->join('produk', 'produk.id_produk = wishlist.id_produk', 'left');
		$this->db->where('wishlist.id_pelanggan', $id_pelanggan);
		$this->db->order_by('wishlist.id_wishlist', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Cek produk sudah ada di wishlist atau belum
	public function is_exists($id_pelanggan, $id_produk)
	{
		$this->db->select('*');
		$this->db->from('wishlist');
		$this->db->where('id_pelanggan', $id_pelanggan);
		$this->db->where('id_produk', $id_produk);
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah ke wishlist
	public function tambah($data)
	{
		$this->db->insert('wishlist', $data);
	}

	// Hapus dari wishlist
	public function hapus($id_wishlist)
	{
		$this->db->where('id_wishlist', $id_wishlist);
		$this->db->delete('wishlist');
	}

	// Hapus semua wishlist pelanggan
	public function hapus_semu($id_pelanggan)
	{
		$this->db->where('id_pelanggan', $id_pelanggan);
		$this->db->delete('wishlist');
	}

	// Daftar semua wishlist untuk admin
	public function listing_admin()
	{
		$this->db->select('wishlist.*, pelanggan.nama_pelanggan, produk.nama_produk, produk.slug_produk, produk.harga, produk.gambar');
		$this->db->from('wishlist');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = wishlist.id_pelanggan', 'left');
		$this->db->join('produk', 'produk.id_produk = wishlist.id_produk', 'left');
		$this->db->order_by('wishlist.tanggal_tambah', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

}
