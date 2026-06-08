<?php

namespace App\Controllers\Admin;

use App\Models\MediaModel;

class Media extends Admin
{
    protected $mediaModel;

    public function __construct()
    {
        parent::__construct();
        $this->mediaModel = new MediaModel();
    }

    /**
     * List all media
     */
    public function index()
    {
        $filters = [];
        if ($this->request->getGet('file_type')) {
            $filters['file_type'] = $this->request->getGet('file_type');
        }

        $perPage = 24;
        $page = $this->request->getGet('page') ?: 1;
        $offset = ($page - 1) * $perPage;

        $data = [
            'page_title' => 'Media Library',
            'media' => $this->mediaModel->getAll($perPage, $offset, $filters),
            'per_page' => $perPage,
            'current_page' => $page,
            'filters' => $filters
        ];

        return $this->loadAdminView('admin/media/index', $data);
    }

    /**
     * Upload media
     */
    public function upload()
    {
        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No file uploaded or file is invalid.'
            ]);
        }

        $uploadPath = WRITEPATH . 'uploads/media/';

        // Create directory if it doesn't exist
        if (!is_dir($uploadPath)) {
            if (!@mkdir($uploadPath, 0777, true)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create upload directory: ' . $uploadPath
                ]);
            }
            @chmod($uploadPath, 0777);
        }

        // Check MIME type - allow all images
        $mimeType = $file->getClientMimeType();
        $isImage = (strpos($mimeType, 'image/') === 0);

        $allowedNonImages = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'video/mp4',
            'video/quicktime',
            'video/x-msvideo'
        ];

        if (!$isImage && !in_array($mimeType, $allowedNonImages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File type not allowed. Only images and common document/video types are allowed. Your file type: ' . $mimeType
            ]);
        }

        // Move file
        if ($file->hasMoved()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File has already been moved.'
            ]);
        }

        $newName = $file->getRandomName();
        if (!$file->move($uploadPath, $newName)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to move uploaded file.'
            ]);
        }

        // Save to database
        $mediaData = [
            'filename' => $newName,
            'original_name' => $file->getClientName(),
            'file_type' => $mimeType,
            'file_size' => $file->getSize(),
            'upload_path' => 'writable/uploads/media/' . $newName,
            'uploaded_by' => session()->get('admin_user_id')
        ];

        $mediaId = $this->mediaModel->insert($mediaData);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'File uploaded successfully',
            'media_id' => $mediaId,
            'file_url' => base_url('writable/uploads/media/' . $newName)
        ]);
    }

    /**
     * Delete media
     */
    public function delete($id)
    {
        $media = $this->mediaModel->find($id);
        if (!$media) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Delete file
        $filePath = WRITEPATH . 'uploads/media/' . $media->filename;
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        $this->mediaModel->delete($id);
        session()->setFlashdata('success', 'Media deleted successfully');
        return redirect()->to('/admin/media');
    }

    /**
     * Get media list (AJAX)
     */
    public function get_media()
    {
        $media = $this->mediaModel->getAll(100, 0, []);
        $response = [];

        foreach ($media as $item) {
            $response[] = [
                'id' => $item->id,
                'filename' => $item->filename,
                'original_name' => $item->original_name,
                'file_type' => $item->file_type,
                'file_size' => $item->file_size,
                'url' => base_url($item->upload_path),
                'is_image' => strpos($item->file_type, 'image') !== false
            ];
        }

        return $this->response->setJSON($response);
    }
}
