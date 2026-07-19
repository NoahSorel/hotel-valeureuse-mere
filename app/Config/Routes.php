<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/',         'Home::index');
$routes->get('chambres',  'Chambres::index');
$routes->get('contact',   'Contact::index');
$routes->get('chambres',          'Chambres::index');
$routes->get('chambres/(:num)',   'Chambres::detail/$1');
// Auth
$routes->get('auth/login',    'Auth::login');
$routes->post('auth/login',   'Auth::loginPost');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register','Auth::registerPost');
$routes->get('auth/logout',   'Auth::logout');
// Réservations — accessibles à tous
$routes->get('reservations/nouvelle/(:num)', 'Reservations::nouvelle/$1');
$routes->post('reservations/creer',          'Reservations::creer');
$routes->get('reservations/confirmation',    'Reservations::confirmation');

// Espace client — connectés seulement
$routes->get('mes-reservations', 'Reservations::mesReservations', ['filter' => 'auth']);

// Réservations
$routes->get('reservations/nouvelle/(:num)', 'Reservations::nouvelle/$1');
$routes->post('reservations/creer',          'Reservations::creer');
$routes->get('reservations/confirmation',    'Reservations::confirmation');
$routes->get('mes-reservations',             'Reservations::mesReservations', ['filter' => 'auth']);

// Admin
$routes->get('admin',                           'Admin::index');
$routes->get('admin/reservations',              'Admin::reservations');
$routes->post('admin/reservations/statut/(:num)','Admin::changerStatut/$1');
$routes->get('admin/chambres',                  'Admin::chambres');
$routes->get('admin/chambres/nouvelle',         'Admin::nouvelleChambre');
$routes->post('admin/chambres/save',            'Admin::saveChambre');
$routes->get('admin/chambres/modifier/(:num)',  'Admin::modifierChambre/$1');
$routes->get('admin/chambres/supprimer/(:num)', 'Admin::supprimerChambre/$1');

$routes->get('contact',          'Contact::index');
$routes->post('contact/envoyer', 'Contact::envoyer');
$routes->get('galerie', 'Galerie::index');