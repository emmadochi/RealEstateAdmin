<?php
/**
 * Application Constants
 * 
 * Define all constants used throughout the application
 */

// User Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_HEAD_MARKETER', 'head_marketer');
define('ROLE_HEAD_MEDIA', 'head_media');
define('ROLE_HEAD_ACCOUNTING', 'head_accounting');
define('ROLE_HEAD_FIELD', 'head_field');
define('ROLE_MARKETER', 'marketer');
define('ROLE_MEDIA', 'media');
define('ROLE_ACCOUNTING', 'accounting');
define('ROLE_FIELD', 'field');
define('ROLE_CLIENT', 'client');
define('ROLE_STAFF', 'staff');

// Units
define('UNIT_MARKETING', 'marketing');
define('UNIT_MEDIA', 'media');
define('UNIT_ACCOUNTING', 'accounting');
define('UNIT_FIELD', 'field');

// Property Status
define('PROPERTY_AVAILABLE', 'available');
define('PROPERTY_UNDER_OFFER', 'under_offer');
define('PROPERTY_SOLD', 'sold');
define('PROPERTY_WITHHELD', 'withheld');
define('PROPERTY_RESERVED', 'reserved');
define('PROPERTY_PENDING', 'pending');
define('PROPERTY_NEGOTIATING', 'negotiating');
define('PROPERTY_LISTED', 'listed');
define('PROPERTY_UNLISTED', 'unlisted');
define('PROPERTY_MAINTENANCE', 'maintenance');
define('PROPERTY_RENTED', 'rented');
define('PROPERTY_COMING_SOON', 'coming_soon');
define('PROPERTY_OFF_MARKET', 'off_market');
define('PROPERTY_PENDING_APPROVAL', 'pending_approval');

// Lead Status
define('LEAD_NEW', 'new');
define('LEAD_CONTACTED', 'contacted');
define('LEAD_QUALIFIED', 'qualified');
define('LEAD_CONVERTED', 'converted');
define('LEAD_LOST', 'lost');

// Media Request Status
define('MEDIA_REQUEST_PENDING', 'pending');
define('MEDIA_REQUEST_APPROVED', 'approved');
define('MEDIA_REQUEST_REJECTED', 'rejected');
define('MEDIA_REQUEST_COMPLETED', 'completed');

// Invoice Status
define('INVOICE_PENDING', 'pending');
define('INVOICE_PAID', 'paid');
define('INVOICE_OVERDUE', 'overdue');
define('INVOICE_CANCELLED', 'cancelled');

// Payment Methods
define('PAYMENT_CASH', 'cash');
define('PAYMENT_BANK_TRANSFER', 'bank_transfer');
define('PAYMENT_CHEQUE', 'cheque');
define('PAYMENT_CARD', 'card');

// User Status
define('USER_ACTIVE', 'active');
define('USER_INACTIVE', 'inactive');
define('USER_SUSPENDED', 'suspended');

// Project Stages
define('PROJECT_PLANNING', 'planning');
define('PROJECT_FOUNDATION', 'foundation');
define('PROJECT_CONSTRUCTION', 'construction');
define('PROJECT_FINISHING', 'finishing');
define('PROJECT_COMPLETED', 'completed');
define('PROJECT_ON_HOLD', 'on_hold');

// Activity Log Actions
define('ACTION_LOGIN', 'login');
define('ACTION_LOGOUT', 'logout');
define('ACTION_CREATE', 'create');
define('ACTION_UPDATE', 'update');
define('ACTION_DELETE', 'delete');
define('ACTION_VIEW', 'view');
define('ACTION_UPLOAD', 'upload');
define('ACTION_APPROVE', 'approve');
define('ACTION_REJECT', 'reject');

