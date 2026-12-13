<?php
// Authenthication
$this->simple_login->cek_login();
$this->load->model('konfigurasi_model');
$site = $this->konfigurasi_model->listing();
// gabungkan semua bagian layout menjadi satu
require_once('head.php');
require_once('header.php');
require_once('nav.php');
require_once('home.php');
require_once('footer.php');  