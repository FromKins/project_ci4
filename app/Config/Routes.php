<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
// $routes->get('halo', 'Halo::index');
$routes->get('barang', 'Barang::index');
$routes->get('barang/tambah', 'Barang::tambah');
$routes->get('barang/edit(:any)', 'Barang::edit/$1');
//crud
$routes->post('barang/add', 'Barang::add');
$routes->post('barang/update', 'Barang::update');
