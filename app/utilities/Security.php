<?php
/**
 * Security Utility Class
 * 
 * Handles CSRF tokens, input sanitization, password hashing
 */

namespace App\Utilities;

use App\Core\SessionManager;

class Security
{
    /**
     * Generate CSRF token
     * 
     * @return string
     */
    public static function generateCsrfToken(): string
    {
        $session = SessionManager::getInstance();
        
        if (!$session->has('csrf_token')) {
            $token = bin2hex(random_bytes(32));
            $session->set('csrf_token', $token);
        }
        
        return $session->get('csrf_token');
    }

    /**
     * Validate CSRF token
     * 
     * @param string|null $token
     * @return bool
     */
    public static function validateCsrfToken(?string $token): bool
    {
        $session = SessionManager::getInstance();
        $storedToken = $session->get('csrf_token');
        
        if (!$storedToken || !$token) {
            return false;
        }
        
        return hash_equals($storedToken, $token);
    }

    /**
     * Sanitize input to prevent XSS
     * 
     * @param mixed $input
     * @return mixed
     */
    public static function sanitize($input)
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }

        // Preserve null values (e.g. nullable foreign keys) and avoid trim(null) deprecation
        if ($input === null) {
            return null;
        }

        // For scalar non-string values (int, float, bool), just return as-is
        if (is_int($input) || is_float($input) || is_bool($input)) {
            return $input;
        }

        // Safely cast everything else to string and sanitize
        $value = trim((string) $input);

        // If it's now an empty string, just return it
        if ($value === '') {
            return '';
        }

        return htmlspecialchars(strip_tags($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize for database (use with prepared statements)
     * 
     * @param string $input
     * @return string
     */
    public static function sanitizeDb(string $input): string
    {
        return trim($input);
    }

    /**
     * Hash password
     * 
     * @param string $password
     * @return string
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password
     * 
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Generate random token
     * 
     * @param int $length
     * @return string
     */
    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Escape output for HTML
     * 
     * @param string $string
     * @return string
     */
    public static function escape(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

