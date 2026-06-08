<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Themes extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        
        // Only admin can access
        if (!$this->admin_auth->has_permission('admin')) {
            show_error('You do not have permission to access this page', 403);
        }
    }
    
    /**
     * List all themes
     */
    public function index() {
        $themes = $this->db->get('themes')->result();
        
        $data = array(
            'page_title' => 'Themes',
            'themes' => $themes
        );
        
        $this->load_admin_view('admin/themes/index', $data);
    }
    
    /**
     * Activate theme
     */
    public function activate($id) {
        // Deactivate all themes
        $this->db->update('themes', array('active' => 0));
        
        // Activate selected theme
        $this->db->where('id', $id)->update('themes', array('active' => 1));
        
        $this->session->set_flashdata('success', 'Theme activated successfully');
        redirect('admin/themes');
    }
    
    /**
     * Update theme settings
     */
    public function update_settings($id) {
        $settings = $this->input->post('settings');
        $settings_json = json_encode($settings);
        
        $this->db->where('id', $id)->update('themes', array('settings' => $settings_json));
        
        $this->session->set_flashdata('success', 'Theme settings updated successfully');
        redirect('admin/themes');
    }
}
