<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('Admin_auth');
        if (!$this->admin_auth->is_logged_in()) {
            redirect('auth/login');
        }
        $this->load->model('Project_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index() {
        $status   = $this->input->get('status');
        $category = $this->input->get('category');
        $search   = $this->input->get('search');

        $data['page_title']  = 'Projects';
        $data['projects']    = $this->Project_model->get_filtered($status, $category, $search);
        $data['categories']  = $this->Project_model->get_categories();
        $data['stats']       = $this->Project_model->get_stats();
        $data['filters']     = ['status' => $status, 'category' => $category, 'search' => $search];

        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/projects/index', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function create() {
        $data['page_title'] = 'New Project';
        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/projects/create', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function save() {
        $image = '';
        if (!empty($_FILES['image']['name'])) {
            $this->load->library('upload');
            $config['upload_path']   = './uploads/projects/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;
            $this->upload->initialize($config);
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
            }
        }

        $this->Project_model->insert([
            'title'            => $this->input->post('title'),
            'category'         => $this->input->post('category'),
            'description'      => $this->input->post('description'),
            'image'            => $image,
            'image_url'        => $this->input->post('image_url'),
            'client_name'      => $this->input->post('client_name'),
            'project_url'      => $this->input->post('project_url'),
            'tags'             => $this->input->post('tags'),
            'meta_title'       => $this->input->post('meta_title'),
            'meta_description' => $this->input->post('meta_description'),
            'meta_keywords'    => $this->input->post('meta_keywords'),
            'canonical_url'    => $this->input->post('canonical_url'),
            'custom_script'    => $this->input->post('custom_script'),
            'status'           => $this->input->post('status'),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        $this->session->set_flashdata('success', 'Project created successfully!');
        redirect('admin/projects');
    }

    public function edit($id) {
        $data['page_title'] = 'Edit Project';
        $data['project']    = $this->Project_model->get($id);
        if (!$data['project']) show_404();

        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/projects/edit', $data);
        $this->load->view('admin/layouts/footer');
    }

    public function update($id) {
        $existing = $this->Project_model->get($id);
        $image    = $existing->image;

        if (!empty($_FILES['image']['name'])) {
            $this->load->library('upload');
            $config['upload_path']   = './uploads/projects/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;
            $this->upload->initialize($config);
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
            }
        }

        $this->Project_model->update($id, [
            'title'            => $this->input->post('title'),
            'category'         => $this->input->post('category'),
            'description'      => $this->input->post('description'),
            'image'            => $image,
            'image_url'        => $this->input->post('image_url'),
            'client_name'      => $this->input->post('client_name'),
            'project_url'      => $this->input->post('project_url'),
            'tags'             => $this->input->post('tags'),
            'meta_title'       => $this->input->post('meta_title'),
            'meta_description' => $this->input->post('meta_description'),
            'meta_keywords'    => $this->input->post('meta_keywords'),
            'canonical_url'    => $this->input->post('canonical_url'),
            'custom_script'    => $this->input->post('custom_script'),
            'status'           => $this->input->post('status'),
        ]);

        $this->session->set_flashdata('success', 'Project updated successfully!');
        redirect('admin/projects');
    }

    public function delete($id) {
        $this->Project_model->delete($id);
        $this->session->set_flashdata('success', 'Project deleted.');
        redirect('admin/projects');
    }
}
