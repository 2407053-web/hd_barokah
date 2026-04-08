<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// AUTH & DASHBOARD (tetap)
$routes->get('/', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// ========== MASTER (namespace App\Controllers\Master) ==========
$routes->group('master',['filter'=>'auth'],function($routes){
    $routes->get('user','Master\User::index');
    $routes->get('user/create','Master\User::create');
    $routes->post('user/store','Master\User::store');
    $routes->get('user/edit/(:num)','Master\User::edit/$1');
    $routes->post('user/update/(:num)','Master\User::update/$1');
    $routes->get('user/delete/(:num)','Master\User::delete/$1');

    $routes->get('kategori','Master\Kategori::index');
    $routes->get('kategori/create','Master\Kategori::create');
    $routes->post('kategori/store','Master\Kategori::store');
    $routes->get('kategori/edit/(:num)','Master\Kategori::edit/$1');
    $routes->post('kategori/update/(:num)','Master\Kategori::update/$1');
    $routes->get('kategori/delete/(:num)','Master\Kategori::delete/$1');

    $routes->get('bahanbaku','Master\BahanBaku::index');
    $routes->get('bahanbaku/create','Master\BahanBaku::create');
    $routes->post('bahanbaku/store','Master\BahanBaku::store');
    $routes->get('bahanbaku/edit/(:num)','Master\BahanBaku::edit/$1');
    $routes->post('bahanbaku/update/(:num)','Master\BahanBaku::update/$1');
    $routes->get('bahanbaku/delete/(:num)','Master\BahanBaku::delete/$1');

    $routes->get('produk','Master\Produk::index');
    $routes->get('produk/create','Master\Produk::create');
    $routes->post('produk/store','Master\Produk::store');
    $routes->get('produk/edit/(:num)','Master\Produk::edit/$1');
    $routes->post('produk/update/(:num)','Master\Produk::update/$1');
    $routes->get('produk/delete/(:num)','Master\Produk::delete/$1');

    $routes->get('konsumen','Master\Konsumen::index');
    $routes->get('konsumen/create','Master\Konsumen::create');
    $routes->post('konsumen/store','Master\Konsumen::store');
    $routes->get('konsumen/edit/(:num)','Master\Konsumen::edit/$1');
    $routes->post('konsumen/update/(:num)','Master\Konsumen::update/$1');
    $routes->get('konsumen/delete/(:num)','Master\Konsumen::delete/$1');
});

$routes->group('transaksi',['filter'=>'auth'],function($routes){
    $routes->get('bahanmasuk','Transaksi\BahanMasuk::index');
    $routes->get('bahanmasuk/create','Transaksi\BahanMasuk::create');
    $routes->post('bahanmasuk/store','Transaksi\BahanMasuk::store');
    $routes->get('bahanmasuk/edit/(:num)','Transaksi\BahanMasuk::edit/$1');
    $routes->post('bahanmasuk/update/(:num)','Transaksi\BahanMasuk::update/$1');
    $routes->get('bahanmasuk/delete/(:num)','Transaksi\BahanMasuk::delete/$1');

    $routes->get('produkjadi','Transaksi\ProdukJadi::index');
    $routes->get('produkjadi/create','Transaksi\ProdukJadi::create');
    $routes->post('produkjadi/store','Transaksi\ProdukJadi::store');
    $routes->get('produkjadi/edit/(:num)','Transaksi\ProdukJadi::edit/$1');
    $routes->post('produkjadi/update/(:num)','Transaksi\ProdukJadi::update/$1');
    $routes->get('produkjadi/delete/(:num)','Transaksi\ProdukJadi::delete/$1');

    $routes->get('produkkeluar','Transaksi\ProdukKeluar::index');
    $routes->get('produkkeluar/create','Transaksi\ProdukKeluar::create');
    $routes->post('produkkeluar/store','Transaksi\ProdukKeluar::store');
    $routes->get('produkkeluar/edit/(:num)','Transaksi\ProdukKeluar::edit/$1');
    $routes->post('produkkeluar/update/(:num)','Transaksi\ProdukKeluar::update/$1');
    $routes->get('produkkeluar/delete/(:num)','Transaksi\ProdukKeluar::delete/$1');
});

$routes->group('laporan',['filter'=>'auth'],function($routes){
    $routes->get('', 'Laporan::index');
    $routes->get('gabungan','Laporan::gabungan');
});
