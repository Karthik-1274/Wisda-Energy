<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_auth {
    
    protected $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model('User_model');
    }
    
    /**
     * Check if user is logged in
     */
    public function is_logged_in() {
        return $this->CI->session->userdata('admin_logged_in') === TRUE;
    }
    
    /**
     * Get current user
     */
    public function get_user() {
        if ($this->is_logged_in()) {
            $user_id = $this->CI->session->userdata('admin_user_id');
            return $this->CI->User_model->get($user_id);
        }
        return FALSE;
    }
    
    /**
     * Login user
     */
    public function login($username, $password) {
        $user = $this->CI->User_model->get_by_username($username);
        
        if ($user && password_verify($password, $user->password)) {
            $this->CI->session->set_userdata('admin_logged_in', TRUE);
            $this->CI->session->set_userdata('admin_user_id', $user->id);
            $this->CI->session->set_userdata('admin_username', $user->username);
            $this->CI->session->set_userdata('admin_role', $user->role);
            return TRUE;
        }
        
        return FALSE;
    }
    
    /**
     * Logout user
     */
    public function logout() {
        $this->CI->session->unset_userdata('admin_logged_in');
        $this->CI->session->unset_userdata('admin_user_id');
        $this->CI->session->unset_userdata('admin_username');
        $this->CI->session->unset_userdata('admin_role');
    }
    
    /**
     * Check if user has permission
     */
    public function has_permission($required_role = 'admin') {
        if (!$this->is_logged_in()) {
            return FALSE;
        }
        
        $user_role = $this->CI->session->userdata('admin_role');
        $roles = array('author' => 1, 'editor' => 2, 'admin' => 3);
        
        return isset($roles[$user_role]) && isset($roles[$required_role]) && 
               $roles[$user_role] >= $roles[$required_role];
    }
}
