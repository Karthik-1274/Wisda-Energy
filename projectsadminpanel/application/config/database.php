<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'	=> '',
	 'hostname' => 'localhost',
	'username' => 'u785970985_projectsUser',
	'password' => 'W!$da1234',
	'database' => 'u785970985_projectsDb',
	
// 	  define('DB_HOST', 'localhost');
//     define('DB_USER', 'u785970985_wisdaenergy');
//     define('DB_PASS', 'Wisda@123#$');
//     define('DB_NAME', 'u785970985_wisdablogs');
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);
