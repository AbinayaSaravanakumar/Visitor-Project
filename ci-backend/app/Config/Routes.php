<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->options('(:any)', static function () {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    exit();
});
$routes->get('/', 'Home::index');
$routes->get('api/user', 'User::index');
$routes->get('visitor', 'Visitor::index');
$routes->post('visitor', 'Visitor::create');
$routes->put('visitor/(:num)', 'Visitor::update/$1');