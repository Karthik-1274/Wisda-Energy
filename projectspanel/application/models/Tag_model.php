<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tag_model extends CI_Model {
    
    protected $table = 'tags';
    
    /**
     * Get tag by ID
     */
    public function get($id) {
        $tag = $this->db->where('id', $id)->get($this->table)->row();
        if ($tag) {
            $tag->post_count = $this->get_post_count($id);
        }
        return $tag;
    }
    
    /**
     * Get tag by slug
     */
    public function get_by_slug($slug) {
        return $this->db->where('slug', $slug)->get($this->table)->row();
    }
    
    /**
     * Get all tags
     */
    public function get_all() {
        $tags = $this->db->order_by('name', 'ASC')->get($this->table)->result();
        foreach ($tags as $tag) {
            $tag->post_count = $this->get_post_count($tag->id);
        }
        return $tags;
    }
    
    /**
     * Create tag
     */
    public function create($data) {
        if (!isset($data['slug']) || empty($data['slug'])) {
            $data['slug'] = url_title($data['name'], 'dash', TRUE);
        }
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update tag
     */
    public function update($id, $data) {
        if (isset($data['name']) && (!isset($data['slug']) || empty($data['slug']))) {
            $data['slug'] = url_title($data['name'], 'dash', TRUE);
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Delete tag
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Get post count for tag
     */
    public function get_post_count($tag_id) {
        return $this->db->where('tag_id', $tag_id)
                        ->from('post_tags')
                        ->count_all_results();
    }
}
