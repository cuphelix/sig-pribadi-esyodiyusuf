<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/map', 'Home::map');
$routes->get('/api/studios', 'Home::apiStudios');
$routes->get('/api/studios',  'Home::apiStudios');
$routes->get('/api/nearby',   'Home::apiNearby');
$routes->get('/api/jarak',    'Home::apiJarak');

// Auth
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

// Admin
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Admin::dashboard');
    $routes->get('studios', 'Admin::studios');
    $routes->get('studios/create', 'Admin::create');
    $routes->post('studios/store', 'Admin::store');
    $routes->get('studios/edit/(:num)', 'Admin::edit/$1');
    $routes->post('studios/update/(:num)', 'Admin::update/$1');
    $routes->get('studios/delete/(:num)', 'Admin::delete/$1');
});
