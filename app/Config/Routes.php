<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('Listas', 'PersonajesController::index');
$routes->get('crear', 'PersonajesController::crear');
$routes->post('guardar', 'PersonajesController::guardar');
$routes->get('borrar/(:num)', 'PersonajesController::borrar/$1');
$routes->get('editar/(:num)', 'PersonajesController::editar/$1');
$routes->post('actualizar', 'PersonajesController::actualizar');