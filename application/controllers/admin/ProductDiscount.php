<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProductDiscount extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ProductDiscount_model');
		$this->load->model('produk_model');
		$this->load->model('toko_model');
		$this->load->model('konfigurasi_model');
		$this->cek_admin();
	}

	// Daftar semua diskon produk
	public function index()
	{
		$diskon_list = $this->ProductDiscount_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Kelola Diskon Produk',
			'diskon_list' => $diskon_list,
			'nav_produk' => $nav_produk,
			'isi' => 'admin/discount/list'
		);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Tambah diskon produk (admin)
	public function tambah()
	{
		$produk_list = $this->produk_model->listing();
		$toko_list = $this->toko_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('id_user', 'Admin/Pembuat', 'required');
		$valid->set_rules('id_toko', 'Toko', 'required');
		$valid->set_rules('id_produk', 'Produk', 'required');
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('jenis_diskon', 'Jenis Diskon', 'required');
		$valid->set_rules('nilai_diskon', 'Nilai Diskon', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('status_promo', 'Status Promosi', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Tambah Diskon Produk',
				'produk_list' => $produk_list,
				'toko_list' => $toko_list,
				'nav_produk' => $nav_produk,
				'isi' => 'admin/discount/tambah'
			);
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if ($i->post('jenis_diskon') == 'persentase' && $this->normalize_number_input($i->post('nilai_diskon')) > 100) {
				$this->session->set_flashdata('warning', 'Diskon persentase tidak boleh melebihi 100%');
				redirect(base_url('admin/productdiscount/tambah'), 'refresh');
			}

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('admin/productdiscount/tambah'), 'refresh');
			}

			$data = array(
				'id_user' => $i->post('id_user'),
				'id_toko' => $i->post('id_toko'),
				'id_produk' => $i->post('id_produk'),
				'nama_promo' => $i->post('nama_promo'),
				'jenis_diskon' => $i->post('jenis_diskon'),
				'nilai_diskon' => $this->normalize_number_input($i->post('nilai_diskon')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'status_promo' => $i->post('status_promo'),
				'created_at' => date('Y-m-d H:i:s')
			);

			$this->ProductDiscount_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Diskon produk berhasil ditambahkan');
			redirect(base_url('admin/productdiscount'), 'refresh');
		}
	}

	// Edit diskon produk (admin)
	public function edit($id_diskon)
	{
		$diskon = $this->ProductDiscount_model->detail($id_diskon);

		if (!$diskon) {
			$this->session->set_flashdata('warning', 'Diskon tidak ditemukan.');
			redirect(base_url('admin/productdiscount'), 'refresh');
		}

		$produk_list = $this->produk_model->listing();
		$toko_list = $this->toko_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('id_user', 'Admin/Pembuat', 'required');
		$valid->set_rules('id_toko', 'Toko', 'required');
		$valid->set_rules('id_produk', 'Produk', 'required');
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('jenis_diskon', 'Jenis Diskon', 'required');
		$valid->set_rules('nilai_diskon', 'Nilai Diskon', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('status_promo', 'Status Promosi', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Edit Diskon Produk',
				'diskon' => $diskon,
				'produk_list' => $produk_list,
				'toko_list' => $toko_list,
				'nav_produk' => $nav_produk,
				'isi' => 'admin/discount/edit'
			);
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if ($i->post('jenis_diskon') == 'persentase' && $this->normalize_number_input($i->post('nilai_diskon')) > 100) {
				$this->session->set_flashdata('warning', 'Diskon persentase tidak boleh melebihi 100%');
				redirect(base_url('admin/productdiscount/edit/' . $id_diskon), 'refresh');
			}

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('admin/productdiscount/edit/' . $id_diskon), 'refresh');
			}

			$data = array(
				'id_diskon' => $id_diskon,
				'id_user' => $i->post('id_user'),
				'id_toko' => $i->post('id_toko'),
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
			redirect(base_url('admin/productdiscount'), 'refresh');
		}
	}

	// Hapus diskon produk (admin)
	public function hapus($id_diskon)
	{
		$this->ProductDiscount_model->hapus($id_diskon);
		$this->session->set_flashdata('sukses', 'Diskon produk berhasil dihapus');
		redirect(base_url('admin/productdiscount'), 'refresh');
	}
}
