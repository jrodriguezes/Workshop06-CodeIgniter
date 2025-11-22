<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Student::index');
$routes->get('students', 'Student::index');
$routes->get('students/create', 'Student::create');
$routes->post('students/store', 'Student::store');

$routes->get('students/edit/(:num)', 'Student::edit/$1');
$routes->post('students/update/(:num)', 'Student::update/$1');
$routes->get('students/delete/(:num)', 'Student::delete/$1');

$routes->get('career/create', 'Career::create');
$routes->post('career/store', 'Career::store');
$routes->get('career/edit/(:num)', 'Career::edit/$1');
$routes->post('career/update/(:num)', 'Career::update/$1');
$routes->get('career/delete/(:num)', 'Career::delete/$1');

$routes->get('users', 'User::index');
$routes->get('users/create', 'User::create');
$routes->post('users/store', 'User::store');