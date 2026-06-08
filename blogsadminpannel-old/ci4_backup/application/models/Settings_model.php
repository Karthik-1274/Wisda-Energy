<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {
    
    protected $table = 'settings';
    
    /**
     * Get setting by key
     */
    public function get($key) {
        $setting = $this->db->where('setting_key', $key)->get($this->table)->row();
        return $setting ? $setting->setting_value : NULL;
    }
    
    /**
     * Get all settings
     */
    public function get_all() {
        $settings = $this->db->get($this->table)->result();
        $result = array();
        foreach ($settings as $setting) {
            $result[$setting->setting_key] = $setting->setting_value;
        }
        return $result;
    }
    
    /**
     * Set setting
     */
    public function set($key, $value) {
        $existing = $this->db->where('setting_key', $key)->get($this->table)->row();
        if ($existing) {
            return $this->db->where('setting_key', $key)->update($this->table, array('setting_value' => $value));
        } else {
            return $this->db->insert($this->table, array('setting_key' => $key, 'setting_value' => $value));
        }
    }
    
    /**
     * Set multiple settings
     */
    public function set_multiple($settings) {
        foreach ($settings as $key => $value) {
            $this->set($key, $value);
        }
        return TRUE;
    }
}
