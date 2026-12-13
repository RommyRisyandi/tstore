<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProductDiscount extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ProductDiscount_model');
		$this->load->model('produk_model');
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

	// Daftar diskon produk toko seller
	public function index()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$diskon_list = $this->ProductDiscount_model->by_toko($toko->id_toko);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Daftar Diskon Produk',
			'toko' => $toko,
			'diskon_list' => $diskon_list,
			'nav_produk' => $nav_produk,
			'isi' => 'produk/discount/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Tambah diskon produk
	public function tambah()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$produk_list = $this->produk_model->by_toko($toko->id_toko);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('id_produk', 'Produk', 'required');
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('jenis_diskon', 'Jenis Diskon', 'required');
		$valid->set_rules('nilai_diskon', 'Nilai Diskon', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Tambah Diskon Produk',
				'toko' => $toko,
				'produk_list' => $produk_list,
				'nav_produk' => $nav_produk,
				'isi' => 'produk/discount/tambah'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			// Validasi diskon persentase tidak boleh > 100
			if ($i->post('jenis_diskon') == 'persentase' && $this->normalize_number_input($i->post('nilai_diskon')) > 100) {
				$this->session->set_flashdata('warning', 'Diskon persentase tidak boleh melebihi 100%');
				redirect(base_url('productdiscount/tambah'), 'refresh');
			}

			// Validasi tanggal berakhir > tanggal mulai
			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('productdiscount/tambah'), 'refresh');
			}

			$data = array(
				'id_user' => $toko->id_pelanggan, // id_user pelanggan sebagai pemilik toko
				'id_toko' => $toko->id_toko,
				'id_produk' => $i->post('id_produk'),
				'nama_promo' => $i->post('nama_promo'),
				'jenis_diskon' => $i->post('jenis_diskon'),
				'nilai_diskon' => $this->normalize_number_input($i->post('nilai_diskon')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'status_promo' => 'aktif',
				'created_at' => date('Y-m-d H:i:s')
			);

			$this->ProductDiscount_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Diskon produk berhasil ditambahkan');
			redirect(base_url('productdiscount'), 'refresh');
		}
	}

	// Edit diskon produk
	public function edit($id_diskon)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$diskon = $this->ProductDiscount_model->detail($id_diskon);

		if (!$diskon || $diskon->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Diskon tidak ditemukan atau tidak milik toko Anda.');
			redirect(base_url('productdiscount'), 'refresh');
		}

		$produk_list = $this->produk_model->by_toko($toko->id_toko);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('jenis_diskon', 'Jenis Diskon', 'required');
		$valid->set_rules('nilai_diskon', 'Nilai Diskon', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('status_promo', 'Status Promosi', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Edit Diskon Produk',
				'toko' => $toko,
				'diskon' => $diskon,
				'produk_list' => $produk_list,
				'nav_produk' => $nav_produk,
				'isi' => 'produk/discount/edit'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if ($i->post('jenis_diskon') == 'persentase' && $this->normalize_number_input($i->post('nilai_diskon')) > 100) {
				$this->session->set_flashdata('warning', 'Diskon persentase tidak boleh melebihi 100%');
				redirect(base_url('productdiscount/edit/' . $id_diskon), 'refresh');
			}

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('productdiscount/edit/' . $id_diskon), 'refresh');
			}

			$data = array(
				'id_diskon' => $id_diskon,
				'id_produk' => $i->post('id_produk'),
				'nama_promo' => $i->post('nama_promo'),
				'jenis_diskon' => $i->post('jenis_diskon'),
				'nilai_diskon' => $this->normalize_number_input($i->post('nilai_diskon')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'status_promo' => $i->post('status_promo')
			);

			$this->ProductDiscount_model->edit($data);
			$this->session->set_flashdata('sukses', 'Diskon produk berhasil diubah');
			redirect(base_url('productdiscount'), 'refresh');
		}
	}

	// Hapus diskon produk
	public function hapus($id_diskon)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$diskon = $this->ProductDiscount_model->detail($id_diskon);

		if (!$diskon || $diskon->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Diskon tidak ditemukan atau tidak milik toko Anda.');
			redirect(base_url('productdiscount'), 'refresh');
		}

		$this->ProductDiscount_model->hapus($id_diskon);
		$this->session->set_flashdata('sukses', 'Diskon produk berhasil dihapus');
		redirect(base_url('productdiscount'), 'refresh');
	}
}
