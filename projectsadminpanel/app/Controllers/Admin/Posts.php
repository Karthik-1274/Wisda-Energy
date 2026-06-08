<?php

namespace App\Controllers\Admin;

use App\Models\PostModel;

class Posts extends Admin
{
    protected $postModel;

    public function __construct()
    {
        parent::__construct();
        $this->postModel = new PostModel();
    }

    /**
     * List all posts
     */
    public function index()
    {
        $filters = [];
        if ($this->request->getGet('status')) {
            $filters['status'] = $this->request->getGet('status');
        }
        if ($this->request->getGet('search')) {
            $filters['search'] = $this->request->getGet('search');
        }

        $perPage = 20;
        $page = $this->request->getGet('page') ?: 1;
        $offset = ($page - 1) * $perPage;

        $data = [
            'page_title' => 'Posts',
            'posts' => $this->postModel->getAll($perPage, $offset, $filters),
            'total_posts' => $this->postModel->countAllResults(),
            'per_page' => $perPage,
            'current_page' => $page,
            'filters' => $filters
        ];

        return $this->loadAdminView('admin/posts/index', $data);
    }

    /**
     * Create new post
     */
    public function create()
    {
        if ($this->request->getMethod() === 'post') {
            $rules = [
                'title' => 'required|trim',
                'content' => 'required',
                'status' => 'required|in_list[draft,published,archived]',
            ];

            if (!$this->validate($rules)) {
                $data = [
                    'page_title' => 'Create Post',
                    'post' => null,
                    'validation' => $this->validator
                ];
                return $this->loadAdminView('admin/posts/create', $data);
            }

            // Get custom_script without XSS filtering to allow script tags
            $customScript = $this->request->getPost('custom_script');

            $postData = [
                'title' => $this->request->getPost('title'),
                'content' => $this->request->getPost('content'),
                'excerpt' => $this->request->getPost('excerpt'),
                'status' => $this->request->getPost('status'),
                'author_id' => session()->get('admin_user_id'),
                'featured_image' => $this->request->getPost('featured_image'),
                'meta_title' => $this->request->getPost('meta_title'),
                'meta_description' => $this->request->getPost('meta_description'),
                'meta_keywords' => $this->request->getPost('meta_keywords'),
                'canonical_tag' => $this->request->getPost('canonical_tag'),
                'custom_tags' => $this->request->getPost('custom_tags'),
                'custom_script' => $customScript
            ];

            if ($this->request->getPost('custom_fields')) {
                $postData['custom_fields'] = $this->request->getPost('custom_fields');
            }

            $postId = $this->postModel->createPost($postData);
            session()->setFlashdata('success', 'Post created successfully');
            return redirect()->to('/admin/posts/edit/' . $postId);
        }

        $data = [
            'page_title' => 'Create Post',
            'post' => null
        ];
        return $this->loadAdminView('admin/posts/create', $data);
    }

    /**
     * Edit post
     */
    public function edit($id)
    {
        $post = $this->postModel->find($id);
        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'title' => 'required|trim',
                'content' => 'required',
                'status' => 'required|in_list[draft,published,archived]',
            ];

            if (!$this->validate($rules)) {
                $data = [
                    'page_title' => 'Edit Post',
                    'post' => $post,
                    'validation' => $this->validator
                ];
                return $this->loadAdminView('admin/posts/edit', $data);
            }

            // Get custom_script without XSS filtering to allow script tags
            $customScript = $this->request->getPost('custom_script');

            $postData = [
                'title' => $this->request->getPost('title'),
                'content' => $this->request->getPost('content'),
                'excerpt' => $this->request->getPost('excerpt'),
                'status' => $this->request->getPost('status'),
                'featured_image' => $this->request->getPost('featured_image'),
                'meta_title' => $this->request->getPost('meta_title'),
                'meta_description' => $this->request->getPost('meta_description'),
                'meta_keywords' => $this->request->getPost('meta_keywords'),
                'canonical_tag' => $this->request->getPost('canonical_tag'),
                'custom_tags' => $this->request->getPost('custom_tags'),
                'custom_script' => $customScript
            ];

            if ($this->request->getPost('custom_fields')) {
                $postData['custom_fields'] = $this->request->getPost('custom_fields');
            }

            $this->postModel->updatePost($id, $postData);
            session()->setFlashdata('success', 'Post updated successfully');
            return redirect()->to('/admin/posts');
        }

        $data = [
            'page_title' => 'Edit Post',
            'post' => $post
        ];
        return $this->loadAdminView('admin/posts/edit', $data);
    }

    /**
     * Delete post
     */
    public function delete($id)
    {
        $post = $this->postModel->find($id);
        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->postModel->delete($id);
        session()->setFlashdata('success', 'Post deleted successfully');
        return redirect()->to('/admin/posts');
    }
}
