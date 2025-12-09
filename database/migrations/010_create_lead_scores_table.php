<?php
/**
 * Migration: Create lead_scores table
 * 
 * Stores AI-calculated lead scores and factors
 */

function up_010_create_lead_scores_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "CREATE TABLE IF NOT EXISTS lead_scores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        lead_id INT NOT NULL UNIQUE,
        score INT NOT NULL DEFAULT 0,
        grade VARCHAR(1) DEFAULT 'D',
        factors_json TEXT,
        calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_score (score),
        INDEX idx_grade (grade),
        INDEX idx_calculated_at (calculated_at),
        FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $connection->query($sql);
}

function down_010_create_lead_scores_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "DROP TABLE IF EXISTS lead_scores";
    $connection->query($sql);
}

