<?php
/**
 * Seed: Admin User
 *
 * Creates default admin user.
 * Default password: admin123 (change after first login!)
 * This file is executed directly by database/seed.php when required.
 */

$db = \App\Core\Database::getInstance();
$connection = $db->getConnection();

// Check if admin already exists
$stmt = $connection->prepare("SELECT id FROM users WHERE email = ?");
$email = 'admin@realestate.com';
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "⚠ Admin user already exists\n";
    $stmt->close();
    return;
}

// Create admin user
$fullName = 'System Administrator';
$password = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]);
$role = 'admin';
$status = 'active';

$stmt = $connection->prepare("
    INSERT INTO users (full_name, email, password, role, status) 
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("sssss", $fullName, $email, $password, $role, $status);
$stmt->execute();
$stmt->close();

echo "✓ Admin user created\n";
echo "  Email: admin@realestate.com\n";
echo "  Password: admin123\n";
echo "  ⚠ IMPORTANT: Change password after first login!\n";

