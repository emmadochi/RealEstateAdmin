<?php

/**
 * Global View Helper Functions
 *
 * These helpers are available in all views. They are defined in the global
 * namespace so that you can call csrf_field(), asset_url(), route_url(),
 * partial(), and e() directly from view files.
 */

use App\Utilities\Security;

/**
 * Generate CSRF token field.
 *
 * @return string
 */
function csrf_field(): string
{
    $token = Security::generateCsrfToken();
    return '<input type="hidden" name="_token" value="' . htmlspecialchars($token) . '">';
}

/**
 * Get asset URL (for files in public/assets).
 *
 * @param string $path
 * @return string
 */
function asset_url(string $path): string
{
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['base_url'], '/') . '/assets/' . ltrim($path, '/');
}

/**
 * Get URL for uploaded files (e.g. uploads/images, uploads/documents).
 *
 * @param string $path Relative to the public folder (e.g. 'uploads/images/file.jpg')
 * @return string
 */
function upload_url(string $path): string
{
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

/**
 * Get profile image URL
 * 
 * @param array|null $user User array with profile_image field
 * @return string Profile image URL
 */
function profile_image_url(?array $user = null): string
{
    if (empty($user)) {
        $session = \App\Core\SessionManager::getInstance();
        $user = $session->get('user');
    }
    
    if (!empty($user['profile_image'])) {
        return upload_url('uploads/images/' . $user['profile_image']);
    }
    
    return asset_url('images/profile_av.jpg');
}

/**
 * Get route URL.
 *
 * @param string $path
 * @return string
 */
function route_url(string $path): string
{
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

/**
 * Escape output.
 *
 * @param string $string
 * @return string
 */
function e(string $string): string
{
    return Security::escape($string);
}

/**
 * Include partial view.
 *
 * @param string $partialName
 * @param array  $data
 * @return void
 */
function partial(string $partialName, array $data = []): void
{
    $partialFile = __DIR__ . '/views/partials/' . $partialName . '.php';

    if (file_exists($partialFile)) {
        // Get current view data from global scope if available
        global $viewData;
        $mergedData = array_merge($viewData ?? [], $data);
        extract($mergedData);
        include $partialFile;
    }
}


