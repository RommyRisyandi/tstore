<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends MY_Controller {

		//Load Database
		public function __construct()
		{
			parent::__construct();
		$this->load->model('produk_model');
		$this->load->model('kategori_model');
		$this->load->model('konfigurasi_model');
		$this->load->model('wishlist_model');
		$this->load->model('review_model');
		$this->load->model('ProductDiscount_model');
		}

		//Listing data produk
		public function index()
		{
			$site 				= $this->konfigurasi_model->listing();
			$nav_produk 		= $this->konfigurasi_model->nav_produk();
			$listing_kategori 	= $this->produk_model->listing_kategori();
			//Ambil data total
			$total				= $this->produk_model->total_produk();
			//Paginasi start
			$this->load->library('pagination');

			$config['base_url'] 		= base_url().'produk/index/';
			$config['total_rows'] 		= $total->total;
			$config['use_page_numbers'] = TRUE;
			$config['per_page'] 		= 6;
			$config['uri_segment'] 		= 3;
			$config['num_links'] 		= 5;
			$config['full_tag_open'] 	= '<ul class="pagination">';
			$config['full_tag_close'] 	= '</ul>';
			$config['first_links'] 		= 'First';
			$config['first_tag_open'] 	= '<li>';
			$config['first_tag_close'] 	= '</li>';
			$config['last_link'] 		= 'Last';
			$config['last_tag_open'] 	= '<li class="disabled"><li class="active"><a href="#">';
			$config['last_tag_close'] 	= '</span class="sr-only"></a></li></li>';
			$config['next_link'] 		= '&gt';
			$config['next_tag_open'] 	= '<div>';
			$config['next_tag_close'] 	= '</div>';
			$config['prev_link'] 		= '&lt';
			$config['prev_tag_open'] 	= '<div>';
			$config['prev_tag_close'] 	= '</div>';
			$config['cur_tag_open'] 	= '<b>';
			$config['cur_tag_close'] 	= '</b>';
			$config['first_url'] 		= base_url().'/produk/';

			$this->pagination->initialize($config);
			//Ambil data produk
			$page 	= ($this->uri->segment(3)) ? ($this->uri->segment(3)-1) * $config['per_page']:0;
			$produk = $this->produk_model->produk($config['per_page'],$page);
			//Paginasi End


			$data = array(	'title'				=>	'Produk '.$site->namaweb,
							'site'				=>	$site,
							'nav_produk'		=>	$nav_produk,
							'listing_kategori'	=>	$listing_kategori,
							'produk'			=>	$produk,
							'pagin'				=>  $this->pagination->create_links(), 
							'isi'				=>	'produk/list'
						);
			$this->load->view('layout/wrapper', $data, FALSE);
		}

		//Listing data kategori produk
		public function kategori($slug_kategori)
		{
			// Kategori detail
			$kategori  			= $this->kategori_model->read($slug_kategori);
			$id_kategori		= $kategori->id_kategori;
			// Data global
			$site 				= $this->konfigurasi_model->listing();
			$nav_produk 		= $this->konfigurasi_model->nav_produk();
			$listing_kategori 	= $this->produk_model->listing_kategori();
			//Ambil data total
			$total				= $this->produk_model->total_kategori($id_kategori);
			//Paginasi start
			$this->load->library('pagination');

			$config['base_url'] 		= base_url().'produk/kategori/'.$slug_kategori.'/index/';
			$config['total_rows'] 		= $total->total;
			$config['use_page_numbers'] = TRUE;
			$config['per_page'] 		= 6;
			$config['uri_segment'] 		= 5;
			$config['num_links'] 		= 5;
			$config['full_tag_open'] 	= '<ul class="pagination">';
			$config['full_tag_close'] 	= '</ul>';
			$config['first_links'] 		= 'First';
			$config['first_tag_open'] 	= '<li>';
			$config['first_tag_close'] 	= '</li>';
			$config['last_link'] 		= 'Last';
			$config['last_tag_open'] 	= '<li class="disabled"><li class="active"><a href="#">';
			$config['last_tag_close'] 	= '</span class="sr-only"></a></li></li>';
			$config['next_link'] 		= '&gt';
			$config['next_tag_open'] 	= '<div>';
			$config['next_tag_close'] 	= '</div>';
			$config['prev_link'] 		= '&lt';
			$config['prev_tag_open'] 	= '<div>';
			$config['prev_tag_close'] 	= '</div>';
			$config['cur_tag_open'] 	= '<b>';
			$config['cur_tag_close'] 	= '</b>';
			$config['first_url'] 		= base_url().'/produk/kategori/'.$slug_kategori;

			$this->pagination->initialize($config);
			//Ambil data produk
			$page 	= ($this->uri->segment(5)) ? ($this->uri->segment(5)-1) * $config['per_page']:0;
			$produk = $this->produk_model->kategori($id_kategori, $config['per_page'], $page);
			//Paginasi End


			$data = array(	'title'				=>	$kategori->nama_kategori,
							'site'				=>	$site,
							'nav_produk'		=>	$nav_produk,
							'listing_kategori'	=>	$listing_kategori,
							'produk'			=>	$produk,
							'pagin'				=>  $this->pagination->create_links(), 
							'isi'				=>	'produk/list'
						);
			$this->load->view('layout/wrapper', $data, FALSE);
		}

		// Detail
		public function detail($slug_produk = NULL)
		{
			if (!$slug_produk) {
				redirect(base_url('produk'), 'refresh');
			}

			$site				= $this->konfigurasi_model->listing();
			$nav_produk 		= $this->konfigurasi_model->nav_produk();
			$produk 			= $this->produk_model->read($slug_produk);
			if (!$produk) {
				$this->session->set_flashdata('warning', 'Produk tidak ditemukan atau sudah dihapus.');
				redirect(base_url('produk'), 'refresh');
			}
			$id_produk 			= $produk->id_produk;
			$gambar				= $this->produk_model->gambar($id_produk);
			$produk_related		= $this->produk_model->user();
			$is_wishlist		= FALSE;

			if($this->session->userdata('id_pelanggan')) {
				$cek = $this->wishlist_model->is_exists($this->session->userdata('id_pelanggan'), $id_produk);
				if($cek) {
					$is_wishlist = TRUE;
				}
			}

			$id_pelanggan = $this->session->userdata('id_pelanggan');
			$ulasan			= $this->review_model->listing($id_produk, $id_pelanggan);
			$rating_rata	= $this->review_model->rating_rata($id_produk);
			$sudah_ulasan	= FALSE;

			if($id_pelanggan) {
				$cek_ulasan = $this->review_model->is_exists($id_pelanggan, $id_produk);
				if($cek_ulasan) {
					$sudah_ulasan = TRUE;
				}
			}

			// Diskon aktif untuk produk
			$active_discount = $this->ProductDiscount_model->get_active_discount($id_produk);

			$data = array(	'title'				=>	$produk->nama_produk,
							'site'				=>	$site,
							'nav_produk'		=>	$nav_produk,
							'produk'			=>	$produk,
							'produk_related'	=>	$produk_related,
							'gambar'			=>	$gambar,
							'is_wishlist'		=>	$is_wishlist,
							'active_discount'	=>	$active_discount,
							'ulasan'			=>	$ulasan,
							'rating_rata'		=>	$rating_rata,
							'sudah_ulasan'		=>	$sudah_ulasan,
							'isi'				=>	'produk/detail'
						);
			$this->load->view('layout/wrapper', $data, FALSE);
		}

		// Tambah ulasan produk
		public function tambah_ulasan($id_produk)
		{
			$this->cek_pelanggan();

			$id_pelanggan = $this->session->userdata('id_pelanggan');

			$cek = $this->review_model->is_exists($id_pelanggan, $id_produk);
			if($cek) {
				$this->session->set_flashdata('warning', 'Anda sudah memberi ulasan pada produk ini');
				redirect(base_url('produk/detail/'.$this->input->get('slug')), 'refresh');
			}

			$this->form_validation->set_rules('rating', 'Rating', 'required|numeric|greater_than[0]|less_than_equal_to[5]');
			$this->form_validation->set_rules('ulasan', 'Ulasan', 'required');

			if($this->form_validation->run()===FALSE) {
				$this->session->set_flashdata('warning', validation_errors());
				redirect(base_url('produk/detail/'.$this->input->get('slug')), 'refresh');
			}

			$data = array(
				'id_produk'		=> $id_produk,
				'id_pelanggan'	=> $id_pelanggan,
				'rating'		=> $this->input->post('rating'),
				'ulasan'		=> $this->input->post('ulasan'),
				'status_review'	=> 'Pending',
				'tanggal_review'=> date('Y-m-d H:i:s')
			);

			$this->review_model->tambah($data);
			$this->session->set_flashdata('sukses', 'Ulasan berhasil dikirim dan menunggu persetujuan admin');
			redirect(base_url('produk/detail/'.$this->input->get('slug')), 'refresh');
		}

}