<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StoreFollow extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('StoreFollow_model', 'storefollow_model');
		$this->load->model('toko_model');
		$this->load->model('pelanggan_model');
		$this->cek_pelanggan();
	}

	// Follow toko (AJAX)
	public function follow($id_toko)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->detail($id_toko);

		if (!$toko) {
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'error', 'message' => 'Toko tidak ditemukan')));
				return;
			}
			$this->session->set_flashdata('warning', 'Toko tidak ditemukan');
			redirect(base_url('produk'), 'refresh');
		}

		// Cek tidak boleh follow toko sendiri
		$toko_pelanggan = $this->toko_model->by_pelanggan($id_pelanggan);
		if ($toko_pelanggan && $toko_pelanggan->id_toko == $id_toko) {
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'error', 'message' => 'Tidak dapat mengikuti toko sendiri')));
				return;
			}
			$this->session->set_flashdata('warning', 'Tidak dapat mengikuti toko sendiri');
			redirect(base_url('toko/read/' . $toko->slug_toko), 'refresh');
		}

		// Cek sudah follow atau belum
		$exists = $this->storefollow_model->is_following($id_pelanggan, $id_toko);
		if ($exists) {
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'warning', 'message' => 'Anda sudah mengikuti toko ini')));
				return;
			}
			$this->session->set_flashdata('warning', 'Anda sudah mengikuti toko ini');
			redirect(base_url('toko/read/' . $toko->slug_toko), 'refresh');
		}

		$data = array(
			'id_pelanggan' => $id_pelanggan,
			'id_toko' => $id_toko,
			'tanggal_follow' => date('Y-m-d H:i:s')
		);
		$this->storefollow_model->follow($data);

		if ($this->input->is_ajax_request()) {
			$count = $this->storefollow_model->count_followers($id_toko);
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'sukses',
					'message' => 'Berhasil mengikuti toko',
					'count_followers' => $count
				)));
			return;
		}

		$this->session->set_flashdata('sukses', 'Berhasil mengikuti toko');
		redirect(base_url('toko/read/' . $toko->slug_toko), 'refresh');
	}

	// Unfollow toko (AJAX)
	public function unfollow($id_toko)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->detail($id_toko);

		if (!$toko) {
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')
					->set_output(json_encode(array('status' => 'error', 'message' => 'Toko tidak ditemukan')));
				return;
			}
			$this->session->set_flashdata('warning', 'Toko tidak ditemukan');
			redirect(base_url('produk'), 'refresh');
		}

		$this->storefollow_model->unfollow($id_pelanggan, $id_toko);

		if ($this->input->is_ajax_request()) {
			$count = $this->storefollow_model->count_followers($id_toko);
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array(
					'status' => 'sukses',
					'message' => 'Berhasil berhenti mengikuti toko',
					'count_followers' => $count
				)));
			return;
		}

		$this->session->set_flashdata('sukses', 'Berhasil berhenti mengikuti toko');
		redirect(base_url('toko/read/' . $toko->slug_toko), 'refresh');
	}

	// Daftar toko yang diikuti (untuk pelanggan)
	public function following_list()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$following = $this->storefollow_model->following_list($id_pelanggan);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Toko yang Saya Ikuti',
			'following' => $following,
			'nav_produk' => $nav_produk,
			'isi' => 'pelanggan/toko/following_list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Daftar followers toko (untuk seller)
	public function followers_list($id_toko)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko || $toko->id_toko != $id_toko) {
			$this->session->set_flashdata('warning', 'Anda tidak memiliki akses ke halaman ini');
			redirect(base_url('toko'), 'refresh');
		}

		$followers = $this->storefollow_model->followers_list($id_toko);
		$count_followers = $this->storefollow_model->count_followers($id_toko);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title' => 'Pengikut Toko Saya',
			'toko' => $toko,
			'followers' => $followers,
			'count_followers' => $count_followers,
			'nav_produk' => $nav_produk,
			'isi' => 'pelanggan/toko/followers_list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}
}
