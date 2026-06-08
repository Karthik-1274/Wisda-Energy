<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Comments extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Comment_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
    }
    
    /**
     * List all comments
     */
    public function index() {
        $filters = array();
        if ($this->input->get('status')) {
            $filters['status'] = $this->input->get('status');
        }
        
        $per_page = 20;
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        $data = array(
            'page_title' => 'Comments',
            'comments' => $this->Comment_model->get_all($per_page, $offset, $filters),
            'total_comments' => $this->Comment_model->count_all($filters),
            'pending_count' => $this->Comment_model->count_pending(),
            'per_page' => $per_page,
            'current_page' => $page,
            'filters' => $filters
        );
        
        $this->load_admin_view('admin/comments/index', $data);
    }
    
    /**
     * Approve comment
     */
    public function approve($id) {
        $comment = $this->Comment_model->get($id);
        if (!$comment) {
            show_404();
        }
        
        $this->Comment_model->approve($id);
        $this->session->set_flashdata('success', 'Comment approved');
        redirect('admin/comments');
    }
    
    /**
     * Reject comment
     */
    public function reject($id) {
        $comment = $this->Comment_model->get($id);
        if (!$comment) {
            show_404();
        }
        
        $this->Comment_model->reject($id);
        $this->session->set_flashdata('success', 'Comment rejected');
        redirect('admin/comments');
    }
    
    /**
     * Edit comment
     */
    public function edit($id) {
        $comment = $this->Comment_model->get($id);
        if (!$comment) {
            show_404();
        }
        
        $this->form_validation->set_rules('content', 'Content', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[pending,approved,rejected]');
        
        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'page_title' => 'Edit Comment',
                'comment' => $comment
            );
            $this->load_admin_view('admin/comments/edit', $data);
        } else {
            $comment_data = array(
                'content' => $this->input->post('content'),
                'status' => $this->input->post('status')
            );
            
            $this->Comment_model->update($id, $comment_data);
            $this->session->set_flashdata('success', 'Comment updated successfully');
            redirect('admin/comments');
        }
    }
    
    /**
     * Delete comment
     */
    public function delete($id) {
        $comment = $this->Comment_model->get($id);
        if (!$comment) {
            show_404();
        }
        
        $this->Comment_model->delete($id);
        $this->session->set_flashdata('success', 'Comment deleted successfully');
        redirect('admin/comments');
    }
}
