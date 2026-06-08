<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics_model extends CI_Model {
    
    /**
     * Get posts by status
     */
    public function get_posts_by_status() {
        return $this->db->select('status, COUNT(*) as count')
                        ->from('posts')
                        ->group_by('status')
                        ->get()
                        ->result();
    }
    
    /**
     * Get posts by month
     */
    public function get_posts_by_month($limit = 12) {
        return $this->db->select('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                        ->from('posts')
                        ->group_by('month')
                        ->order_by('month', 'DESC')
                        ->limit($limit)
                        ->get()
                        ->result();
    }
    
    /**
     * Get comments by status
     */
    public function get_comments_by_status() {
        return $this->db->select('status, COUNT(*) as count')
                        ->from('comments')
                        ->group_by('status')
                        ->get()
                        ->result();
    }
    
    /**
     * Get top categories
     */
    public function get_top_categories($limit = 10) {
        return $this->db->select('categories.name, COUNT(post_categories.post_id) as count')
                        ->from('categories')
                        ->join('post_categories', 'categories.id = post_categories.category_id')
                        ->group_by('categories.id')
                        ->order_by('count', 'DESC')
                        ->limit($limit)
                        ->get()
                        ->result();
    }
}
