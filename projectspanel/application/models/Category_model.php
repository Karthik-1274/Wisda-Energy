<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {
    
    protected $table = 'categories';
    
    /**
     * Get category by ID
     */
    public function get($id) {
        $category = $this->db->where('id', $id)->get($this->table)->row();
        if ($category) {
            $category->post_count = $this->get_post_count($id);
        }
        return $category;
    }
    
    /**
     * Get category by slug
     */
    public function get_by_slug($slug) {
        return $this->db->where('slug', $slug)->get($this->table)->row();
    }
    
    /**
     * Get all categories
     */
    public function get_all() {
        $categories = $this->db->order_by('name', 'ASC')->get($this->table)->result();
        foreach ($categories as $category) {
            $category->post_count = $this->get_post_count($category->id);
        }
        return $categories;
    }
    
    /**
     * Create category
     */
    public function create($data) {
        if (!isset($data['slug']) || empty($data['slug'])) {
            $data['slug'] = url_title($data['name'], 'dash', TRUE);
        }
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update category
     */
    public function update($id, $data) {
        if (isset($data['name']) && (!isset($data['slug']) || empty($data['slug']))) {
            $data['slug'] = url_title($data['name'], 'dash', TRUE);
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Delete category
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Get post count for category
     */
    public function get_post_count($category_id) {
        return $this->db->where('category_id', $category_id)
                        ->from('post_categories')
                        ->count_all_results();
    }
    
    /**
     * Count all categories
     */
    public function count_all() {
        return $this->db->count_all_results($this->table);
    }
}
