<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);  // Aktifkan auto route untuk test

// Routes tanpa autentikasi
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::doLogin');
$routes->get('/logout', 'AuthController::logout');

// Test routes
$routes->get('/test', 'TestController::index');
$routes->get('/test/customer', 'TestController::customer');

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'DashboardController::index');
    $routes->get('/customer', 'CustomerController::index');  // Tambahkan ini

    $routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'DashboardController::index');

    // Customer
    $routes->get('/customer', 'CustomerController::index');
    $routes->get('/customer/create', 'CustomerController::create');
    $routes->post('/customer/store', 'CustomerController::store');
    $routes->get('/customer/edit/(:num)', 'CustomerController::edit/$1');
    $routes->post('/customer/update/(:num)', 'CustomerController::update/$1');
    $routes->get('/customer/delete/(:num)', 'CustomerController::delete/$1');
    $routes->get('/customer/show/(:num)', 'CustomerController::show/$1');
});
});