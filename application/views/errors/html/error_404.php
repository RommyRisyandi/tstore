<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Fallback 404 (mis. show_404() dari controller): tampilkan halaman
// Coming Soon yang sama dengan handler Errors404 (404_override).
require APPPATH.'views/errors/coming_soon.php';
