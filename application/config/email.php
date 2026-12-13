<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol']    = 'smtp';
$config['smtp_host']   = '';     // contoh: ssl://smtp.googlemail.com
$config['smtp_port']   = 465;
$config['smtp_user']   = '';     // email Anda
$config['smtp_pass']   = '';     // password / app password
$config['smtp_crypto'] = 'ssl';  // ssl / tls / kosongkan jika tidak pakai
$config['charset']     = 'utf-8';
$config['mailtype']    = 'html';
$config['newline']     = "\r\n";
$config['from_email']  = '';     // email pengirim
$config['from_name']   = 'T-Store'; // nama toko
