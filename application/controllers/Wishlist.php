<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wishlist extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('wishlist_model');
		$this->load->model('produk_model');
		$this->load->model('ProductDiscount_model');
		$this->cek_pelanggan();
	}

		public function add($id_produk)
		{
			$id_pelanggan = $this->session->userdata('id_pelanggan');

			$exists = $this->wishlist_model->is_exists($id_pelanggan, $id_produk);
			if($exists) {
				$response = array('status' => 'warning', 'message' => 'Produk sudah ada di wishlist');
			}else{
				$data = array(
					'id_pelanggan' => $id_pelanggan,
					'id_produk'    => $id_produk,
					'tanggal_tambah' => date('Y-m-d H:i:s')
				);
				$this->wishlist_model->tambah($data);
				$response = array('status' => 'sukses', 'message' => 'Produk ditambahkan ke wishlist');
			}

			if($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')->set_output(json_encode($response));
				return;
			}

			if($response['status'] === 'warning') {
				$this->session->set_flashdata('warning', $response['message']);
			}else{
				$this->session->set_flashdata('sukses', $response['message']);
			}
			redirect(base_url('produk/detail/'.$this->input->get('slug')), 'refresh');
		}

	// Hapus dari wishlist
	public function remove($id_wishlist)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$wishlist = $this->wishlist_model->is_exists($id_pelanggan, 0);
		$this->wishlist_model->hapus($id_wishlist);
		$this->session->set_flashdata('sukses', 'Produk dihapus dari wishlist');
		redirect(base_url('wishlist'), 'refresh');
	}

	// Daftar wishlist
	public function index()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$nav_produk = $this->konfigurasi_model->nav_produk();
		$wishlist = $this->wishlist_model->listing($id_pelanggan);

		// Hitung harga setelah diskon untuk setiap item wishlist
		if(!empty($wishlist)) {
			foreach($wishlist as &$w) {
				$diskon = $this->ProductDiscount_model->get_active_discount($w->id_produk);
				if($diskon) {
					if($diskon->jenis_diskon == 'persentase') {
						$diskon_amount = $w->harga * $diskon->nilai_diskon / 100;
						$w->harga_diskon = $w->harga - $diskon_amount;
					} else {
						$w->harga_diskon = $w->harga - $diskon->nilai_diskon;
					}
					if($w->harga_diskon < 0) $w->harga_diskon = 0;
					$w->diskon_info = $diskon;
				} else {
					$w->harga_diskon = $w->harga;
					$w->diskon_info = NULL;
				}
			}
			unset($w);
		}

		$data = array(
			'title' => 'Wishlist Saya',
			'nav_produk' => $nav_produk,
			'wishlist' => $wishlist,
			'isi' => 'wishlist/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}
}
