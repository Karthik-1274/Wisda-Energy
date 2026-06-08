<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'	=> '',
	 // 'hostname' => 'stpetershighschool.edu.in',
        // 'username' => 'stpeterspublicsc_blog-user',
        // 'password' => '6e^paS.2Jsn$',
        // 'database' => 'blog_admin',
        'hostname' => 'localhost',
        'username' => 'root',
        'password' => '',
        'database' => 'wisda-projects',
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
