# Database Schema Documentation

## Overview

This document describes the complete database schema for the Real Estate Admin Portal.

## Entity Relationship Diagram

```
users ──┬── activity_logs
        ├── properties (created_by, assigned_to, approved_by)
        ├── leads (marketer_id)
        ├── media_requests (requested_by, assigned_to, approved_by)
        ├── media_assets (uploaded_by)
        ├── invoices (issued_by, client_id)
        ├── payments (recorded_by)
        ├── projects (created_by, assigned_to)
        ├── site_reports (created_by)
        ├── project_expenses (recorded_by)
        └── attendance (user_id, recorded_by)

properties ──┬── property_images
            ├── invoices
            └── projects

leads ─── lead_notes

invoices ─── payments

projects ──┬── site_reports
          └── project_expenses

media_requests ─── media_assets

roles (standalone)
units (standalone)
```

## Tables

### Core Tables

#### `users`
Stores all system users (admin, staff, clients).

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| full_name | VARCHAR(255) | User's full name |
| email | VARCHAR(255) | Unique email address |
| password | VARCHAR(255) | Hashed password |
| role | VARCHAR(50) | User role (admin, marketer, etc.) |
| unit | VARCHAR(50) | Unit assignment |
| phone | VARCHAR(20) | Phone number |
| status | ENUM | active, inactive, suspended |
| last_login | TIMESTAMP | Last login timestamp |
| password_reset_token | VARCHAR(255) | For password reset |
| password_reset_expires | TIMESTAMP | Token expiration |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

**Indexes:**
- `idx_email` (email)
- `idx_role` (role)
- `idx_unit` (unit)
- `idx_status` (status)

#### `roles`
System roles and their permissions.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| role_name | VARCHAR(50) | Unique role name |
| permissions | JSON | Permission array |
| description | TEXT | Role description |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `units`
Organizational units.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| unit_name | VARCHAR(50) | Unique unit name |
| description | TEXT | Unit description |
| head_user_id | INT | Head of unit (FK to users) |
| status | ENUM | active, inactive |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `activity_logs`
Audit trail for all user actions.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| user_id | INT | User who performed action (FK) |
| action | VARCHAR(100) | Action type (login, create, update, etc.) |
| model_type | VARCHAR(100) | Model/table name |
| model_id | INT | Record ID |
| description | TEXT | Action description |
| ip_address | VARCHAR(45) | User's IP address |
| user_agent | TEXT | User's browser/agent |
| created_at | TIMESTAMP | Action timestamp |

### Business Tables

#### `properties`
Property listings.

| Column | Type | Description |
|--------|------|-------------|
| property_id | INT | Primary key |
| title | VARCHAR(255) | Property title |
| description | TEXT | Property description |
| price | DECIMAL(15,2) | Property price |
| type | VARCHAR(100) | Property type |
| location | VARCHAR(255) | Property location |
| bedrooms | INT | Number of bedrooms |
| bathrooms | INT | Number of bathrooms |
| area_sqft | DECIMAL(10,2) | Area in square feet |
| status | ENUM | available, under_offer, sold, withheld |
| assigned_to | INT | Assigned marketer (FK) |
| created_by | INT | Creator (FK) |
| approved_by | INT | Approver (FK) |
| approved_at | TIMESTAMP | Approval timestamp |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `property_images`
Property image attachments.

| Column | Type | Description |
|--------|------|-------------|
| image_id | INT | Primary key |
| property_id | INT | Property (FK) |
| file_path | VARCHAR(500) | Image file path |
| is_primary | TINYINT(1) | Primary image flag |
| uploaded_by | INT | Uploader (FK) |
| created_at | TIMESTAMP | Upload timestamp |

#### `leads`
Sales leads.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| full_name | VARCHAR(255) | Lead's name |
| phone | VARCHAR(20) | Phone number |
| email | VARCHAR(255) | Email address |
| interest | VARCHAR(255) | Interest description |
| source | VARCHAR(100) | Lead source |
| status | ENUM | new, contacted, qualified, converted, lost |
| marketer_id | INT | Assigned marketer (FK) |
| score | INT | Lead score |
| next_followup | DATE | Next follow-up date |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `lead_notes`
Notes for leads.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| lead_id | INT | Lead (FK) |
| note | TEXT | Note content |
| created_by | INT | Creator (FK) |
| created_at | TIMESTAMP | Creation timestamp |

#### `media_requests`
Media creation requests.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| type | VARCHAR(100) | Request type |
| title | VARCHAR(255) | Request title |
| description | TEXT | Request description |
| requested_by | INT | Requester (FK) |
| assigned_to | INT | Assigned to (FK) |
| status | ENUM | pending, approved, rejected, completed |
| approved_by | INT | Approver (FK) |
| approved_at | TIMESTAMP | Approval timestamp |
| completed_at | TIMESTAMP | Completion timestamp |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `media_assets`
Media files (images, videos, graphics).

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| title | VARCHAR(255) | Asset title |
| file_path | VARCHAR(500) | File path |
| file_type | VARCHAR(100) | File type |
| file_size | INT | File size in bytes |
| request_id | INT | Related request (FK) |
| uploaded_by | INT | Uploader (FK) |
| created_at | TIMESTAMP | Upload timestamp |

#### `invoices`
Financial invoices.

| Column | Type | Description |
|--------|------|-------------|
| invoice_id | INT | Primary key |
| invoice_number | VARCHAR(50) | Unique invoice number |
| client_id | INT | Client (FK to users) |
| property_id | INT | Related property (FK) |
| amount | DECIMAL(15,2) | Invoice amount |
| tax | DECIMAL(15,2) | Tax amount |
| total_amount | DECIMAL(15,2) | Total amount |
| status | ENUM | pending, paid, overdue, cancelled |
| due_date | DATE | Due date |
| issued_by | INT | Issuer (FK) |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `payments`
Payment records.

| Column | Type | Description |
|--------|------|-------------|
| payment_id | INT | Primary key |
| invoice_id | INT | Invoice (FK) |
| amount | DECIMAL(15,2) | Payment amount |
| method | ENUM | cash, bank_transfer, cheque, card |
| reference_number | VARCHAR(100) | Payment reference |
| payment_date | DATE | Payment date |
| recorded_by | INT | Recorder (FK) |
| notes | TEXT | Payment notes |
| created_at | TIMESTAMP | Recording timestamp |

#### `projects`
Project/field work tracking.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| property_id | INT | Related property (FK) |
| title | VARCHAR(255) | Project title |
| stage | VARCHAR(100) | Project stage |
| start_date | DATE | Start date |
| end_date | DATE | End date |
| progress | INT | Progress percentage (0-100) |
| budget | DECIMAL(15,2) | Project budget |
| assigned_to | INT | Assigned to (FK) |
| created_by | INT | Creator (FK) |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

#### `site_reports`
Field/site reports.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| project_id | INT | Project (FK) |
| title | VARCHAR(255) | Report title |
| description | TEXT | Report description |
| file_path | VARCHAR(500) | Report file path |
| report_date | DATE | Report date |
| created_by | INT | Creator (FK) |
| created_at | TIMESTAMP | Creation timestamp |

#### `project_expenses`
Project expense tracking.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| project_id | INT | Project (FK) |
| description | TEXT | Expense description |
| amount | DECIMAL(15,2) | Expense amount |
| expense_date | DATE | Expense date |
| category | VARCHAR(100) | Expense category |
| recorded_by | INT | Recorder (FK) |
| receipt_path | VARCHAR(500) | Receipt file path |
| created_at | TIMESTAMP | Recording timestamp |

#### `staff_units`
Staff unit assignments.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| staff_id | INT | Staff member (FK) |
| unit | VARCHAR(50) | Unit name |
| role | VARCHAR(50) | Role in unit |
| status | ENUM | active, inactive |
| assigned_at | TIMESTAMP | Assignment timestamp |

#### `attendance`
Staff attendance tracking.

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| user_id | INT | User (FK) |
| date | DATE | Attendance date |
| check_in | TIME | Check-in time |
| check_out | TIME | Check-out time |
| status | ENUM | present, absent, late, half_day |
| notes | TEXT | Attendance notes |
| recorded_by | INT | Recorder (FK) |
| created_at | TIMESTAMP | Recording timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

## Foreign Key Relationships

All foreign keys use appropriate ON DELETE actions:
- `CASCADE`: Delete related records when parent is deleted
- `SET NULL`: Set foreign key to NULL when parent is deleted
- `RESTRICT`: Prevent deletion if related records exist

## Indexes

All tables have appropriate indexes on:
- Primary keys (automatic)
- Foreign keys
- Frequently queried columns (status, email, dates)
- Composite indexes for common query patterns

## Migration System

Use `php database/migrate.php` to run migrations:
- `php database/migrate.php up` - Run all migrations
- `php database/migrate.php down` - Roll back all migrations
- `php database/migrate.php fresh` - Drop all and re-run

## Seeding

Use `php database/seed.php` to populate initial data:
- Default roles and units
- Admin user (email: admin@realestate.com, password: admin123)

---

**Note:** Change the default admin password immediately after first login!

