<?php
/**
 * Migration: Create Report Templates Table
 *
 * Stores saved report configurations that users can reuse.
 */

return [
    'up' => "
        CREATE TABLE `report_templates` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `name` varchar(255) NOT NULL,
            `description` text,
            `report_type` varchar(50) NOT NULL,
            `filters` text,
            `format` enum('pdf','csv','excel') DEFAULT 'pdf',
            `is_public` tinyint(1) DEFAULT 0,
            `is_default` tinyint(1) DEFAULT 0,
            `usage_count` int(11) DEFAULT 0,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `report_type` (`report_type`),
            KEY `is_public` (`is_public`),
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ",

    'down' => "
        DROP TABLE IF EXISTS `report_templates`;
    "
];


