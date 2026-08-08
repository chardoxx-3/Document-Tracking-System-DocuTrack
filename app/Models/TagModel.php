<?php

namespace App\Models;

use CodeIgniter\Model;

class TagModel extends Model
{
    protected $table = 'tags';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['name'];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Find or create a tag by name
     */
    public function findOrCreate($tagName)
    {
        $tag = $this->where('name', $tagName)->first();
        
        if (!$tag) {
            $this->insert(['name' => $tagName]);
            $tag = $this->find($this->getInsertID());
        }
        
        return $tag;
    }

    /**
     * Get popular tags with usage count
     */
    public function getPopularTags($limit = 20)
    {
        return $this->db->table('tags')
            ->select('tags.*, COUNT(letter_tags.letter_id) as usage_count')
            ->join('letter_tags', 'letter_tags.tag_id = tags.id', 'left')
            ->groupBy('tags.id')
            ->orderBy('usage_count', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}