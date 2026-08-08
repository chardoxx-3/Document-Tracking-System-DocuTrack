<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'letter_id',      // Foreign key to letters table
        'amount', 
        'transaction_id', // Unique generated ID
        'status'          // pending, completed, failed
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
}