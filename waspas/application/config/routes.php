<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/

$route['default_controller'] = 'Clogin'; // Pastikan ini mengarah ke controller login Anda
$route['404_override'] = ''; // Biarkan kosong atau arahkan ke controller 404 kustom Anda
$route['translate_uri_dashes'] = FALSE; // Biarkan FALSE kecuali Anda sengaja menggunakannya

// --- Rute untuk Login dan Beranda ---
$route['clogin'] = 'Clogin';
$route['clogin/aksi_login'] = 'Clogin/aksi_login';
$route['clogin/logout'] = 'Clogin/logout';
$route['Chome'] = 'Chome'; // Mengarah ke index() di Chome
$route['Chome/index'] = 'Chome/index';

// --- Rute untuk Data Kriteria ---
$route['data-kriteria'] = 'Cdata_kriteria/index';
$route['data-kriteria/add_pilihan_kriteria/(:num)'] = 'Cdata_kriteria/add_pilihan_kriteria/$1';
$route['data-kriteria/edit/(:num)'] = 'Cdata_kriteria/edit/$1'; // Untuk edit pilihan kriteria
$route['data-kriteria/delete_pilihan_kriteria/(:num)'] = 'Cdata_kriteria/delete_pilihan_kriteria/$1';
$route['data-kriteria/edit_master_kriteria/(:num)'] = 'Cdata_kriteria/edit_master_kriteria/$1'; // Untuk edit kriteria utama

// --- Rute untuk Data UMKM ---
// PENTING: Nama controller di sini disesuaikan menjadi 'Umkm'
$route['data-umkm'] = 'Umkm/index';
$route['data-umkm/add'] = 'Umkm/add';
$route['data-umkm/edit/(:num)'] = 'Umkm/edit/$1';
$route['data-umkm/remove/(:num)'] = 'Umkm/remove/$1';

$route['data-umkm/addnilai'] = 'Umkm/addnilai';
$route['data-umkm/editnilai/(:num)'] = 'Umkm/edit_umkm_nilai/$1';
$route['data-umkm/removenilai/(:num)'] = 'Umkm/removenilai/$1';

$route['data-umkm/ambil_data'] = 'Umkm/ambil_data'; // Tambahkan rute untuk fungsi ambil_data

// --- Rute untuk Proses SPK ---
$route['proses-spk'] = 'Prosesspk/index';

// Jika Anda memiliki rute lain, tambahkan di sini sesuai kebutuhan
