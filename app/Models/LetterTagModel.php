<?php

namespace App\Models;

use CodeIgniter\Model;

class LetterTagModel extends Model
{
    protected $table = 'letter_tags';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['letter_id', 'tag_id'];

    // Disable timestamps since we don't need updated_at and created_at isn't in allowedFields
    protected $useTimestamps = false;
    // OR if you want to keep timestamps, add created_at to allowedFields:
    // protected $allowedFields = ['letter_id', 'tag_id', 'created_at'];
    // protected $useTimestamps = true;
    // protected $createdField = 'created_at';
    // protected $updatedField = null;

    /**
     * Get tags for a specific letter
     */
    public function getTagsForLetter($letterId)
    {
        return $this->db->table('tags')
            ->select('tags.id, tags.name')
            ->join('letter_tags', 'letter_tags.tag_id = tags.id')
            ->where('letter_tags.letter_id', $letterId)
            ->orderBy('tags.name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Update tags for a letter (replace existing tags)
     */
    public function updateLetterTags($letterId, $tagIds)
    {
        // Delete existing tags
        $this->where('letter_id', $letterId)->delete();
        
        // Insert new tags
        if (!empty($tagIds)) {
            $data = [];
            foreach ($tagIds as $tagId) {
                $data[] = [
                    'letter_id' => $letterId,
                    'tag_id' => $tagId
                ];
            }
            return $this->insertBatch($data);
        }
        
        return true;
    }
}