<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	//Load Model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('review_model');
		$this->load->model('produk_model');
		// Authentication Halaman
		$this->cek_admin();
	}

	// Data ulasan
	public function index()
	{
		$ulasan = $this->review_model->listing_admin();

		$data = array(	'title'		=> 'Data Ulasan Produk',
						'ulasan'	=> $ulasan,
						'isi'		=> 'admin/review/list');
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Setujui ulasan
	public function approve($id_review)
	{
		$this->review_model->approve($id_review);
		$this->session->set_flashdata('sukses', 'Ulasan telah disetujui');
		redirect(base_url('admin/review'), 'refresh');
	}

	// Hapus ulasan
	public function hapus($id_review)
	{
		$this->review_model->hapus($id_review);
		$this->session->set_flashdata('sukses', 'Ulasan berhasil dihapus');
		redirect(base_url('admin/review'), 'refresh');
	}

}
