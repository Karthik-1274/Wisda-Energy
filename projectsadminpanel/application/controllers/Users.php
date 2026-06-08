<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Users extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
        
        // Only admin can access
        if (!$this->admin_auth->has_permission('admin')) {
            show_error('You do not have permission to access this page', 403);
        }
    }
    
    /**
     * List all users
     */
    public function index() {
        $per_page = 20;
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        $data = array(
            'page_title' => 'Users',
            'users' => $this->User_model->get_all($per_page, $offset),
            'total_users' => $this->User_model->count_all(),
            'per_page' => $per_page,
            'current_page' => $page
        );
        
        $this->load_admin_view('admin/users/index', $data);
    }
    
    /**
     * Create user
     */
    public function create() {
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,editor,author]');
        
        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'page_title' => 'Create User',
                'user' => NULL
            );
            $this->load_admin_view('admin/users/form', $data);
        } else {
            $user_data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'role' => $this->input->post('role')
            );
            
            $this->User_model->create($user_data);
            $this->session->set_flashdata('success', 'User created successfully');
            redirect('admin/users');
        }
    }
    
    /**
     * Edit user
     */
    public function edit($id) {
        $user = $this->User_model->get($id);
        if (!$user) {
            show_404();
        }
        
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,editor,author]');
        
        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'page_title' => 'Edit User',
                'user' => $user
            );
            $this->load_admin_view('admin/users/form', $data);
        } else {
            $user_data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'role' => $this->input->post('role')
            );
            
            if ($this->input->post('password')) {
                $user_data['password'] = $this->input->post('password');
            }
            
            $this->User_model->update($id, $user_data);
            $this->session->set_flashdata('success', 'User updated successfully');
            redirect('admin/users');
        }
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        $user = $this->User_model->get($id);
        if (!$user) {
            show_404();
        }
        
        // Prevent deleting yourself
        if ($id == $this->session->userdata('admin_user_id')) {
            $this->session->set_flashdata('error', 'You cannot delete your own account');
            redirect('admin/users');
        }
        
        $this->User_model->delete($id);
        $this->session->set_flashdata('success', 'User deleted successfully');
        redirect('admin/users');
    }
}
