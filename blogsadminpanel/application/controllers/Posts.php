<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Posts extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
    }
    
    /**
     * List all posts
     */
    public function index() {
        $filters = array();
        if ($this->input->get('status')) {
            $filters['status'] = $this->input->get('status');
        }
        if ($this->input->get('search')) {
            $filters['search'] = $this->input->get('search');
        }
        
        $per_page = 20;
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        $data = array(
            'page_title'   => 'Posts',
            'posts'        => $this->Post_model->get_all($per_page, $offset, $filters),
            'total_posts'  => $this->Post_model->count_all($filters),
            'per_page'     => $per_page,
            'current_page' => $page,
            'filters'      => $filters
        );
        
        $this->load_admin_view('admin/posts/index', $data);
    }
    
    /**
     * Create new post
     */
    public function create() {
        $this->form_validation->set_rules('title',   'Title',   'required|trim');
        $this->form_validation->set_rules('slug',    'Slug',    'required|trim');
        $this->form_validation->set_rules('content', 'Content', 'required');
        $this->form_validation->set_rules('status',  'Status',  'required|in_list[draft,published,archived]');
        
        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'page_title' => 'Create Post',
                'post'       => NULL
            );
            $this->load_admin_view('admin/posts/create', $data);
        } else {
            // Get custom_script without XSS filtering to preserve script/style tags
            $custom_script = $this->input->post('custom_script', FALSE);

            // seo_score is written by the JS analyzer into a hidden field
            $seo_score = (int) $this->input->post('seo_score');
            
            $post_data = array(
                'title'            => $this->input->post('title'),
                'slug'             => $this->input->post('slug'),
                'focus_keyphrase'  => $this->input->post('focus_keyphrase'),
                'content'          => $this->input->post('content'),
                'excerpt'          => $this->input->post('excerpt'),
                'status'           => $this->input->post('status'),
                'author_id'        => $this->session->userdata('admin_user_id'),
                'featured_image'   => $this->input->post('featured_image'),
                'meta_title'       => $this->input->post('meta_title'),
                'meta_description' => $this->input->post('meta_description'),
                'canonical_tag'    => $this->input->post('canonical_tag'),
                'custom_tags'      => $this->input->post('custom_tags'),
                'custom_script'    => $custom_script,
                'seo_score'        => $seo_score
            );
            
            $post_id = $this->Post_model->create($post_data);
            $this->session->set_flashdata('success', 'Post created successfully');
            redirect('admin/posts/edit/' . $post_id);
        }
    }
    
    /**
     * Edit post
     */
    public function edit($id) {
        $post = $this->Post_model->get($id);
        if (!$post) {
            show_404();
        }
        
        $this->form_validation->set_rules('title',   'Title',   'required|trim');
        $this->form_validation->set_rules('slug',    'Slug',    'required|trim');
        $this->form_validation->set_rules('content', 'Content', 'required');
        $this->form_validation->set_rules('status',  'Status',  'required|in_list[draft,published,archived]');
        
        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'page_title' => 'Edit Post',
                'post'       => $post
            );
            $this->load_admin_view('admin/posts/edit', $data);
        } else {
            // Get custom_script without XSS filtering to preserve script/style tags
            $custom_script = $this->input->post('custom_script', FALSE);

            // seo_score is written by the JS analyzer into a hidden field
            $seo_score = (int) $this->input->post('seo_score');
            
            $post_data = array(
                'title'            => $this->input->post('title'),
                'slug'             => $this->input->post('slug'),
                'focus_keyphrase'  => $this->input->post('focus_keyphrase'),
                'content'          => $this->input->post('content'),
                'excerpt'          => $this->input->post('excerpt'),
                'status'           => $this->input->post('status'),
                'featured_image'   => $this->input->post('featured_image'),
                'meta_title'       => $this->input->post('meta_title'),
                'meta_description' => $this->input->post('meta_description'),
                'canonical_tag'    => $this->input->post('canonical_tag'),
                'custom_tags'      => $this->input->post('custom_tags'),
                'custom_script'    => $custom_script,
                'seo_score'        => $seo_score
            );
            
            $this->Post_model->update($id, $post_data);
            $this->session->set_flashdata('success', 'Post updated successfully');
            redirect('admin/posts');
        }
    }
    
    /**
     * Delete post
     */
    public function delete($id) {
        $post = $this->Post_model->get($id);
        if (!$post) {
            show_404();
        }
        
        $this->Post_model->delete($id);
        $this->session->set_flashdata('success', 'Post deleted successfully');
        redirect('admin/posts');
    }
}