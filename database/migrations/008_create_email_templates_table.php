<?php
/**
 * Migration: Create email_templates table
 * 
 * Stores email templates for lead communications
 */

function up_008_create_email_templates_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "CREATE TABLE IF NOT EXISTS email_templates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        subject VARCHAR(500) NOT NULL,
        body TEXT NOT NULL,
        category VARCHAR(50) DEFAULT 'general',
        tokens TEXT NULL,
        created_by INT NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_category (category),
        INDEX idx_created_by (created_by),
        INDEX idx_is_active (is_active),
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $connection->query($sql);
}

function down_008_create_email_templates_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "DROP TABLE IF EXISTS email_templates";
    $connection->query($sql);
}

