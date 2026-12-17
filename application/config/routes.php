<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/* ---------------- Site Code ---------------- */
$route['site_code']                          = 'site_code_controller/index';
$route['site_code/add']                      = 'site_code_controller/add';
$route['site_code/edit/(:num)']              = 'site_code_controller/edit/$1';
$route['site_code/delete/(:num)']            = 'site_code_controller/delete/$1';
$route['site_code/view/(:num)']              = 'site_code_controller/view/$1';
$route['site_code/check_superadmin_exists']  = 'site_code_controller/check_superadmin_exists';

/* ---------------- User ---------------- */
$route['user']                               = 'user_controller/index';
$route['user/add']                           = 'user_controller/add';
$route['user/edit/(:num)']                   = 'user_controller/edit/$1';
$route['user/delete/(:num)']                 = 'user_controller/delete/$1';
$route['user/view/(:num)']                   = 'user_controller/view/$1';
$route['user/get_site_code_role/(:any)']     = 'user_controller/get_site_code_role/$1';

/* Optional — only if you want /user/login and /user/logout to work
   alongside the separate login controller. Remove if you use /login only. */
$route['user/login']                         = 'user_controller/login';
$route['user/logout']                        = 'user_controller/logout';

/* ---------------- Customer ---------------- */
$route['customer']               = 'customer_controller/index';
$route['customer/add']           = 'customer_controller/add';
$route['customer/edit/(:num)']   = 'customer_controller/edit/$1';
$route['customer/delete/(:num)'] = 'customer_controller/delete/$1';
$route['customer/view/(:num)']   = 'customer_controller/view/$1';

/* ---------------- GST ---------------- */
$route['gst']               = 'gst_controller/index';
$route['gst/add']           = 'gst_controller/add';
$route['gst/edit/(:num)']   = 'gst_controller/edit/$1';
$route['gst/delete/(:num)'] = 'gst_controller/delete/$1';
$route['gst/view/(:num)']   = 'gst_controller/view/$1';

/* ---------------- Other ---------------- */
$route['dashboard']          = 'dashboard/index';
$route['login']              = 'login/index';
$route['logout']             = 'logout/logout';
?>