<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $akses_diizinkan = array();

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Cek login admin. Digunakan oleh controller admin.
     */
    protected function cek_admin()
    {
        $this->simple_login->cek_login();

        if (!empty($this->akses_diizinkan)) {
            $akses = $this->session->userdata('akses_level');
            if (!in_array($akses, $this->akses_diizinkan)) {
                $this->session->set_flashdata('warning', 'Anda tidak memiliki akses ke halaman ini');
                redirect(base_url('admin/dashboard'), 'refresh');
            }
        }
    }

    /**
     * Cek login pelanggan. Digunakan oleh controller pelanggan.
     */
    protected function cek_pelanggan()
    {
        $this->simple_pelanggan->cek_login();
    }

    /**
     * Normalisasi angka format Indonesia dari input, mis. "30.000" (ribuan) menjadi 30000
     * dan "12,5" (desimal koma) menjadi 12.5. Nilai kosong dibiarkan apa adanya.
     */
    protected function normalize_number_input($value)
    {
        if ($value === NULL || $value === '') {
            return $value;
        }

        $value = trim((string) $value);

        // Pemisah ribuan: titik setiap 3 digit, mis. 30.000 atau 1.500.000
        if (preg_match('/^-?\d{1,3}(\.\d{3})+(,\d+)?$/', $value)) {
            $value = str_replace('.', '', $value);
            return str_replace(',', '.', $value);
        }

        // Desimal koma: mis. 12,5
        if (preg_match('/^-?\d+,\d+$/', $value)) {
            return str_replace(',', '.', $value);
        }

        return $value;
    }
}
