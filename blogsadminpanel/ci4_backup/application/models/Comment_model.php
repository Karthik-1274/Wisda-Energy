<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comment_model extends CI_Model {
    
    protected $table = 'comments';
    
    /**
     * Get comment by ID
     */
    public function get($id) {
        $comment = $this->db->where('id', $id)->get($this->table)->row();
        if ($comment) {
            $comment->post = $this->get_post($comment->post_id);
        }
        return $comment;
    }
    
    /**
     * Get all comments
     */
    public function get_all($limit = NULL, $offset = NULL, $filters = array()) {
        if (isset($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        if (isset($filters['post_id'])) {
            $this->db->where('post_id', $filters['post_id']);
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $comments = $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
        foreach ($comments as $comment) {
            $comment->post = $this->get_post($comment->post_id);
        }
        return $comments;
    }
    
    /**
     * Get recent comments
     */
    public function get_recent($limit = 10) {
        $comments = $this->db->order_by('created_at', 'DESC')
                             ->limit($limit)
                             ->get($this->table)
                             ->result();
        foreach ($comments as $comment) {
            $comment->post = $this->get_post($comment->post_id);
        }
        return $comments;
    }
    
    /**
     * Create comment
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update comment
     */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Delete comment
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Approve comment
     */
    public function approve($id) {
        return $this->db->where('id', $id)->update($this->table, array('status' => 'approved'));
    }
    
    /**
     * Reject comment
     */
    public function reject($id) {
        return $this->db->where('id', $id)->update($this->table, array('status' => 'rejected'));
    }
    
    /**
     * Get post for comment
     */
    private function get_post($post_id) {
        return $this->db->select('id, title, slug')->where('id', $post_id)->get('posts')->row();
    }
    
    /**
     * Count all comments
     */
    public function count_all($filters = array()) {
        if (isset($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        return $this->db->count_all_results($this->table);
    }
    
    /**
     * Count pending comments
     */
    public function count_pending() {
        return $this->db->where('status', 'pending')->count_all_results($this->table);
    }
}
