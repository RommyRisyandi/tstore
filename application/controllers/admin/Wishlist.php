<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wishlist extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	//Load Model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('wishlist_model');
		// Authentication Halaman
		$this->cek_admin();
	}

	// Data wishlist
	public function index()
	{
		$wishlist = $this->wishlist_model->listing_admin();

		$data = array(	'title'		=> 'Data Wishlist Pelanggan',
						'wishlist'	=> $wishlist,
						'isi'		=> 'admin/wishlist/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Hapus wishlist
	public function hapus($id_wishlist)
	{
		$this->wishlist_model->hapus($id_wishlist);
		$this->session->set_flashdata('sukses', 'Wishlist berhasil dihapus');
		redirect(base_url('admin/wishlist'), 'refresh');
	}

}
