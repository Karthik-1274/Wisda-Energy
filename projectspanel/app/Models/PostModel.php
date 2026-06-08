<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'title', 'slug', 'content', 'excerpt', 'status', 'author_id',
        'featured_image', 'meta_title', 'meta_description', 'meta_keywords',
        'canonical_tag', 'custom_tags', 'custom_script', 'published_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get post by slug
     */
    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Get all posts with filters
     */
    public function getAll($limit = null, $offset = null, $filters = [])
    {
        $builder = $this->builder();

        if (isset($filters['status'])) {
            $builder->where('status', $filters['status']);
        }
        if (isset($filters['author_id'])) {
            $builder->where('author_id', $filters['author_id']);
        }
        if (isset($filters['search'])) {
            $builder->like('title', $filters['search']);
            $builder->orLike('content', $filters['search']);
        }

        $builder->orderBy('created_at', 'DESC');

        if ($limit) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResult();
    }

    /**
     * Get recent posts
     */
    public function getRecent($limit = 10)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Count posts by status
     */
    public function countByStatus($status)
    {
        return $this->where('status', $status)->countAllResults();
    }

    /**
     * Create post with custom fields
     */
    public function createPost($data)
    {
        $customFields = $data['custom_fields'] ?? null;
        unset($data['custom_fields']);

        if (!isset($data['slug']) || empty($data['slug'])) {
            $data['slug'] = url_title($data['title'], '-', true);
        }

        if (isset($data['status']) && $data['status'] == 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $postId = $this->insert($data);

        if ($customFields && $postId) {
            $this->saveCustomFields($postId, $customFields);
        }

        return $postId;
    }

    /**
     * Update post with custom fields
     */
    public function updatePost($id, $data)
    {
        $customFields = $data['custom_fields'] ?? null;
        unset($data['custom_fields']);

        if (isset($data['title']) && (!isset($data['slug']) || empty($data['slug']))) {
            $data['slug'] = url_title($data['title'], '-', true);
        }

        if (isset($data['status']) && $data['status'] == 'published' && empty($data['published_at'])) {
            $post = $this->find($id);
            if ($post && $post->status != 'published') {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        }

        $this->update($id, $data);

        if ($customFields !== null) {
            $this->saveCustomFields($id, $customFields);
        }

        return true;
    }

    /**
     * Get custom fields for post
     */
    public function getCustomFields($postId)
    {
        $db = \Config\Database::connect();
        $fields = $db->table('custom_fields')
                     ->where('post_id', $postId)
                     ->get()
                     ->getResult();

        $result = [];
        foreach ($fields as $field) {
            $result[$field->field_key] = $field->field_value;
        }
        return $result;
    }

    /**
     * Save custom fields for post
     */
    private function saveCustomFields($postId, $customFields)
    {
        $db = \Config\Database::connect();
        $db->table('custom_fields')->where('post_id', $postId)->delete();

        if (!empty($customFields)) {
            if (isset($customFields['key']) && isset($customFields['value'])) {
                $keys = $customFields['key'];
                $values = $customFields['value'];
                if (is_array($keys) && is_array($values)) {
                    foreach ($keys as $index => $key) {
                        $value = $values[$index] ?? '';
                        if (!empty($key) && !empty($value)) {
                            $db->table('custom_fields')->insert([
                                'post_id' => $postId,
                                'field_key' => $key,
                                'field_value' => $value
                            ]);
                        }
                    }
                }
            } else {
                foreach ($customFields as $key => $value) {
                    if (!empty($key) && !empty($value)) {
                        $db->table('custom_fields')->insert([
                            'post_id' => $postId,
                            'field_key' => $key,
                            'field_value' => $value
                        ]);
                    }
                }
            }
        }
    }
}
