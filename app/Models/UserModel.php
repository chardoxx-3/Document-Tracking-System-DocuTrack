<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
// In UserModel.php, update the $allowedFields array:
protected $allowedFields    = [
    'first_name',
    'middle_initial', 
    'last_name',
    'name',
    'position',
    'email',
    'password',
    'role',
    'status',
    'image', // Add this line
    'contact_number' // Add this line
];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
    ];
}