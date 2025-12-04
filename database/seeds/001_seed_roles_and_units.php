<?php
/**
 * Seed: Roles and Units
 *
 * Creates default roles and units.
 * This file is executed directly by database/seed.php when required.
 */

$db = \App\Core\Database::getInstance();
$connection = $db->getConnection();

    // Insert roles
    $roles = [
        ['role_name' => 'admin', 'description' => 'Super Administrator', 'permissions' => json_encode(['*'])],
        ['role_name' => 'head_marketer', 'description' => 'Head of Marketing Unit', 'permissions' => json_encode(['marketing.*', 'leads.*', 'properties.view'])],
        ['role_name' => 'head_media', 'description' => 'Head of Media Unit', 'permissions' => json_encode(['media.*'])],
        ['role_name' => 'head_accounting', 'description' => 'Head of Accounting Unit', 'permissions' => json_encode(['accounting.*', 'invoices.*', 'payments.*'])],
        ['role_name' => 'head_field', 'description' => 'Head of Field/Project Unit', 'permissions' => json_encode(['projects.*', 'field.*'])],
        ['role_name' => 'marketer', 'description' => 'Marketer', 'permissions' => json_encode(['leads.view', 'leads.create', 'leads.update', 'properties.view'])],
        ['role_name' => 'media', 'description' => 'Media Staff', 'permissions' => json_encode(['media.view', 'media.upload'])],
        ['role_name' => 'accounting', 'description' => 'Accounting Staff', 'permissions' => json_encode(['invoices.view', 'payments.view', 'payments.create'])],
        ['role_name' => 'field', 'description' => 'Field Staff', 'permissions' => json_encode(['projects.view', 'site_reports.create'])],
        ['role_name' => 'client', 'description' => 'External client/contact', 'permissions' => json_encode([])],
        ['role_name' => 'staff', 'description' => 'Regular Staff', 'permissions' => json_encode(['dashboard.view'])]
    ];

foreach ($roles as $role) {
    $stmt = $connection->prepare("
        INSERT INTO roles (role_name, description, permissions) 
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE description = VALUES(description), permissions = VALUES(permissions)
    ");
    $stmt->bind_param("sss", $role['role_name'], $role['description'], $role['permissions']);
    $stmt->execute();
    $stmt->close();
}

    // Insert units
    $units = [
        ['unit_name' => 'marketing', 'description' => 'Marketing Unit'],
        ['unit_name' => 'media', 'description' => 'Media Unit'],
        ['unit_name' => 'accounting', 'description' => 'Accounting Unit'],
        ['unit_name' => 'field', 'description' => 'Field/Project Unit']
    ];

foreach ($units as $unit) {
    $stmt = $connection->prepare("
        INSERT INTO units (unit_name, description) 
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE description = VALUES(description)
    ");
    $stmt->bind_param("ss", $unit['unit_name'], $unit['description']);
    $stmt->execute();
    $stmt->close();
}

echo "✓ Roles and units seeded\n";

