<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ShippingPromotion_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing semua shipping promotion
	public function listing()
	{
		$this->db->select('shipping_promotions.*, toko.nama_toko, users.nama');
		$this->db->from('shipping_promotions');
		$this->db->join('toko', 'toko.id_toko = shipping_promotions.id_toko', 'left');
		$this->db->join('users', 'users.id_user = shipping_promotions.id_user', 'left');
		$this->db->order_by('shipping_promotions.created_at', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Shipping promo by toko (untuk seller)
	public function by_toko($id_toko)
	{
		$this->db->where('id_toko', $id_toko);
		$this->db->order_by('created_at', 'desc');
		$query = $this->db->get('shipping_promotions');
		return $query->result();
	}

	// Detail shipping promo
	public function detail($id_promo_ongkir)
	{
		$this->db->where('id_promo_ongkir', $id_promo_ongkir);
		$query = $this->db->get('shipping_promotions');
		return $query->row();
	}

	// Tambah shipping promo
	public function tambah($data)
	{
		return $this->db->insert('shipping_promotions', $data);
	}

	// Edit shipping promo
	public function edit($data)
	{
		$this->db->where('id_promo_ongkir', $data['id_promo_ongkir']);
		return $this->db->update('shipping_promotions', $data);
	}

	// Hapus shipping promo
	public function hapus($id_promo_ongkir)
	{
		$this->db->where('id_promo_ongkir', $id_promo_ongkir);
		return $this->db->delete('shipping_promotions');
	}

	// Ambil shipping promo aktif untuk toko
	public function get_active_for_toko($id_toko)
	{
		$now = date('Y-m-d H:i:s');
		$this->db->where('id_toko', $id_toko);
		$this->db->where('status_promo', 'aktif');
		$this->db->where('tanggal_mulai <=', $now);
		$this->db->where('tanggal_berakhir >=', $now);
		$query = $this->db->get('shipping_promotions');
		return $query->row();
	}
}
