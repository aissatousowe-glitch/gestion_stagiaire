<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Dashboard
$routes->get('/', 'StagiaireController::dashboard');

// Stagiaires CRUD
$routes->get('stagiaires',                    'StagiaireController::index');
$routes->get('stagiaires/create',             'StagiaireController::create');
$routes->post('stagiaires',                   'StagiaireController::store');
$routes->get('stagiaires/export',             'StagiaireController::export');
$routes->get('stagiaires/(:num)',             'StagiaireController::show/$1');
$routes->get('stagiaires/(:num)/edit',        'StagiaireController::edit/$1');
$routes->post('stagiaires/(:num)/update',     'StagiaireController::update/$1');
$routes->post('stagiaires/(:num)/delete',     'StagiaireController::delete/$1');
$routes->get('stagiaires/(:num)/cv/download', 'StagiaireController::downloadCv/$1');
$routes->get('stagiaires/(:num)/cv/view',     'StagiaireController::viewCv/$1');
