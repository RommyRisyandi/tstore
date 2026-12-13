<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StoreFollow_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Cek apakah pelanggan sudah follow toko
	public function is_following($id_pelanggan, $id_toko)
	{
		$this->db->where('id_pelanggan', $id_pelanggan);
		$this->db->where('id_toko', $id_toko);
		$query = $this->db->get('store_followers');
		return $query->row();
	}

	// Follow toko
	public function follow($data)
	{
		return $this->db->insert('store_followers', $data);
	}

	// Unfollow toko
	public function unfollow($id_pelanggan, $id_toko)
	{
		$this->db->where('id_pelanggan', $id_pelanggan);
		$this->db->where('id_toko', $id_toko);
		return $this->db->delete('store_followers');
	}

	// Hitung jumlah followers toko
	public function count_followers($id_toko)
	{
		$this->db->where('id_toko', $id_toko);
		$query = $this->db->get('store_followers');
		return $query->num_rows();
	}

	// Daftar toko yang diikuti pelanggan
	public function following_list($id_pelanggan)
	{
		$this->db->select('store_followers.*, toko.nama_toko, toko.slug_toko, toko.foto_toko, toko.logo_toko');
		$this->db->from('store_followers');
		$this->db->join('toko', 'toko.id_toko = store_followers.id_toko', 'left');
		$this->db->where('store_followers.id_pelanggan', $id_pelanggan);
		$this->db->order_by('store_followers.tanggal_follow', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Daftar pelanggan yang follow toko (untuk seller)
	public function followers_list($id_toko)
	{
		$this->db->select('store_followers.*, pelanggan.nama_pelanggan, pelanggan.email');
		$this->db->from('store_followers');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = store_followers.id_pelanggan', 'left');
		$this->db->where('store_followers.id_toko', $id_toko);
		$this->db->order_by('store_followers.tanggal_follow', 'desc');
		$query = $this->db->get();
		return $query->result();
	}
}
