<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    // This model uses the letters table primarily for generating data
    protected $table = 'letters';

    /**
     * Generate data for reports based on user filters
     */
    public function generateFilteredReport($date_from = null, $date_to = null, $type = null)
    {
        $builder = $this->db->table('letters');
        
        // Select specific columns for the report
        $builder->select('letters.id, subject, sender_receiver, date_time, letter_type, payment_status, payments.amount');
        
        // Join with payments to show financial status in the report
        $builder->join('payments', 'payments.letter_id = letters.id', 'left');

        // Apply Date Filters
        if (!empty($date_from) && !empty($date_to)) {
            $builder->where('date_time >=', $date_from);
            $builder->where('date_time <=', $date_to);
        }

        // Apply Type Filter (Incoming/Outgoing)
        if (!empty($type)) {
            $builder->where('letter_type', $type);
        }

        return $builder->get()->getResultArray();
    }
}