<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('veiculo/(:num)', 'Home::detalhes/$1');
$routes->post('veiculo/(:num)/proposta', 'Home::enviarProposta/$1');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::autenticar');
$routes->get('cadastro', 'Auth::cadastro');
$routes->post('cadastro', 'Auth::registrar');
$routes->get('logout', 'Auth::logout');

// Painel Administrativo
$routes->get('admin/veiculos', 'Veiculos::index');
$routes->get('admin/veiculos/novo', 'Veiculos::novo');
$routes->post('admin/veiculos/salvar', 'Veiculos::salvar');
$routes->get('admin/veiculos/editar/(:num)', 'Veiculos::editar/$1');
$routes->post('admin/veiculos/atualizar/(:num)', 'Veiculos::atualizar/$1');
$routes->get('admin/veiculos/excluir/(:num)', 'Veiculos::excluir/$1');
$routes->get('admin/propostas', 'Veiculos::propostas');