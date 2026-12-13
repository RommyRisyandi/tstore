<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Konfigurasi Midtrans Snap
// Ganti nilai di bawah dengan API key merchant milik Anda (Midtrans Dashboard -> Access Keys)
$config['server_key']  = '';   // Server Key (contoh: SB-Mid-server-xxxx ...)
$config['client_key']  = '';   // Client Key (contoh: SB-Mid-client-xxxx ...)
$config['is_production'] = false;   // false = sandbox, true = production
$config['is_sanitized']  = true;    // sanitasi input Midtrans
$config['is_3ds']        = true;    // aktifkan 3D Secure
