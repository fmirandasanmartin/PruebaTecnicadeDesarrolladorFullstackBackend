<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Routes for Tasks
$routes->group('api', static function ($routes) {
    $routes->resource('tasks', ['controller' => 'Tasks']);
});

// Backward compatibility routes
$routes->get('tasks', 'Tasks::index');
$routes->post('tasks', 'Tasks::create');
$routes->get('tasks/(:num)', 'Tasks::show/$1');
$routes->put('tasks/(:num)', 'Tasks::update/$1');
$routes->patch('tasks/(:num)', 'Tasks::update/$1');
$routes->delete('tasks/(:num)', 'Tasks::delete/$1');

// Custom route for toggle completion
$routes->put('tasks/(:num)/toggle', 'Tasks::toggle/$1');
