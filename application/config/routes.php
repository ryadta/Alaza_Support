<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Authentication endpoints
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['profile'] = 'profile/index';
$route['auth/login'] = 'auth/login';
$route['auth/me'] = 'auth/me';
$route['auth/logout'] = 'auth/logout';

// Staff ticket pages
$route['tickets'] = 'tickets/index';
$route['tickets/create'] = 'tickets/create';
$route['tickets/store'] = 'tickets/store';
$route['tickets/(:num)'] = 'tickets/show/$1';
$route['tickets/(:num)/comment'] = 'tickets/add_comment/$1';
$route['notifications'] = 'notifications/index';
$route['notifications/read-all'] = 'notifications/read_all';

// Admin pages
$route['admin/dashboard'] = 'AdminTickets/dashboard';
$route['admin/tickets'] = 'AdminTickets/index';
$route['admin/tickets/(:num)'] = 'AdminTickets/show/$1';
$route['admin/tickets/(:num)/status'] = 'AdminTickets/update_status/$1';
$route['admin/tickets/(:num)/comment'] = 'AdminTickets/add_comment/$1';
$route['admin/categories'] = 'AdminTickets/categories';
$route['admin/categories/store'] = 'AdminTickets/categories_store';
$route['admin/categories/(:num)/update'] = 'AdminTickets/categories_update/$1';
$route['admin/categories/(:num)/delete'] = 'AdminTickets/categories_delete/$1';
$route['admin/reports'] = 'reports/index';
$route['admin/reports/export/(:any)'] = 'reports/export/$1';
$route['admin/reports/send-email'] = 'reports/send_email';
$route['admin/settings'] = 'settings/index';
$route['admin/settings/save'] = 'settings/save';
