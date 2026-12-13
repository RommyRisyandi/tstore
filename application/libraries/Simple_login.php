<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simple_login
{
	protected $CI;

	public function __construct()
	{
        $this->CI =& get_instance();
        // Load data model user
        $this->CI->load->model('user_model');
	}

	// Fungsi Login
	public function login($username,$password)
	{
		$check = $this->CI->user_model->login($username,$password);
		// Jika ada data user, verifikasi password
		if($check) {
			$password_verified = FALSE;

			// Coba verifikasi dengan password_hash (bcrypt/argon2)
			if(password_verify($password, $check->password)) {
				$password_verified = TRUE;
			}
			// Legacy SHA1 fallback untuk data lama
			elseif(strlen($check->password) === 40 && $check->password === SHA1($password)) {
				$password_verified = TRUE;
				// Re-hash ke password_hash dan simpan ke database
				$new_hash = password_hash($password, PASSWORD_DEFAULT);
				$this->CI->db->where('id_user', $check->id_user);
				$this->CI->db->update('users', array('password' => $new_hash));
			}

			if($password_verified) {
				$id_user		= $check->id_user;
				$nama			= $check->nama;
				$akses_level	= $check->akses_level;
			// Create session
				$this->CI->session->set_userdata('id_user',$id_user);
				$this->CI->session->set_userdata('nama',$nama);
				$this->CI->session->set_userdata('username',$username);
				$this->CI->session->set_userdata('akses_level',$akses_level);

				// Redirect berdasarkan akses level
				if($akses_level == 'Admin Toko') {
					redirect(base_url('admin/toko'),'refresh');
				} else {
					redirect(base_url('admin/dashboard'),'refresh');
				}

			}else{
				// Jika tidak ada, maka login kembali
				$this->CI->session->set_flashdata('warning', 'Username atau Password Salah');
				redirect(base_url('login'),'refresh');
			}
		}else{
			// Jika tidak ada, maka login kembali
			$this->CI->session->set_flashdata('warning', 'Username atau Password Salah');
			redirect(base_url('login'),'refresh');
		}
	}
	// Fungsi cek Login
	public function cek_login()
	{
	// Memeriksa apakah session sudah ada atau belum, jika belum alihkan ke halaman login
		if($this->CI->session->userdata('username') == "") {
			$this->CI->session->set_flashdata('warning', 'Anda belum login, Silahkan login terlebih dahulu');
			redirect(base_url('login'),'refresh');
		}
	}

	// Fungsi logout
	public function logout()
	{
	// Membuang semua session yang telah login
			$this->CI->session->unset_userdata('id_user');
			$this->CI->session->unset_userdata('nama');
			$this->CI->session->unset_userdata('username');
			$this->CI->session->unset_userdata('akses_level');
	// Setelah session dibuang, maka redirect login
			$this->CI->session->set_flashdata('sukses', 'Anda sudah berhasil logout');
			redirect(base_url('login'),'refresh');
	}
}

/* End of file Simple_login.php */
/* Location: ./application/libraries/Simple_login.php */
