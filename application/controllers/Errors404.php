<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Handler 404 global (route $route['404_override']).
 * Menampilkan halaman Coming Soon untuk URL yang tidak dikenal /
 * halaman yang belum tersedia, dengan status HTTP 404 yang benar.
 */
class Errors404 extends CI_Controller {

	public function index()
	{
		$this->load->model('konfigurasi_model');
		$data = array(
			'site' => $this->konfigurasi_model->listing()
		);

		set_status_header(404);
		$this->load->view('errors/coming_soon', $data, FALSE);
	}
}
