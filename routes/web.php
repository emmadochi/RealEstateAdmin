<?php
/**
 * Web Routes
 * 
 * Define all application routes here
 * This file is included in index.php where $router is available
 */

use App\Middleware\AuthMiddleware;
use App\Middleware\RBACMiddleware;

// Public routes
$router->get('/', function() {
    // Redirect to login using configured base URL so it works from subdirectory
    $config = require __DIR__ . '/../config/config.php';
    $baseUrl = rtrim($config['base_url'], '/');
    header('Location: ' . $baseUrl . '/login');
    exit;
});

// Authentication routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->get('/forgot-password', 'AuthController@showForgotPassword');
$router->post('/forgot-password', 'AuthController@forgotPassword');
$router->get('/reset-password', 'AuthController@showResetPassword');
$router->post('/reset-password', 'AuthController@resetPassword');

// Protected routes
$router->get('/dashboard', 'DashboardController@index', [AuthMiddleware::class]);

// Profile routes
$router->get('/profile', 'ProfileController@index', [AuthMiddleware::class]);
$router->put('/profile', 'ProfileController@update', [AuthMiddleware::class]);
$router->post('/profile/password', 'ProfileController@updatePassword', [AuthMiddleware::class]);

// Notification routes
$router->get('/notifications', 'NotificationController@index', [AuthMiddleware::class]);

// Property routes
$router->get('/properties', 'PropertyController@index', [AuthMiddleware::class]);
$router->get('/properties/create', 'PropertyController@create', [AuthMiddleware::class]);
$router->post('/properties', 'PropertyController@store', [AuthMiddleware::class]);
$router->get('/properties/{id}', 'PropertyController@show', [AuthMiddleware::class]);
$router->get('/properties/{id}/edit', 'PropertyController@edit', [AuthMiddleware::class]);
$router->put('/properties/{id}', 'PropertyController@update', [AuthMiddleware::class]);
$router->delete('/properties/{id}', 'PropertyController@delete', [AuthMiddleware::class]);
$router->post('/properties/{id}/approve', 'PropertyController@approve', [AuthMiddleware::class]);
$router->post('/properties/{propertyId}/images/{imageId}/set-primary', 'PropertyController@setPrimaryImage', [AuthMiddleware::class]);
$router->delete('/properties/{propertyId}/images/{imageId}', 'PropertyController@deleteImage', [AuthMiddleware::class]);

// Lead routes
$router->get('/leads', 'LeadController@index', [AuthMiddleware::class]);
$router->get('/leads/create', 'LeadController@create', [AuthMiddleware::class]);
$router->post('/leads', 'LeadController@store', [AuthMiddleware::class]);
$router->get('/leads/{id}', 'LeadController@show', [AuthMiddleware::class]);
$router->get('/leads/{id}/edit', 'LeadController@edit', [AuthMiddleware::class]);
$router->put('/leads/{id}', 'LeadController@update', [AuthMiddleware::class]);
$router->delete('/leads/{id}', 'LeadController@delete', [AuthMiddleware::class]);
$router->post('/leads/{id}/assign', 'LeadController@assign', [AuthMiddleware::class]);
$router->post('/leads/{id}/notes', 'LeadController@addNote', [AuthMiddleware::class]);
$router->get('/leads/import', 'LeadController@showImport', [AuthMiddleware::class]);
$router->post('/leads/import', 'LeadController@importCSV', [AuthMiddleware::class]);
$router->get('/leads/export', 'LeadController@export', [AuthMiddleware::class]);

// Lead Email routes
$router->get('/leads/email/compose', 'LeadEmailController@compose', [AuthMiddleware::class]);
$router->get('/leads/{id}/email/compose', 'LeadEmailController@compose', [AuthMiddleware::class]);
$router->post('/leads/email/send', 'LeadEmailController@send', [AuthMiddleware::class]);
$router->post('/leads/email/send-bulk', 'LeadEmailController@sendBulk', [AuthMiddleware::class]);
$router->get('/leads/email/templates', 'LeadEmailController@templates', [AuthMiddleware::class]);
$router->get('/leads/email/templates/create', 'LeadEmailController@templateCreate', [AuthMiddleware::class]);
$router->get('/leads/email/templates/{id}/edit', 'LeadEmailController@templateEdit', [AuthMiddleware::class]);
$router->post('/leads/email/templates', 'LeadEmailController@templateStore', [AuthMiddleware::class]);
$router->post('/leads/email/templates/{id}', 'LeadEmailController@templateUpdate', [AuthMiddleware::class]);
$router->delete('/leads/email/templates/{id}', 'LeadEmailController@templateDelete', [AuthMiddleware::class]);
$router->get('/leads/email/history', 'LeadEmailController@history', [AuthMiddleware::class]);
$router->get('/leads/{id}/email/history', 'LeadEmailController@history', [AuthMiddleware::class]);
$router->get('/leads/email/templates/preview', 'LeadEmailController@templatePreview', [AuthMiddleware::class]);
$router->post('/leads/email/generate-ai', 'LeadEmailController@generateAIEmail', [AuthMiddleware::class]);
// Email tracking routes (public - no auth required for tracking pixels)
$router->get('/email/track/open/{trackingId}', 'LeadEmailController@trackOpen');
$router->get('/email/track/click/{trackingId}', 'LeadEmailController@trackClick');

// Accounting routes
$router->get('/accounting/invoices', 'AccountingController@invoices', [AuthMiddleware::class]);
$router->get('/accounting/invoices/create', 'AccountingController@createInvoice', [AuthMiddleware::class]);
$router->post('/accounting/invoices', 'AccountingController@storeInvoice', [AuthMiddleware::class]);
$router->get('/accounting/invoices/{id}/edit', 'AccountingController@editInvoice', [AuthMiddleware::class]);
$router->put('/accounting/invoices/{id}', 'AccountingController@updateInvoice', [AuthMiddleware::class]);
$router->delete('/accounting/invoices/{id}', 'AccountingController@deleteInvoice', [AuthMiddleware::class]);

$router->get('/accounting/payments', 'AccountingController@payments', [AuthMiddleware::class]);
$router->get('/accounting/payments/create', 'AccountingController@recordPaymentForm', [AuthMiddleware::class]);
$router->post('/accounting/payments', 'AccountingController@storePayment', [AuthMiddleware::class]);

$router->get('/accounting/receipts', 'AccountingController@receipts', [AuthMiddleware::class]);
$router->get('/accounting/receipts/{id}', 'AccountingController@downloadReceipt', [AuthMiddleware::class]);

// Client routes (for invoicing - Admin/Accounting)
$router->get('/clients', 'ClientController@index', [AuthMiddleware::class]);
$router->get('/clients/create', 'ClientController@create', [AuthMiddleware::class]);
$router->post('/clients', 'ClientController@store', [AuthMiddleware::class]);
$router->get('/clients/{id}', 'ClientController@show', [AuthMiddleware::class]);
$router->get('/clients/{id}/edit', 'ClientController@edit', [AuthMiddleware::class]);
$router->put('/clients/{id}', 'ClientController@update', [AuthMiddleware::class]);
$router->delete('/clients/{id}', 'ClientController@delete', [AuthMiddleware::class]);

// Client Portal routes (for clients to view their own data)
$router->get('/clients/invoices', 'ClientController@invoices', [AuthMiddleware::class]);
$router->get('/clients/payments', 'ClientController@payments', [AuthMiddleware::class]);
$router->get('/clients/properties', 'ClientController@properties', [AuthMiddleware::class]);
$router->get('/clients/profile', 'ClientController@profile', [AuthMiddleware::class]);
$router->put('/clients/profile', 'ClientController@updateProfile', [AuthMiddleware::class]);

// Media routes
$router->get('/media/assets', 'MediaController@assets', [AuthMiddleware::class]);
$router->get('/media/upload', 'MediaController@showUpload', [AuthMiddleware::class]);
$router->post('/media/upload', 'MediaController@upload', [AuthMiddleware::class]);
$router->delete('/media/assets/{id}', 'MediaController@deleteAsset', [AuthMiddleware::class]);
$router->get('/media/requests', 'MediaController@requests', [AuthMiddleware::class]);
$router->get('/media/requests/create', 'MediaController@showRequestForm', [AuthMiddleware::class]);
$router->post('/media/requests', 'MediaController@createRequest', [AuthMiddleware::class]);
$router->get('/media/requests/{id}', 'MediaController@showRequest', [AuthMiddleware::class]);
$router->post('/media/requests/{id}/approve', 'MediaController@approveRequest', [AuthMiddleware::class]);
$router->post('/media/requests/{id}/reject', 'MediaController@rejectRequest', [AuthMiddleware::class]);
$router->post('/media/requests/{id}/complete', 'MediaController@completeRequest', [AuthMiddleware::class]);

// Project routes
// NOTE: More specific routes like /projects/reports MUST come before /projects/{id}
$router->get('/projects', 'ProjectController@index', [AuthMiddleware::class]);
$router->get('/projects/create', 'ProjectController@create', [AuthMiddleware::class]);
$router->post('/projects', 'ProjectController@store', [AuthMiddleware::class]);

// Site reports (project reports)
$router->get('/projects/reports', 'ProjectController@reports', [AuthMiddleware::class]);
$router->get('/projects/reports/create', 'ProjectController@createReport', [AuthMiddleware::class]);
$router->post('/projects/reports', 'ProjectController@storeReport', [AuthMiddleware::class]);
$router->get('/projects/reports/{id}', 'ProjectController@showReport', [AuthMiddleware::class]);
$router->delete('/projects/reports/{id}', 'ProjectController@deleteReport', [AuthMiddleware::class]);

// Project detail and maintenance routes
$router->get('/projects/{id}', 'ProjectController@show', [AuthMiddleware::class]);
$router->get('/projects/{id}/edit', 'ProjectController@edit', [AuthMiddleware::class]);
$router->put('/projects/{id}', 'ProjectController@update', [AuthMiddleware::class]);
$router->delete('/projects/{id}', 'ProjectController@delete', [AuthMiddleware::class]);
$router->post('/projects/{id}/progress', 'ProjectController@updateProgress', [AuthMiddleware::class]);

// Staff routes
$router->get('/staff', 'StaffController@index', [AuthMiddleware::class]);
$router->get('/staff/create', 'StaffController@create', [AuthMiddleware::class]);
$router->post('/staff', 'StaffController@store', [AuthMiddleware::class]);
$router->get('/staff/{id}', 'StaffController@show', [AuthMiddleware::class]);
$router->post('/staff/{id}/tasks', 'StaffController@assignTask', [AuthMiddleware::class]);
$router->post('/staff/{staffId}/tasks/{taskId}', 'StaffController@updateTask', [AuthMiddleware::class]);

// Office Documents routes
$router->get('/office-documents', 'OfficeDocumentController@index', [AuthMiddleware::class]);
$router->get('/office-documents/create', 'OfficeDocumentController@create', [AuthMiddleware::class]);
$router->post('/office-documents', 'OfficeDocumentController@store', [AuthMiddleware::class]);
$router->get('/office-documents/{id}/preview', 'OfficeDocumentController@preview', [AuthMiddleware::class]);
$router->get('/office-documents/{id}/download', 'OfficeDocumentController@download', [AuthMiddleware::class]);

// Proposal routes
$router->get('/proposals', 'ProposalController@index', [AuthMiddleware::class]);
$router->get('/proposals/create', 'ProposalController@create', [AuthMiddleware::class]);
$router->post('/proposals', 'ProposalController@store', [AuthMiddleware::class]);
$router->get('/proposals/{id}', 'ProposalController@show', [AuthMiddleware::class]);
$router->post('/proposals/{id}/approve', 'ProposalController@approve', [AuthMiddleware::class]);
$router->post('/proposals/{id}/reject', 'ProposalController@reject', [AuthMiddleware::class]);
$router->delete('/proposals/{id}', 'ProposalController@delete', [AuthMiddleware::class]);

// Office Documents routes
$router->get('/office-documents', 'OfficeDocumentController@index', [AuthMiddleware::class]);
$router->get('/office-documents/create', 'OfficeDocumentController@create', [AuthMiddleware::class]);
$router->post('/office-documents', 'OfficeDocumentController@store', [AuthMiddleware::class]);
$router->get('/office-documents/{id}/preview', 'OfficeDocumentController@preview', [AuthMiddleware::class]);
$router->get('/office-documents/{id}/download', 'OfficeDocumentController@download', [AuthMiddleware::class]);

// Reports routes
$router->get('/reports', 'ReportsController@index', [AuthMiddleware::class]);
$router->get('/reports/financial', 'ReportsController@financial', [AuthMiddleware::class]);
$router->get('/reports/lead-conversion', 'ReportsController@leadConversion', [AuthMiddleware::class]);
$router->get('/reports/project-performance', 'ReportsController@projectPerformance', [AuthMiddleware::class]);
$router->get('/reports/productivity', 'ReportsController@productivity', [AuthMiddleware::class]);
$router->get('/reports/export/pdf', 'ReportsController@exportPDF', [AuthMiddleware::class]);
$router->get('/reports/export/csv', 'ReportsController@exportCSV', [AuthMiddleware::class]);
$router->get('/reports/export/excel', 'ReportsController@exportExcel', [AuthMiddleware::class]);

// AI Insights dashboard
$router->get('/ai-insights', 'AIInsightsController@index', [AuthMiddleware::class]);

// Activity Logs routes
$router->get('/activity-logs', 'ActivityLogController@index', [AuthMiddleware::class]);
$router->get('/activity-logs/analytics', 'ActivityLogController@analytics', [AuthMiddleware::class]);
$router->get('/activity-logs/archives', 'ActivityLogController@archives', [AuthMiddleware::class]);
$router->post('/activity-logs/archive', 'ActivityLogController@archive', [AuthMiddleware::class]);
$router->post('/activity-logs/cleanup', 'ActivityLogController@cleanup', [AuthMiddleware::class]);
$router->get('/activity-logs/archives/{id}/restore', 'ActivityLogController@restore', [AuthMiddleware::class]);
$router->get('/activity-logs/archive-stats', 'ActivityLogController@archiveStats', [AuthMiddleware::class]);
$router->get('/activity-logs/export/pdf', 'ActivityLogController@exportPDF', [AuthMiddleware::class]);
$router->get('/activity-logs/export/csv', 'ActivityLogController@exportCSV', [AuthMiddleware::class]);

// Settings routes (Admin only)
$router->get('/settings', 'SettingsController@index', [AuthMiddleware::class]);
$router->get('/settings/system', 'SettingsController@system', [AuthMiddleware::class]);
$router->put('/settings/system', 'SettingsController@updateSystem', [AuthMiddleware::class]);
$router->get('/settings/roles', 'SettingsController@roles', [AuthMiddleware::class]);
$router->get('/settings/permissions', 'SettingsController@permissions', [AuthMiddleware::class]);
$router->get('/settings/email', 'SettingsController@email', [AuthMiddleware::class]);
$router->put('/settings/email', 'SettingsController@updateEmail', [AuthMiddleware::class]);

// Filter Preset API routes
$router->post('/api/filter-presets/save', 'FilterPresetController@save', [AuthMiddleware::class]);
$router->get('/api/filter-presets/load', 'FilterPresetController@load', [AuthMiddleware::class]);
$router->delete('/api/filter-presets/delete', 'FilterPresetController@delete', [AuthMiddleware::class]);
$router->get('/api/filter-presets/list', 'FilterPresetController@list', [AuthMiddleware::class]);

// 404 handler
$router->notFound(function() {
    http_response_code(404);
    $view = new \App\Core\View();
    $view->render('errors/404', [
        'pageTitle' => '404 - Page Not Found'
    ]);
});

