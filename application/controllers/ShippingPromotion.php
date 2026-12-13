<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ShippingPromotion extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ShippingPromotion_model');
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

	// Daftar promosi gratis ongkir toko seller
	public function index()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$promo_list = $this->ShippingPromotion_model->by_toko($toko->id_toko);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Promosi Gratis Ongkir',
			'toko' => $toko,
			'promo_list' => $promo_list,
			'nav_produk' => $nav_produk,
			'isi' => 'produk/shipping/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Tambah promosi gratis ongkir
	public function tambah()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('minimum_pembelian', 'Minimum Pembelian', 'numeric');
		$valid->set_rules('maksimum_subsidi', 'Maksimum Subsidi', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('kuota_penggunaan', 'Kuota Penggunaan', 'numeric');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Tambah Promosi Gratis Ongkir',
				'toko' => $toko,
				'nav_produk' => $nav_produk,
				'isi' => 'produk/shipping/tambah'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('shippingpromotion/tambah'), 'refresh');
			}

			$data = array(
				'id_user' => $toko->id_pelanggan,
				'id_toko' => $toko->id_toko,
				'nama_promo' => $i->post('nama_promo'),
				'tipe_promo' => 'seller',
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_subsidi' => $this->normalize_number_input($i->post('maksimum_subsidi')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_penggunaan' => $this->normalize_number_input($i->post('kuota_penggunaan')) ?: NULL,
				'status_promo' => 'aktif',
				'created_at' => date('Y-m-d H:i:s')
			);

			$this->ShippingPromotion_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Promosi gratis ongkir berhasil ditambahkan');
			redirect(base_url('shippingpromotion'), 'refresh');
		}
	}

	// Edit promosi gratis ongkir
	public function edit($id_promo_ongkir)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$promo = $this->ShippingPromotion_model->detail($id_promo_ongkir);

		if (!$promo || $promo->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Promosi tidak ditemukan atau tidak milik toko Anda.');
			redirect(base_url('shippingpromotion'), 'refresh');
		}

		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('nama_promo', 'Nama Promosi', 'required');
		$valid->set_rules('minimum_pembelian', 'Minimum Pembelian', 'numeric');
		$valid->set_rules('maksimum_subsidi', 'Maksimum Subsidi', 'required|numeric');
		$valid->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
		$valid->set_rules('tanggal_berakhir', 'Tanggal Berakhir', 'required');
		$valid->set_rules('kuota_penggunaan', 'Kuota Penggunaan', 'numeric');
		$valid->set_rules('status_promo', 'Status Promosi', 'required');

		if ($valid->run() === FALSE) {
			$data = array(
				'title' => 'Edit Promosi Gratis Ongkir',
				'toko' => $toko,
				'promo' => $promo,
				'nav_produk' => $nav_produk,
				'isi' => 'produk/shipping/edit'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('shippingpromotion/edit/' . $id_promo_ongkir), 'refresh');
			}

			$data = array(
				'id_promo_ongkir' => $id_promo_ongkir,
				'nama_promo' => $i->post('nama_promo'),
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_subsidi' => $this->normalize_number_input($i->post('maksimum_subsidi')),
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_penggunaan' => $this->normalize_number_input($i->post('kuota_penggunaan')) ?: NULL,
				'status_promo' => $i->post('status_promo')
			);

			$this->ShippingPromotion_model->edit($data);
			$this->session->set_flashdata('sukses', 'Promosi gratis ongkir berhasil diubah');
			redirect(base_url('shippingpromotion'), 'refresh');
		}
	}

	// Hapus promosi gratis ongkir
	public function hapus($id_promo_ongkir)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		$promo = $this->ShippingPromotion_model->detail($id_promo_ongkir);

		if (!$promo || $promo->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Promosi tidak ditemukan atau tidak milik toko Anda.');
			redirect(base_url('shippingpromotion'), 'refresh');
		}

		$this->ShippingPromotion_model->hapus($id_promo_ongkir);
		$this->session->set_flashdata('sukses', 'Promosi gratis ongkir berhasil dihapus');
		redirect(base_url('shippingpromotion'), 'refresh');
	}
}
