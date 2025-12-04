<?php
/**
 * Authentication Middleware
 * 
 * Protects routes by requiring user authentication
 */

namespace App\Middleware;

use App\Core\SessionManager;

class AuthMiddleware
{
    /**
     * Handle middleware
     * 
     * @return bool True if user is authenticated, false otherwise
     */
    public function handle(): bool
    {
        $session = SessionManager::getInstance();
        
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
        
        return true;
    }
}

