<?php

namespace App\Libraries;

use App\Models\UserModel;

class AdminAuth
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn()
    {
        return $this->session->get('admin_logged_in') === true;
    }

    /**
     * Get current user
     */
    public function getUser()
    {
        if ($this->isLoggedIn()) {
            $userId = $this->session->get('admin_user_id');
            return $this->userModel->find($userId);
        }
        return null;
    }

    /**
     * Login user
     */
    public function login($username, $password)
    {
        $user = $this->userModel->getByUsername($username);

        if ($user && password_verify($password, $user->password)) {
            $this->session->set('admin_logged_in', true);
            $this->session->set('admin_user_id', $user->id);
            $this->session->set('admin_username', $user->username);
            $this->session->set('admin_role', $user->role);
            return true;
        }

        return false;
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $this->session->remove('admin_logged_in');
        $this->session->remove('admin_user_id');
        $this->session->remove('admin_username');
        $this->session->remove('admin_role');
    }

    /**
     * Check if user has permission
     */
    public function hasPermission($requiredRole = 'admin')
    {
        if (!$this->isLoggedIn()) {
            return false;
        }

        $userRole = $this->session->get('admin_role');
        $roles = ['author' => 1, 'editor' => 2, 'admin' => 3];

        return isset($roles[$userRole]) && isset($roles[$requiredRole]) &&
               $roles[$userRole] >= $roles[$requiredRole];
    }
}
