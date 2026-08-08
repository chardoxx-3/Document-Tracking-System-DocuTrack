<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Default Route
$routes->get('/', 'Auth::login');

// Authentication Routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::register');
    $routes->get('logout', 'Auth::logout');
});

// Dashboard Route
$routes->get('/dashboard', 'Dashboard::index');

// Letter Management Routes
$routes->group('letters', function($routes) {
    $routes->get('create', 'Letters::create');
    $routes->post('create', 'Letters::create');
    $routes->get('view/(:num)', 'Letters::view/$1');
    $routes->get('edit/(:num)', 'Letters::edit/$1');
    $routes->post('edit/(:num)', 'Letters::edit/$1');
    $routes->get('delete/(:num)', 'Letters::delete/$1');
    $routes->get('reserve/(:num)', 'Letters::reserve/$1');
    $routes->get('downloadPdf/(:num)', 'Letters::downloadPdf/$1');
    $routes->get('letters/get_refresh_token', 'Letters::get_refresh_token');
    // Add these new routes:
    $routes->get('syncNow/(:num)', 'Letters::syncNow/$1');
    // In Routes.php, update the syncAll route:
$routes->get('syncAll', 'Letters::syncAll');
$routes->post('syncAll', 'Letters::syncAll'); // Add POST for AJAX
    // Add to the letters group in Routes.php
$routes->get('resync/(:num)', 'Letters::resync/$1');

// Add these inside the 'letters' group in Routes.php
$routes->get('markSynced/(:num)', 'Letters::markSynced/$1');
$routes->get('markResync/(:num)', 'Letters::markResync/$1');
$routes->get('markNotSynced/(:num)', 'Letters::markNotSynced/$1');

// Add inside letters group
$routes->post('saveDepartment', 'Letters::saveDepartment');

// Add this inside the 'letters' group in Routes.php
$routes->post('saveService', 'Letters::saveService');
$routes->get('getMegaLink/(:num)', 'Letters::getMegaLink/$1');

    $routes->get('searchTags', 'Letters::searchTags');
    $routes->post('createTag', 'Letters::createTag');
});

// Payment Routes
$routes->group('payments', function($routes) {
    $routes->get('checkout/(:num)', 'Payments::checkout/$1');
    $routes->post('process', 'Payments::process');
});

// Admin Routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('manageUsers', 'Admin::manageUsers');
    $routes->get('approveUser/(:num)', 'Admin::approveUser/$1');
    $routes->get('reports', 'Admin::reports');
});

// Profile Routes
$routes->group('profile', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Profile::index');
    $routes->post('update', 'Profile::update');
    // Add this inside the profile group or as a separate route
$routes->get('manageUsers', 'Profile::manageUsers');
$routes->get('approveUser/(:num)', 'Profile::approveUser/$1');
$routes->get('rejectUser/(:num)', 'Profile::rejectUser/$1');
// Add this inside the profile group in Routes.php
$routes->get('updateUserRole/(:num)', 'Profile::updateUserRole/$1');
$routes->get('viewUser/(:num)', 'Profile::viewUser/$1');
});

// Analytics Routes
$routes->group('analytics', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Analytics::index');
    $routes->get('getFilteredData', 'Analytics::getFilteredData');
});

$routes->get('letters/get_refresh_token', 'Letters::get_refresh_token');

$routes->get('oauth2callback', 'Letters::oauth2callback');