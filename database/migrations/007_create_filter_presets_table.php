<?php
/**
 * Migration: Create filter_presets table
 * 
 * Stores user-defined filter presets for various modules
 */

function up_007_create_filter_presets_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "CREATE TABLE IF NOT EXISTS filter_presets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        module VARCHAR(50) NOT NULL,
        name VARCHAR(255) NOT NULL,
        filters TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_user_module (user_id, module),
        INDEX idx_module (module),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $connection->query($sql);
}

function down_007_create_filter_presets_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "DROP TABLE IF EXISTS filter_presets";
    $connection->query($sql);
}


