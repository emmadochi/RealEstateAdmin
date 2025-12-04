<?php
/**
 * Database Seeder
 * 
 * Run seeders to populate database with initial data
 * 
 * Usage: php database/seed.php
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/constants.php';

use App\Core\Database;

// Initialize database connection
try {
    $db = Database::getInstance();
    echo "✓ Database connection established\n";
} catch (Exception $e) {
    die("✗ Database connection failed: " . $e->getMessage() . "\n");
}

// Get seed files
$seedDir = __DIR__ . '/seeds';
$seeds = glob($seedDir . '/*.php');
sort($seeds);

if (empty($seeds)) {
    die("No seed files found.\n");
}

echo "Running seeders...\n\n";

foreach ($seeds as $file) {
    echo "Seeding: " . basename($file) . "\n";
    // Each seed file executes its own logic when required
    try {
        require $file;
    } catch (Exception $e) {
        echo "  ✗ Error: " . $e->getMessage() . "\n";
    }
}

echo "\n✓ All seeders completed!\n";

