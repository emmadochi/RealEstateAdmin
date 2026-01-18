<?php
/**
 * Migration: Create Activity Log Archive Table
 *
 * Stores archived activity logs for long-term storage and historical analysis.
 */

return [
    'up' => "
        CREATE TABLE `activity_logs_archive` (
            `id` int(11) NOT NULL,
            `user_id` int(11) DEFAULT NULL,
            `action` varchar(50) NOT NULL,
            `description` text,
            `model_type` varchar(50) DEFAULT NULL,
            `model_id` int(11) DEFAULT NULL,
            `ip_address` varchar(45) DEFAULT NULL,
            `user_agent` text,
            `created_at` datetime NOT NULL,
            `archived_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            `archive_reason` varchar(100) DEFAULT 'auto_cleanup',
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `action` (`action`),
            KEY `model_type` (`model_type`),
            KEY `created_at` (`created_at`),
            KEY `archived_at` (`archived_at`),
            KEY `archive_reason` (`archive_reason`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ",

    'down' => "
        DROP TABLE IF EXISTS `activity_logs_archive`;
    "
];


