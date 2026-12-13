<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Masuk extends CI_Controller {
	
	// load model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('pelanggan_model');
		$this->load->model('konfigurasi_model');
	}

	// Login pelanggan
	public function index()
	{
		// Validasi
		$this->form_validation->set_rules('email', 'Email/Username', 'required',
		array( 'required' => '%s harus diisi'));

		$this->form_validation->set_rules('password', 'Password', 'required',
		array( 'required' => '%s harus diisi'));

		if($this->form_validation->run())
		{
		$email 	= $this->input->post('email');
		$password 	= $this->input->post('password');
		// proses simple login
		$this->simple_pelanggan->login($email,$password);
		}

		// End Validasi
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(	'title'		=> 'Login Pelanggan',
						'nav_produk' => $nav_produk,
						'isi'		=> 'masuk/list'
				);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Logout
	public function logout()
	{
		// Ambil fungsi logout di Simple_pelanggan yang sudah diset di autoload libraries
		$this->simple_pelanggan->logout();
	}

}

/* End of file Masuk.php */
/* Location: ./application/controllers/Masuk.php */