<?php

namespace App\Controllers;

use App\Models\LetterModel;

class Dashboard extends BaseController
{
// In Dashboard.php controller, update the index() method:

public function index()
{
    if (!session()->get('isLoggedIn')) return redirect()->to('/login');

    $model = new LetterModel();
    
    // Search and Filter Logic
    $search = $this->request->getGet('search');
    $sort = $this->request->getGet('sort'); // sorting option
    $type = $this->request->getGet('type'); // NEW: filter by letter type

    $query = $model;
    
    // Apply search filter
    if ($search) {
        $query = $query->like('subject', $search)->orLike('sender_receiver', $search);
    }
    
    // Apply type filter if specified (not empty and not 'all')
    if ($type && $type !== 'all') {
        $query = $query->where('letter_type', $type);
    }
    
    // Apply sorting - Now prioritizing modified_date when available
    switch ($sort) {
        case 'date_asc':
            // Sort by modified_date if exists, otherwise by original date_time
            $query = $query->orderBy('COALESCE(modified_date, date_time)', 'ASC', false); // false = don't escape
            break;
        case 'name_asc':
            $query = $query->orderBy('subject', 'ASC');
            break;
        case 'name_desc':
            $query = $query->orderBy('subject', 'DESC');
            break;
        case 'date_desc':
        default:
            // Sort by modified_date if exists, otherwise by original date_time
            $query = $query->orderBy('COALESCE(modified_date, date_time)', 'DESC', false); // false = don't escape
            break;
    }

    $data['letters'] = $query->findAll();
    
    // Pass current filters to view
    $data['current_sort'] = $sort ?: 'date_desc';
    $data['current_type'] = $type ?: 'all';
    
    return view('dashboard/index', $data);
}
}