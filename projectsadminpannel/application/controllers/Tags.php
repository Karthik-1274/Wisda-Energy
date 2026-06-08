<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Tags extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Tag_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
    }
    
    /**
     * List all tags
     */
    public function index() {
        $data = array(
            'page_title' => 'Tags',
            'tags' => $this->Tag_model->get_all()
        );
        $this->load_admin_view('admin/tags/index', $data);
    }
    
    /**
     * Create tag (AJAX)
     */
    public function create() {
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array('success' => FALSE, 'errors' => $this->form_validation->error_array());
        } else {
            $data = array('name' => $this->input->post('name'));
            $id = $this->Tag_model->create($data);
            $response = array('success' => TRUE, 'message' => 'Tag created successfully', 'id' => $id);
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Update tag (AJAX)
     */
    public function update($id) {
        $tag = $this->Tag_model->get($id);
        if (!$tag) {
            show_404();
        }
        
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array('success' => FALSE, 'errors' => $this->form_validation->error_array());
        } else {
            $data = array('name' => $this->input->post('name'));
            $this->Tag_model->update($id, $data);
            $response = array('success' => TRUE, 'message' => 'Tag updated successfully');
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Delete tag
     */
    public function delete($id) {
        $tag = $this->Tag_model->get($id);
        if (!$tag) {
            show_404();
        }
        
        $this->Tag_model->delete($id);
        $this->session->set_flashdata('success', 'Tag deleted successfully');
        redirect('admin/tags');
    }
}
