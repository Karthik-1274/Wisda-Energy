<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AdminAuth;

abstract class Admin extends BaseController
{
    protected $adminAuth;

    public function __construct()
    {
        $this->adminAuth = new \App\Libraries\AdminAuth();

        // Check if user is logged in
        if (!$this->adminAuth->isLoggedIn()) {
            // For AJAX requests, return JSON error instead of redirecting
            if ($this->request->isAJAX() || 
                $this->request->getHeaderLine('X-Requested-With') == 'XMLHttpRequest') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authentication required. Please login again.',
                    'redirect' => base_url('auth/login')
                ]);
            }
            return redirect()->to('/auth/login');
        }
    }

    /**
     * Load admin view with layout
     */
    protected function loadAdminView($view, $data = [])
    {
        $data['current_user'] = $this->adminAuth->getUser();
        $data['page_title'] = $data['page_title'] ?? 'Admin Panel';

        echo view('admin/layouts/header', $data);
        echo view('admin/layouts/sidebar', $data);
        echo view($view, $data);
        echo view('admin/layouts/footer', $data);
    }
}
