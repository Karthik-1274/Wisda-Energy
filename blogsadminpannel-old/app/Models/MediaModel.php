<?php

namespace App\Models;

use CodeIgniter\Model;

class MediaModel extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'filename', 'original_name', 'file_type', 'file_size',
        'upload_path', 'uploaded_by'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Get all media with filters
     */
    public function getAll($limit = null, $offset = null, $filters = [])
    {
        $builder = $this->builder();

        if (isset($filters['file_type'])) {
            $builder->like('file_type', $filters['file_type']);
        }
        if (isset($filters['uploaded_by'])) {
            $builder->where('uploaded_by', $filters['uploaded_by']);
        }

        $builder->orderBy('created_at', 'DESC');

        if ($limit) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResult();
    }
}
