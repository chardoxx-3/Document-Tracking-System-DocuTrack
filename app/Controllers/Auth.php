<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
public function register()
{
    if ($this->request->getMethod() === 'POST') {
        // Validate password criteria
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        // Check if passwords match
        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match.');
        }
        
        // Password strength validation
        if (strlen($password) < 8) {
            return redirect()->back()->with('error', 'Password must be at least 8 characters long.');
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            return redirect()->back()->with('error', 'Password must contain at least one uppercase letter.');
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            return redirect()->back()->with('error', 'Password must contain at least one lowercase letter.');
        }
        
        if (!preg_match('/\d/', $password)) {
            return redirect()->back()->with('error', 'Password must contain at least one number.');
        }
        
        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            return redirect()->back()->with('error', 'Password must contain at least one special character.');
        }
        
        // Combine name parts into full name
        $firstName = $this->request->getPost('first_name');
        $middleInitial = $this->request->getPost('middle_initial');
        $lastName = $this->request->getPost('last_name');
        
        $fullName = trim($firstName . ' ' . 
                      ($middleInitial ? strtoupper($middleInitial[0]) . '. ' : '') . 
                      $lastName);
        
        $model = new UserModel();
        $data = [
            'first_name'     => $firstName,
            'middle_initial' => $middleInitial ? strtoupper($middleInitial[0]) : '',
            'last_name'      => $lastName,
            'name'           => $fullName, // Store the combined full name
            'position'       => $this->request->getPost('position'),
            'email'          => $this->request->getPost('email'),
            'password'       => password_hash($password, PASSWORD_DEFAULT),
            'role'           => 'user', // Default role
            'status'         => 'pending' // Requires admin approval
        ];

        if ($model->insert($data)) {
            return redirect()->to('/auth/login')->with('success', 'Registration successful. Please wait for admin approval.');
        } else {
            return redirect()->back()->with('error', 'Registration failed. Please try again.');
        }
    }
    return view('auth/register');
}

    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $model = new UserModel();
            $user = $model->where('email', $this->request->getPost('email'))->first();

            if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
                if ($user['status'] !== 'approved') {
                    return redirect()->back()->with('error', 'Your account is pending approval.');
                }
                
                session()->set([
                    'user_id'   => $user['id'],
                    'user_name' => $user['name'],
                    'role'      => $user['role'],
                    'isLoggedIn'=> true
                ]);
                return redirect()->to('/dashboard');
            }
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
        return view('auth/login');
    }

public function logout()
{
    session()->destroy();
    // Add 'auth/' before 'login'
    return redirect()->to('/auth/login');
}
}