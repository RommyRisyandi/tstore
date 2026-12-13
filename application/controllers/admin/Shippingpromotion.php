<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shippingpromotion extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ShippingPromotion_model');
		$this->load->model('toko_model');
		$this->load->model('konfigurasi_model');
		$this->cek_admin();
	}

	// Daftar semua promosi gratis ongkir platform
	public function index()
	{
		$promo_list = $this->ShippingPromotion_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Kelola Promosi Gratis Ongkir Platform',
			'promo_list' => $promo_list,
			'nav_produk' => $nav_produk,
			'isi' => 'admin/shipping/list'
		);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Tambah promosi gratis ongkir platform (admin)
	public function tambah()
	{
		$toko_list = $this->toko_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('id_toko', 'Toko (kosongkan untuk platform)', '');
		$valid->set_rules('minimum_pembelian', 'Minimum Pembelian', 'numeric');
		$valid->set_rules('maksimum_subsidi', 'Maksimum Subsidi', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('kuota_penggunaan', 'Kuota Penggunaan', 'numeric');
		$valid->set_rules('status_promo', 'Status Promosi', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Tambah Promosi Gratis Ongkir Platform',
				'toko_list' => $toko_list,
				'nav_produk' => $nav_produk,
				'isi' => 'admin/shipping/tambah'
			);
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('admin/shippingpromotion/tambah'), 'refresh');
			}

			$id_toko = $i->post('id_toko') ?: NULL;

			$data = array(
				'nama_promo' => $i->post('nama_promo'),
				'id_toko' => $id_toko,
				'tipe_promo' => 'platform',
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_subsidi' => $this->normalize_number_input($i->post('maksimum_subsidi')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_penggunaan' => $this->normalize_number_input($i->post('kuota_penggunaan')) ?: NULL,
				'status_promo' => $i->post('status_promo'),
				'created_at' => date('Y-m-d H:i:s')
			);

			$this->ShippingPromotion_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Promosi gratis ongkir platform berhasil ditambahkan');
			redirect(base_url('admin/shippingpromotion'), 'refresh');
		}
	}

	// Edit promosi gratis ongkir platform (admin)
	public function edit($id_promo_ongkir)
	{
		$promo = $this->ShippingPromotion_model->detail($id_promo_ongkir);

		if (!$promo) {
			$this->session->set_flashdata('warning', 'Promosi tidak ditemukan.');
			redirect(base_url('admin/shippingpromotion'), 'refresh');
		}

		$toko_list = $this->toko_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('id_toko', 'Toko', '');
		$valid->set_rules('minimum_pembelian', 'Minimum Pembelian', 'numeric');
		$valid->set_rules('maksimum_subsidi', 'Maksimum Subsidi', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('kuota_penggunaan', 'Kuota Penggunaan', 'numeric');
		$valid->set_rules('status_promo', 'Status Promosi', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Edit Promosi Gratis Ongkir Platform',
				'promo' => $promo,
				'toko_list' => $toko_list,
				'nav_produk' => $nav_produk,
				'isi' => 'admin/shipping/edit'
			);
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('admin/shippingpromotion/edit/' . $id_promo_ongkir), 'refresh');
			}

			$id_toko = $i->post('id_toko') ?: NULL;

			$data = array(
				'id_promo_ongkir' => $id_promo_ongkir,
				'nama_promo' => $i->post('nama_promo'),
				'id_toko' => $id_toko,
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_subsidi' => $this->normalize_number_input($i->post('maksimum_subsidi')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_penggunaan' => $this->normalize_number_input($i->post('kuota_penggunaan')) ?: NULL,
				'status_promo' => $i->post('status_promo')
			);

			$this->ShippingPromotion_model->edit($data);
			$this->session->set_flashdata('sukses', 'Promosi gratis ongkir platform berhasil diubah');
			redirect(base_url('admin/shippingpromotion'), 'refresh');
		}
	}

	// Hapus promosi gratis ongkir platform (admin)
	public function hapus($id_promo_ongkir)
	{
		$this->ShippingPromotion_model->hapus($id_promo_ongkir);
		$this->session->set_flashdata('sukses', 'Promosi gratis ongkir berhasil dihapus');
		redirect(base_url('admin/shippingpromotion'), 'refresh');
	}
}
