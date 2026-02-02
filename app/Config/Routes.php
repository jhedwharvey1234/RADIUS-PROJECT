<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/register', 'Auth::register');
$routes->post('/auth/store', 'Auth::store');
$routes->get('/login', 'Auth::login');
$routes->post('/auth/authenticate', 'Auth::authenticate');
$routes->get('/auth/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index');

$routes->get('/users', 'UserController::index');
$routes->get('/users/create', 'UserController::create');
$routes->post('/users/store', 'UserController::store');
$routes->get('/users/edit/(:num)', 'UserController::edit/$1');
$routes->post('/users/update/(:num)', 'UserController::update/$1');
$routes->get('/users/delete/(:num)', 'UserController::delete/$1');

$routes->get('/nas', 'NasController::index');
$routes->get('/nas/create', 'NasController::create');
$routes->post('/nas/store', 'NasController::store');
$routes->get('/nas/edit/(:num)', 'NasController::edit/$1');
$routes->post('/nas/update/(:num)', 'NasController::update/$1');
$routes->get('/nas/delete/(:num)', 'NasController::delete/$1');
$routes->get('/nas/search', 'NasController::search');

$routes->get('/radcheck', 'RadcheckController::index');
$routes->get('/radcheck/create', 'RadcheckController::create');
$routes->post('/radcheck/store', 'RadcheckController::store');
$routes->get('/radcheck/edit/(:num)', 'RadcheckController::edit/$1');
$routes->post('/radcheck/update/(:num)', 'RadcheckController::update/$1');
$routes->get('/radcheck/delete/(:num)', 'RadcheckController::delete/$1');

$routes->get('/radgroupreply', 'RadgroupreplyController::index');
$routes->get('/radgroupreply/create', 'RadgroupreplyController::create');
$routes->post('/radgroupreply/store', 'RadgroupreplyController::store');
$routes->get('/radgroupreply/edit/(:num)', 'RadgroupreplyController::edit/$1');
$routes->post('/radgroupreply/update/(:num)', 'RadgroupreplyController::update/$1');
$routes->get('/radgroupreply/delete/(:num)', 'RadgroupreplyController::delete/$1');

$routes->get('/radusergroup', 'RadusergroupController::index');
$routes->get('/radusergroup/create', 'RadusergroupController::create');
$routes->post('/radusergroup/store', 'RadusergroupController::store');
$routes->get('/radusergroup/edit/(:num)', 'RadusergroupController::edit/$1');
$routes->post('/radusergroup/update/(:num)', 'RadusergroupController::update/$1');
$routes->get('/radusergroup/delete/(:num)', 'RadusergroupController::delete/$1');
$routes->get('radusergroup/search', 'RadusergroupController::search');

