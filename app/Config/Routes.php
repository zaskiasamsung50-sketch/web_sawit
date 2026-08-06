<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// RUTE UTAMA & AUTENTIKASI
// ==========================================
// Halaman Login
$routes->get('/', 'Auth::index');
$routes->get('/auth', 'Auth::index'); // Ditambahkan agar redirect setelah logout tidak error

// Proses Login
$routes->post('/auth/proses_login', 'Auth::process');
$routes->post('/auth/process', 'Auth::process');

// Proses Logout (Dibuat dua agar apapun link di tombolmu pasti berfungsi)
$routes->get('/logout', 'Auth::logout');
$routes->get('/auth/logout', 'Auth::logout');

// Dashboard Utama
$routes->get('/dashboard', 'Dashboard::index');


// ==========================================
// RUTE DATA KEBUN
// ==========================================
$routes->get('kebun', 'Kebun::index');
$routes->post('kebun/store', 'Kebun::store');
$routes->get('kebun/edit/(:segment)', 'Kebun::edit/$1');
$routes->post('kebun/update/(:segment)', 'Kebun::update/$1');
$routes->get('kebun/delete/(:segment)', 'Kebun::delete/$1');


// ==========================================
// RUTE DATA BLOK KEBUN
// ==========================================
$routes->get('blok', 'Blok::index');
$routes->post('blok/store', 'Blok::store');
$routes->get('blok/edit/(:segment)', 'Blok::edit/$1');
$routes->post('blok/update/(:segment)', 'Blok::update/$1');
$routes->get('blok/delete/(:segment)', 'Blok::delete/$1');


// ==========================================
// RUTE DATA HASIL PANEN
// ==========================================
$routes->get('panen', 'Panen::index');
$routes->post('panen/store', 'Panen::store');
$routes->get('panen/edit/(:segment)', 'Panen::edit/$1');
$routes->post('panen/update/(:segment)', 'Panen::update/$1');
$routes->get('panen/delete/(:segment)', 'Panen::delete/$1');