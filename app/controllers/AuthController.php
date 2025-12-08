<?php
/**
 * Authentication Controller
 * 
 * Handles user authentication (login, logout, password reset)
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\User;
use App\Models\ActivityLog;
use App\Utilities\Security;
use App\Utilities\Validator;
use App\Utilities\Mailer;
use App\Core\SessionManager;

class AuthController extends BaseController
{
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }

    /**
     * Show login form
     */
    public function showLogin(): void
    {
        // If already logged in, redirect to dashboard
        if ($this->session->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }

        $this->view->setLayout('auth');
        $this->render('auth/login');
    }

    /**
     * Handle login
     */
    public function login(): void
    {
        // Validate CSRF token
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token. Please try again.');
            $this->redirect('/login');
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'email' => $this->input('email'),
            'password' => $this->input('password')
        ];

        if (!$validator->validate($data, [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ])) {
            $this->setFlash('error', 'Please check your email and password.');
            $this->redirect('/login');
            return;
        }

        // Find user
        $user = $this->userModel->findByEmail($data['email']);

        if (!$user) {
            $this->setFlash('error', 'Invalid email or password.');
            $this->redirect('/login');
            return;
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            $this->setFlash('error', 'Your account is not active. Please contact administrator.');
            $this->redirect('/login');
            return;
        }

        // Verify password
        if (!Security::verifyPassword($data['password'], $user['password'])) {
            // Log failed login attempt
            $this->activityLog->logAction(
                $user['id'],
                'login_failed',
                null,
                null,
                'Failed login attempt'
            );
            
            $this->setFlash('error', 'Invalid email or password.');
            $this->redirect('/login');
            return;
        }

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        // Log successful login
        $this->activityLog->logAction(
            $user['id'],
            ACTION_LOGIN,
            'users',
            $user['id'],
            'User logged in successfully'
        );

        // Set session
        $this->session->login($user);

        // Redirect to intended URL or dashboard
        $intendedUrl = $this->session->get('intended_url', '/dashboard');
        $this->session->remove('intended_url');
        
        $this->setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
        $this->redirect($intendedUrl);
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        $user = $this->getUser();
        
        if ($user) {
            // Log logout
            $this->activityLog->logAction(
                $user['id'],
                ACTION_LOGOUT,
                'users',
                $user['id'],
                'User logged out'
            );
        }

        // Clear session
        $this->session->logout();

        $this->setFlash('success', 'You have been logged out successfully.');
        $this->redirect('/login');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword(): void
    {
        $this->view->setLayout('auth');
        $this->render('auth/forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(): void
    {
        // Validate CSRF token
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token. Please try again.');
            $this->redirect('/forgot-password');
            return;
        }

        // Validate email
        $validator = new Validator();
        $email = $this->input('email');

        if (!$validator->validate(['email' => $email], ['email' => 'required|email'])) {
            $this->setFlash('error', 'Please enter a valid email address.');
            $this->redirect('/forgot-password');
            return;
        }

        // Find user
        $user = $this->userModel->findByEmail($email);

        if ($user) {
            // Generate reset token
            $token = Security::generateToken(32);
            $this->userModel->setPasswordResetToken($user['id'], $token, 1); // 1 hour expiry

            // Send email with reset link
            try {
                $resetLink = route_url("reset-password?token={$token}");
                $mailer = new Mailer();
                $mailer->sendPasswordReset(
                    $email,
                    $user['full_name'] ?? 'User',
                    $resetLink
                );
            } catch (\Exception $e) {
                // Log error but don't reveal to user
                error_log("Failed to send password reset email: " . $e->getMessage());
            }
        }

        // Always show success message (security: don't reveal if email exists)
        $this->setFlash('success', 'If that email exists, we have sent a password reset link.');
        $this->redirect('/login');
    }

    /**
     * Show reset password form
     */
    public function showResetPassword(): void
    {
        $token = $this->input('token');

        if (!$token) {
            $this->setFlash('error', 'Invalid reset token.');
            $this->redirect('/forgot-password');
            return;
        }

        // Verify token
        $user = $this->userModel->findByResetToken($token);

        if (!$user) {
            $this->setFlash('error', 'Invalid or expired reset token.');
            $this->redirect('/forgot-password');
            return;
        }

        $this->view->setLayout('auth');
        $this->render('auth/reset-password', ['token' => $token]);
    }

    /**
     * Handle password reset
     */
    public function resetPassword(): void
    {
        // Validate CSRF token
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token. Please try again.');
            $this->redirect('/forgot-password');
            return;
        }

        $token = $this->input('token');
        $password = $this->input('password');
        $passwordConfirm = $this->input('password_confirm');

        // Validate input
        $validator = new Validator();
        if (!$validator->validate([
            'password' => $password,
            'password_confirm' => $passwordConfirm
        ], [
            'password' => 'required|min:8',
            'password_confirm' => 'required|same:password'
        ])) {
            $this->setFlash('error', 'Passwords must be at least 8 characters and match.');
            $this->redirect("/reset-password?token={$token}");
            return;
        }

        // Verify token and get user
        $user = $this->userModel->findByResetToken($token);

        if (!$user) {
            $this->setFlash('error', 'Invalid or expired reset token.');
            $this->redirect('/forgot-password');
            return;
        }

        // Update password
        $this->userModel->updatePassword($user['id'], $password);
        $this->userModel->clearPasswordResetToken($user['id']);

        // Log password reset
        $this->activityLog->logAction(
            $user['id'],
            'password_reset',
            'users',
            $user['id'],
            'Password reset successfully'
        );

        $this->setFlash('success', 'Your password has been reset. Please login with your new password.');
        $this->redirect('/login');
    }
}

