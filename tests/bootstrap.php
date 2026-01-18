<?php
/**
 * PHPUnit Bootstrap File
 *
 * Sets up the testing environment for the Real Estate Admin Portal
 */

// Define test environment constants
define('TESTING', true);
define('APP_ROOT', dirname(__DIR__));

// Set error reporting for tests
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', APP_ROOT . '/storage/logs/test_errors.log');

// Include composer autoloader
require_once APP_ROOT . '/vendor/autoload.php';

// Load test-specific configuration
require_once __DIR__ . '/config.php';

// Set up test database connection
require_once __DIR__ . '/DatabaseTestCase.php';

// Clean up any previous test artifacts
register_shutdown_function(function() {
    // Clean up uploaded test files
    $testUploadDir = APP_ROOT . '/storage/test_uploads';
    if (is_dir($testUploadDir)) {
        $files = glob($testUploadDir . '/*');
        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== '.gitkeep') {
                unlink($file);
            }
        }
    }

    // Reset any global state if needed
    if (isset($_SESSION)) {
        session_unset();
        session_destroy();
    }
});

// Helper function to get test database connection
function getTestDatabaseConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: 'localhost';
        $dbname = getenv('DB_NAME') ?: 'realestate_test';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $charset = getenv('DB_CHARSET') ?: 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException("Test database connection failed: " . $e->getMessage());
        }
    }

    return $pdo;
}

// Helper function to create test data
function createTestUser(array $overrides = []): array
{
    return array_merge([
        'full_name' => 'Test User',
        'email' => 'test' . uniqid() . '@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'role' => 'marketer',
        'unit' => 'marketing',
        'status' => 'active',
        'phone' => '+1234567890',
    ], $overrides);
}

function createTestProperty(array $overrides = []): array
{
    return array_merge([
        'title' => 'Test Property ' . uniqid(),
        'description' => 'A test property for testing purposes',
        'price' => 100000,
        'property_type' => 'house',
        'status' => 'available',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'area_sqft' => 2000,
        'address' => '123 Test Street',
        'city' => 'Test City',
        'state' => 'Test State',
        'zip_code' => '12345',
        'assigned_to' => null,
        'created_by' => 1,
    ], $overrides);
}

function createTestLead(array $overrides = []): array
{
    return array_merge([
        'full_name' => 'Test Lead ' . uniqid(),
        'email' => 'lead' . uniqid() . '@example.com',
        'phone' => '+1234567890',
        'interest_description' => 'Interested in buying a property',
        'source' => 'website',
        'status' => 'new',
        'marketer_id' => 1,
        'score' => 50,
    ], $overrides);
}

function createTestInvoice(array $overrides = []): array
{
    return array_merge([
        'invoice_number' => 'INV-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
        'client_id' => 1,
        'amount' => 50000,
        'tax' => 5000,
        'description' => 'Test invoice',
        'status' => 'pending',
        'due_date' => date('Y-m-d', strtotime('+30 days')),
        'issued_by' => 1,
    ], $overrides);
}

// Helper function to clean up test data
function cleanupTestData(): void
{
    $pdo = getTestDatabaseConnection();

    // Clean up test data in reverse dependency order
    $tables = [
        'activity_logs',
        'payments',
        'invoices',
        'site_reports',
        'projects',
        'media_assets',
        'media_requests',
        'lead_notes',
        'leads',
        'properties',
        'users',
    ];

    foreach ($tables as $table) {
        try {
            $pdo->exec("DELETE FROM {$table} WHERE created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
        } catch (Exception $e) {
            // Continue if table doesn't exist or other issues
            continue;
        }
    }
}

// Set up test directories
$testDirs = [
    __DIR__ . '/reports',
    __DIR__ . '/reports/coverage',
    APP_ROOT . '/storage/test_uploads',
];

foreach ($testDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}
?>


