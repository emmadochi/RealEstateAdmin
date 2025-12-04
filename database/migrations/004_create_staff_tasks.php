<?php
/**
 * Migration: Create Staff Tasks Table
 *
 * Tracks individual tasks/targets assigned to staff and their progress.
 */

if (!function_exists('up_004_create_staff_tasks')) {
function up_004_create_staff_tasks()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("
        CREATE TABLE IF NOT EXISTS staff_tasks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT NULL,
            target_type ENUM('leads', 'properties', 'revenue', 'custom') DEFAULT 'custom',
            target_value DECIMAL(15,2) NULL,
            current_progress DECIMAL(15,2) DEFAULT 0,
            progress_percent INT DEFAULT 0,
            status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
            priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
            due_date DATE NULL,
            created_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            completed_at TIMESTAMP NULL,
            INDEX idx_staff_id (staff_id),
            INDEX idx_status (status),
            INDEX idx_due_date (due_date),
            INDEX idx_priority (priority),
            FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    return true;
}
}

if (!function_exists('down_004_create_staff_tasks')) {
function down_004_create_staff_tasks()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("DROP TABLE IF EXISTS staff_tasks");

    return true;
}
}


