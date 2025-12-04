<?php
/**
 * Migration: Create Office Documents Table
 *
 * Stores uploaded office documents (PDF, Word, Excel, etc.) for admin and staff use.
 */

if (!function_exists('up_006_create_office_documents_table')) {
function up_006_create_office_documents_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("
        CREATE TABLE IF NOT EXISTS office_documents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_name VARCHAR(255) NOT NULL,
            file_type VARCHAR(150) NOT NULL,
            file_size INT NULL,
            uploaded_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_uploaded_by (uploaded_by),
            INDEX idx_created_at (created_at),
            INDEX idx_file_type (file_type),
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    return true;
}
}

if (!function_exists('down_006_create_office_documents_table')) {
function down_006_create_office_documents_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("DROP TABLE IF EXISTS office_documents");

    return true;
}
}


