<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->addRedirect('/', 'dashboard');

// ---- Autentikasi ----
$routes->get('login', 'AuthController::showLogin');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::showRegister');
$routes->post('register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout');

// Mengarahkan ke dashboard sesuai role.
$routes->get('dashboard', 'AuthController::dashboard', ['filter' => 'auth']);

// ---- Super Admin ----
$routes->group('admin', ['filter' => ['auth', 'role:super_admin'], 'namespace' => 'App\Controllers\SuperAdmin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('events', 'DashboardController::events');
    $routes->get('users', 'UserController::index');
    $routes->post('users/(:num)/toggle', 'UserController::toggle/$1');
});

// ---- Event Admin ----
$routes->group('', ['filter' => ['auth', 'role:event_admin'], 'namespace' => 'App\Controllers\EventAdmin'], static function ($routes) {
    $routes->get('panel', 'DashboardController::index');

    // Acara
    $routes->get('events', 'EventController::index');
    $routes->get('events/new', 'EventController::new');
    $routes->post('events', 'EventController::create');
    $routes->get('events/(:num)', 'EventController::show/$1');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->post('events/(:num)/archive', 'EventController::archive/$1');

    // Tamu
    $routes->get('events/(:num)/guests', 'GuestController::index/$1');
    $routes->get('events/(:num)/guests/new', 'GuestController::new/$1');
    $routes->post('events/(:num)/guests', 'GuestController::create/$1');
    $routes->get('guests/suggestions', 'GuestController::suggestions');
    $routes->get('guests/(:num)/modal', 'GuestController::modal/$1');
    $routes->get('guests/(:num)', 'GuestController::show/$1');
    $routes->get('guests/(:num)/edit', 'GuestController::edit/$1');
    $routes->post('guests/(:num)/update', 'GuestController::update/$1');

    // Pemberian
    $routes->get('guests/(:num)/gifts/new', 'GiftController::new/$1');
    $routes->post('guests/(:num)/gifts', 'GiftController::create/$1');
    $routes->get('gifts/(:num)/edit', 'GiftController::edit/$1');
    $routes->post('gifts/(:num)/update', 'GiftController::update/$1');
    $routes->post('gifts/(:num)/delete', 'GiftController::delete/$1');

    // Laporan
    $routes->get('events/(:num)/report', 'ReportController::show/$1');
    $routes->get('events/(:num)/report/pdf', 'ReportController::pdf/$1');
    $routes->get('events/(:num)/report/excel', 'ReportController::excel/$1');
});
