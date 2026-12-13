<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Voucher extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Voucher_model');
		$this->load->model('toko_model');
		$this->load->model('konfigurasi_model');
		$this->cek_pelanggan();

		// Pastikan pelanggan punya toko
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko. Silakan daftar toko terlebih dahulu.');
			redirect(base_url('toko/daftar'), 'refresh');
		}
	}

	// Daftar voucher toko seller
	public function index()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$voucher_list = $this->Voucher_model->by_toko($toko->id_toko);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Daftar Voucher Toko',
			'toko' => $toko,
			'voucher_list' => $voucher_list,
			'nav_produk' => $nav_produk,
			'isi' => 'produk/voucher/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Tambah voucher toko
	public function tambah()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('kode_voucher', 'Kode Voucher', 'required|is_unique[vouchers.kode_voucher]');
		$valid->set_rules('nama_voucher', 'Nama Voucher', 'required');
		$valid->set_rules('deskripsi', 'Deskripsi', 'required');
		$valid->set_rules('jenis_voucher', 'Jenis Voucher', 'required');
		$valid->set_rules('nilai_diskon', 'Nilai Diskon', 'numeric');
		$valid->set_rules('minimum_pembelian', 'Minimum Pembelian', 'numeric');
		$valid->set_rules('maksimum_potongan', 'Maksimum Potongan', 'numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('kuota_keseluruhan', 'Kuota Keseluruhan', 'numeric');
		$valid->set_rules('batas_per_akun', 'Batas per Akun', 'numeric');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Tambah Voucher Toko',
				'toko' => $toko,
				'nav_produk' => $nav_produk,
				'isi' => 'produk/voucher/tambah'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			// Validasi tanggal berakhir > tanggal mulai
			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('voucher/tambah'), 'refresh');
			}

			$data = array(
				'kode_voucher' => strtoupper($i->post('kode_voucher')),
				'nama_voucher' => $i->post('nama_voucher'),
				'deskripsi' => $i->post('deskripsi'),
				'id_user' => $toko->id_pelanggan,
				'id_toko' => $toko->id_toko,
				'jenis_voucher' => $i->post('jenis_voucher'),
				'nilai_diskon' => $this->normalize_number_input($i->post('nilai_diskon')) ?: NULL,
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_potongan' => $this->normalize_number_input($i->post('maksimum_potongan')) ?: NULL,
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_keseluruhan' => $this->normalize_number_input($i->post('kuota_keseluruhan')) ?: NULL,
				'batas_per_akun' => $this->normalize_number_input($i->post('batas_per_akun')) ?: 1,
				'status_voucher' => 'aktif',
				'created_at' => date('Y-m-d H:i:s')
			);

			$this->Voucher_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Voucher toko berhasil ditambahkan');
			redirect(base_url('voucher'), 'refresh');
		}
	}

	// Edit voucher toko
	public function edit($id_voucher)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$voucher = $this->Voucher_model->detail($id_voucher);

		if (!$voucher || $voucher->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Voucher tidak ditemukan atau tidak milik toko Anda.');
			redirect(base_url('voucher'), 'refresh');
		}

		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('kode_voucher', 'Kode Voucher', 'required');
		$valid->set_rules('nama_voucher', 'Nama Voucher', 'required');
		$valid->set_rules('deskripsi', 'Deskripsi', 'required');
		$valid->set_rules('jenis_voucher', 'Jenis Voucher', 'required');
		$valid->set_rules('nilai_diskon', 'Nilai Diskon', 'numeric');
		$valid->set_rules('minimum_pembelian', 'Minimum Pembelian', 'numeric');
		$valid->set_rules('maksimum_potongan', 'Maksimum Potongan', 'numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('kuota_keseluruhan', 'Kuota Keseluruhan', 'numeric');
		$valid->set_rules('batas_per_akun', 'Batas per Akun', 'numeric');
		$valid->set_rules('status_voucher', 'Status Voucher', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Edit Voucher Toko',
				'toko' => $toko,
				'voucher' => $voucher,
				'nav_produk' => $nav_produk,
				'isi' => 'produk/voucher/edit'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('voucher/edit/' . $id_voucher), 'refresh');
			}

			$data = array(
				'id_voucher' => $id_voucher,
				'kode_voucher' => strtoupper($i->post('kode_voucher')),
				'nama_voucher' => $i->post('nama_voucher'),
				'deskripsi' => $i->post('deskripsi'),
				'jenis_voucher' => $i->post('jenis_voucher'),
				'nilai_diskon' => $this->normalize_number_input($i->post('nilai_diskon')) ?: NULL,
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_potongan' => $this->normalize_number_input($i->post('maksimum_potongan')) ?: NULL,
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_keseluruhan' => $this->normalize_number_input($i->post('kuota_keseluruhan')) ?: NULL,
				'batas_per_akun' => $this->normalize_number_input($i->post('batas_per_akun')) ?: 1,
				'status_voucher' => $i->post('status_voucher')
			);

			$this->Voucher_model->edit($data);
			$this->session->set_flashdata('sukses', 'Voucher toko berhasil diubah');
			redirect(base_url('voucher'), 'refresh');
		}
	}

	// Hapus voucher toko
	public function hapus($id_voucher)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$voucher = $this->Voucher_model->detail($id_voucher);

		if (!$voucher || $voucher->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Voucher tidak ditemukan atau tidak milik toko Anda.');
			redirect(base_url('voucher'), 'refresh');
		}

		$this->Voucher_model->hapus($id_voucher);
		$this->session->set_flashdata('sukses', 'Voucher toko berhasil dihapus');
		redirect(base_url('voucher'), 'refresh');
	}
}
