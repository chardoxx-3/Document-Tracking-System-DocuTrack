<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
public function index()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    $userModel = new UserModel();
    $user = $userModel->find(session()->get('user_id'));
    
    if (!$user) {
        return redirect()->to('/dashboard');
    }

    // Debug: Check what's in the user array
    log_message('debug', 'User data loaded: ' . print_r($user, true));

    // Check if first_name/last_name are empty but name field exists
    // This handles existing users who only have the 'name' field populated
    if ((empty($user['first_name']) || empty($user['last_name'])) && !empty($user['name'])) {
        // Try to parse the full name into components
        $nameParts = explode(' ', trim($user['name']));
        
        if (count($nameParts) >= 2) {
            $user['first_name'] = $nameParts[0];
            $user['last_name'] = end($nameParts);
            
            // If there are middle parts, they might be middle initials/names
            if (count($nameParts) > 2) {
                $middleParts = array_slice($nameParts, 1, -1);
                $user['middle_initial'] = substr(implode(' ', $middleParts), 0, 1);
            }
        }
    }

    $data['user'] = $user;
    
    // Only show user approval tables if user is admin
    if (session()->get('role') === 'admin') {
        $data['pendingUsers'] = $userModel->where('status', 'pending')->findAll();
        $data['approvedUsers'] = $userModel->where('status', 'approved')->findAll();
    } else {
        // For non-admin users, don't load these arrays at all
        $data['pendingUsers'] = [];
        $data['approvedUsers'] = [];
    }
    
    return view('profile/index', $data);
}
public function update()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    $userModel = new UserModel();
    $userId = session()->get('user_id');

    // DEBUG: Log start of update
    log_message('debug', 'Profile update started for user ID: ' . $userId);

    // Get current user data to preserve email
    $currentUser = $userModel->find($userId);
    if (!$currentUser) {
        return redirect()->to('/dashboard')->with('error', 'User not found.');
    }

    $validationRules = [
        'first_name' => 'required|min_length[2]|max_length[50]',
        'last_name' => 'required|min_length[2]|max_length[50]',
        'position' => 'required|min_length[3]|max_length[100]',
        'contact_number' => 'permit_empty|min_length[7]|max_length[20]',
    ];

    // Check if user is trying to change password
    $oldPassword = $this->request->getPost('old_password');
    $newPassword = $this->request->getPost('new_password');
    $confirmPassword = $this->request->getPost('confirm_password');
    
    $isChangingPassword = !empty($oldPassword) || !empty($newPassword) || !empty($confirmPassword);
    
    if ($isChangingPassword) {
        // All three fields must be filled for password change
        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            return redirect()->back()->withInput()->with('error', 'To change password, please fill all three password fields: current password, new password, and confirmation.');
        }
        
        // Verify old password first
        if (!password_verify($oldPassword, $currentUser['password'])) {
            return redirect()->back()->withInput()->with('error', 'Current password is incorrect.');
        }
        
        // Check if new password matches confirmation
        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->withInput()->with('error', 'New passwords do not match.');
        }
        
        // Password strength validation (same as registration)
        if (strlen($newPassword) < 8) {
            return redirect()->back()->withInput()->with('error', 'Password must be at least 8 characters long.');
        }
        
        if (!preg_match('/[A-Z]/', $newPassword)) {
            return redirect()->back()->withInput()->with('error', 'Password must contain at least one uppercase letter.');
        }
        
        if (!preg_match('/[a-z]/', $newPassword)) {
            return redirect()->back()->withInput()->with('error', 'Password must contain at least one lowercase letter.');
        }
        
        if (!preg_match('/\d/', $newPassword)) {
            return redirect()->back()->withInput()->with('error', 'Password must contain at least one number.');
        }
        
        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $newPassword)) {
            return redirect()->back()->withInput()->with('error', 'Password must contain at least one special character.');
        }
        
        // Check if new password is different from old password
        if (password_verify($newPassword, $currentUser['password'])) {
            return redirect()->back()->withInput()->with('error', 'New password must be different from your current password.');
        }
        
        // Add validation rules for passwords
        $validationRules['old_password'] = 'required';
        $validationRules['new_password'] = 'min_length[8]';
        $validationRules['confirm_password'] = 'matches[new_password]';
    }

    // Get the image file
    $imageFile = $this->request->getFile('image');
    
    // Check if a file was actually uploaded (not empty)
    if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
        // Debug image file details
        log_message('debug', 'Image file is valid and ready to process');
        log_message('debug', 'Image file name: ' . $imageFile->getName());
        log_message('debug', 'Image file size: ' . $imageFile->getSize());
        log_message('debug', 'Image file type: ' . $imageFile->getMimeType());
        
        // Only add image validation rules if a file is actually uploaded
        $validationRules['image'] = 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif]';
    } else {
        log_message('debug', 'No valid image file provided - image upload is optional');
    }

    if (!$this->validate($validationRules)) {
        $errors = $this->validator->getErrors();
        log_message('error', 'Validation errors: ' . print_r($errors, true));
        return redirect()->back()->withInput()->with('errors', $errors);
    }

    $data = [
        'first_name' => $this->request->getPost('first_name'),
        'middle_initial' => $this->request->getPost('middle_initial'),
        'last_name' => $this->request->getPost('last_name'),
        'name' => trim($this->request->getPost('first_name') . ' ' . 
                      ($this->request->getPost('middle_initial') ? $this->request->getPost('middle_initial') . ' ' : '') . 
                      $this->request->getPost('last_name')),
        'position' => $this->request->getPost('position'),
        'email' => $currentUser['email'], // Keep original email, don't update it
        'contact_number' => $this->request->getPost('contact_number'),
    ];

    // Handle image upload only if a valid file was uploaded
    if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
        log_message('debug', 'Processing image upload...');
        
        // Ensure upload directory exists (CREATE IF NOT)
        $uploadPath = ROOTPATH . 'public/uploads/profile_images';
        log_message('debug', 'Upload path: ' . $uploadPath);
        
        if (!is_dir($uploadPath)) {
            log_message('debug', 'Creating directory: ' . $uploadPath);
            mkdir($uploadPath, 0777, true);
        }
        
        // Generate a secure random name
        $newName = $imageFile->getRandomName();
        log_message('debug', 'Generated filename: ' . $newName);
        
        // Move the file to the upload directory
        log_message('debug', 'Attempting to move file to: ' . $uploadPath . '/' . $newName);
        
        if ($imageFile->move($uploadPath, $newName)) {
            $data['image'] = 'uploads/profile_images/' . $newName;
            log_message('debug', 'File moved successfully. Image path: ' . $data['image']);
            
            // Update session with new image
            session()->set('user_image', $data['image']);
            log_message('debug', 'Session updated with new image path');
            
            // Optional: Delete old image file if exists and not the default
            if (!empty($currentUser['image']) && file_exists(ROOTPATH . 'public/' . $currentUser['image'])) {
                // Check if it's not a default placeholder image
                if (strpos($currentUser['image'], 'default') === false) {
                    unlink(ROOTPATH . 'public/' . $currentUser['image']);
                    log_message('debug', 'Old image deleted: ' . $currentUser['image']);
                }
            }
        } else {
            // Log the error
            $errors = $imageFile->getErrorString();
            log_message('error', 'Profile image upload failed: ' . $errors);
            log_message('error', 'Error code: ' . $imageFile->getError());
        }
    } else {
        // Keep existing image if no new one uploaded
        $data['image'] = $currentUser['image'] ?? '';
        log_message('debug', 'No new image uploaded. Keeping existing image: ' . ($data['image'] ?? 'none'));
    }

    // Update password only if provided and validated
    if ($isChangingPassword && !empty($newPassword)) {
        $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        log_message('debug', 'Password updated for user ID: ' . $userId);
    }

    // Debug: Show what data will be saved
    log_message('debug', 'Data to save: ' . print_r($data, true));

    // Save to database
    try {
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $builder->where('id', $userId);
        $result = $builder->update($data);
        
        if ($result) {
            log_message('debug', 'Database update successful for user ID: ' . $userId);
            
            // Update session data
            session()->set('user_name', $data['name']);
            session()->set('position', $data['position']);
            session()->set('contact_number', $data['contact_number']);
            
            $successMessage = 'Profile updated successfully.';
            if ($isChangingPassword) {
                $successMessage .= ' Password has been changed.';
            }
            
            return redirect()->to('/profile')->with('success', $successMessage);
        } else {
            log_message('error', 'Database update failed for user ID: ' . $userId);
            return redirect()->back()->with('error', 'Failed to update profile.');
        }
    } catch (\Exception $e) {
        log_message('error', 'Database update exception: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to update profile: ' . $e->getMessage());
    }
}

public function approveUser($userId)
{
    if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $userModel = new UserModel();
    
    // Get user data to create full name
    $user = $userModel->find($userId);
    if ($user) {
        $fullName = trim(($user['first_name'] ?? '') . ' ' . 
                        ($user['middle_initial'] ?? '') . ' ' . 
                        ($user['last_name'] ?? ''));
        
        $updateData = [
            'status' => 'approved', // Change from 'active' to 'approved'
            'name' => $fullName
        ];
        
        $userModel->update($userId, $updateData);
    }
    
    return redirect()->to('/profile')->with('success', 'User approved successfully.');
}

public function rejectUser($userId)
{
    if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $userModel = new UserModel();
    $userModel->delete($userId);
    
    return redirect()->to('/profile')->with('success', 'User rejected and removed.');
}

public function updateUserRole($userId)
{
    if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $userModel = new UserModel();
    $user = $userModel->find($userId);
    
    if (!$user) {
        return redirect()->to('/profile')->with('error', 'User not found.');
    }
    
    // Prevent admin from modifying their own role
    if ($userId == session()->get('user_id')) {
        return redirect()->to('/profile')->with('error', 'Cannot modify your own role.');
    }
    
    // Check if user is already admin (prevent demotion)
    if ($user['role'] === 'admin') {
        return redirect()->to('/profile')->with('error', 'Cannot demote an admin user.');
    }

    // Only allow promotion from 'user' to 'admin'
    $userModel->update($userId, ['role' => 'admin']);
    
    return redirect()->to('/profile')->with('success', 'User promoted to admin successfully.');
}

public function manageUsers()
{
    if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $userModel = new UserModel();
    
    $data = [
        'pendingUsers' => $userModel->where('status', 'pending')->findAll(),
        'approvedUsers' => $userModel->where('status', 'approved')->orWhere('status', 'active')->findAll(),
        'title' => 'Manage Users'
    ];
    
    return view('admin/manage_users', $data);
}

public function viewUser($userId)
{
    if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard');
    }

    $userModel = new UserModel();
    $letterModel = new \App\Models\LetterModel(); // Add this at the top of the method
    
    // Get user details
    $user = $userModel->find($userId);
    
    if (!$user) {
        return redirect()->to('/profile/manageUsers')->with('error', 'User not found.');
    }
    
    // Get all letters created by this user
    // Note: You'll need to add a 'user_id' field to your letters table first
    // Run this SQL: ALTER TABLE letters ADD COLUMN user_id INT NULL;
    $letters = $letterModel->where('user_id', $userId)
                          ->orderBy('date_time', 'DESC')
                          ->findAll();
    
    $data = [
        'user' => $user,
        'letters' => $letters,
        'title' => 'User Details - ' . ($user['first_name'] . ' ' . $user['last_name'])
    ];
    
    return view('admin/user_details', $data);
}
}