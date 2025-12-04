<?php
/**
 * Migration: Create Proposals Table
 * 
 * Allows heads of departments to submit proposals (images, PDFs, DOC files)
 * for admin review and approval
 */

if (!function_exists('up_005_create_proposals_table')) {
function up_005_create_proposals_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("
        CREATE TABLE IF NOT EXISTS proposals (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_type VARCHAR(100) NOT NULL,
            file_name VARCHAR(255) NOT NULL,
            file_size INT NULL,
            submitted_by INT NOT NULL,
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            reviewed_by INT NULL,
            reviewed_at TIMESTAMP NULL,
            review_notes TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_submitted_by (submitted_by),
            INDEX idx_status (status),
            INDEX idx_reviewed_by (reviewed_by),
            INDEX idx_file_type (file_type),
            INDEX idx_created_at (created_at),
            FOREIGN KEY (submitted_by) REFERENCES users(id) ON DELETE RESTRICT,
            FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    return true;
}
}

if (!function_exists('down_005_create_proposals_table')) {
function down_005_create_proposals_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("DROP TABLE IF EXISTS proposals");

    return true;
}
}

