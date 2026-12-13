<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Voucher extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Voucher_model');
		$this->load->model('toko_model');
		$this->load->model('user_model');
		$this->load->model('konfigurasi_model');
		$this->cek_admin();
	}

	// Daftar semua voucher platform
	public function index()
	{
		$voucher_list = $this->Voucher_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Kelola Voucher Platform',
			'voucher_list' => $voucher_list,
			'nav_produk' => $nav_produk,
			'isi' => 'admin/voucher/list'
		);
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Tambah voucher platform (admin)
	public function tambah()
	{
		$toko_list = $this->toko_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('kode_voucher', 'Kode Voucher', 'required|is_unique[vouchers.kode_voucher]');
		$valid->set_rules('nama_voucher', 'Nama Voucher', 'required');
		$valid->set_rules('deskripsi', 'Deskripsi', 'required');
		$valid->set_rules('id_user', 'Pembuat', 'required');
		$valid->set_rules('id_toko', 'Toko (kosongkan untuk platform)', '');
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
				'title' => 'Tambah Voucher Platform',
				'toko_list' => $toko_list,
				'nav_produk' => $nav_produk,
				'isi' => 'admin/voucher/tambah'
			);
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('admin/voucher/tambah'), 'refresh');
			}

			$id_toko = $i->post('id_toko') ?: NULL;

			$data = array(
				'kode_voucher' => strtoupper($i->post('kode_voucher')),
				'nama_voucher' => $i->post('nama_voucher'),
				'deskripsi' => $i->post('deskripsi'),
				'id_user' => $i->post('id_user'),
				'id_toko' => $id_toko,
				'jenis_voucher' => $i->post('jenis_voucher'),
				'nilai_diskon' => $this->normalize_number_input($i->post('nilai_diskon')) ?: NULL,
				'minimum_pembelian' => $this->normalize_number_input($i->post('minimum_pembelian')) ?: 0,
				'maksimum_potongan' => $this->normalize_number_input($i->post('maksimum_potongan')) ?: NULL,
				'tanggal_mulai' => $i->post('tanggal_mulai') . ' 00:00:00',
				'tanggal_berakhir' => $i->post('tanggal_berakhir') . ' 23:59:59',
				'kuota_keseluruhan' => $this->normalize_number_input($i->post('kuota_keseluruhan')) ?: NULL,
				'batas_per_akun' => $this->normalize_number_input($i->post('batas_per_akun')) ?: 1,
				'status_voucher' => $i->post('status_voucher'),
				'created_at' => date('Y-m-d H:i:s')
			);

			$this->Voucher_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Voucher platform berhasil ditambahkan');
			redirect(base_url('admin/voucher'), 'refresh');
		}
	}

	// Edit voucher platform (admin)
	public function edit($id_voucher)
	{
		$voucher = $this->Voucher_model->detail($id_voucher);

		if (!$voucher) {
			$this->session->set_flashdata('warning', 'Voucher tidak ditemukan.');
			redirect(base_url('admin/voucher'), 'refresh');
		}

		$toko_list = $this->toko_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$valid = $this->form_validation;
		$valid->set_rules('kode_voucher', 'Kode Voucher', 'required');
		$valid->set_rules('nama_voucher', 'Nama Voucher', 'required');
		$valid->set_rules('deskripsi', 'Deskripsi', 'required');
		$valid->set_rules('id_user', 'Pembuat', 'required');
		$valid->set_rules('id_toko', 'Toko', '');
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
				'title' => 'Edit Voucher Platform',
				'voucher' => $voucher,
				'toko_list' => $toko_list,
				'nav_produk' => $nav_produk,
				'isi' => 'admin/voucher/edit'
			);
			$this->load->view('admin/layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;

			if (strtotime($i->post('tanggal_berakhir')) <= strtotime($i->post('tanggal_mulai'))) {
				$this->session->set_flashdata('warning', 'Tanggal berakhir harus setelah tanggal mulai');
				redirect(base_url('admin/voucher/edit/' . $id_voucher), 'refresh');
			}

			$id_toko = $i->post('id_toko') ?: NULL;

			$data = array(
				'id_voucher' => $id_voucher,
				'kode_voucher' => strtoupper($i->post('kode_voucher')),
				'nama_voucher' => $i->post('nama_voucher'),
				'deskripsi' => $i->post('deskripsi'),
				'id_user' => $i->post('id_user'),
				'id_toko' => $id_toko,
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
			$this->session->set_flashdata('sukses', 'Voucher platform berhasil diubah');
			redirect(base_url('admin/voucher'), 'refresh');
		}
	}

	// Hapus voucher platform (admin)
	public function hapus($id_voucher)
	{
		$this->Voucher_model->hapus($id_voucher);
		$this->session->set_flashdata('sukses', 'Voucher berhasil dihapus');
		redirect(base_url('admin/voucher'), 'refresh');
	}
}
