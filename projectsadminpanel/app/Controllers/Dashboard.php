<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Controllers\Admin\Admin;
use App\Models\PostModel;
use App\Models\MediaModel;

class Dashboard extends Admin
{
    protected $postModel;
    protected $mediaModel;

    public function __construct()
    {
        parent::__construct();
        $this->postModel = new PostModel();
        $this->mediaModel = new MediaModel();
    }

    /**
     * Dashboard index
     */
    public function index()
    {
        // Get post statistics
        $totalPosts = $this->postModel->countAllResults();
        $publishedPosts = $this->postModel->countByStatus('published');
        $draftPosts = $this->postModel->countByStatus('draft');

        // Get media statistics
        $totalMedia = $this->mediaModel->countAllResults();

        $data = [
            'page_title' => 'Dashboard',
            'total_posts' => $totalPosts,
            'published_posts' => $publishedPosts,
            'draft_posts' => $draftPosts,
            'total_media' => $totalMedia,
            'recent_posts' => $this->postModel->getRecent(5)
        ];

        return $this->loadAdminView('admin/dashboard/index', $data);
    }
}
