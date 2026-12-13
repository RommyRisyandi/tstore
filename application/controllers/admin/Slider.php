<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider extends MY_Controller {

	protected $akses_diizinkan = array('Admin');

	//load model
	public function __construct()
	{
		parent::__construct();
		$this->load->model('slider_model');
	// Authentication Halaman
		$this->cek_admin();
	}

	//Data Slider
	public function index()
	{
		$slider = $this->slider_model->slider();

		$data = array( 'title'      => 'Data Slider',
					   'slider'     => $slider,
					   'isi'        => 'admin/slider/list'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	}

	// Gambar Slider
	public function tambah()
	{
		
		// Validasi Input
		$valid = $this->form_validation;

		$valid->set_rules('judul', 'Judul/Nama Slider', 'required',
					array('required' => '%s harus diisi'));

		
		if($valid->run()) {
			$upload = do_upload_with_thumbnail('slider', './assets/upload/slider/', './assets/upload/slider/thumbs/');
			if(isset($upload['error'])){
		$data = array( 'title' 		=> 'Tambah Gambar Slider',
					   'error'		=> $upload['error'],
					   'isi'  		=> 'admin/slider/tambah'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
	// Masuk database
	}else{
		$file_name = $upload['file_name'];

		$i = $this->input;

		$data = array('judul'	        => $i->post('judul'),  
					  // Disimpan nama file gambar
					  'slider' 			=> $file_name
					  );

		$this->slider_model->tambah_slider($data);
		$this->session->set_flashdata('sukses', 'Data Slider berhasil ditambah');
		redirect(base_url('admin/slider'),'refresh');
		}}
	// End Masuk database
		$data = array( 'title' 		=> 'Tambah Slider',
					   'isi'  		=> 'admin/slider/tambah'
					  );
		$this->load->view('admin/layout/wrapper', $data, FALSE);
		
	}

	public function delete($id_slider)
	{
		// Proses hapus gambar
		$slider = $this->slider_model->detail($id_slider);
		if(file_exists('./assets/upload/slider/'.$slider->slider)) {
			unlink('./assets/upload/slider/'.$slider->slider);
		}
		if(file_exists('./assets/upload/slider/thumbs/'.$slider->slider)) {
			unlink('./assets/upload/slider/thumbs/'.$slider->slider);
		}
		$data = array('id_slider' => $id_slider);
		$this->slider_model->delete($data);
		$this->session->set_flashdata('sukses', 'Data berhasil dihapus');
		redirect(base_url('admin/slider'),'refresh');
	}
	
}

/* End of file Slider.php */
/* Location: ./application/controllers/admin/Slider.php */