<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Dashboard extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->model('Media_model');
    }
    
    /**
     * Dashboard index
     */
    public function index() {
        // Get post statistics
        $total_posts = $this->Post_model->count_all();
        $published_posts = $this->Post_model->count_by_status('published');
        $draft_posts = $this->Post_model->count_by_status('draft');
        
        // Get media statistics
        $total_media = $this->db->count_all('media');
        
        $data = array(
            'page_title' => 'Dashboard',
            'total_posts' => $total_posts,
            'published_posts' => $published_posts,
            'draft_posts' => $draft_posts,
            'total_media' => $total_media,
            'recent_posts' => $this->Post_model->get_recent(5)
        );
        
        $this->load_admin_view('admin/dashboard/index', $data);
    }
}
