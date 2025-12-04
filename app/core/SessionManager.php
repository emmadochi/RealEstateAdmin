<?php
/**
 * Session Manager Class
 * 
 * Handles secure session management with flash messages
 */

namespace App\Core;

class SessionManager
{
    private static $instance = null;

    private function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Configure secure session
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
            ini_set('session.use_strict_mode', 1);
            
            session_start();
        }
    }

    /**
     * Get session instance (Singleton)
     * 
     * @return SessionManager
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Set session value
     * 
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get session value
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if session key exists
     * 
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session value
     * 
     * @param string $key
     * @return void
     */
    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Set flash message
     * 
     * @param string $type success, error, warning, info
     * @param string $message
     * @return void
     */
    public function setFlash(string $type, string $message): void
    {
        if (!isset($_SESSION['flash_messages'])) {
            $_SESSION['flash_messages'] = [];
        }
        $_SESSION['flash_messages'][] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Get and clear flash messages
     * 
     * @return array
     */
    public function getFlash(): array
    {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $messages;
    }

    /**
     * Check if user is logged in
     * 
     * @return bool
     */
    public function isLoggedIn(): bool
    {
        return $this->has('user') && $this->has('user_id');
    }

    /**
     * Login user
     * 
     * @param array $user
     * @return void
     */
    public function login(array $user): void
    {
        $this->set('user', $user);
        $this->set('user_id', $user['id']);
        $this->set('user_role', $user['role'] ?? null);
        $this->set('user_unit', $user['unit'] ?? null);
        
        // Regenerate session ID for security
        session_regenerate_id(true);
    }

    /**
     * Logout user
     * 
     * @return void
     */
    public function logout(): void
    {
        $this->remove('user');
        $this->remove('user_id');
        $this->remove('user_role');
        $this->remove('user_unit');
        
        session_destroy();
        session_start();
    }

    /**
     * Get all session data
     * 
     * @return array
     */
    public function all(): array
    {
        return $_SESSION;
    }

    /**
     * Clear all session data
     * 
     * @return void
     */
    public function clear(): void
    {
        $_SESSION = [];
    }

    /**
     * Regenerate session ID
     * 
     * @return void
     */
    public function regenerateId(): void
    {
        session_regenerate_id(true);
    }
}

