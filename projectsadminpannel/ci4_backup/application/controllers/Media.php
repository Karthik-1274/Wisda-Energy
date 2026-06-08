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
        
        $config['upload_path'] = $upload_path;
        // Allow all image types - use wildcard for images
        $config['allowed_types'] = '*'; // Allow all file types
        $config['max_size'] = 10240; // 10MB
        $config['encrypt_name'] = TRUE;
        $config['overwrite'] = FALSE;
        $config['file_ext_tolower'] = TRUE;
        
        $this->upload->initialize($config);
        
        // Check file type before upload - allow all image types
        $file = $_FILES['file'] ?? NULL;
        if ($file && isset($file['tmp_name']) && file_exists($file['tmp_name'])) {
            $finfo = @finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime_type = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                
                // Allow all image types (anything starting with image/)
                $is_image = (strpos($mime_type, 'image/') === 0);
                
                // Also allow common document and video types
                $allowed_non_images = array(
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/zip',
                    'video/mp4',
                    'video/quicktime',
                    'video/x-msvideo'
                );
                
                if (!$is_image && !in_array($mime_type, $allowed_non_images)) {
                    echo json_encode(array(
                        'success' => FALSE,
                        'message' => 'File type not allowed. Only images and common document/video types are allowed. Your file type: ' . $mime_type
                    ));
                    exit;
                }
            }
        }
        
        if ($this->upload->do_upload('file')) {
            $upload_data = $this->upload->data();
            
            $media_data = array(
                'filename' => $upload_data['file_name'],
                'original_name' => $upload_data['orig_name'],
                'file_type' => $upload_data['file_type'],
                'file_size' => $upload_data['file_size'],
                'upload_path' => 'uploads/media/' . $upload_data['file_name'],
                'uploaded_by' => $this->session->userdata('admin_user_id')
            );
            
            $media_id = $this->Media_model->create($media_data);
            
            echo json_encode(array(
                'success' => TRUE,
                'message' => 'File uploaded successfully',
                'media_id' => $media_id,
                'file_url' => base_url('uploads/media/' . $upload_data['file_name'])
            ));
        } else {
            $error = $this->upload->display_errors('', '');
            if (empty($error)) {
                $error = 'Unknown upload error. Please check file size and type.';
            }
            echo json_encode(array(
                'success' => FALSE,
                'message' => $error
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
