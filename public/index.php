<?php
/**
 * Application Entry Point
 * 
 * All requests are routed through this file
 */

// Error reporting
// Use config['environment'] / ['debug'] to decide whether to show errors.
// In development we may want to see errors in the browser; in other envs we hide them.
error_reporting(E_ALL);

// Load config early so we can decide how to handle errors
$appConfig = require __DIR__ . '/../config/config.php';
$isDebug = !empty($appConfig['debug']) && $appConfig['environment'] === 'development';

// In debug mode, show errors; otherwise hide them from HTML output
ini_set('display_errors', $isDebug ? '1' : '0');

// Start session
session_start();

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Autoload Composer
require_once BASE_PATH . '/vendor/autoload.php';

// Load configuration
require_once BASE_PATH . '/config/constants.php';
// Load global view/helper functions
require_once BASE_PATH . '/app/helpers.php';

// Initialize router
$router = new App\Core\Router();

// Load routes (routes file will use $router variable)
require_once BASE_PATH . '/routes/web.php';

// Dispatch request
$router->dispatch();

