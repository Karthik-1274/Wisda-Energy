<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_model extends CI_Model {
    
    protected $table = '`projects-table`';
    
    /**
     * Get post by ID
     */
    public function get($id) {
        $post = $this->db->where('id', $id)->get($this->table)->row();
        if ($post) {
            $post->custom_fields = $this->get_custom_fields($id);
        }
        return $post;
    }
    
    /**
     * Get post by slug
     */
    public function get_by_slug($slug) {
        return $this->db->where('slug', $slug)->get($this->table)->row();
    }
    
    /**
     * Get all posts
     */
    public function get_all($limit = NULL, $offset = NULL, $filters = array()) {
        if (isset($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        if (isset($filters['author_id'])) {
            $this->db->where('author_id', $filters['author_id']);
        }
        if (isset($filters['search'])) {
            $this->db->like('title', $filters['search']);
            $this->db->or_like('content', $filters['search']);
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }
    
    /**
     * Get recent posts
     */
    public function get_recent($limit = 10) {
        return $this->db->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)
                        ->result();
    }
    
    /**
     * Create post
     */
    public function create($data) {
        // Extract relationship data before insert
        $custom_fields = isset($data['custom_fields']) ? $data['custom_fields'] : NULL;
        
        // Remove relationship data from insert array
        unset($data['custom_fields']);
        
        if (!isset($data['slug']) || empty($data['slug'])) {
            $data['slug'] = url_title($data['title'], 'dash', TRUE);
        }
        if (isset($data['status']) && $data['status'] == 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        $this->db->insert($this->table, $data);
        $post_id = $this->db->insert_id();
        
        // Save custom fields
        if ($custom_fields) {
            $this->save_custom_fields($post_id, $custom_fields);
        }
        
        return $post_id;
    }
    
    /**
     * Update post
     */
    public function update($id, $data) {
        // Extract relationship data before update
        $custom_fields = isset($data['custom_fields']) ? $data['custom_fields'] : NULL;
        
        // Remove relationship data from update array
        unset($data['custom_fields']);
        
        if (isset($data['title']) && (!isset($data['slug']) || empty($data['slug']))) {
            $data['slug'] = url_title($data['title'], 'dash', TRUE);
        }
        if (isset($data['status']) && $data['status'] == 'published' && empty($data['published_at'])) {
            $post = $this->db->where('id', $id)->get($this->table)->row();
            if ($post && $post->status != 'published') {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        }
        
        $this->db->where('id', $id)->update($this->table, $data);
        
        // Save custom fields
        if ($custom_fields !== NULL) {
            $this->save_custom_fields($id, $custom_fields);
        }
        
        return TRUE;
    }
    
    /**
     * Delete post
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Get custom fields for post
     */
    public function get_custom_fields($post_id) {
        $fields = $this->db->where('post_id', $post_id)->get('custom_fields')->result();
        $result = array();
        foreach ($fields as $field) {
            $result[$field->field_key] = $field->field_value;
        }
        return $result;
    }
    
    /**
     * Save custom fields for post
     */
    private function save_custom_fields($post_id, $custom_fields) {
        $this->db->where('post_id', $post_id)->delete('custom_fields');
        if (!empty($custom_fields)) {
            // Handle array format from form: ['key' => ['key1', 'key2'], 'value' => ['value1', 'value2']]
            if (isset($custom_fields['key']) && isset($custom_fields['value'])) {
                $keys = $custom_fields['key'];
                $values = $custom_fields['value'];
                if (is_array($keys) && is_array($values)) {
                    foreach ($keys as $index => $key) {
                        $value = isset($values[$index]) ? $values[$index] : '';
                        if (!empty($key) && !empty($value)) {
                            $this->db->insert('custom_fields', array(
                                'post_id' => $post_id,
                                'field_key' => $key,
                                'field_value' => $value
                            ));
                        }
                    }
                }
            } else {
                // Handle associative array format: ['key1' => 'value1', 'key2' => 'value2']
                foreach ($custom_fields as $key => $value) {
                    if (!empty($key) && !empty($value)) {
                        $this->db->insert('custom_fields', array(
                            'post_id' => $post_id,
                            'field_key' => $key,
                            'field_value' => $value
                        ));
                    }
                }
            }
        }
    }
    
    /**
     * Count all posts
     */
    /**
     * Count posts by status
     */
    public function count_by_status($status) {
        return $this->db->where('status', $status)->count_all_results($this->table);
    }
    
    public function count_all($filters = array()) {
        if (isset($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        return $this->db->count_all_results($this->table);
    }
}
