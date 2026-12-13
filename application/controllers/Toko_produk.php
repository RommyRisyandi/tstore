<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko_produk extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('produk_model');
		$this->load->model('kategori_model');
		$this->load->model('toko_model');
		$this->load->model('konfigurasi_model');
		// Authentication pelanggan
		$this->cek_pelanggan();
	}

	// Data produk milik toko pelanggan
	public function index()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko. Daftar toko terlebih dahulu.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		$produk = $this->produk_model->by_toko($toko->id_toko);

		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title'		=> 'Produk Toko Saya',
			'toko'		=> $toko,
			'produk'	=> $produk,
			'nav_produk' => $nav_produk,
			'isi'		=> 'pelanggan/toko/produk/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Tambah produk ke toko
	public function tambah()
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		$kategori = $this->kategori_model->listing();

		$valid = $this->form_validation;
		$valid->set_rules('nama_produk', 'Nama Produk', 'required');
		$valid->set_rules('kode_produk', 'Kode Produk', 'required|is_unique[produk.kode_produk]');
		$valid->set_rules('id_kategori', 'Kategori', 'required');
		$valid->set_rules('harga', 'Harga', 'required|numeric');
		$valid->set_rules('stok', 'Stok', 'required|numeric');
		$valid->set_rules('status_produk', 'Status Produk', 'required');

		if ($valid->run() === FALSE) {
			$nav_produk = $this->konfigurasi_model->nav_produk();
			$data = array(
				'title'		=> 'Tambah Produk Toko',
				'toko'		=> $toko,
				'kategori'	=> $kategori,
				'nav_produk' => $nav_produk,
				'isi'		=> 'pelanggan/toko/produk/tambah'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$upload = do_upload_with_thumbnail('gambar', './assets/upload/images/', './assets/upload/images/thumbs/');
			if (isset($upload['error'])) {
				$nav_produk = $this->konfigurasi_model->nav_produk();
				$data = array(
					'title'		=> 'Tambah Produk Toko',
					'toko'		=> $toko,
					'kategori'	=> $kategori,
					'error'		=> $upload['error'],
					'nav_produk' => $nav_produk,
					'isi'		=> 'pelanggan/toko/produk/tambah'
				);
				$this->load->view('layout/wrapper', $data, FALSE);
			} else {
				$file_name = $upload['file_name'];
				$i = $this->input;
				$slug_produk = url_title($i->post('nama_produk') . '-' . $i->post('kode_produk'), 'dash', TRUE);

				$data = array(
					'id_user'		=> $id_pelanggan,
					'id_toko'		=> $toko->id_toko,
					'id_kategori'	=> $i->post('id_kategori'),
					'kode_produk'	=> $i->post('kode_produk'),
					'nama_produk'	=> $i->post('nama_produk'),
					'slug_produk'	=> $slug_produk,
					'keterangan'	=> $i->post('keterangan'),
					'keywords'		=> $i->post('keywords'),
					'harga'			=> $this->normalize_number_input($i->post('harga')),
					'stok'			=> $this->normalize_number_input($i->post('stok')),
					'gambar'		=> $file_name,
					'berat'			=> $i->post('berat'),
					'ukuran'		=> $i->post('ukuran'),
					'status_produk'	=> $i->post('status_produk'),
					'tanggal_post'	=> date('Y-m-d H:i:s')
				);

				$this->produk_model->tambah($data);
				$this->session->set_flashdata('sukses', 'Produk berhasil ditambah');
				redirect(base_url('toko/produk'), 'refresh');
			}
		}
	}

	// Edit produk
	public function edit($id_produk)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		$produk = $this->produk_model->detail($id_produk);

		if (!$produk || $produk->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Produk tidak ditemukan atau bukan milik toko Anda.');
			redirect(base_url('toko/produk'), 'refresh');
		}

		$kategori = $this->kategori_model->listing();

		$valid = $this->form_validation;
		$valid->set_rules('nama_produk', 'Nama Produk', 'required');
		$valid->set_rules('kode_produk', 'Kode Produk', 'required');
		$valid->set_rules('id_kategori', 'Kategori', 'required');
		$valid->set_rules('harga', 'Harga', 'required|numeric');
		$valid->set_rules('stok', 'Stok', 'required|numeric');
		$valid->set_rules('status_produk', 'Status Produk', 'required');

		if ($valid->run() === FALSE) {
			$nav_produk = $this->konfigurasi_model->nav_produk();
			$data = array(
				'title'		=> 'Edit Produk Toko',
				'toko'		=> $toko,
				'produk'	=> $produk,
				'kategori'	=> $kategori,
				'nav_produk' => $nav_produk,
				'isi'		=> 'pelanggan/toko/produk/edit'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;
			$data = array(
				'id_produk'		=> $id_produk,
				'id_user'		=> $id_pelanggan,
				'id_toko'		=> $toko->id_toko,
				'id_kategori'	=> $i->post('id_kategori'),
				'kode_produk'	=> $i->post('kode_produk'),
				'nama_produk'	=> $i->post('nama_produk'),
				'slug_produk'	=> url_title($i->post('nama_produk') . '-' . $i->post('kode_produk'), 'dash', TRUE),
				'keterangan'	=> $i->post('keterangan'),
				'keywords'		=> $i->post('keywords'),
				'harga'			=> $this->normalize_number_input($i->post('harga')),
				'stok'			=> $this->normalize_number_input($i->post('stok')),
				'berat'			=> $i->post('berat'),
				'ukuran'		=> $i->post('ukuran'),
				'status_produk'	=> $i->post('status_produk')
			);

			if (!empty($_FILES['gambar']['name'])) {
				$upload = do_upload_with_thumbnail('gambar', './assets/upload/images/', './assets/upload/images/thumbs/');
				if (isset($upload['error'])) {
					$nav_produk = $this->konfigurasi_model->nav_produk();
					$data = array(
						'title'		=> 'Edit Produk Toko',
						'toko'		=> $toko,
						'produk'	=> $produk,
						'kategori'	=> $kategori,
						'error'		=> $upload['error'],
						'nav_produk' => $nav_produk,
						'isi'		=> 'pelanggan/toko/produk/edit'
					);
					$this->load->view('layout/wrapper', $data, FALSE);
					return;
				}
				$file_name = $upload['file_name'];
				if (file_exists('./assets/upload/images/' . $produk->gambar)) {
					unlink('./assets/upload/images/' . $produk->gambar);
				}
				if (file_exists('./assets/upload/images/thumbs/' . $produk->gambar)) {
					unlink('./assets/upload/images/thumbs/' . $produk->gambar);
				}
				$data['gambar'] = $file_name;
			}

			$this->produk_model->edit($data);
			$this->session->set_flashdata('sukses', 'Produk berhasil diubah');
			redirect(base_url('toko/produk'), 'refresh');
		}
	}

	// Hapus produk
	public function delete($id_produk)
	{
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		$produk = $this->produk_model->detail($id_produk);

		if (!$produk || $produk->id_toko != $toko->id_toko) {
			$this->session->set_flashdata('warning', 'Produk tidak ditemukan atau bukan milik toko Anda.');
			redirect(base_url('toko/produk'), 'refresh');
		}

		if (file_exists('./assets/upload/images/' . $produk->gambar)) {
			unlink('./assets/upload/images/' . $produk->gambar);
		}
		if (file_exists('./assets/upload/images/thumbs/' . $produk->gambar)) {
			unlink('./assets/upload/images/thumbs/' . $produk->gambar);
		}

		$gambar_list = $this->produk_model->gambar($id_produk);
		foreach ($gambar_list as $g) {
			if (file_exists('./assets/upload/images/' . $g->gambar)) {
				unlink('./assets/upload/images/' . $g->gambar);
			}
			if (file_exists('./assets/upload/images/thumbs/' . $g->gambar)) {
				unlink('./assets/upload/images/thumbs/' . $g->gambar);
			}
			$this->produk_model->delete_gambar(array('id_gambar' => $g->id_gambar));
		}

		$this->produk_model->delete(array('id_produk' => $id_produk));
		$this->session->set_flashdata('sukses', 'Produk berhasil dihapus');
		redirect(base_url('toko/produk'), 'refresh');
	}

}
