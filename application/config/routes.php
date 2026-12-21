<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/* ---------------- Site Code (Superadmin only)---------------- */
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

/* ---------------- GST (Superadmin only)---------------- */
$route['gst']               = 'gst_controller/index';
$route['gst/add']           = 'gst_controller/add';
$route['gst/edit/(:num)']   = 'gst_controller/edit/$1';
$route['gst/delete/(:num)'] = 'gst_controller/delete/$1';
$route['gst/view/(:num)']   = 'gst_controller/view/$1';

/* ---------------- Category (Superadmin only) ---------------- */
$route['category']               = 'category_controller/index';
$route['category/add']           = 'category_controller/add';
$route['category/edit/(:num)']   = 'category_controller/edit/$1';
$route['category/delete/(:num)'] = 'category_controller/delete/$1';
$route['category/view/(:num)']   = 'category_controller/view/$1';

/* ---------------- Subcategory (Superadmin only) ---------------- */
$route['subcategory']               = 'subcategory_controller/index';
$route['subcategory/add']           = 'subcategory_controller/add';
$route['subcategory/edit/(:num)']   = 'subcategory_controller/edit/$1';
$route['subcategory/delete/(:num)'] = 'subcategory_controller/delete/$1';
$route['subcategory/view/(:num)']   = 'subcategory_controller/view/$1';

/* ---------------- Colour (Superadmin only) ---------------- */
$route['colour']               = 'colour_controller/index';
$route['colour/add']           = 'colour_controller/add';
$route['colour/edit/(:num)']   = 'colour_controller/edit/$1';
$route['colour/delete/(:num)'] = 'colour_controller/delete/$1';
$route['colour/view/(:num)']   = 'colour_controller/view/$1';

/* ---------------- Unit (Superadmin only) ---------------- */
$route['unit']               = 'unit_controller/index';
$route['unit/add']           = 'unit_controller/add';
$route['unit/edit/(:num)']   = 'unit_controller/edit/$1';
$route['unit/delete/(:num)'] = 'unit_controller/delete/$1';
$route['unit/view/(:num)']   = 'unit_controller/view/$1';

/* ---------------- Product Stock (Superadmin + Admin) ---------------- */
$route['product']               = 'product_controller/index';
$route['product/add']           = 'product_controller/add';
$route['product/edit/(:num)']   = 'product_controller/edit/$1';
$route['product/delete/(:num)'] = 'product_controller/delete/$1';
$route['product/view/(:num)']   = 'product_controller/view/$1';

/* ---------------- Order (Superadmin + Admin) ---------------- */
$route['order']               = 'order_controller/index';
$route['order/add']           = 'order_controller/add';
$route['order/edit/(:num)']   = 'order_controller/edit/$1';
$route['order/delete/(:num)'] = 'order_controller/delete/$1';
$route['order/view/(:num)']   = 'order_controller/view/$1';

/* ---------------- Other ---------------- */
$route['dashboard']          = 'dashboard/index';
$route['login']              = 'login/index';
$route['logout']             = 'logout/logout';
