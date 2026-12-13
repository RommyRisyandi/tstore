<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Voucher_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	// Listing semua voucher
	public function listing()
	{
		$this->db->select('vouchers.*, toko.nama_toko, users.nama');
		$this->db->from('vouchers');
		$this->db->join('toko', 'toko.id_toko = vouchers.id_toko', 'left');
		$this->db->join('users', 'users.id_user = vouchers.id_user', 'left');
		$this->db->order_by('vouchers.created_at', 'desc');
		$query = $this->db->get();
		return $query->result();
	}

	// Voucher by toko (untuk seller)
	public function by_toko($id_toko)
	{
		$this->db->where('id_toko', $id_toko);
		$this->db->order_by('created_at', 'desc');
		$query = $this->db->get('vouchers');
		return $query->result();
	}

	// Voucher by kode
	public function by_kode($kode_voucher)
	{
		$this->db->where('kode_voucher', $kode_voucher);
		$query = $this->db->get('vouchers');
		return $query->row();
	}

	// Detail voucher
	public function detail($id_voucher)
	{
		$this->db->where('id_voucher', $id_voucher);
		$query = $this->db->get('vouchers');
		return $query->row();
	}

	// Tambah voucher
	public function tambah($data)
	{
		return $this->db->insert('vouchers', $data);
	}

	// Edit voucher
	public function edit($data)
	{
		$this->db->where('id_voucher', $data['id_voucher']);
		return $this->db->update('vouchers', $data);
	}

	// Hapus voucher
	public function hapus($id_voucher)
	{
		$this->db->where('id_voucher', $id_voucher);
		return $this->db->delete('vouchers');
	}

	// Validasi voucher dapat digunakan
	public function validate($kode_voucher, $id_pelanggan, $total_pembelian)
	{
		$voucher = $this->by_kode($kode_voucher);
		if (!$voucher) {
			return array('valid' => FALSE, 'pesan' => 'Kode voucher tidak ditemukan.');
		}

		$now = date('Y-m-d H:i:s');
		if ($voucher->status_voucher !== 'aktif') {
			return array('valid' => FALSE, 'pesan' => 'Voucher tidak aktif.');
		}

		if ($now < $voucher->tanggal_mulai) {
			return array('valid' => FALSE, 'pesan' => 'Voucher belum berlaku.');
		}

		if ($now > $voucher->tanggal_berakhir) {
			return array('valid' => FALSE, 'pesan' => 'Voucher sudah kadaluarsa.');
		}

		if ($voucher->minimum_pembelian > 0 && $total_pembelian < $voucher->minimum_pembelian) {
			return array('valid' => FALSE, 'pesan' => 'Minimum pembelian untuk voucher ini adalah Rp ' . number_format($voucher->minimum_pembelian, '0', ',', '.'));
		}

		// Cek kuota keseluruhan
		if ($voucher->kuota_keseluruhan !== NULL) {
			$this->db->where('id_voucher', $voucher->id_voucher);
			$used = $this->db->count_all_results('voucher_usages');
			if ($used >= $voucher->kuota_keseluruhan) {
				return array('valid' => FALSE, 'pesan' => 'Kuota voucher sudah habis.');
			}
		}

		// Cek batas per akun
		if ($voucher->batas_per_akun !== NULL) {
			$this->db->where('id_voucher', $voucher->id_voucher);
			$this->db->where('id_pelanggan', $id_pelanggan);
			$used_by_user = $this->db->count_all_results('voucher_usages');
			if ($used_by_user >= $voucher->batas_per_akun) {
				return array('valid' => FALSE, 'pesan' => 'Anda sudah mencapai batas penggunaan voucher ini.');
			}
		}

		return array('valid' => TRUE, 'voucher' => $voucher);
	}

	// Catat penggunaan voucher
	public function record_usage($id_voucher, $id_pelanggan, $kode_transaksi, $nilai_potongan)
	{
		$data = array(
			'id_voucher' => $id_voucher,
			'id_pelanggan' => $id_pelanggan,
			'kode_transaksi' => $kode_transaksi,
			'nilai_potongan' => $nilai_potongan,
			'tanggal_pakai' => date('Y-m-d H:i:s')
		);
		return $this->db->insert('voucher_usages', $data);
	}

	// Hitung penggunaan voucher per pelanggan
	public function count_usage_by_user($id_voucher, $id_pelanggan)
	{
		$this->db->where('id_voucher', $id_voucher);
		$this->db->where('id_pelanggan', $id_pelanggan);
		return $this->db->count_all_results('voucher_usages');
	}
}
