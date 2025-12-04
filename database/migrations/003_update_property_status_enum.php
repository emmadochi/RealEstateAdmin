<?php
/**
 * Migration: Update Property Status ENUM
 * 
 * Adds more status options to the properties table status column
 */

if (!function_exists('up_003_update_property_status_enum')) {
function up_003_update_property_status_enum()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    // Modify the status ENUM to include new options
    $connection->query("
        ALTER TABLE properties 
        MODIFY COLUMN status ENUM(
            'available',
            'coming_soon',
            'listed',
            'under_offer',
            'negotiating',
            'reserved',
            'pending',
            'pending_approval',
            'sold',
            'rented',
            'withheld',
            'maintenance',
            'unlisted',
            'off_market'
        ) DEFAULT 'available'
    ");

    return true;
}
} // End if (!function_exists('up'))

if (!function_exists('down_003_update_property_status_enum')) {
function down_003_update_property_status_enum()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    // Revert to original status options
    $connection->query("
        ALTER TABLE properties 
        MODIFY COLUMN status ENUM(
            'available',
            'under_offer',
            'sold',
            'withheld'
        ) DEFAULT 'available'
    ");

    return true;
}
} // End if (!function_exists('down'))

