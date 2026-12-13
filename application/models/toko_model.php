<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing all toko
	public function listing()
	{
		$this->db->select('toko.*, pelanggan.nama_pelanggan, pelanggan.email');
		$this->db->from('toko');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = toko.id_pelanggan', 'left');
		$this->db->order_by('id_toko', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Detail toko
	public function detail($id_toko)
	{
		$this->db->select('toko.*, pelanggan.nama_pelanggan, pelanggan.email');
		$this->db->from('toko');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = toko.id_pelanggan', 'left');
		$this->db->where('id_toko', $id_toko);
		$query = $this->db->get();
		return $query->row();
	}

	// Detail toko by slug
	public function read($slug_toko)
	{
		$this->db->select('toko.*, pelanggan.nama_pelanggan, pelanggan.email');
		$this->db->from('toko');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = toko.id_pelanggan', 'left');
		$this->db->where('slug_toko', $slug_toko);
		$query = $this->db->get();
		return $query->row();
	}

	// Tambah toko
	public function tambah($data)
	{
		$this->db->insert('toko', $data);
	}

	// Edit toko
	public function edit($data)
	{
		$this->db->where('id_toko', $data['id_toko']);
		$this->db->update('toko', $data);
	}

	// Hapus toko
	public function delete($data)
	{
		$this->db->where('id_toko', $data['id_toko']);
		$this->db->delete('toko', $data);
	}

	// Cek toko by pelanggan
	public function by_pelanggan($id_pelanggan)
	{
		$this->db->select('toko.*, pelanggan.nama_pelanggan, pelanggan.email');
		$this->db->from('toko');
		$this->db->join('pelanggan', 'pelanggan.id_pelanggan = toko.id_pelanggan', 'left');
		$this->db->where('toko.id_pelanggan', $id_pelanggan);
		$query = $this->db->get();
		return $query->row();
	}

	// Daftar foto toko
	public function foto_listing($id_toko)
	{
		$this->db->select('*');
		$this->db->from('toko_foto');
		$this->db->where('id_toko', $id_toko);
		$this->db->order_by('id_toko_foto', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Tambah foto toko
	public function foto_tambah($data)
	{
		$this->db->insert('toko_foto', $data);
	}

	// Hapus foto toko
	public function foto_hapus($id_toko_foto)
	{
		$this->db->where('id_toko_foto', $id_toko_foto);
		$this->db->delete('toko_foto');
	}

}
