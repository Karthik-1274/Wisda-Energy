<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Settings extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Settings_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
        
        // Only admin can access
        if (!$this->admin_auth->has_permission('admin')) {
            show_error('You do not have permission to access this page', 403);
        }
    }
    
    /**
     * Settings index
     */
    public function index() {
        $this->form_validation->set_rules('site_name', 'Site Name', 'required|trim');
        $this->form_validation->set_rules('site_email', 'Site Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('meta_title', 'Meta Title', 'trim');
        $this->form_validation->set_rules('meta_description', 'Meta Description', 'trim');
        $this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'trim');
        
        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'page_title' => 'Settings',
                'settings' => $this->Settings_model->get_all()
            );
            $this->load_admin_view('admin/settings/index', $data);
        } else {
            $settings = array(
                'site_name' => $this->input->post('site_name'),
                'site_description' => $this->input->post('site_description'),
                'site_email' => $this->input->post('site_email'),
                'meta_title' => $this->input->post('meta_title'),
                'meta_description' => $this->input->post('meta_description'),
                'meta_keywords' => $this->input->post('meta_keywords')
            );
            
            $this->Settings_model->set_multiple($settings);
            $this->session->set_flashdata('success', 'Settings saved successfully');
            redirect('admin/settings');
        }
    }
}
