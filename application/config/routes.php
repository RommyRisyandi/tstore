<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'user';
$route['404_override'] = 'errors404/index';
$route['translate_uri_dashes'] = FALSE;

// Route untuk Toko_produk (produk milik pelanggan)
$route['toko/produk'] = 'toko_produk/index';
$route['toko/produk/tambah'] = 'toko_produk/tambah';
$route['toko/produk/edit/(:num)'] = 'toko_produk/edit/$1';
$route['toko/produk/delete/(:num)'] = 'toko_produk/delete/$1';

// Route untuk Toko (pelanggan) - harus diletakkan sebelum catch-all
$route['toko'] = 'toko/index';
$route['toko/daftar'] = 'toko/daftar';
$route['toko/edit'] = 'toko/edit';
$route['toko/foto'] = 'toko/foto';
$route['toko/foto_upload'] = 'toko/foto_upload';
$route['toko/foto_hapus/(:num)'] = 'toko/foto_hapus/$1';

// Route untuk halaman detail toko publik (catch-all, harus terakhir)
$route['toko/follow/(:num)'] = 'storefollow/follow/$1';
$route['toko/unfollow/(:num)'] = 'storefollow/unfollow/$1';
$route['toko/following'] = 'storefollow/following_list';
$route['toko/followers/(:num)'] = 'storefollow/followers_list/$1';

// Route untuk Diskon Produk (Seller)
$route['productdiscount'] = 'productdiscount/index';
$route['productdiscount/tambah'] = 'productdiscount/tambah';
$route['productdiscount/edit/(:num)'] = 'productdiscount/edit/$1';
$route['productdiscount/hapus/(:num)'] = 'productdiscount/hapus/$1';

// Route untuk Admin Diskon Produk
$route['admin/productdiscount'] = 'admin/productdiscount/index';
$route['admin/productdiscount/tambah'] = 'admin/productdiscount/tambah';
$route['admin/productdiscount/edit/(:num)'] = 'admin/productdiscount/edit/$1';
$route['admin/productdiscount/hapus/(:num)'] = 'admin/productdiscount/hapus/$1';

// Route untuk Voucher (Seller)
$route['voucher'] = 'voucher/index';
$route['voucher/tambah'] = 'voucher/tambah';
$route['voucher/edit/(:num)'] = 'voucher/edit/$1';
$route['voucher/hapus/(:num)'] = 'voucher/hapus/$1';

// Route untuk Admin Voucher
$route['admin/voucher'] = 'admin/voucher/index';
$route['admin/voucher/tambah'] = 'admin/voucher/tambah';
$route['admin/voucher/edit/(:num)'] = 'admin/voucher/edit/$1';
$route['admin/voucher/hapus/(:num)'] = 'admin/voucher/hapus/$1';

// Route untuk Promosi Gratis Ongkir (Seller)
$route['shippingpromotion'] = 'shippingpromotion/index';
$route['shippingpromotion/tambah'] = 'shippingpromotion/tambah';
$route['shippingpromotion/edit/(:num)'] = 'shippingpromotion/edit/$1';
$route['shippingpromotion/hapus/(:num)'] = 'shippingpromotion/hapus/$1';

// Route untuk Promosi Gratis Ongkir (Admin)
$route['admin/shippingpromotion'] = 'admin/shippingpromotion/index';
$route['admin/shippingpromotion/tambah'] = 'admin/shippingpromotion/tambah';
$route['admin/shippingpromotion/edit/(:num)'] = 'admin/shippingpromotion/edit/$1';
$route['admin/shippingpromotion/hapus/(:num)'] = 'admin/shippingpromotion/hapus/$1';

$route['toko/(:any)'] = 'toko/read/$1';

// Route untuk Wishlist
$route['wishlist'] = 'wishlist/index';
$route['wishlist/add/(:num)'] = 'wishlist/add/$1';
$route['wishlist/remove/(:num)'] = 'wishlist/remove/$1';
