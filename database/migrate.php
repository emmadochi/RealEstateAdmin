<?php
/**
 * Database Migration Runner
 * 
 * Run migrations to set up or update database schema
 * 
 * Usage: php database/migrate.php [up|down|fresh]
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/constants.php';

use App\Core\Database;

// Load database config
$dbConfig = require __DIR__ . '/../config/database.php';

// First, connect without selecting database to create it if needed
try {
    $tempConnection = new mysqli(
        $dbConfig['host'],
        $dbConfig['username'],
        $dbConfig['password']
    );
    
    if ($tempConnection->connect_error) {
        die("✗ Database connection failed: " . $tempConnection->connect_error . "\n");
    }
    
    // Check if database exists, create if not
    $dbName = $dbConfig['database'];
    $result = $tempConnection->query("SHOW DATABASES LIKE '{$dbName}'");
    
    if ($result->num_rows == 0) {
        echo "Database '{$dbName}' does not exist. Creating...\n";
        $tempConnection->query("CREATE DATABASE `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "✓ Database '{$dbName}' created\n";
    } else {
        echo "✓ Database '{$dbName}' exists\n";
    }
    
    $tempConnection->close();
} catch (Exception $e) {
    die("✗ Failed to create database: " . $e->getMessage() . "\n");
}

// Now initialize database connection with database selected
try {
    $db = Database::getInstance();
    echo "✓ Database connection established\n";
} catch (Exception $e) {
    die("✗ Database connection failed: " . $e->getMessage() . "\n");
}

// Get migration files
$migrationDir = __DIR__ . '/migrations';
$migrations = glob($migrationDir . '/*.php');
sort($migrations);

if (empty($migrations)) {
    die("No migration files found.\n");
}

$command = $argv[1] ?? 'up';

if ($command === 'fresh') {
    echo "Running fresh migration (down then up)...\n\n";
    
    // Run all migrations down (in reverse order)
    for ($i = count($migrations) - 1; $i >= 0; $i--) {
        $file = $migrations[$i];
        echo "Rolling back: " . basename($file) . "\n";
        require $file;
        if (function_exists('down')) {
            try {
                down();
                echo "  ✓ Rolled back successfully\n";
            } catch (Exception $e) {
                echo "  ✗ Error: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n";
    $command = 'up';
}

if ($command === 'up') {
    echo "Running migrations...\n\n";
    
    foreach ($migrations as $file) {
        $migrationName = pathinfo($file, PATHINFO_FILENAME);
        $upFunction = 'up_' . $migrationName;

        echo "Migrating: " . basename($file) . "\n";
        require_once $file;
        
        if (function_exists($upFunction)) {
            try {
                $upFunction();
                echo "  ✓ Migration completed\n";
            } catch (Exception $e) {
                echo "  ✗ Error: " . $e->getMessage() . "\n";
                die("Migration failed. Please fix the error and try again.\n");
            }
        } else {
            echo "  ⚠ No '{$upFunction}' function found\n";
        }
    }
    
    echo "\n✓ All migrations completed successfully!\n";
    
} elseif ($command === 'down') {
    echo "Rolling back migrations...\n\n";
    
    // Run migrations down in reverse order
    for ($i = count($migrations) - 1; $i >= 0; $i--) {
        $file = $migrations[$i];
        $migrationName = pathinfo($file, PATHINFO_FILENAME);
        $downFunction = 'down_' . $migrationName;

        echo "Rolling back: " . basename($file) . "\n";
        require_once $file;
        
        if (function_exists($downFunction)) {
            try {
                $downFunction();
                echo "  ✓ Rolled back successfully\n";
            } catch (Exception $e) {
                echo "  ✗ Error: " . $e->getMessage() . "\n";
            }
        } else {
            echo "  ⚠ No '{$downFunction}' function found\n";
        }
    }
    
    echo "\n✓ All migrations rolled back!\n";
    
} else {
    echo "Usage: php database/migrate.php [up|down|fresh]\n";
    echo "  up    - Run all pending migrations\n";
    echo "  down  - Roll back all migrations\n";
    echo "  fresh - Drop all tables and re-run migrations\n";
}

