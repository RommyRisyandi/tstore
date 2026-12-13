<?php
defined('BASEPATH') OR exit ('No direct access allowed');


class Dashboard extends MY_Controller{

	protected $akses_diizinkan = array('Admin');

	// load model
	public function __construct()
	{
		parent::__construct();
		// Authentication Halaman
		$this->cek_admin();
	}
	public function index()
	{
		$data = array( 'title' => 'Halaman Administrator',
					   'isi'  => 'admin/dashboard/list'
					);


		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}
}