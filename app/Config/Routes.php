<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman utama = Login
$routes->get('/', 'AuthController::login');

// Auth Routes (Public)
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/access-denied', 'AuthController::accessDenied');

// Kuliner Routes (Public View)
$routes->get('/kuliner', 'KulinerController::index');
$routes->get('/kuliner/(:num)', 'KulinerController::detail/$1');

// Admin Routes (Protected - Hanya Admin)
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('kuliner/create', 'KulinerController::create');
    $routes->post('kuliner/store', 'KulinerController::store');
    $routes->get('kuliner/delete/(:num)', 'KulinerController::delete/$1');
});

// Review Routes (Protected - User Login)
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->post('review/store', 'ReviewController::store');
    $routes->get('review/delete/(:num)', 'ReviewController::delete/$1');
});