<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    protected $table = 'users';
    
    /**
     * Get user by ID
     */
    public function get($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }
    
    /**
     * Get user by username
     */
    public function get_by_username($username) {
        return $this->db->where('username', $username)->get($this->table)->row();
    }
    
    /**
     * Get user by email
     */
    public function get_by_email($email) {
        return $this->db->where('email', $email)->get($this->table)->row();
    }
    
    /**
     * Get all users
     */
    public function get_all($limit = NULL, $offset = NULL) {
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }
    
    /**
     * Create user
     */
    public function create($data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update user
     */
    public function update($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Count all users
     */
    public function count_all() {
        return $this->db->count_all_results($this->table);
    }
}
