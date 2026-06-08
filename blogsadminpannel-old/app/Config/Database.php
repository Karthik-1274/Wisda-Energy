<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';

    public array $default = [
        'DSN'      => '',
        // 'hostname' => 'stpetershighschool.edu.in',
        // 'username' => 'stpeterspublicsc_blog-user',
        // 'password' => '6e^paS.2Jsn$',
        // 'database' => 'blog_admin',
        
        //  'hostname' => 'localhost',
//     'username' => 'u785970985_wisdaenergy',
//     'password' => 'Wisda@123#$',
//     'database' => 'u785970985_wisdablogs',
//     'dbdriver' => 'mysqli',
        'hostname' => 'localhost',
        'username' => 'u785970985_wisdaenergy',
        'password' => 'Wisda@123#$',
        'database' => 'u785970985_wisdablogs',
        
        'DBDriver' => 'MySQLi',
        'DBPrefix' => '',
        'pConnect' => false,
        'DBDebug'  => true,
        'charset'  => 'utf8',
        'DBCollat' => 'utf8_general_ci',
        'swapPre' => '',
        'encrypt'  => false,
        'compress' => false,
        'strictOn' => false,
        'failover' => [],
        'port'     => 3306,
        'numberNative' => false,
    ];
}
