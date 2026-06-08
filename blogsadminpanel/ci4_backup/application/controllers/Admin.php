<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('admin_auth');
        
        // Check if user is logged in
        if (!$this->admin_auth->is_logged_in()) {
            // For AJAX requests, return JSON error instead of redirecting
            if ($this->input->is_ajax_request() || 
                $this->input->server('HTTP_X_REQUESTED_WITH') == 'XMLHttpRequest') {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'success' => FALSE,
                    'message' => 'Authentication required. Please login again.',
                    'redirect' => site_url('auth/login')
                ));
                exit;
            }
            redirect('auth/login');
        }
    }
    
    /**
     * Load admin view with layout
     */
    protected function load_admin_view($view, $data = array()) {
        $data['current_user'] = $this->admin_auth->get_user();
        $data['page_title'] = isset($data['page_title']) ? $data['page_title'] : 'Admin Panel';
        
        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('admin/layouts/footer', $data);
    }
}
