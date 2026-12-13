<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	// Load model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('pelanggan_model');
		$this->load->model('header_transaksi_model');
		$this->load->model('transaksi_model');
		$this->load->model('rekening_model');
		$this->load->model('konfigurasi_model');
		// Halaman ini diproteksi dengan Simple_pelanggan => Check Login
		$this->simple_pelanggan->cek_login();
	}

	// Halaman Dashboard
	public function index()
	{
		// Ambil data login id_pelanggan dari SESSION
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$header_transaksi = $this->header_transaksi_model->pelanggan($id_pelanggan);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array(	'title'		=> 'Halaman Dashboard Pelanggan',
						'header_transaksi' 	=> $header_transaksi,
						'nav_produk' => $nav_produk,
						'isi'		=> 'dashboard/list'
					 );
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Belanja
	public function belanja()
	{
		// Ambil data login id_pelanggan dari SESSION
		$id_pelanggan = $this->session->userdata('id_pelanggan');
		$header_transaksi = $this->header_transaksi_model->pelanggan($id_pelanggan);
		$nav_produk = $this->konfigurasi_model->nav_produk();


		$data = array(	'title'				=> 'Riwayat Belanja',
						'header_transaksi' 	=> $header_transaksi,
						'nav_produk' => $nav_produk,
						'isi'				=> 'dashboard/belanja'
					 );
		$this->load->view('layout/wrapper', $data, FALSE);

	}

	// Detail
	public function detail($kode_transaksi)
	{
		// Ambil data login id_pelanggan dari SESSION
		$id_pelanggan 		= $this->session->userdata('id_pelanggan');
		$header_transaksi 	= $this->header_transaksi_model->kode_transaksi($kode_transaksi);
		$transaksi 	= $this->transaksi_model->kode_transaksi($kode_transaksi);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		// Pastikan bahwa pelanggan hanya mengakses data transaksinya
		if($header_transaksi->id_pelanggan != $id_pelanggan) {
			$this->session->set_flashdata('warning', 'Anda mencoba mengakses data transaksi orang lain');
			redirect(base_url('masuk'));  
		}

		$data = array(	'title'				=> 'Riwayat Belanja',
						'header_transaksi' 	=> $header_transaksi,
						'transaksi'			=> $transaksi,
						'nav_produk' => $nav_produk,
						'isi'				=> 'dashboard/detail'
					 );
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Profil
	public function profil()
	{
		// Ambil data login id_pelanggan dari SESSION
		$id_pelanggan 		= $this->session->userdata('id_pelanggan');
		$pelanggan 			= $this->pelanggan_model->detail($id_pelanggan);
		$nav_produk = $this->konfigurasi_model->nav_produk();

		// Validasi Input
		$valid = $this->form_validation;

		$valid->set_rules('nama_pelanggan', 'Nama Lengkap', 'required',
					array('required' => '%s harus diisi'));

		$valid->set_rules('alamat', 'Alamat Lengkap', 'required',
					array('required' => '%s harus diisi'));

		$valid->set_rules('telepon', 'Nomor Telepon', 'required',
					array('required' => '%s harus diisi'));

		$valid->set_rules('password_lama', 'Password Lama', 'required',
					array('required' => '%s harus diisi'));

		$valid->set_rules('password', 'Password Baru', 'min_length[6]',
					array('min_length' => '%s minimal 6 karakter'));

		if($valid->run()===FALSE) {
			// End Validasi


		$data = array(	'title'				=> 'Profil Saya',
						'pelanggan'			=> $pelanggan,
						'nav_produk' => $nav_produk,
						'isi'				=> 'dashboard/profil'
					 );
		$this->load->view('layout/wrapper', $data, FALSE);

		// Masuk database
	}else{
		$i = $this->input;

		// Verifikasi password lama sebelum mengganti password
		if(!password_verify($i->post('password_lama'), $pelanggan->password)) {
			$this->session->set_flashdata('warning', 'Password lama salah');
			redirect(base_url('dashboard/profil'),'refresh');
		}

		// Jika password baru lebih dari 6 karakter, maka password diganti
		if(strlen($i->post('password')) > 6) {
		$data = array('id_pelanggan'		=> $id_pelanggan,
					  'nama_pelanggan' 		=> $i->post('nama_pelanggan'),
					  'password' 			=> password_hash($i->post('password'), PASSWORD_DEFAULT),
					  'telepon' 			=> $i->post('telepon'),
					  'alamat' 				=> $i->post('alamat'),
					);
		}else{
			// Jika password baru kurang dari 6 maka password tidak diganti
			$data = array('id_pelanggan'		=> $id_pelanggan,
					  'nama_pelanggan' 		=> $i->post('nama_pelanggan'),
					  'telepon' 			=> $i->post('telepon'),
					  'alamat' 				=> $i->post('alamat'),
					);
		}
		// End data update
		$this->pelanggan_model->edit($data);
		$this->session->set_flashdata('sukses', 'Update Profil berhasil');
		redirect(base_url('dashboard/profil'),'refresh');
		}
	// End Masuk database		
	}

	// Konfirmasi pembayaran
	public function konfirmasi($kode_transaksi)
	{
		$header_transaksi = $this->header_transaksi_model->kode_transaksi($kode_transaksi);
		$rekening 		  = $this->rekening_model->listing();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		// Validasi Input
		$valid = $this->form_validation;

		$valid->set_rules('nama_bank', 'Nama Bank', 'required',
					array('required' => '%s harus diisi'));

		$valid->set_rules('rekening_pembayaran', 'Nomor Rekening', 'required',
					array('required'  => '%s harus diisi'));
		
		$valid->set_rules('rekening_pelanggan', 'Nama Pemilik Rekening', 'required',
					array('required'  => '%s harus diisi'));

		$valid->set_rules('tanggal_bayar', 'Tanggal Pembayaran', 'required',
					array('required'  => '%s harus diisi'));

		$valid->set_rules('jumlah_bayar', 'Jumlah Pembayaran', 'required',
					array('required'  => '%s harus diisi'));

		if($valid->run()) {
			// Check jika gambar diganti
			if(!empty($_FILES['bukti_bayar']['name'])) {

			$upload = do_upload_with_thumbnail('bukti_bayar', './assets/upload/images/', './assets/upload/images/thumbs/');
			if(isset($upload['error'])){
		$data = array( 'title'				=> 'Konfirmasi Pembayaran',
					   'header_transaksi' 	=> $header_transaksi,
					   'rekening'			=> $rekening,
					   'nav_produk' => $nav_produk,
					   'error'		=> $upload['error'],
					   'isi'				=> 'dashboard/konfirmasi');
		$this->load->view('layout/wrapper', $data, FALSE);

		// Masuk database
	}else{
		$file_name = $upload['file_name'];

		$i = $this->input;
		
		$data = array('id_header_transaksi'		=> $header_transaksi->id_header_transaksi,
					  'status_bayar' 			=> 'Konfirmasi',
					  'jumlah_bayar' 			=> $i->post('jumlah_bayar'),
					  'rekening_pembayaran' 	=> $i->post('rekening_pembayaran'),
					  'rekening_pelanggan' 		=> $i->post('rekening_pelanggan'),
					  'bukti_bayar' 			=> $file_name,
					  'id_rekening' 			=> $i->post('id_rekening'),
					  'tanggal_bayar' 			=> $i->post('tanggal_bayar'),
					  'nama_bank' 				=> $i->post('nama_bank')
   					  );

		$this->header_transaksi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Konfirmasi Pembayaran Berhasil');
		redirect(base_url('dashboard'),'refresh');
		}}else{
			// Edit Produk tanpa ganti gambar
			$i = $this->input;

		$data = array('id_header_transaksi'		=> $header_transaksi->id_header_transaksi,
					  'status_bayar' 			=> 'Konfirmasi',
					  'jumlah_bayar' 			=> $i->post('jumlah_bayar'),
					  'rekening_pembayaran' 	=> $i->post('rekening_pembayaran'),
					  'rekening_pelanggan' 		=> $i->post('rekening_pelanggan'),
					  //'bukti_bayar' 			=> $upload_gambar['upload_data']['file_name'],
					  'id_rekening' 			=> $i->post('id_rekening'),
					  'tanggal_bayar' 			=> $i->post('tanggal_bayar'),
					  'nama_bank' 				=> $i->post('nama_bank')
   					  );

		$this->header_transaksi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Konfirmasi Pembayaran Berhasil');
		redirect(base_url('dashboard'),'refresh');

		}}
	// End Masuk database
		$data = array( 'title'					=> 'Konfirmasi Pembayaran',
					   'header_transaksi' 	=> $header_transaksi,
					   'rekening'			=> $rekening,
					   'nav_produk' => $nav_produk,
					   'isi'				=> 'dashboard/konfirmasi');
		$this->load->view('layout/wrapper', $data, FALSE);
	}
}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */