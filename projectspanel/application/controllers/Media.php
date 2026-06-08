<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!class_exists('Admin', FALSE)) {
    require_once(APPPATH . 'controllers/Admin.php');
}

class Media extends Admin {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Media_model');
        $this->load->helper('url');
        $this->load->library('upload');
    }
    
    /**
     * List all media
     */
    public function index() {
        $filters = array();
        if ($this->input->get('file_type')) {
            $filters['file_type'] = $this->input->get('file_type');
        }
        
        $per_page = 24;
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        $data = array(
            'page_title' => 'Media Library',
            'media' => $this->Media_model->get_all($per_page, $offset, $filters),
            'per_page' => $per_page,
            'current_page' => $page,
            'filters' => $filters
        );
        
        $this->load_admin_view('admin/media/index', $data);
    }
    
    /**
     * Upload media
     */
    public function upload() {
        // Set JSON header first to prevent HTML output
        header('Content-Type: application/json');
        
        // Disable CSRF for this endpoint (handled in config)
        $upload_path = FCPATH . 'uploads/media/';
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_path)) {
            if (!@mkdir($upload_path, 0777, TRUE)) {
                echo json_encode(array(
                    'success' => FALSE,
                    'message' => 'Failed to create upload directory: ' . $upload_path
                ));
                exit;
            }
            // Set permissions after creation
            @chmod($upload_path, 0777);
        }
        
        // Ensure directory is writable - test by actually writing a file
        $test_file = $upload_path . '.write_test_' . time();
        $can_write = @file_put_contents($test_file, 'test');
        if ($can_write === FALSE) {
            // Try to fix permissions
            @chmod($upload_path, 0777);
            $parent_dir = dirname($upload_path);
            if (is_dir($parent_dir)) {
                @chmod($parent_dir, 0777);
            }
            // Test again
            $can_write = @file_put_contents($test_file, 'test');
            if ($can_write === FALSE) {
                echo json_encode(array(
                    'success' => FALSE,
                    'message' => 'Cannot write to upload directory. Please ensure the directory ' . $upload_path . ' has write permissions (chmod 777).'
                ));
                exit;
            }
        }
        // Clean up test file
        @unlink($test_file);
        
        // Manual file upload to bypass CodeIgniter's file type restrictions
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(array(
                'success' => FALSE,
                'message' => 'No file uploaded or upload error occurred.'
            ));
            exit;
        }
        
        $file = $_FILES['file'];
        
        // Check file size (10MB = 10485760 bytes)
        $max_size = 10240 * 1024; // 10MB in bytes
        if ($file['size'] > $max_size) {
            echo json_encode(array(
                'success' => FALSE,
                'message' => 'File size exceeds maximum allowed size of 10MB.'
            ));
            exit;
        }
        
        // Generate encrypted filename
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $encrypted_name = md5(uniqid(rand(), TRUE)) . '.' . $file_ext;
        $destination = $upload_path . $encrypted_name;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Get file info
            $file_type = $file['type'];
            if (empty($file_type)) {
                // Try to detect MIME type
                if (function_exists('mime_content_type')) {
                    $file_type = mime_content_type($destination);
                } elseif (function_exists('finfo_open')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $file_type = finfo_file($finfo, $destination);
                    finfo_close($finfo);
                } else {
                    $file_type = 'application/octet-stream';
                }
            }
            
            $media_data = array(
                'filename' => $encrypted_name,
                'original_name' => $file['name'],
                'file_type' => $file_type,
                'file_size' => $file['size'],
                'upload_path' => 'uploads/media/' . $encrypted_name,
                'uploaded_by' => $this->session->userdata('admin_user_id')
            );
            
            $media_id = $this->Media_model->create($media_data);
            
            echo json_encode(array(
                'success' => TRUE,
                'message' => 'File uploaded successfully',
                'media_id' => $media_id,
                'file_url' => base_url('uploads/media/' . $encrypted_name)
            ));
        } else {
            echo json_encode(array(
                'success' => FALSE,
                'message' => 'Failed to move uploaded file. Please check directory permissions.'
            ));
        }
        exit;
    }
    
    /**
     * Delete media
     */
    public function delete($id) {
        $media = $this->Media_model->get($id);
        if (!$media) {
            show_404();
        }
        
        $this->Media_model->delete($id);
        $this->session->set_flashdata('success', 'Media deleted successfully');
        redirect('admin/media');
    }
    
    /**
     * Get media list (AJAX)
     */
    public function get_media() {
        // Set JSON header first to prevent HTML output
        header('Content-Type: application/json');
        
        $media = $this->Media_model->get_all(100, 0, array());
        $response = array();
        
        foreach ($media as $item) {
            $response[] = array(
                'id' => $item->id,
                'filename' => $item->filename,
                'original_name' => $item->original_name,
                'file_type' => $item->file_type,
                'file_size' => $item->file_size,
                'url' => base_url($item->upload_path),
                'is_image' => strpos($item->file_type, 'image') !== FALSE
            );
        }
        
        echo json_encode($response);
        exit;
    }
}