<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('toko_model');
		$this->load->model('produk_model');
		$this->load->model('konfigurasi_model');
		$this->load->model('StoreFollow_model', 'storefollow_model');
	}

	// Halaman detail toko publik (dilihat oleh siapa saja)
	public function read($slug_toko)
	{
		$toko = $this->toko_model->read($slug_toko);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Toko tidak ditemukan.');
			redirect(base_url('produk'), 'refresh');
		}

		$total_produk = count($this->produk_model->by_toko($toko->id_toko));
		$nav_produk = $this->konfigurasi_model->nav_produk();

		// Follow status
		$is_following = FALSE;
		$count_followers = 0;
		if ($this->session->userdata('email')) {
			$id_pelanggan = $this->session->userdata('id_pelanggan');
			$check = $this->storefollow_model->is_following($id_pelanggan, $toko->id_toko);
			if ($check) {
				$is_following = TRUE;
			}
			$count_followers = $this->storefollow_model->count_followers($toko->id_toko);
		}

		$data = array(
			'title'		=> $toko->nama_toko,
			'toko'		=> $toko,
			'total_produk' => $total_produk,
			'is_following' => $is_following,
			'count_followers' => $count_followers,
			'nav_produk' => $nav_produk,
			'isi'		=> 'pelanggan/toko/public_read'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Halaman daftar / detail toko milik pelanggan (butuh login)
	public function index()
	{
		$this->cek_pelanggan();
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		$total_produk = 0;
		if ($toko) {
			$total_produk = count($this->produk_model->by_toko($toko->id_toko));
		}

		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title'		=> 'Toko Saya',
			'toko'		=> $toko,
			'id_pelanggan' => $id_pelanggan,
			'total_produk' => $total_produk,
			'nav_produk' => $nav_produk,
			'isi'		=> 'pelanggan/toko/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Buat toko baru (butuh login)
	public function daftar()
	{
		$this->cek_pelanggan();
		$id_pelanggan = $this->session->userdata('id_pelanggan');

		// Cek sudah punya toko atau belum
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);
		if ($toko) {
			$this->session->set_flashdata('warning', 'Anda sudah memiliki toko.');
			redirect(base_url('toko'), 'refresh');
		}

		$valid = $this->form_validation;
		$valid->set_rules('nama_toko', 'Nama Toko', 'required|is_unique[toko.nama_toko]');
		$valid->set_rules('deskripsi', 'Deskripsi Toko', 'required');

		if ($valid->run() === FALSE) {
			$nav_produk = $this->konfigurasi_model->nav_produk();
			$data = array(
				'title'		=> 'Daftar Toko',
				'nav_produk' => $nav_produk,
				'isi'		=> 'pelanggan/toko/daftar'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;
			$slug_toko = url_title($i->post('nama_toko'), 'dash', TRUE);

			$data = array(
				'id_pelanggan'	=> $id_pelanggan,
				'nama_toko'		=> $i->post('nama_toko'),
				'slug_toko'		=> $slug_toko,
				'deskripsi'		=> $i->post('deskripsi'),
				'tanggal_daftar'	=> date('Y-m-d H:i:s')
			);

			// Upload foto toko utama (kolom foto_toko di tabel toko)
			if (!empty($_FILES['foto_toko']['name'])) {
				$upload = do_upload_with_thumbnail('foto_toko', './assets/upload/toko/', './assets/upload/toko/thumbs/');
				if (isset($upload['error'])) {
					$nav_produk = $this->konfigurasi_model->nav_produk();
					$data = array(
						'title'		=> 'Daftar Toko',
						'nav_produk' => $nav_produk,
						'error'		=> $upload['error'],
						'isi'		=> 'pelanggan/toko/daftar'
					);
					$this->load->view('layout/wrapper', $data, FALSE);
					return;
				}
				$data['foto_toko'] = $upload['file_name'];
			}

			// Upload logo toko
			if (!empty($_FILES['logo_toko']['name'])) {
				$upload = do_upload_with_thumbnail('logo_toko', './assets/upload/toko/', './assets/upload/toko/thumbs/', 48, 48);
				if (isset($upload['error'])) {
					$nav_produk = $this->konfigurasi_model->nav_produk();
					$data = array(
						'title'		=> 'Daftar Toko',
						'nav_produk' => $nav_produk,
						'error'		=> $upload['error'],
						'isi'		=> 'pelanggan/toko/daftar'
					);
					$this->load->view('layout/wrapper', $data, FALSE);
					return;
				}
				$data['logo_toko'] = $upload['file_name'];
			}

			$this->toko_model->tambah($data);
			$id_toko = $this->db->insert_id();

			// Upload multiple foto tambahan ke tabel toko_foto
			if (!empty($_FILES['foto_tambah']['name'][0])) {
				foreach ($_FILES['foto_tambah']['name'] as $key => $val) {
					if (!empty($val)) {
						$_FILES['foto_single']['name']     = $_FILES['foto_tambah']['name'][$key];
						$_FILES['foto_single']['type']     = $_FILES['foto_tambah']['type'][$key];
						$_FILES['foto_single']['tmp_name'] = $_FILES['foto_tambah']['tmp_name'][$key];
						$_FILES['foto_single']['error']    = $_FILES['foto_tambah']['error'][$key];
						$_FILES['foto_single']['size']     = $_FILES['foto_tambah']['size'][$key];

						$upload = do_upload_with_thumbnail('foto_single', './assets/upload/toko/', './assets/upload/toko/thumbs/');
						if (!isset($upload['error'])) {
							$this->toko_model->foto_tambah(array(
								'id_toko'		=> $id_toko,
								'nama_file'		=> $upload['file_name'],
								'tanggal_post'	=> date('Y-m-d H:i:s')
							));
						}
					}
				}
			}

			$this->session->set_flashdata('sukses', 'Toko berhasil didaftarkan');
			redirect(base_url('toko'), 'refresh');
		}
	}

	// Edit profil toko (butuh login)
	public function edit()
	{
		$this->cek_pelanggan();
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		$valid = $this->form_validation;
		$valid->set_rules('nama_toko', 'Nama Toko', 'required');
		$valid->set_rules('deskripsi', 'Deskripsi Toko', 'required');

		if ($valid->run() === FALSE) {
			$nav_produk = $this->konfigurasi_model->nav_produk();
			$data = array(
				'title'		=> 'Edit Toko',
				'toko'		=> $toko,
				'nav_produk' => $nav_produk,
				'isi'		=> 'pelanggan/toko/edit'
			);
			$this->load->view('layout/wrapper', $data, FALSE);
		} else {
			$i = $this->input;
			$data = array(
				'id_toko'		=> $toko->id_toko,
				'nama_toko'		=> $i->post('nama_toko'),
				'slug_toko'		=> url_title($i->post('nama_toko'), 'dash', TRUE),
				'deskripsi'		=> $i->post('deskripsi')
			);

			// Upload foto toko utama baru
			if (!empty($_FILES['foto_toko']['name'])) {
				// Hapus foto lama
				if (!empty($toko->foto_toko)) {
					if (file_exists('./assets/upload/toko/' . $toko->foto_toko)) {
						unlink('./assets/upload/toko/' . $toko->foto_toko);
					}
					if (file_exists('./assets/upload/toko/thumbs/' . $toko->foto_toko)) {
						unlink('./assets/upload/toko/thumbs/' . $toko->foto_toko);
					}
				}
				$upload = do_upload_with_thumbnail('foto_toko', './assets/upload/toko/', './assets/upload/toko/thumbs/');
				if (isset($upload['error'])) {
					$nav_produk = $this->konfigurasi_model->nav_produk();
					$data = array(
						'title'		=> 'Edit Toko',
						'toko'		=> $toko,
						'nav_produk' => $nav_produk,
						'error'		=> $upload['error'],
						'isi'		=> 'pelanggan/toko/edit'
					);
					$this->load->view('layout/wrapper', $data, FALSE);
					return;
				}
				$data['foto_toko'] = $upload['file_name'];
			}

			// Upload logo toko baru
			if (!empty($_FILES['logo_toko']['name'])) {
				// Hapus logo lama
				if (!empty($toko->logo_toko)) {
					if (file_exists('./assets/upload/toko/' . $toko->logo_toko)) {
						unlink('./assets/upload/toko/' . $toko->logo_toko);
					}
					if (file_exists('./assets/upload/toko/thumbs/' . $toko->logo_toko)) {
						unlink('./assets/upload/toko/thumbs/' . $toko->logo_toko);
					}
				}
				$upload = do_upload_with_thumbnail('logo_toko', './assets/upload/toko/', './assets/upload/toko/thumbs/', 48, 48);
				if (isset($upload['error'])) {
					$nav_produk = $this->konfigurasi_model->nav_produk();
					$data = array(
						'title'		=> 'Edit Toko',
						'toko'		=> $toko,
						'nav_produk' => $nav_produk,
						'error'		=> $upload['error'],
						'isi'		=> 'pelanggan/toko/edit'
					);
					$this->load->view('layout/wrapper', $data, FALSE);
					return;
				}
				$data['logo_toko'] = $upload['file_name'];
			}

			$this->toko_model->edit($data);
			$this->session->set_flashdata('sukses', 'Profil toko berhasil diubah');
			redirect(base_url('toko'), 'refresh');
		}
	}

	// Galeri foto toko (butuh login)
	public function foto()
	{
		$this->cek_pelanggan();
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		$foto_list = $this->toko_model->foto_listing($toko->id_toko);

		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(
			'title'		=> 'Galeri Foto Toko',
			'toko'		=> $toko,
			'foto_list'	=> $foto_list,
			'nav_produk' => $nav_produk,
			'isi'		=> 'pelanggan/toko/foto/list'
		);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Upload foto tambahan (butuh login)
	public function foto_upload()
	{
		$this->cek_pelanggan();
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		if (!empty($_FILES['foto']['name'][0])) {
			foreach ($_FILES['foto']['name'] as $key => $val) {
				if (!empty($val)) {
					$_FILES['foto_single']['name']     = $_FILES['foto']['name'][$key];
					$_FILES['foto_single']['type']     = $_FILES['foto']['type'][$key];
					$_FILES['foto_single']['tmp_name'] = $_FILES['foto']['tmp_name'][$key];
					$_FILES['foto_single']['error']    = $_FILES['foto']['error'][$key];
					$_FILES['foto_single']['size']     = $_FILES['foto']['size'][$key];

					$upload = do_upload_with_thumbnail('foto_single', './assets/upload/toko/', './assets/upload/toko/thumbs/');
					if (!isset($upload['error'])) {
						$this->toko_model->foto_tambah(array(
							'id_toko'		=> $toko->id_toko,
							'nama_file'		=> $upload['file_name'],
							'tanggal_post'	=> date('Y-m-d H:i:s')
						));
					}
				}
			}
			$this->session->set_flashdata('sukses', 'Foto berhasil ditambahkan');
		} else {
			$this->session->set_flashdata('warning', 'Silakan pilih foto yang akan diupload.');
		}

		redirect(base_url('toko/foto'), 'refresh');
	}

	// Hapus foto toko (butuh login)
	public function foto_hapus($id_toko_foto)
	{
		$this->cek_pelanggan();
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$toko = $this->toko_model->by_pelanggan($id_pelanggan);

		if (!$toko) {
			$this->session->set_flashdata('warning', 'Anda belum memiliki toko.');
			redirect(base_url('toko/daftar'), 'refresh');
		}

		// Ambil nama file sebelum dihapus
		$this->db->select('nama_file');
		$this->db->where('id_toko_foto', $id_toko_foto);
		$this->db->where('id_toko', $toko->id_toko);
		$foto = $this->db->get('toko_foto')->row();

		if ($foto) {
			// Hapus file fisik
			if (file_exists('./assets/upload/toko/' . $foto->nama_file)) {
				unlink('./assets/upload/toko/' . $foto->nama_file);
			}
			if (file_exists('./assets/upload/toko/thumbs/' . $foto->nama_file)) {
				unlink('./assets/upload/toko/thumbs/' . $foto->nama_file);
			}

			// Hapus dari database
			$this->toko_model->foto_hapus($id_toko_foto);
			$this->session->set_flashdata('sukses', 'Foto berhasil dihapus');
		} else {
			$this->session->set_flashdata('warning', 'Foto tidak ditemukan.');
		}

		redirect(base_url('toko/foto'), 'refresh');
	}

}
