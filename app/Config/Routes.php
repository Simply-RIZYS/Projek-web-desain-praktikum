<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Pages::home');
$routes->get('home', 'Pages::home');
$routes->get('about', 'Pages::about');
$routes->get('services', 'Pages::services');
$routes->get('gallery', 'Pages::gallery');
$routes->get('schedule', 'Pages::schedule');
$routes->get('login', 'Pages::login');
$routes->get('register', 'Pages::register');
$routes->get('dashboard', 'Pages::dashboard');
$routes->get('booking', 'Pages::booking');

$routes->get('index.html', 'Pages::home');
$routes->get('about.html', 'Pages::about');
$routes->get('services.html', 'Pages::services');
$routes->get('gallery.html', 'Pages::gallery');
$routes->get('schedule.html', 'Pages::schedule');
$routes->get('login.html', 'Pages::login');
$routes->get('register.html', 'Pages::register');
$routes->get('dashboard.html', 'Pages::dashboard');
$routes->get('booking.html', 'Pages::booking');
