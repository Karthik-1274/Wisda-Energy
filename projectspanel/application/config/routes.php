<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin'] = 'dashboard';
$route['admin/dashboard'] = 'dashboard';
$route['admin/posts'] = 'posts';
$route['admin/posts/create'] = 'posts/create';
$route['admin/posts/edit/(:num)'] = 'posts/edit/$1';
$route['admin/posts/delete/(:num)'] = 'posts/delete/$1';
$route['admin/categories'] = 'categories';
$route['admin/tags'] = 'tags';
$route['admin/users'] = 'users';
$route['admin/comments'] = 'comments';
$route['admin/media'] = 'media';
$route['admin/media/upload'] = 'media/upload';
$route['admin/media/get_media'] = 'media/get_media';
$route['admin/media/delete/(:num)'] = 'media/delete/$1';

$route['admin/settings'] = 'settings';
$route['admin/themes']   = 'themes';

// Projects
$route['admin/projects']                = 'Projects/index';
$route['admin/projects/create']         = 'Projects/create';
$route['admin/projects/save']           = 'Projects/save';
$route['admin/projects/edit/(:num)']    = 'Projects/edit/$1';
$route['admin/projects/update/(:num)']  = 'Projects/update/$1';
$route['admin/projects/delete/(:num)']  = 'Projects/delete/$1';