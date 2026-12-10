<?php

namespace Config;

$routes = Services::routes();

$assets_management_namespace = ['namespace' => 'Assets_Management\Controllers'];

$routes->get('assets_management', 'Assets_management::index', $assets_management_namespace);
$routes->post('assets_management/(:any)', 'Assets_management::$1', $assets_management_namespace);
$routes->get('assets_management/(:any)', 'Assets_management::$1', $assets_management_namespace);

$routes->get('assets_settings', 'Assets_settings::index', $assets_management_namespace);
$routes->post('assets_settings/(:any)', 'Assets_settings::$1', $assets_management_namespace);
$routes->get('assets_settings/(:any)', 'Assets_settings::$1', $assets_management_namespace);

$routes->get('assets_updates', 'Assets_Updates::index', $assets_management_namespace);
$routes->get('assets_updates/(:any)', 'Assets_Updates::$1', $assets_management_namespace);

$routes->get('employees', 'Employees::index', $assets_management_namespace);
$routes->post('employees/(:any)', 'Employees::$1', $assets_management_namespace);
$routes->get('employees/(:any)', 'Employees::$1', $assets_management_namespace);

$routes->get('support_requests', 'Support_requests::index', $assets_management_namespace);
$routes->post('support_requests/save', 'Support_requests::save', $assets_management_namespace);
$routes->post('support_requests/save_rating', 'Support_requests::save_rating', $assets_management_namespace);
$routes->get('support_requests/rate/(:any)', 'Support_requests::rate/$1', $assets_management_namespace);
$routes->get('r/(:any)', 'Support_requests::rate/$1', $assets_management_namespace);
$routes->post('support_requests/(:any)', 'Support_requests::$1', $assets_management_namespace);
$routes->get('support_requests/(:any)', 'Support_requests::$1', $assets_management_namespace);
$routes->get('support_requests/(:any)/(:any)', 'Support_requests::$1/$2', $assets_management_namespace);

// Common typo / WhatsApp-shared singular path
$routes->get('support_request', 'Support_requests::index', $assets_management_namespace);
$routes->post('support_request/save', 'Support_requests::save', $assets_management_namespace);
$routes->get('support_request/(:any)', 'Support_requests::$1', $assets_management_namespace);
$routes->post('support_request/(:any)', 'Support_requests::$1', $assets_management_namespace);

$routes->get('support_inbox', 'Support_inbox::index', $assets_management_namespace);
$routes->post('support_inbox/(:any)', 'Support_inbox::$1', $assets_management_namespace);
$routes->get('support_inbox/(:any)', 'Support_inbox::$1', $assets_management_namespace);
