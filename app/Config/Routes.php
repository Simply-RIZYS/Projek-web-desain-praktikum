<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman publik
$routes->get('/', 'Pages::home');
$routes->get('home', 'Pages::home');
$routes->get('about', 'Pages::about');
$routes->get('services', 'Pages::services');
$routes->get('gallery', 'Pages::gallery');
$routes->get('schedule', 'Pages::schedule');

// Akun
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login');
$routes->get('register', 'Auth::registerForm');
$routes->post('register', 'Auth::register');
$routes->post('logout', 'Auth::logout');

// Dashboard
$routes->get('dashboard', 'Dashboard::index');
$routes->post('dashboard/profil', 'Dashboard::profil');
$routes->post('dashboard/online', 'Dashboard::online');

// Notifikasi
$routes->get('notifikasi', 'Notifikasi::index');
$routes->post('notifikasi/baca', 'Notifikasi::baca');

// Booking
$routes->get('booking', 'Booking::index');
$routes->post('booking/simpan', 'Booking::simpan');
$routes->get('booking/detail/(:num)', 'Booking::detail/$1');
$routes->post('booking/batal/(:num)', 'Booking::batal/$1');
$routes->post('booking/status/(:num)', 'Booking::status/$1');
$routes->get('booking/koreksi/(:num)', 'Booking::koreksiForm/$1');
$routes->post('booking/koreksi/(:num)', 'Booking::koreksi/$1');

// Pengelolaan oleh admin
$routes->get('admin/layanan/baru', 'Admin::layananForm');
$routes->get('admin/layanan/edit/(:segment)', 'Admin::layananForm/$1');
$routes->post('admin/layanan/simpan', 'Admin::layananSimpan');
$routes->post('admin/layanan/hapus/(:segment)', 'Admin::layananHapus/$1');

$routes->get('admin/pencukur/baru', 'Admin::pencukurForm');
$routes->get('admin/pencukur/edit/(:num)', 'Admin::pencukurForm/$1');
$routes->post('admin/pencukur/simpan', 'Admin::pencukurSimpan');
$routes->post('admin/pencukur/hapus/(:num)', 'Admin::pencukurHapus/$1');
$routes->post('admin/pencukur/online/(:num)', 'Admin::pencukurOnline/$1');

// Kompatibilitas alamat lama (.html)
$routes->get('index.html', 'Pages::home');
$routes->get('about.html', 'Pages::about');
$routes->get('services.html', 'Pages::services');
$routes->get('gallery.html', 'Pages::gallery');
$routes->get('schedule.html', 'Pages::schedule');
$routes->get('login.html', 'Auth::loginForm');
$routes->get('register.html', 'Auth::registerForm');
$routes->get('dashboard.html', 'Dashboard::index');
$routes->get('notifikasi.html', 'Notifikasi::index');
$routes->get('booking.html', 'Booking::index');
