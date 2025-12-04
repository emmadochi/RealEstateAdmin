<?php
/**
 * Profile Controller
 * 
 * Handles user profile display and updates
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\User;
use App\Models\ActivityLog;
use App\Utilities\Security;
use App\Utilities\Validator;
use App\Utilities\FileUpload;

class ProfileController extends BaseController
{
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }

    /**
     * Display user profile
     */
    public function index(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/dashboard');
            return;
        }

        // Get full user data from database
        $userId = $user['id'];
        $userData = $this->userModel->find($userId);

        if (!$userData) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/dashboard');
            return;
        }

        // Get recent activities for this user
        $recentActivities = $this->activityLog->getByUser($userId, 10);

        $this->render('profile/index', [
            'pageTitle' => 'My Profile',
            'user' => $userData,
            'recentActivities' => $recentActivities
        ]);
    }

    /**
     * Update profile information
     */
    public function update(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/profile');
            return;
        }

        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/profile');
            return;
        }

        $userId = $user['id'];

        // Validate input
        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'max:20'
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/profile');
            return;
        }

        // Check if email is already taken by another user
        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser && $existingUser['id'] != $userId) {
            $this->setFlash('error', 'Email is already taken by another user.');
            $this->redirect('/profile');
            return;
        }

        // Sanitize data
        $data = Security::sanitize($data);

        // Handle profile image upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            try {
                $upload = new FileUpload('image');
                $filename = $upload->upload($_FILES['profile_image'], 'profile_' . $userId);
                
                // Delete old profile image if exists
                $userData = $this->userModel->find($userId);
                if (!empty($userData['profile_image'])) {
                    $oldImagePath = __DIR__ . '/../../public/uploads/images/' . $userData['profile_image'];
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                
                $data['profile_image'] = $filename;
            } catch (\Exception $e) {
                $this->setFlash('error', 'Failed to upload profile image: ' . $e->getMessage());
                $this->redirect('/profile');
                return;
            }
        }

        // Update user
        $this->userModel->update($userId, $data);

        // Update session with new data
        $updatedUser = $this->userModel->find($userId);
        $this->session->set('user', $updatedUser);

        // Log activity
        $this->activityLog->logAction(
            $userId,
            ACTION_UPDATE,
            'users',
            $userId,
            "Updated profile information"
        );

        $this->setFlash('success', 'Profile updated successfully!');
        $this->redirect('/profile');
    }

    /**
     * Update password
     */
    public function updatePassword(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/profile');
            return;
        }

        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/profile');
            return;
        }

        $userId = $user['id'];

        // Validate input
        $validator = new Validator();
        $data = [
            'current_password' => $this->input('current_password'),
            'new_password' => $this->input('new_password'),
            'confirm_password' => $this->input('confirm_password'),
        ];

        if (!$validator->validate($data, [
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6'
        ])) {
            $this->setFlash('error', 'Please fill all password fields.');
            $this->redirect('/profile');
            return;
        }

        // Verify current password
        $userData = $this->userModel->find($userId);
        if (!Security::verifyPassword($data['current_password'], $userData['password'])) {
            $this->setFlash('error', 'Current password is incorrect.');
            $this->redirect('/profile');
            return;
        }

        // Check if new password matches confirmation
        if ($data['new_password'] !== $data['confirm_password']) {
            $this->setFlash('error', 'New password and confirmation do not match.');
            $this->redirect('/profile');
            return;
        }

        // Update password
        $this->userModel->updatePassword($userId, $data['new_password']);

        // Log activity
        $this->activityLog->logAction(
            $userId,
            ACTION_UPDATE,
            'users',
            $userId,
            "Changed password"
        );

        $this->setFlash('success', 'Password updated successfully!');
        $this->redirect('/profile');
    }
}

