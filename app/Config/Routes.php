<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Routes for tasks
$routes->group('tasks', function($routes) {
    $routes->get('/', 'Tasks::index');
    $routes->get('(:num)', 'Tasks::show/$1');
    $routes->post('/', 'Tasks::create');
    $routes->put('(:num)', 'Tasks::update/$1');
    $routes->delete('(:num)', 'Tasks::delete/$1');
    $routes->put('(:num)/toggle', 'Tasks::toggle/$1');
});

// Alternative routes for different HTTP methods support
$routes->post('tasks/(:num)', 'Tasks::update/$1', ['filter' => 'cors']);
$routes->match(['options'], 'tasks/(:any)', function() {
    return service('response')->setHeader('Access-Control-Allow-Origin', '*')
        ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
});