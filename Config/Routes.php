<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/','Login::index');

$routes->post('/login','Login::auth');

$routes->get('/logout','Login::logout');

$routes->get('/dashboard', 'Dashboard::index', ['as' => 'dashboard']);

$routes->get('kategori', 'Kategori::index');

$routes->get('kategori/create', 'Kategori::create');

$routes->post('kategori/store', 'Kategori::store');

$routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');

$routes->post('kategori/update/(:num)', 'Kategori::update/$1');

$routes->get('kategori/delete/(:num)', 'Kategori::delete/$1');

$routes->get('satuan', 'Satuan::index');

$routes->get('satuan/create', 'Satuan::create');

$routes->post('satuan/store', 'Satuan::store');

$routes->get('satuan/edit/(:num)', 'Satuan::edit/$1');

$routes->post('satuan/update/(:num)', 'Satuan::update/$1');

$routes->get('satuan/delete/(:num)', 'Satuan::delete/$1');

$routes->get('supplier', 'Supplier::index');

$routes->get('supplier/create', 'Supplier::create');

$routes->post('supplier/store', 'Supplier::store');

$routes->get('supplier/edit/(:num)', 'Supplier::edit/$1');

$routes->post('supplier/update/(:num)', 'Supplier::update/$1');

$routes->get('supplier/delete/(:num)', 'Supplier::delete/$1');

$routes->get('barang','Barang::index');

$routes->get('barang/create','Barang::create');

$routes->get('barang/edit/(:num)','Barang::edit/$1');

$routes->post('barang/update/(:num)','Barang::update/$1');

$routes->get('barang/delete/(:num)','Barang::delete/$1');

$routes->post('barang/store', 'Barang::store');

$routes->get('barangmasuk', 'BarangMasuk::index');

$routes->get('barangmasuk/create', 'BarangMasuk::create');

$routes->post('barangmasuk/store', 'BarangMasuk::store');

$routes->get('barangmasuk/edit/(:num)', 'BarangMasuk::edit/$1');

$routes->post('barangmasuk/update/(:num)', 'BarangMasuk::update/$1');

$routes->get('barangmasuk/delete/(:num)', 'BarangMasuk::delete/$1');

$routes->get('barangkeluar','BarangKeluar::index');

$routes->get('barangkeluar/create','BarangKeluar::create');

$routes->post('barangkeluar/store','BarangKeluar::store');

$routes->get('barangkeluar/edit/(:num)','BarangKeluar::edit/$1');

$routes->post('barangkeluar/update/(:num)','BarangKeluar::update/$1');

$routes->get('barangkeluar/delete/(:num)','BarangKeluar::delete/$1');

$routes->get('laporan', 'Laporan::index');

$routes->get('laporan/stok', 'Laporan::stok');

$routes->get('laporan/barang-masuk', 'Laporan::barangMasuk');

$routes->get('laporan/barang-keluar', 'Laporan::barangKeluar');

$routes->get('laporan/stok/pdf', 'Laporan::stokPdf');
$routes->get('laporan/stok/excel', 'Laporan::stokExcel');

$routes->get('laporan/barang-masuk/pdf', 'Laporan::barangMasukPdf');
$routes->get('laporan/barang-masuk/excel', 'Laporan::barangMasukExcel');

$routes->get('laporan/barang-keluar/pdf', 'Laporan::barangKeluarPdf');
$routes->get('laporan/barang-keluar/excel', 'Laporan::barangKeluarExcel');

$routes->get('user', 'User::index');

$routes->get('user/create', 'User::create');

$routes->post('user/store', 'User::store');

$routes->get('user/edit/(:num)', 'User::edit/$1');

$routes->post('user/update/(:num)', 'User::update/$1');

$routes->get('user/delete/(:num)', 'User::delete/$1');