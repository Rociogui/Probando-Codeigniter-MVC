<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/alumnos', 'AlumnoController::index');
$routes->get('/alumnos/create', 'AlumnoController::create');
$routes->post('/alumnos/store', 'AlumnoController::store');
$routes->get('/alumnos/edit/(:num)', 'AlumnoController::edit/$1');
$routes->post('/alumnos/update/(:num)', 'AlumnoController::update/$1');
$routes->get('/alumnos/delete/(:num)', 'AlumnoController::delete/$1');

/**
 * Rutas para curso
 */
$routes->get('/cursos', 'CursoController::index');
// Cursos
$routes->get('cursos', 'Cursos::index');          
$routes->get('cursos/nuevo', 'Cursos::create');  
$routes->post('cursos/guardar', 'Cursos::store');
$routes->get('cursos/editar/(:num)', 'Cursos::edit/$1');
$routes->post('cursos/actualizar/(:num)', 'Cursos::update/$1'); 
$routes->get('cursos/eliminar/(:num)', 'Cursos::delete/$1'); 

// Asignación de cursos a alumnos
$routes->get('alumnos/(:num)/cursos', 'Alumnos::verCursos/$1');  
$routes->post('alumnos/(:num)/asignar', 'Alumnos::asignarCursos/$1');
