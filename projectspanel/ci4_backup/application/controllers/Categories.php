<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Categories extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Category_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
    }
    
    /**
     * List all categories
     */
    public function index() {
        $data = array(
            'page_title' => 'Categories',
            'categories' => $this->Category_model->get_all()
        );
        $this->load_admin_view('admin/categories/index', $data);
    }
    
    /**
     * Create category (AJAX)
     */
    public function create() {
        $this->form_validation->set_rules('name', 'Name', 'required|trim|is_unique[categories.name]');
        $this->form_validation->set_rules('description', 'Description', 'trim');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array('success' => FALSE, 'errors' => $this->form_validation->error_array());
        } else {
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description')
            );
            $id = $this->Category_model->create($data);
            $response = array('success' => TRUE, 'message' => 'Category created successfully', 'id' => $id);
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Update category (AJAX)
     */
    public function update($id) {
        $category = $this->Category_model->get($id);
        if (!$category) {
            show_404();
        }
        
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'trim');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array('success' => FALSE, 'errors' => $this->form_validation->error_array());
        } else {
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description')
            );
            $this->Category_model->update($id, $data);
            $response = array('success' => TRUE, 'message' => 'Category updated successfully');
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Delete category
     */
    public function delete($id) {
        $category = $this->Category_model->get($id);
        if (!$category) {
            show_404();
        }
        
        $this->Category_model->delete($id);
        $this->session->set_flashdata('success', 'Category deleted successfully');
        redirect('admin/categories');
    }
}
