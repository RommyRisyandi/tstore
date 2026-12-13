<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProductDiscount_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing diskon produk
	public function listing()
	{
		$this->db->select('product_discounts.*, produk.nama_produk, produk.slug_produk, produk.harga, toko.nama_toko, toko.slug_toko, users.nama');
		$this->db->from('product_discounts');
		$this->db->join('produk', 'produk.id_produk = product_discounts.id_produk', 'left');
		$this->db->join('toko', 'toko.id_toko = product_discounts.id_toko', 'left');
		$this->db->join('users', 'users.id_user = product_discounts.id_user', 'left');
		$this->db->order_by('product_discounts.created_at', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Diskon produk by toko (untuk seller)
	public function by_toko($id_toko)
	{
		$this->db->select('product_discounts.*, produk.nama_produk, produk.slug_produk, produk.harga');
		$this->db->from('product_discounts');
		$this->db->join('produk', 'produk.id_produk = product_discounts.id_produk', 'left');
		$this->db->where('product_discounts.id_toko', $id_toko);
		$this->db->order_by('product_discounts.created_at', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Diskon produk by produk
	public function by_produk($id_produk)
	{
		$this->db->where('id_produk', $id_produk);
		$this->db->where('status_promo', 'aktif');
		$now = date('Y-m-d H:i:s');
		$this->db->where('tanggal_mulai <=', $now);
		$this->db->where('tanggal_berakhir >=', $now);
		$query = $this->db->get('product_discounts');
		return $query->row();
	}

	// Detail diskon
	public function detail($id_diskon)
	{
		$this->db->where('id_diskon', $id_diskon);
		$query = $this->db->get('product_discounts');
		return $query->row();
	}

	// Tambah diskon
	public function tambah($data)
	{
		return $this->db->insert('product_discounts', $data);
	}

	// Edit diskon
	public function edit($data)
	{
		$this->db->where('id_diskon', $data['id_diskon']);
		return $this->db->update('product_discounts', $data);
	}

	// Hapus diskon
	public function hapus($id_diskon)
	{
		$this->db->where('id_diskon', $id_diskon);
		return $this->db->delete('product_discounts');
	}

	// Diskon aktif untuk produk tertentu (digunakan saat tampilan produk)
	public function get_active_discount($id_produk)
	{
		$now = date('Y-m-d H:i:s');
		$this->db->select('*');
		$this->db->from('product_discounts');
		$this->db->where('id_produk', $id_produk);
		$this->db->where('status_promo', 'aktif');
		$this->db->where('tanggal_mulai <=', $now);
		$this->db->where('tanggal_berakhir >=', $now);
		$query = $this->db->get();
		return $query->row();
	}
}
