<?php
/**
 * Migration: Add Profile Image to Users
 * 
 * Adds profile_image column to users table
 */

if (!function_exists('up_003_add_profile_image_to_users')) {
function up_003_add_profile_image_to_users()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    // Check if column already exists
    $result = $connection->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
    if ($result->num_rows > 0) {
        return true; // Column already exists
    }

    // Add profile_image column to users table
    $connection->query("
        ALTER TABLE users 
        ADD COLUMN profile_image VARCHAR(255) NULL AFTER phone
    ");

    return true;
}
}

if (!function_exists('down_003_add_profile_image_to_users')) {
function down_003_add_profile_image_to_users()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    // Check if column exists before dropping
    $result = $connection->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
    if ($result->num_rows == 0) {
        return true; // Column doesn't exist
    }

    // Remove profile_image column
    $connection->query("
        ALTER TABLE users 
        DROP COLUMN profile_image
    ");

    return true;
}
}

