<?php

namespace App\Controllers;

use App\Models\LetterModel;
use App\Models\DepartmentModel;
use App\Models\ServiceModel;

class Analytics extends BaseController
{
    private $letterModel;
    private $departmentModel;
    private $serviceModel;

    public function __construct()
    {
        $this->letterModel = new LetterModel();
        $this->departmentModel = new DepartmentModel();
        $this->serviceModel = new ServiceModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = [
            'departmentStats' => $this->getDepartmentStatistics(),
            'serviceStats' => $this->getServiceStatistics(),
            'classificationStats' => $this->getClassificationStatistics(),
            'trendsData' => $this->getTrendsData(),
            'serviceDepartmentMatrix' => $this->getServiceDepartmentMatrix(),
            'serviceClassificationData' => $this->getServiceClassificationData()
        ];

        return view('analytics/index', $data);
    }

/**
 * Get department statistics for letters
 */
private function getDepartmentStatistics()
{
    $db = \Config\Database::connect();
    
    // Letters per department
    $query = $db->query("
        SELECT 
            d.name as department_name,
            d.type as department_type,
            COUNT(l.id) as total_letters,
            SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) as incoming_count,
            SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END) as outgoing_count
        FROM departments d
        LEFT JOIN letters l ON l.department = d.name
        GROUP BY d.id, d.name, d.type
        HAVING COUNT(l.id) > 0
        ORDER BY total_letters DESC
    ");

    $results = $query->getResultArray();
    
    // Format for horizontal bar chart (reversed order so highest is at top)
    $chartData = [
        'labels' => [],
        'incoming' => [],
        'outgoing' => [],
        'total' => [],
        'types' => [],
        'incoming_colors' => [], // For zero value handling
        'outgoing_colors' => []   // For zero value handling
    ];

    // Reverse the array so highest values appear at the top of horizontal bar
    $results = array_reverse($results);
    
    foreach ($results as $row) {
        $incoming = (int)$row['incoming_count'];
        $outgoing = (int)$row['outgoing_count'];
        
        $chartData['labels'][] = $row['department_name'];
        $chartData['incoming'][] = $incoming;
        $chartData['outgoing'][] = $outgoing;
        $chartData['total'][] = (int)$row['total_letters'];
        $chartData['types'][$row['department_name']] = $row['department_type'];
        
        // Set colors - use lighter shade if value is 0 to indicate zero but maintain visual presence
        $chartData['incoming_colors'][] = $incoming > 0 ? '#3b82f6' : '#93c5fd'; // Dark blue for >0, light blue for 0
        $chartData['outgoing_colors'][] = $outgoing > 0 ? '#f59e0b' : '#fde68a'; // Dark orange for >0, light orange for 0
    }

    return [
        'details' => $results,
        'chartData' => $chartData
    ];
}
    /**
     * Get service statistics
     */
    private function getServiceStatistics()
    {
        $db = \Config\Database::connect();
        
        // Most acquired services
        $query = $db->query("
            SELECT 
                s.name as service_name,
                COUNT(l.id) as total_requests,
                COUNT(DISTINCT l.department) as departments_using,
                SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) as incoming_count,
                SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END) as outgoing_count
            FROM services s
            LEFT JOIN letters l ON l.service_id = s.id
            GROUP BY s.id, s.name
            HAVING COUNT(l.id) > 0
            ORDER BY total_requests DESC
        ");

        $results = $query->getResultArray();
        
        // Format for pie chart
        $pieData = [
            'labels' => [],
            'data' => []
        ];

        foreach ($results as $row) {
            $pieData['labels'][] = $row['service_name'];
            $pieData['data'][] = (int)$row['total_requests'];
        }

        return [
            'details' => $results,
            'pieData' => $pieData
        ];
    }

    /**
     * Get classification statistics
     */
/**
 * Get classification statistics
 */
private function getClassificationStatistics()
{
    $db = \Config\Database::connect();
    
    // Overall incoming vs outgoing
    $overall = $db->query("
        SELECT 
            letter_type,
            COUNT(*) as count
        FROM letters
        GROUP BY letter_type
    ")->getResultArray();

    $total = array_sum(array_column($overall, 'count'));
    $incoming = 0;
    $outgoing = 0;

    foreach ($overall as $row) {
        if ($row['letter_type'] === 'incoming') {
            $incoming = $row['count'];
        } else {
            $outgoing = $row['count'];
        }
    }

    // Classification by department - FIXED VERSION
    $byDepartment = $db->query("
        SELECT 
            d.name as department_name,
            SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) as incoming_count,
            SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END) as outgoing_count
        FROM departments d
        LEFT JOIN letters l ON l.department = d.name
        GROUP BY d.id, d.name
        HAVING SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) > 0 
            OR SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END) > 0
        ORDER BY (SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) + 
                  SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END)) DESC
    ")->getResultArray();

    return [
        'incoming' => $incoming,
        'outgoing' => $outgoing,
        'total' => $total,
        'incoming_percent' => $total > 0 ? round(($incoming / $total) * 100, 1) : 0,
        'outgoing_percent' => $total > 0 ? round(($outgoing / $total) * 100, 1) : 0,
        'by_department' => $byDepartment
    ];
}

    /**
     * Get trends data over time (last 12 months)
     */
    private function getTrendsData()
    {
        $db = \Config\Database::connect();
        
        // Get last 12 months of data
        $query = $db->query("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                DATE_FORMAT(created_at, '%b %Y') as month_label,
                COUNT(*) as total,
                SUM(CASE WHEN letter_type = 'incoming' THEN 1 ELSE 0 END) as incoming,
                SUM(CASE WHEN letter_type = 'outgoing' THEN 1 ELSE 0 END) as outgoing
            FROM letters
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m'), DATE_FORMAT(created_at, '%b %Y')
            ORDER BY month ASC
        ");

        $results = $query->getResultArray();
        
        $trends = [
            'months' => [],
            'total' => [],
            'incoming' => [],
            'outgoing' => []
        ];

        foreach ($results as $row) {
            $trends['months'][] = $row['month_label'];
            $trends['total'][] = (int)$row['total'];
            $trends['incoming'][] = (int)$row['incoming'];
            $trends['outgoing'][] = (int)$row['outgoing'];
        }

        return $trends;
    }

    /**
     * Get service-department matrix
     */
    private function getServiceDepartmentMatrix()
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                s.name as service_name,
                d.name as department_name,
                COUNT(l.id) as request_count
            FROM services s
            CROSS JOIN departments d
            LEFT JOIN letters l ON l.service_id = s.id AND l.department = d.name
            GROUP BY s.id, s.name, d.id, d.name
            HAVING request_count > 0
            ORDER BY s.name, request_count DESC
        ");

        $results = $query->getResultArray();
        
        // Format for matrix display
        $matrix = [];
        foreach ($results as $row) {
            if (!isset($matrix[$row['service_name']])) {
                $matrix[$row['service_name']] = [];
            }
            $matrix[$row['service_name']][$row['department_name']] = (int)$row['request_count'];
        }

        return $matrix;
    }

    /**
     * Get service requests by classification
     */
/**
 * Get service requests by classification
 */
private function getServiceClassificationData()
{
    $db = \Config\Database::connect();
    
    $query = $db->query("
        SELECT 
            s.name as service_name,
            SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) as incoming_count,
            SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END) as outgoing_count
        FROM services s
        LEFT JOIN letters l ON l.service_id = s.id
        GROUP BY s.id, s.name
        HAVING SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) > 0 
            OR SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END) > 0
        ORDER BY (SUM(CASE WHEN l.letter_type = 'incoming' THEN 1 ELSE 0 END) + 
                  SUM(CASE WHEN l.letter_type = 'outgoing' THEN 1 ELSE 0 END)) DESC
    ");

    return $query->getResultArray();
}

    /**
     * API endpoint for AJAX chart updates
     */
    public function getFilteredData()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $department = $this->request->getGet('department');
        $service = $this->request->getGet('service');

        $db = \Config\Database::connect();
        
        // Build dynamic query based on filters
        $where = [];
        $params = [];

        if (!empty($dateFrom) && !empty($dateTo)) {
            $where[] = "l.created_at BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }

        if (!empty($department) && $department !== 'all') {
            $where[] = "l.department = ?";
            $params[] = $department;
        }

        if (!empty($service) && $service !== 'all') {
            $where[] = "s.name = ?";
            $params[] = $service;
        }

        $whereClause = !empty($where) ? "WHERE " . implode(' AND ', $where) : "";

        // Get filtered department stats
        $deptQuery = $db->query("
            SELECT 
                d.name as department_name,
                COUNT(l.id) as total_letters
            FROM departments d
            LEFT JOIN letters l ON l.department = d.name
            $whereClause
            GROUP BY d.id, d.name
            HAVING COUNT(l.id) > 0
            ORDER BY total_letters DESC
        ", $params);

        // Get filtered service stats
        $serviceQuery = $db->query("
            SELECT 
                s.name as service_name,
                COUNT(l.id) as total_requests
            FROM services s
            LEFT JOIN letters l ON l.service_id = s.id
            $whereClause
            GROUP BY s.id, s.name
            HAVING COUNT(l.id) > 0
            ORDER BY total_requests DESC
        ", $params);

        return $this->response->setJSON([
            'departments' => $deptQuery->getResultArray(),
            'services' => $serviceQuery->getResultArray()
        ]);
    }
}