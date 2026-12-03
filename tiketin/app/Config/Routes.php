<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Routes (PRD Section 10.1 & 10.2)
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Authentication Routes
$routes->get('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
