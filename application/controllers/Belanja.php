<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Belanja extends CI_Controller {

		public function __construct()
		{
			parent::__construct();
		$this->load->model('produk_model');
		$this->load->model('kategori_model');
		$this->load->model('konfigurasi_model');
		$this->load->model('pelanggan_model');
		$this->load->model('header_transaksi_model');
		$this->load->model('transaksi_model');
		$this->load->model('Voucher_model');
		$this->load->model('ShippingPromotion_model');
		// Load Helper random string
		$this->load->helper('string');
		}

	//halaman belanja
	public function index()
	{
		$keranjang = $this->cart->contents();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array( 'title' 		=> 'Keranjang Belanja',
					   'keranjang' 	=> $keranjang,
					   'nav_produk' => $nav_produk,
					   'isi' 		=> 'belanja/list'
					);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Sukses
	public function sukses()
	{
		$keranjang = $this->cart->contents();
		$nav_produk = $this->konfigurasi_model->nav_produk();

		$data = array( 'title' 		=> 'Belanja Berhasil',
					   'nav_produk' => $nav_produk,
					   'isi' 		=> 'belanja/sukses'
					);
		$this->load->view('layout/wrapper', $data, FALSE);
	}

	// Checkout
	public function checkout()
	{
		// Check pelanggan sudah login atau belum? Jika belum akan masuk ke form registrasi
		// dan sekaligus login. Mengecek dengan session email

		// Kondisi sudah login
		if($this->session->userdata('email')) {
			$email 	   			= $this->session->userdata('email');
			$nama_pelanggan 	= $this->session->userdata('nama_pelanggan');
			$pelanggan 			= $this->pelanggan_model->sudah_login($email,$nama_pelanggan);

			$keranjang = $this->cart->contents();

			// Validasi Input
			$valid = $this->form_validation;

			$valid->set_rules('nama_pelanggan', 'Nama Lengkap', 'required',
						array('required' => '%s harus diisi'));

			$valid->set_rules('telepon', 'Nomor telepon', 'required',
						array('required' => '%s harus diisi'));

			$valid->set_rules('alamat', 'Alamat', 'required',
						array('required' => '%s harus diisi'));

			$valid->set_rules('email', 'Email', 'required|valid_email',
						array('required' 	=> '%s harus diisi',
							  'valid_email' => '%s tidak valid'));

			if($valid->run()===FALSE) {
			// End Validasi

			$data = array( 'title' 		=> 'Checkout',
					   	   'keranjang' 	=> $keranjang,
					   	   'pelanggan'	=> $pelanggan,
					   	   'subtotal'	=> $this->cart->total(),
					   	   'voucher_discount' => 0,
					   	   'shipping_subsidy' => 0,
					   	   'final_total' => $this->cart->total(),
					   	   'nav_produk' => $this->konfigurasi_model->nav_produk(),
					   	   'isi' 		=> 'belanja/checkout'
					);
			$this->load->view('layout/wrapper', $data, FALSE);
			// Masuk database
			}else{
				$i = $this->input;
				// Ambil isi keranjang (simpan sebelum hancur agar bisa dipakai untuk Midtrans)
				$cart_items = $this->cart->contents();

				// Hitung subtotal belanja
				$subtotal = $this->cart->total();

				// === Validasi dan hitung diskon voucher ===
				$kode_voucher = trim($i->post('kode_voucher'));
				$voucher_discount = 0;
				$voucher = NULL;
				if ($kode_voucher !== '') {
					$validasi = $this->Voucher_model->validate($kode_voucher, $pelanggan->id_pelanggan, $subtotal);
					if ($validasi['valid'] === TRUE) {
						$voucher = $validasi['voucher'];
						if ($voucher->jenis_voucher === 'diskon_persentase') {
							$diskon = ($subtotal * $voucher->nilai_diskon) / 100;
							if ($voucher->maksimum_potongan !== NULL && $diskon > $voucher->maksimum_potongan) {
								$diskon = $voucher->maksimum_potongan;
							}
						} elseif ($voucher->jenis_voucher === 'diskon_nominal') {
							$diskon = $voucher->nilai_diskon;
							if ($voucher->maksimum_potongan !== NULL && $diskon > $voucher->maksimum_potongan) {
								$diskon = $voucher->maksimum_potongan;
							}
						} else {
							$diskon = 0; // gratis_ongkir ditangani sebagai subsidi ongkir
						}
						$voucher_discount = (int) max(0, $diskon);
					}
				}

				// === Hitung subsidi ongkir dari promosi gratis ongkir ===
				$shipping_subsidy = 0;
				$toko_ids = array();
				foreach ($cart_items as $item) {
					$produknya = $this->produk_model->detail($item['id']);
					if ($produknya && !empty($produknya->id_toko)) {
						$toko_ids[] = $produknya->id_toko;
					}
				}
				$toko_ids = array_unique($toko_ids);
				$now = date('Y-m-d H:i:s');
				$promo_list = $this->ShippingPromotion_model->listing();
				$best_subsidy = 0;
				foreach ($promo_list as $p) {
					if ($p->status_promo !== 'aktif') {
						continue;
					}
					if (strtotime($p->tanggal_mulai) > strtotime($now) || strtotime($p->tanggal_berakhir) < strtotime($now)) {
						continue;
					}
					if ($subtotal < $p->minimum_pembelian) {
						continue;
					}
					if ($p->id_toko !== NULL && !in_array($p->id_toko, $toko_ids)) {
						continue;
					}
					if ((int)$p->maksimum_subsidi > $best_subsidy) {
						$best_subsidy = (int)$p->maksimum_subsidi;
					}
				}
				$shipping_subsidy = $best_subsidy;

				// Total akhir setelah diskon voucher dan subsidi ongkir
				$final_total = (int) max(0, $subtotal - $voucher_discount - $shipping_subsidy);

				// Generate kode transaksi di server, bukan tergantung input user
				$kode_transaksi = date('dmY').strtoupper(random_string('alnum',8));
				$data = array('id_pelanggan'		=> $pelanggan->id_pelanggan,
							  'nama_pelanggan' 		=> $i->post('nama_pelanggan'),
							  'email' 				=> $i->post('email'),
							  'telepon' 			=> $i->post('telepon'),
							  'alamat' 				=> $i->post('alamat'),
							  'kode_transaksi' 		=> $kode_transaksi,
							  'tanggal_transaksi' 	=> date('Y-m-d'),
							  'jumlah_transaksi' 	=> $final_total,
							  'status_bayar'		=> 'Menunggu',
							  'tanggal_post' 		=> date('Y-m-d H:i:s')
							);
				// Proses masuk ke header transaksi
				$this->header_transaksi_model->tambah($data);
				// Proses masuk ke tabel transaksi
				foreach ($cart_items as $item) {
					$sub_total = $item['price'] * $item['qty'];
					$data = array( 'id_pelanggan'		=> $pelanggan->id_pelanggan,
								   'kode_transaksi' 	=> $kode_transaksi,
								   'id_produk'			=> $item['id'],
								   'harga'				=> $item['price'],
								   'jumlah'				=> $item['qty'],
								   'total_harga'		=> $sub_total,
								   'tanggal_transaksi'	=> date('Y-m-d')
								);
					$this->transaksi_model->tambah($data);
				}
				// End Proses masuk ke tabel transaksi
				// Catat penggunaan voucher jika ada
				if ($voucher !== NULL && $voucher_discount > 0) {
					$this->Voucher_model->record_usage($voucher->id_voucher, $pelanggan->id_pelanggan, $kode_transaksi, $voucher_discount);
					$this->db->insert('order_voucher_details', array(
						'id_transaksi'    => $this->db->insert_id(), // akan ditimpa per item; pakai ID transaksi terakhir sebagai representasi
						'id_voucher'      => $voucher->id_voucher,
						'kode_voucher'    => $voucher->kode_voucher,
						'nilai_potongan'  => $voucher_discount,
						'jenis_voucher'   => $voucher->jenis_voucher,
						'subsidi_ongkir'  => $shipping_subsidy,
						'created_at'      => date('Y-m-d H:i:s')
					));
				}
				// Setelah masuk ke tabel transaksi, maka keranjang dikosongkan lagi
				$this->cart->destroy();
				// End Pengosongan keranjang

				// Integrasi Midtrans Snap
				$this->load->library('midtrans');
				$customer_details = array(
					'first_name' => $i->post('nama_pelanggan'),
					'email'      => $i->post('email'),
					'phone'      => $i->post('telepon'),
				);
				$item_details = array();
				foreach ($cart_items as $item) {
					$item_details[] = array(
						'id'       => $item['id'],
						'price'    => (int) $item['price'],
						'quantity' => (int) $item['qty'],
						'name'     => $item['name'],
					);
				}
				$snap = $this->midtrans->create_transaction($kode_transaksi, $final_total, $customer_details, $item_details);

				// Kirim email konfirmasi pesanan ke pelanggan
				$this->_send_order_email($i->post('email'), $i->post('nama_pelanggan'), $kode_transaksi, $final_total);

				if(!empty($snap['success']) && $snap['success'] === TRUE) {
					$this->session->set_flashdata('sukses', 'Silakan lengkapi pembayaran melalui Midtrans.');
					redirect($snap['redirect_url'], 'refresh');
				} else {
					// Midtrans belum dikonfigurasi, fallback ke pembayaran manual
					$this->session->set_flashdata('warning', 'Check Out berhasil. Midtrans belum dikonfigurasi, silakan transfer manual atau konfirmasi ke admin.');
					redirect(base_url('belanja/sukses'),'refresh');
				}
			}
			// End masuk database
		}else{
			// Jika belum, maka masuk ke form registrasi
			$this->session->set_flashdata('sukses', 'Silahkan login atau registrasi terlebih dahulu');
			redirect(base_url('registrasi'),'refresh');
		}
	}

	// Kirim email konfirmasi pesanan
	private function _send_order_email($to_email, $to_name, $kode_transaksi, $jumlah_transaksi)
	{
		$this->email->from($this->config->item('from_email', 'email'), $this->config->item('from_name', 'email'));
		$this->email->to($to_email);
		$this->email->subject('Konfirmasi Pesanan #'.$kode_transaksi.' - T-Store');
		$this->email->message('Halo '.$to_name.',<br><br>Pesanan Anda dengan kode <b>'.$kode_transaksi.'</b> sebesar Rp. '.number_format($jumlah_transaksi,'0',',','.').' telah diterima dan sedang menunggu pembayaran.<br><br>Terima kasih telah berbelanja di T-Store.');
		$this->email->send();
	}

	// Webhook notifikasi Midtrans (Snap)
	public function midtrans_notification()
	{
		$this->load->library('midtrans');

		$notification = json_decode(file_get_contents('php://input'), TRUE);
		if (empty($notification)) {
			header('HTTP/1.1 400 Bad Request');
			echo 'Invalid notification';
			return;
		}

		$order_id          = $notification['order_id'];
		$status_code       = $notification['status_code'];
		$gross_amount      = $notification['gross_amount'];
		$signature_key     = $notification['signature_key'];
		$transaction_status= $notification['transaction_status'];
		$fraud_status      = isset($notification['fraud_status']) ? $notification['fraud_status'] : '';

		// Verifikasi tanda tangan
		if (!$this->midtrans->verify_notification($order_id, $status_code, $gross_amount, $signature_key)) {
			header('HTTP/1.1 403 Forbidden');
			echo 'Invalid signature';
			return;
		}

		// Tentukan status pembayaran sesuai transaction_status Midtrans
		switch ($transaction_status) {
			case 'capture':
				$status_bayar = ($fraud_status === 'challenge') ? 'Menunggu' : 'Lunas';
				break;
			case 'settlement':
				$status_bayar = 'Lunas';
				break;
			case 'pending':
				$status_bayar = 'Menunggu';
				break;
			case 'deny':
				$status_bayar = 'Gagal';
				break;
			case 'cancel':
				$status_bayar = 'Batal';
				break;
			case 'expire':
				$status_bayar = 'Kadaluarsa';
				break;
			default:
				$status_bayar = 'Menunggu';
				break;
		}

		$this->load->model('header_transaksi_model');
		$this->header_transaksi_model->update_status($order_id, $status_bayar, date('Y-m-d H:i:s'), $gross_amount);

		// Kirim email saat pembayaran lunas
		if ($status_bayar === 'Lunas') {
			$transaksi = $this->header_transaksi_model->kode_transaksi($order_id);
			if ($transaksi) {
				$this->email->from($this->config->item('from_email', 'email'), $this->config->item('from_name', 'email'));
				$this->email->to($transaksi->email);
				$this->email->subject('Pembayaran Berhasil #'.$order_id.' - T-Store');
				$this->email->message('Halo '.$transaksi->nama_pelanggan.',<br><br>Pembayaran untuk pesanan <b>#'.$order_id.'</b> sebesar Rp. '.number_format($gross_amount,'0',',','.').' telah kami terima. Pesanan Anda sedang diproses.<br><br>Terima kasih telah berbelanja di T-Store.');
				$this->email->send();
			}
		}

		header('HTTP/1.1 200 OK');
		echo 'OK';
	}


	// tambah ke keranjang belanja
	public function add()
	{
		// ambil data dari form
		$id 	= $this->input->post('id');
		$qty 	= $this->input->post('qty');
		$price 	= $this->input->post('price');
		$name 	= $this->input->post('name');
		$redirect_page 	= $this->input->post('redirect_page');
		// proses masuk ke keranjang belanja
		$data = array( 'id'    => $id,
					   'qty'   => $qty,
					   'price' => $price,
					   'name'  => $name
					  );
		$this->cart->insert($data);
		// redirect page
		redirect($redirect_page,'refresh');
	}

	// Update cart
	public function update_cart($rowid)
	{
		// Jika ada row id
		if($rowid) {
			$data = array(	'rowid'	=> $rowid,
							'qty'	=> $this->input->post('qty')
						);
			$this->cart->update($data);
			$this->session->set_flashdata('sukses', 'Data keranjang berhasil diupdate');
			redirect(base_url('belanja'),'refresh');
		}else{
			// Jika tidak ada row id
			redirect(base_url('belanja'),'refresh');
		}

	}

	// hapus isi keranjang belanja
	public function hapus($rowid='')
	{
		if($rowid) {
			// Hapus per item
		$this->cart->remove($rowid);
		$this->session->set_flashdata('sukses', 'Data keranjang belanja berhasil dihapus');
		redirect(base_url('belanja'),'refresh');
		}else{
			// Hapus Semua item
		$this->cart->destroy();
		$this->session->set_flashdata('sukses', 'Data keranjang belanja berhasil dihapus');
		redirect(base_url('belanja'),'refresh');
		}
	}
}  			  