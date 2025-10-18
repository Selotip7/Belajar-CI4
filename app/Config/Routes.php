<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// $routes->get('/', 'User::login');
// service('auth')->routes($routes);
// $routes->get('log', 'User::login');
// $routes->get('register', 'User::login');

// $routes->get('/', 'User::login', ['as' => 'login']);

$routes->get('/', 'User::login');

// $routes->get('register', 'User::registr', ['as' => 'register']);
// $routes->post('/login', 'LoginController::loginAction');

// $routes->get('login', '\CodeIgniter\Shield\Controllers\LoginController::loginView');

//Login
$routes->get('login', '\CodeIgniter\Shield\Controllers\LoginController::loginView');
$routes->post('login', '\CodeIgniter\Shield\Controllers\LoginController::loginAction');

//Register
$routes->get('register', '\CodeIgniter\Shield\Controllers\RegisterController::RegisterView');
$routes->post('register', '\CodeIgniter\Shield\Controllers\RegisterController::RegisterAction');

$routes->get('dashboard','User::index', ['filter'=>'session']);

// service('auth')->routes($routes);

// $routes->setAutoRoute(true);



// https://chatgpt.com/c/68f3417f-ff78-8322-b90f-1d0aad79a342 penjelasn kapan pakai '' dan [] dalam memanggil route 
//  [\App\Controllers\LoginController atau ""