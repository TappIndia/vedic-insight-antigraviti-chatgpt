<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static function () { return redirect()->to('/login'); });
// VedicInsight Authentication Routes
$routes->get('login', 'AuthController::login', ['filter' => 'guest']);
$routes->post('login', 'AuthController::attemptLogin', ['filter' => 'guest']);
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// VedicInsight Homepage Route
$routes->get('/', static function () { return redirect()->to('/login'); });

// VedicInsight User Management Routes
$routes->group('users', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'UserController::index');
    $routes->get('create', 'UserController::create');
    $routes->post('store', 'UserController::store');
    $routes->get('edit/(:num)', 'UserController::edit/$1');
    $routes->post('update/(:num)', 'UserController::update/$1');
    $routes->post('toggle-status/(:num)', 'UserController::toggleStatus/$1');
    $routes->post('delete/(:num)', 'UserController::delete/$1');
});
