<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('inicio', 'Home::vista_inicio');
//('ruta', 'controlador::metodo')

//CRUD EMPLEADOS

$routes->post('agregarEmpleado','controlEmpleados::agregarEmpleado');

$routes->get('empleados','controlEmpleados::vistaEmpleados');

$routes->get('eliminarEmpleado/(:num)','controlEmpleados::eliminarEmpleados/$1');

$routes->get('buscarEmpleado/(:num)','controlEmpleados::buscarEmpleado/$1');

$routes->post('actualizarEmpleado','controlEmpleados::actualizarEmpleados');

//CRUD EQUIPOS

$routes->post('agregarEquipo','controlEquipos::agregarEquipos');

$routes->get('equipos','controlEquipos::vistaEquipos');

$routes->get('eliminarEquipo/(:num)','controlEquipos::eliminarEquipos/$1');

$routes->get('buscarEquipo/(:num)','controlEquipos::buscarEquipo/$1');

$routes->post('actualizarEquipo','controlEquipos::actualizarEquipos');

//CRUD MARCAS

$routes->post('agregarMarca','controlMarcas::agregarMarcas');

$routes->get('marcas','controlMarcas::vistaMarcas');

$routes->get('eliminarMarca/(:num)','controlMarcas::eliminarMarcas/$1');

$routes->get('buscarMarca/(:num)','controlMarcas::buscarMarca/$1');

$routes->post('actualizarMarca','controlMarcas::actualizarMarcas');

//CRUD PUESTOS

$routes->post('agregarPuesto','controlPuestos::agregarPuestos');

$routes->get('puestos','controlPuestos::vistaPuestos');

$routes->get('eliminarPuesto/(:num)','controlPuestos::eliminarPuestos/$1');

$routes->get('buscarPuesto/(:num)','controlPuestos::buscarPuesto/$1');

$routes->post('actualizarPuesto','controlPuestos::actualizarPuestos');

//CRUD ROLES

$routes->post('agregarRol','controlRoles::agregarRoles');

$routes->get('roles','controlRoles::vistaRoles');

$routes->get('eliminarRol/(:num)','controlRoles::eliminarRoles/$1');

$routes->get('buscarRol/(:num)','controlRoles::buscarRol/$1');

$routes->post('actualizarRol','controlRoles::actualizarRoles');

//CRUD TIPOS

$routes->post('agregarTipo','controlTipos::agregarTipos');

$routes->get('tipos','controlTipos::vistaTipos');

$routes->get('eliminarTipo/(:num)','controlTipos::eliminarTipos/$1');

$routes->get('buscarTipo/(:num)','controlTipos::buscarTipo/$1');

$routes->post('actualizarTipo','controlTipos::actualizarTipos');

//CRUD USUARIOS 

$routes->post('agregarUsuario','controlUsuarios::agregarUsuarios');

$routes->get('usuarios','controlUsuarios::vistaUsuarios');

$routes->get('eliminarUsuario/(:num)','controlUsuarios::eliminarUsuarios/$1');

$routes->get('buscarUsuario/(:num)','controlUsuarios::buscarUsuario/$1');

$routes->post('actualizarUsuario','controlUsuarios::actualizarUsuarios');

