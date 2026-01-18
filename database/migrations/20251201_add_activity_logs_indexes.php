<?php
/**
 * Migration: Add Activity Logs Performance Indexes
 *
 * Adds database indexes to improve activity logs query performance.
 */

return [
    'up' => "
        -- Add indexes to activity_logs table for better query performance
        ALTER TABLE `activity_logs`
        ADD INDEX `idx_user_action` (`user_id`, `action`),
        ADD INDEX `idx_created_at` (`created_at`),
        ADD INDEX `idx_model_type` (`model_type`),
        ADD INDEX `idx_action_created` (`action`, `created_at`),
        ADD INDEX `idx_user_created` (`user_id`, `created_at`),
        ADD INDEX `idx_ip_address` (`ip_address`);

        -- Add indexes to activity_logs_archive table
        ALTER TABLE `activity_logs_archive`
        ADD INDEX `idx_archive_user_action` (`user_id`, `action`),
        ADD INDEX `idx_archive_created_at` (`created_at`),
        ADD INDEX `idx_archive_model_type` (`model_type`),
        ADD INDEX `idx_archive_action_created` (`action`, `created_at`),
        ADD INDEX `idx_archive_user_created` (`user_id`, `created_at`),
        ADD INDEX `idx_archive_archived_at` (`archived_at`);
    ",

    'down' => "
        -- Remove indexes from activity_logs table
        ALTER TABLE `activity_logs`
        DROP INDEX `idx_user_action`,
        DROP INDEX `idx_created_at`,
        DROP INDEX `idx_model_type`,
        DROP INDEX `idx_action_created`,
        DROP INDEX `idx_user_created`,
        DROP INDEX `idx_ip_address`;

        -- Remove indexes from activity_logs_archive table
        ALTER TABLE `activity_logs_archive`
        DROP INDEX `idx_archive_user_action`,
        DROP INDEX `idx_archive_created_at`,
        DROP INDEX `idx_archive_model_type`,
        DROP INDEX `idx_archive_action_created`,
        DROP INDEX `idx_archive_user_created`,
        DROP INDEX `idx_archive_archived_at`;
    "
];


