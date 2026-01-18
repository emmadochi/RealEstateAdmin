<?php
/**
 * Activity Log Archiving Script
 *
 * This script archives old activity logs and cleans up very old archives.
 * Should be run via cron job, e.g.:
 * 0 2 * * * /usr/bin/php /path/to/scripts/archive-activity-logs.php
 */

// Include the application bootstrap
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/models/ActivityLogArchive.php';

// Set up error reporting for cron job
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../storage/logs/archive_activity_logs.log');

// Configuration
$config = [
    'archive_after_days' => 365,      // Archive logs older than 1 year
    'cleanup_after_days' => 2555,     // Delete archives older than 7 years
    'archive_reason' => 'auto_cleanup'
];

try {
    $archiveModel = new \App\Models\ActivityLogArchive();

    // Archive old logs
    echo "Starting activity log archiving...\n";
    $archiveResult = $archiveModel->archiveOldLogs(
        $config['archive_after_days'],
        $config['archive_reason']
    );

    // Log archive results
    $logMessage = "[" . date('Y-m-d H:i:s') . "] ARCHIVE: {$archiveResult['message']}\n";
    error_log($logMessage);

    if ($archiveResult['success']) {
        echo "Archived: {$archiveResult['archived_count']} logs\n";

        // Clean up very old archives (only if archiving succeeded)
        echo "Starting archive cleanup...\n";
        $cleanupResult = $archiveModel->cleanupOldArchives($config['cleanup_after_days']);

        $logMessage = "[" . date('Y-m-d H:i:s') . "] CLEANUP: {$cleanupResult['message']}\n";
        error_log($logMessage);

        echo "Cleaned up: {$cleanupResult['deleted_count']} old archives\n";

        // Log final statistics
        $stats = $archiveModel->getArchiveStats();
        $logMessage = "[" . date('Y-m-d H:i:s') . "] STATS: Total archived: {$stats['total_archived']}, By reason: " .
            json_encode($stats['by_reason']) . "\n";
        error_log($logMessage);

        exit(0); // Success
    } else {
        echo "Archive operation failed: {$archiveResult['message']}\n";
        exit(1); // Failure
    }

} catch (Exception $e) {
    $errorMessage = "[" . date('Y-m-d H:i:s') . "] CRITICAL ERROR: " . $e->getMessage() . "\n";
    error_log($errorMessage);
    echo "Critical error: " . $e->getMessage() . "\n";
    exit(1);
}
?>


