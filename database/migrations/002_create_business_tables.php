<?php
/**
 * Migration: Create Business Tables
 * 
 * Creates properties, leads, media, accounting, projects, and staff tables
 */

if (!function_exists('up_002_create_business_tables')) {
function up_002_create_business_tables()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    // Create properties table
    $connection->query("
        CREATE TABLE IF NOT EXISTS properties (
            property_id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(15, 2) NOT NULL,
            type VARCHAR(100) NOT NULL,
            location VARCHAR(255) NULL,
            bedrooms INT NULL,
            bathrooms INT NULL,
            area_sqft DECIMAL(10, 2) NULL,
            status ENUM('available', 'under_offer', 'sold', 'withheld') DEFAULT 'available',
            assigned_to INT NULL,
            created_by INT NOT NULL,
            approved_by INT NULL,
            approved_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_status (status),
            INDEX idx_assigned_to (assigned_to),
            INDEX idx_created_by (created_by),
            INDEX idx_type (type),
            INDEX idx_price (price),
            FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
            FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create property_images table
    $connection->query("
        CREATE TABLE IF NOT EXISTS property_images (
            image_id INT AUTO_INCREMENT PRIMARY KEY,
            property_id INT NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            is_primary TINYINT(1) DEFAULT 0,
            uploaded_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_property_id (property_id),
            INDEX idx_is_primary (is_primary),
            FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE CASCADE,
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create leads table
    $connection->query("
        CREATE TABLE IF NOT EXISTS leads (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(255) NULL,
            interest VARCHAR(255) NULL,
            source VARCHAR(100) NULL,
            status ENUM('new', 'contacted', 'qualified', 'converted', 'lost') DEFAULT 'new',
            marketer_id INT NULL,
            score INT DEFAULT 0,
            next_followup DATE NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_status (status),
            INDEX idx_marketer_id (marketer_id),
            INDEX idx_email (email),
            INDEX idx_phone (phone),
            INDEX idx_next_followup (next_followup),
            INDEX idx_created_at (created_at),
            FOREIGN KEY (marketer_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create lead_notes table
    $connection->query("
        CREATE TABLE IF NOT EXISTS lead_notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            lead_id INT NOT NULL,
            note TEXT NOT NULL,
            created_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_lead_id (lead_id),
            INDEX idx_created_at (created_at),
            FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create media_requests table
    $connection->query("
        CREATE TABLE IF NOT EXISTS media_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            type VARCHAR(100) NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            requested_by INT NOT NULL,
            assigned_to INT NULL,
            status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
            approved_by INT NULL,
            approved_at TIMESTAMP NULL,
            completed_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_status (status),
            INDEX idx_requested_by (requested_by),
            INDEX idx_assigned_to (assigned_to),
            INDEX idx_type (type),
            FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE RESTRICT,
            FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create media_assets table
    $connection->query("
        CREATE TABLE IF NOT EXISTS media_assets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            file_path VARCHAR(500) NOT NULL,
            file_type VARCHAR(100) NOT NULL,
            file_size INT NULL,
            request_id INT NULL,
            uploaded_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_file_type (file_type),
            INDEX idx_request_id (request_id),
            INDEX idx_uploaded_by (uploaded_by),
            INDEX idx_created_at (created_at),
            FOREIGN KEY (request_id) REFERENCES media_requests(id) ON DELETE SET NULL,
            FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create invoices table
    $connection->query("
        CREATE TABLE IF NOT EXISTS invoices (
            invoice_id INT AUTO_INCREMENT PRIMARY KEY,
            invoice_number VARCHAR(50) NOT NULL UNIQUE,
            client_id INT NULL,
            property_id INT NULL,
            amount DECIMAL(15, 2) NOT NULL,
            tax DECIMAL(15, 2) DEFAULT 0,
            total_amount DECIMAL(15, 2) NOT NULL,
            status ENUM('pending', 'paid', 'overdue', 'cancelled') DEFAULT 'pending',
            due_date DATE NULL,
            issued_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_invoice_number (invoice_number),
            INDEX idx_status (status),
            INDEX idx_client_id (client_id),
            INDEX idx_property_id (property_id),
            INDEX idx_due_date (due_date),
            FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE SET NULL,
            FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create payments table
    $connection->query("
        CREATE TABLE IF NOT EXISTS payments (
            payment_id INT AUTO_INCREMENT PRIMARY KEY,
            invoice_id INT NOT NULL,
            amount DECIMAL(15, 2) NOT NULL,
            method ENUM('cash', 'bank_transfer', 'cheque', 'card') NOT NULL,
            reference_number VARCHAR(100) NULL,
            payment_date DATE NOT NULL,
            recorded_by INT NOT NULL,
            notes TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_invoice_id (invoice_id),
            INDEX idx_payment_date (payment_date),
            INDEX idx_method (method),
            FOREIGN KEY (invoice_id) REFERENCES invoices(invoice_id) ON DELETE RESTRICT,
            FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create projects table
    $connection->query("
        CREATE TABLE IF NOT EXISTS projects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            property_id INT NULL,
            title VARCHAR(255) NOT NULL,
            stage VARCHAR(100) NOT NULL,
            start_date DATE NULL,
            end_date DATE NULL,
            progress INT DEFAULT 0,
            budget DECIMAL(15, 2) NULL,
            assigned_to INT NULL,
            created_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_property_id (property_id),
            INDEX idx_stage (stage),
            INDEX idx_assigned_to (assigned_to),
            INDEX idx_progress (progress),
            FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE SET NULL,
            FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create site_reports table
    $connection->query("
        CREATE TABLE IF NOT EXISTS site_reports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            project_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            file_path VARCHAR(500) NULL,
            report_date DATE NOT NULL,
            created_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_project_id (project_id),
            INDEX idx_report_date (report_date),
            INDEX idx_created_at (created_at),
            FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create project_expenses table
    $connection->query("
        CREATE TABLE IF NOT EXISTS project_expenses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            project_id INT NOT NULL,
            description TEXT NOT NULL,
            amount DECIMAL(15, 2) NOT NULL,
            expense_date DATE NOT NULL,
            category VARCHAR(100) NULL,
            recorded_by INT NOT NULL,
            receipt_path VARCHAR(500) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_project_id (project_id),
            INDEX idx_expense_date (expense_date),
            INDEX idx_category (category),
            FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
            FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create staff_units table (junction table for staff assignments)
    $connection->query("
        CREATE TABLE IF NOT EXISTS staff_units (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            unit VARCHAR(50) NOT NULL,
            role VARCHAR(50) NOT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_staff_id (staff_id),
            INDEX idx_unit (unit),
            INDEX idx_role (role),
            INDEX idx_status (status),
            FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Create attendance table
    $connection->query("
        CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            date DATE NOT NULL,
            check_in TIME NULL,
            check_out TIME NULL,
            status ENUM('present', 'absent', 'late', 'half_day') DEFAULT 'present',
            notes TEXT NULL,
            recorded_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_date (user_id, date),
            INDEX idx_user_id (user_id),
            INDEX idx_date (date),
            INDEX idx_status (status),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    return true;
}
} // End if (!function_exists('up'))

if (!function_exists('down')) {
function down()
{
    $db = \App\Core\Database::getInstance();
    $connection = $db->getConnection();

    $connection->query("DROP TABLE IF EXISTS attendance");
    $connection->query("DROP TABLE IF EXISTS staff_units");
    $connection->query("DROP TABLE IF EXISTS project_expenses");
    $connection->query("DROP TABLE IF EXISTS site_reports");
    $connection->query("DROP TABLE IF EXISTS projects");
    $connection->query("DROP TABLE IF EXISTS payments");
    $connection->query("DROP TABLE IF EXISTS invoices");
    $connection->query("DROP TABLE IF EXISTS media_assets");
    $connection->query("DROP TABLE IF EXISTS media_requests");
    $connection->query("DROP TABLE IF EXISTS lead_notes");
    $connection->query("DROP TABLE IF EXISTS leads");
    $connection->query("DROP TABLE IF EXISTS property_images");
    $connection->query("DROP TABLE IF EXISTS properties");

    return true;
}
} // End if (!function_exists('down'))

