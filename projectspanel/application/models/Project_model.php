<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model {

    protected $table = 'projects';

    public function get_all() {
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }

    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_filtered($status = '', $category = '', $search = '') {
        if ($status)   $this->db->where('status', $status);
        if ($category) $this->db->where('category', $category);
        if ($search)   $this->db->like('title', $search);
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }

    public function get_categories() {
        return $this->db->query('SELECT DISTINCT category FROM projects')->result();
    }

    public function get_stats() {
        $stats = [];
        $stats['total']     = $this->db->count_all($this->table);
        $stats['active']    = $this->db->where('status','active')->from($this->table)->count_all_results();
        $stats['draft']     = $this->db->where('status','draft')->from($this->table)->count_all_results();
        $stats['completed'] = $this->db->where('status','completed')->from($this->table)->count_all_results();
        return $stats;
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->delete($this->table, ['id' => $id]);
    }
}
