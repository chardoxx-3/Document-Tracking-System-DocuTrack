<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LetterModel;
use App\Models\ReportModel;

class Admin extends BaseController
{
    public function manageUsers()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('/dashboard');

        $model = new UserModel();
        $data['users'] = $model->findAll();
        return view('admin/manage_users', $data);
    }

    public function approveUser($id)
    {
        $model = new UserModel();
        $model->update($id, ['status' => 'approved']);
        return redirect()->to('/admin/manageUsers');
    }

    public function reports()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('/dashboard');

        $reportModel = new ReportModel();
        
        $date_from = $this->request->getGet('date_from');
        $date_to   = $this->request->getGet('date_to');
        $type      = $this->request->getGet('letter_type');

        // Logic to generate data for the report view
        $data['reports'] = $reportModel->generateFilteredReport($date_from, $date_to, $type);
        $data['filters'] = ['from' => $date_from, 'to' => $date_to, 'type' => $type];

        return view('admin/reports', $data);
    }
}