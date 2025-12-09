<?php
/**
 * Migration: Create email_logs table
 * 
 * Tracks email activity (sends, opens, clicks, bounces)
 */

function up_009_create_email_logs_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "CREATE TABLE IF NOT EXISTS email_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        lead_id INT NOT NULL,
        user_id INT NOT NULL,
        template_id INT NULL,
        subject VARCHAR(500) NOT NULL,
        body TEXT NOT NULL,
        status ENUM('pending', 'sent', 'delivered', 'bounced', 'failed') DEFAULT 'pending',
        sent_at TIMESTAMP NULL,
        opened_at TIMESTAMP NULL,
        clicked_at TIMESTAMP NULL,
        bounce_reason TEXT NULL,
        tracking_id VARCHAR(100) UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_lead (lead_id),
        INDEX idx_user (user_id),
        INDEX idx_template (template_id),
        INDEX idx_status (status),
        INDEX idx_tracking (tracking_id),
        INDEX idx_sent_at (sent_at),
        FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
        FOREIGN KEY (template_id) REFERENCES email_templates(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $connection->query($sql);
}

function down_009_create_email_logs_table()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $sql = "DROP TABLE IF EXISTS email_logs";
    $connection->query($sql);
}

