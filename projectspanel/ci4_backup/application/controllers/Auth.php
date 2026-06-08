<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('admin_auth');
        $this->load->library('form_validation');
        $this->load->helper('url');
    }
    
    /**
     * Login page
     */
    public function login() {
        // If already logged in, redirect to dashboard
        if ($this->admin_auth->is_logged_in()) {
            redirect('dashboard');
        }
        
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            if ($this->admin_auth->login($username, $password)) {
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password');
                redirect('auth/login');
            }
        }
    }
    
    /**
     * Logout
     */
    public function logout() {
        $this->admin_auth->logout();
        $this->session->set_flashdata('success', 'You have been logged out successfully');
        redirect('auth/login');
    }
}
