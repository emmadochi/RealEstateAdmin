<?php
/**
 * Base Controller Class
 * 
 * Abstract base class for all controllers
 * Provides common controller methods to avoid code repetition
 */

namespace App\Core;

use App\Core\View;
use App\Core\SessionManager;

abstract class BaseController
{
    protected $view;
    protected $session;

    public function __construct()
    {
        $this->view = new View();
        $this->session = SessionManager::getInstance();
    }

    /**
     * Render a view with data
     * 
     * @param string $viewName View file name (without .php)
     * @param array $data Data to pass to view
     * @return void
     */
    protected function render(string $viewName, array $data = []): void
    {
        $this->view->render($viewName, $data);
    }

    /**
     * Redirect to URL
     * 
     * @param string $url
     * @return void
     */
    protected function redirect(string $url): void
    {
        // If URL is relative (starts with '/'), prefix with configured base_url
        if (strpos($url, 'http://') !== 0 && strpos($url, 'https://') !== 0) {
            $config = require __DIR__ . '/../../config/config.php';
            $baseUrl = rtrim($config['base_url'], '/');
            $url = $baseUrl . '/' . ltrim($url, '/');
        }

        header("Location: {$url}");
        exit;
    }

    /**
     * Return JSON response
     * 
     * @param mixed $data
     * @param int $statusCode HTTP status code
     * @return void
     */
    protected function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Require user to be authenticated
     * 
     * @return void
     */
    protected function requireAuth(): void
    {
        if (!$this->session->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    /**
     * Require user to have specific role
     * 
     * @param string|array $roles
     * @return void
     */
    protected function requireRole($roles): void
    {
        $this->requireAuth();
        
        $userRole = $this->session->get('user_role');
        $allowedRoles = is_array($roles) ? $roles : [$roles];
        
        // Admin always has access
        if ($userRole === ROLE_ADMIN) {
            return;
        }
        
        if (!in_array($userRole, $allowedRoles)) {
            http_response_code(403);
            $this->render('errors/403', [
                'pageTitle' => '403 - Access Forbidden'
            ]);
            exit;
        }
    }

    /**
     * Get current user data
     * 
     * @return array|null
     */
    protected function getUser(): ?array
    {
        return $this->session->get('user');
    }

    /**
     * Get current user ID
     * 
     * @return int|null
     */
    protected function getUserId(): ?int
    {
        $user = $this->getUser();
        return $user['id'] ?? null;
    }

    /**
     * Set flash message
     * 
     * @param string $type success, error, warning, info
     * @param string $message
     * @return void
     */
    protected function setFlash(string $type, string $message): void
    {
        $this->session->setFlash($type, $message);
    }

    /**
     * Get input data (POST or GET)
     * 
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    protected function input(?string $key = null, $default = null)
    {
        $data = array_merge($_GET, $_POST);
        
        if ($key === null) {
            return $data;
        }
        
        return $data[$key] ?? $default;
    }

    /**
     * Validate CSRF token
     * 
     * @return bool
     */
    protected function validateCsrf(): bool
    {
        $token = $this->input('_token') ?? $this->input('csrf_token');
        return \App\Utilities\Security::validateCsrfToken($token);
    }
}

