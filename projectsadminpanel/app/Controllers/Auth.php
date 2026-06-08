<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Libraries\AdminAuth;

class Auth extends BaseController
{
    protected $adminAuth;

    public function __construct()
    {
        $this->adminAuth = new AdminAuth();
    }

    /**
     * Login page
     */
    public function login()
    {
        // If already logged in, redirect to dashboard
        if ($this->adminAuth->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'username' => 'required|trim',
                'password' => 'required',
            ];

            if (!$this->validate($rules)) {
                return view('admin/auth/login', [
                    'validation' => $this->validator
                ]);
            }

            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');
            
         
            if ($this->adminAuth->login($username, $password)) {
                return redirect()->to('/dashboard');
            } else {
                session()->setFlashdata('error', 'Invalid username or password');
                return redirect()->to('/auth/login');
            }
        }

        return view('admin/auth/login');
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->adminAuth->logout();
        session()->setFlashdata('success', 'You have been logged out successfully');
        return redirect()->to('/auth/login');
    }
}
