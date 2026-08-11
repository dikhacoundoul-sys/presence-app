<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'C_AuthController::showLogin');
$routes->get('/inscription', 'C_AuthController::showRegister');
$routes->post('/inscription', 'C_AuthController::inscription');
$routes->get('/connexion', 'C_AuthController::showLogin');
$routes->post('/connexion', 'C_AuthController::connexion');
$routes->get('/deconnexion', 'C_AuthController::deconnexion');

// Espace participant
$routes->get('participant/dashboard', 'C_ParticipantController::dashboard', ['filter' => 'auth:participant']);

// Accessible à tout utilisateur connecté (admin ou participant) : voir son propre QR code
$routes->get('participants/(:num)/qrcode', 'C_ParticipantController::qrcode/$1', ['filter' => 'auth']);

// Espace admin
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('dashboard', 'C_AdminController::dashboard');

    $routes->get('evenements', 'C_EvenementController::index');
    $routes->get('evenements/createEvenements', 'C_EvenementController::create');
    $routes->post('evenements', 'C_EvenementController::store');
    $routes->get('evenements/(:num)/edit', 'C_EvenementController::edit/$1');
    $routes->post('evenements/(:num)/update', 'C_EvenementController::update/$1');
    $routes->post('evenements/(:num)/delete', 'C_EvenementController::delete/$1');

    $routes->get('participants', 'C_ParticipantController::index');
    $routes->get('participants/createParticipants', 'C_ParticipantController::create');
    $routes->post('participants', 'C_ParticipantController::store');
    $routes->get('participants/(:num)', 'C_ParticipantController::show/$1');

    $routes->get('evenements/(:num)/scan', 'C_ScanController::scan/$1');
    $routes->post('scan/process', 'C_ScanController::process');
    $routes->get('evenements/(:num)/presences', 'C_EvenementController::presences/$1');
    $routes->get('evenements/(:num)/presences/json', 'C_EvenementController::presencesJson/$1');

    $routes->get('evenements/(:num)/export/pdf', 'C_ExportController::pdf/$1');
    $routes->get('evenements/(:num)/export/excel', 'C_ExportController::excel/$1');
});