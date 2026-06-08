<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_model extends CI_Model {
    
    protected $table = 'media';
    
    /**
     * Get media by ID
     */
    public function get($id) {
        $media = $this->db->where('id', $id)->get($this->table)->row();
        if ($media) {
            $media->uploader = $this->get_uploader($media->uploaded_by);
        }
        return $media;
    }
    
    /**
     * Get all media
     */
    public function get_all($limit = NULL, $offset = NULL, $filters = array()) {
        if (isset($filters['file_type'])) {
            $this->db->like('file_type', $filters['file_type']);
        }
        if (isset($filters['uploaded_by'])) {
            $this->db->where('uploaded_by', $filters['uploaded_by']);
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }
    
    /**
     * Create media record
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update media record
     */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Delete media record
     */
    public function delete($id) {
        $media = $this->get($id);
        if ($media && file_exists($media->upload_path)) {
            @unlink($media->upload_path);
        }
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Get uploader info
     */
    private function get_uploader($user_id) {
        return $this->db->select('id, username')->where('id', $user_id)->get('users')->row();
    }
}
