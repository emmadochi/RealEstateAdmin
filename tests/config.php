<?php
/**
 * Test Configuration
 *
 * Configuration specific to the testing environment
 */

// Test database configuration
define('TEST_DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('TEST_DB_NAME', getenv('DB_NAME') ?: 'realestate_test');
define('TEST_DB_USER', getenv('DB_USER') ?: 'root');
define('TEST_DB_PASS', getenv('DB_PASS') ?: '');
define('TEST_DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

// Test application configuration
define('TEST_APP_ENV', 'testing');
define('TEST_BASE_URL', 'http://localhost/5million/realEstate%20adimin%20portal/public');

// Test file paths
define('TEST_UPLOAD_PATH', APP_ROOT . '/storage/test_uploads/');
define('TEST_STORAGE_PATH', APP_ROOT . '/storage/test_files/');

// Test constants
define('TEST_USER_ID', 1);
define('TEST_ADMIN_EMAIL', 'admin@test.com');
define('TEST_MARKETER_EMAIL', 'marketer@test.com');
define('TEST_CLIENT_EMAIL', 'client@test.com');

// Test data constants
define('TEST_PROPERTY_PRICE', 100000);
define('TEST_INVOICE_AMOUNT', 50000);
define('TEST_LEAD_SCORE', 75);

// Test timeouts (in seconds)
define('TEST_TIMEOUT_SHORT', 5);
define('TEST_TIMEOUT_MEDIUM', 30);
define('TEST_TIMEOUT_LONG', 120);

// Enable test mode for utilities
define('TEST_MODE', true);

// Mock external services
define('MOCK_EMAIL_SERVICE', true);
define('MOCK_FILE_UPLOAD', true);
define('MOCK_EXTERNAL_APIS', true);
?>


