<?php

namespace App\Models;

use CodeIgniter\Model;

class LetterModel extends Model
{
    protected $table            = 'letters';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
protected $allowedFields = [
    'user_id',
    'subject', 
    'sender_receiver', 
    'date_time',
    'modified_date',
    'purpose', 
    'letter_type', 
    'department', 
    'service_id',
    'image_path',
    'mega_path',        // Changed from 'drive_id'
    'status',
    'is_reserved', 
    'remarks', 
    'payment_status',
    'online_edit'
];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}