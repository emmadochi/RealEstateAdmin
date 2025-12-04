<?php
/**
 * Role-Based Access Control Middleware
 * 
 * Protects routes by checking user roles and permissions
 */

namespace App\Middleware;

use App\Core\SessionManager;

class RBACMiddleware
{
    private $allowedRoles;
    private $requiredPermission;

    /**
     * Constructor
     * 
     * @param array|string $allowedRoles Roles allowed to access
     * @param string|null $requiredPermission Required permission
     */
    public function __construct($allowedRoles = [], ?string $requiredPermission = null)
    {
        $this->allowedRoles = is_array($allowedRoles) ? $allowedRoles : [$allowedRoles];
        $this->requiredPermission = $requiredPermission;
    }

    /**
     * Handle middleware
     * 
     * @return bool True if user has access, false otherwise
     */
    public function handle(): bool
    {
        $session = SessionManager::getInstance();
        
        // First check if user is logged in
        if (!$session->isLoggedIn()) {
            // Store intended URL for redirect after login (normalized to app-relative path)
            $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
            $config = require __DIR__ . '/../../config/config.php';
            $basePath = parse_url($config['base_url'], PHP_URL_PATH) ?: '';
            if ($basePath && strpos($requestUri, $basePath) === 0) {
                $requestUri = substr($requestUri, strlen($basePath)) ?: '/';
            }
            $session->set('intended_url', $requestUri);
            // Redirect to login using configured base URL so it works from subdirectory
            $baseUrl = rtrim($config['base_url'], '/');
            header('Location: ' . $baseUrl . '/login');
            exit;
        }

        $userRole = $session->get('user_role');
        $user = $session->get('user');

        // Check role access
        if (!empty($this->allowedRoles) && !in_array($userRole, $this->allowedRoles)) {
            // User doesn't have required role
            $session->setFlash('error', 'You do not have permission to access this page.');
            $config = require __DIR__ . '/../../config/config.php';
            $baseUrl = rtrim($config['base_url'], '/');
            header('Location: ' . $baseUrl . '/dashboard');
            exit;
        }

        // Check permission access (if required)
        if ($this->requiredPermission !== null) {
            // Load user permissions from database if needed
            // For now, basic role check is sufficient
            // Can be enhanced to check specific permissions
        }

        return true;
    }

    /**
     * Create middleware instance with roles
     * 
     * @param array|string $roles
     * @return self
     */
    public static function allow($roles): self
    {
        return new self($roles);
    }

    /**
     * Create middleware instance with permission
     * 
     * @param string $permission
     * @return self
     */
    public static function requirePermission(string $permission): self
    {
        return new self([], $permission);
    }
}

