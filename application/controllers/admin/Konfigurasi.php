<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konfigurasi extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	// Logo Model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('konfigurasi_model');
		$this->cek_admin();
	}

	// Konfigurasi Umum
	public function index()
	{
		$konfigurasi 	= $this->konfigurasi_model->listing();

		// Validasi Input
		$valid = $this->form_validation;

		$valid->set_rules('namaweb', 'Nama Website', 'required',
					array('required' => '%s harus diisi'));

		
		if($valid->run()===FALSE) {
			// End Validasi

		$data = array( 'title' 	=> 'Konfigurasi Website',
					   'konfigurasi'  => $konfigurasi,
					   'isi'  	=> 'admin/konfigurasi/list'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	// Masuk database
	}else{
		$i = $this->input;
		$data = array('id_konfigurasi'		=> $konfigurasi->id_konfigurasi,
					  'namaweb' 			=> $i->post('namaweb'),
					  'tagline' 			=> $i->post('tagline'),
					  'email' 				=> $i->post('email'),
					  'website' 			=> $i->post('website'),
					  'keywords' 			=> $i->post('keywords'),
					  'metatext' 			=> $i->post('metatext'),
					  'telepon' 			=> $i->post('telepon'),
					  'alamat' 				=> $i->post('alamat'),
					  'facebook' 			=> $i->post('facebook'),
					  'instagram' 			=> $i->post('instagram'),
					  'deskripsi' 			=> $i->post('deskripsi'),
					  'rekening_pembayaran' => $i->post('rekening_pembayaran'));

		$this->konfigurasi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Data berhasil diupdate');
		redirect(base_url('admin/konfigurasi'),'refresh');
		}
	// End Masuk database
	}

	// Konfigurasi logo website
	public function logo()
	{
		$konfigurasi = $this->konfigurasi_model->listing();

		// Validasi Input
		$valid = $this->form_validation;

		$valid->set_rules('namaweb', 'Nama Website', 'required',
					array('required' => '%s harus diisi'));
		
		if($valid->run()) {
			// Check jika gambar diganti
			if(!empty($_FILES['logo']['name'])) {

			$upload = do_upload_with_thumbnail('logo', './assets/upload/images/', './assets/upload/images/thumbs/');
			if(isset($upload['error'])){
		$data = array( 'title' 			=> 'Konfigurasi Logo Website',
					   'konfigurasi' 	=> $konfigurasi,
					   'error'			=> $upload['error'],
					   'isi'  			=> 'admin/konfigurasi/logo'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	// Masuk database
	}else{
		$file_name = $upload['file_name'];

		$i = $this->input;

		$data = array('id_konfigurasi'	=> $konfigurasi->id_konfigurasi,
					  'namaweb'			=> $i->post('namaweb'),
					  // Disimpan nama file gambar
					  'logo' 			=> $file_name
		
   					  );

		$this->konfigurasi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Data berhasil diupdate');
		redirect(base_url('admin/konfigurasi/logo'),'refresh');
		}}else{
			// Edit Produk tanpa ganti gambar
			$i = $this->input;

		$data = array('id_konfigurasi'	=> $konfigurasi->id_konfigurasi,
					  'namaweb'			=> $i->post('namaweb'),
					  // Disimpan nama file gambar
					  //'logo' 			=> $upload_gambar['upload_data']['file_name']
		
   					  );

		$this->konfigurasi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Data berhasil diupdate');
		redirect(base_url('admin/konfigurasi/logo'),'refresh');

		}}
	// End Masuk database
		$data = array( 'title' 			=> 'Konfigurasi Logo Website',
					   'konfigurasi' 	=> $konfigurasi,
					   'isi'  			=> 'admin/konfigurasi/logo'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Konfigurasi icon website
	public function icon()
	{
		$konfigurasi = $this->konfigurasi_model->listing();

		// Validasi Input
		$valid = $this->form_validation;

		$valid->set_rules('namaweb', 'Nama Website', 'required',
					array('required' => '%s harus diisi'));
		
		if($valid->run()) {
			// Check jika gambar diganti
			if(!empty($_FILES['icon']['name'])) {

			$upload = do_upload_with_thumbnail('icon', './assets/upload/images/', './assets/upload/images/thumbs/');
			if(isset($upload['error'])){
		$data = array( 'title' 			=> 'Konfigurasi Icon Website',
					   'konfigurasi' 	=> $konfigurasi,
					   'error'			=> $upload['error'],
					   'isi'  			=> 'admin/konfigurasi/icon'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	// Masuk database
	}else{
		$file_name = $upload['file_name'];

		$i = $this->input;

		$data = array('id_konfigurasi'	=> $konfigurasi->id_konfigurasi,
					  'namaweb'			=> $i->post('namaweb'),
					  // Disimpan nama file gambar
					  'icon' 			=> $file_name
		
   					  );

		$this->konfigurasi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Data berhasil diupdate');
		redirect(base_url('admin/konfigurasi/icon'),'refresh');
		}}else{
			// Edit Produk tanpa ganti gambar
			$i = $this->input;

		$data = array('id_konfigurasi'	=> $konfigurasi->id_konfigurasi,
					  'namaweb'			=> $i->post('namaweb'),
					  // Disimpan nama file gambar
					  //'logo' 			=> $upload_gambar['upload_data']['file_name']
		
   					  );

		$this->konfigurasi_model->edit($data);
		$this->session->set_flashdata('sukses', 'Data berhasil diupdate');
		redirect(base_url('admin/konfigurasi/icon'),'refresh');

		}}
	// End Masuk database
		$data = array( 'title' 			=> 'Konfigurasi Icon Website',
					   'konfigurasi' 	=> $konfigurasi,
					   'isi'  			=> 'admin/konfigurasi/icon'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

}

/* End of file Konfigurasi.php */
/* Location: ./application/controllers/admin/Konfigurasi.php */