<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

class Routes extends BaseConfig
{
    public string $defaultNamespace = 'App\Controllers';
    public string $defaultController = 'Auth';
    public string $defaultMethod = 'login';
    public bool $translateURIDashes = false;
    public int $defaultLocale = 'en';
    public bool $forceGlobalSecureRequests = false;
    public string $supportedLocales = 'en';
    public bool $autoRoute = true;
    public bool $prioritizeDetected = false;

    public function __construct()
    {
        $this->routes = [
            '/' => 'Auth::login',
            'dashboard' => 'Dashboard::index',
            'admin' => 'Dashboard::index',
            'admin/dashboard' => 'Dashboard::index',
            'admin/posts' => 'Admin\Posts::index',
            'admin/posts/create' => 'Admin\Posts::create',
            'admin/posts/edit/(:num)' => 'Admin\Posts::edit/$1',
            'admin/posts/delete/(:num)' => 'Admin\Posts::delete/$1',
            'admin/media' => 'Admin\Media::index',
            'admin/media/upload' => 'Admin\Media::upload',
            'admin/media/get_media' => 'Admin\Media::get_media',
            'admin/media/delete/(:num)' => 'Admin\Media::delete/$1',
            'admin/settings' => 'Admin\Settings::index',
            'auth/login' => 'Auth::login',
            'auth/logout' => 'Auth::logout',
        ];
    }
}
