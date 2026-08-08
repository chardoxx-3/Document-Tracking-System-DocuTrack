<?php
// app/Models/ServiceModel.php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['name'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    /**
     * Seed default services if table is empty
     */
    public function seedDefaultServices()
    {
        $defaultServices = [
            // Review & Approval
            'For Review',
            'For Approval',
            'For Signature',
            'For Endorsement',
            'For Compliance',
            'For Action',
            'For Implementation',
            
            // Information & Documentation
            'For Information',
            'For Filing',
            'For Documentation',
            
            // Verification & Processing
            'For Verification',
            'For Confirmation',
            'For Payment Processing',
            'For Budget Allocation',
            
            // Scheduling & Arrangements
            'For Scheduling',
            'For Meeting Arrangement',
            
            // Response & Follow-up
            'For Response / Reply',
            'For Follow-up',
            'For Investigation',
            
            // Records & Certification
            'For Record Update',
            'For Recommendation',
            'For Certification Issuance',
            
            // Permits & Clearances
            'For Permit Processing',
            'For Clearance Processing'
        ];
        
        foreach ($defaultServices as $service) {
            if (!$this->where('name', $service)->first()) {
                $this->insert(['name' => $service]);
            }
        }
    }
}