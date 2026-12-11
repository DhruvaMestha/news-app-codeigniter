<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'News::index');
$routes->get('category/(:segment)', 'News::category/$1');
$routes->get('article/(:num)', 'News::article/$1');
$routes->get('search', 'News::search');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->post('logout', 'Auth::logout');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::createAccount');
$routes->get('publish', 'News::publish');
$routes->post('publish', 'News::store');
