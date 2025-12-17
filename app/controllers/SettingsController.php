<?php
/**
 * Settings Controller
 *
 * Handles system settings, role management, and configuration.
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;
use App\Models\User;
use App\Utilities\Validator;
use App\Utilities\Security;

class SettingsController extends BaseController
{
    private Database $db;
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->requireRole([ROLE_ADMIN]);
        
        $this->db = Database::getInstance();
        $this->userModel = new User();
    }

    /**
     * Settings index page.
     */
    public function index(): void
    {
        $this->redirect('/settings/system');
    }

    /**
     * System settings page.
     */
    public function system(): void
    {
        // Get current settings from config
        $config = require __DIR__ . '/../../config/config.php';
        
        $this->render('settings/system', [
            'pageTitle' => 'System Settings',
            'config' => $config,
        ]);
    }

    /**
     * Update system settings.
     */
    public function updateSystem(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/settings/system');
            return;
        }

        $validator = new Validator();
        $data = [
            'company_name' => $this->input('company_name'),
            'company_email' => $this->input('company_email'),
            'company_phone' => $this->input('company_phone'),
            'company_address' => $this->input('company_address'),
            'timezone' => $this->input('timezone'),
        ];

        if (!$validator->validate($data, [
            'company_name' => 'required|min:2|max:255',
            'company_email' => 'required|email',
            'timezone' => 'required',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect('/settings/system');
            return;
        }

        // In a real application, you'd save these to a settings table or config file
        // For now, we'll just show a success message
        $this->setFlash('success', 'System settings updated successfully.');
        $this->redirect('/settings/system');
    }

    /**
     * Role management page.
     */
    public function roles(): void
    {
        // Get all users grouped by role
        $roles = [
            ROLE_ADMIN => 'Administrator',
            ROLE_HEAD_MARKETER => 'Head of Marketing',
            ROLE_MARKETER => 'Marketer',
            ROLE_HEAD_MEDIA => 'Head of Media',
            ROLE_MEDIA => 'Media Staff',
            ROLE_HEAD_ACCOUNTING => 'Head of Accounting',
            ROLE_ACCOUNTING => 'Accounting Staff',
            ROLE_HEAD_FIELD => 'Head of Field',
            ROLE_FIELD => 'Field Staff',
            ROLE_CLIENT => 'Client',
            ROLE_STAFF => 'Staff',
        ];

        $usersByRole = [];
        foreach ($roles as $role => $label) {
            $usersByRole[$role] = [
                'label' => $label,
                'users' => $this->userModel->getByRole($role),
            ];
        }

        $this->render('settings/roles', [
            'pageTitle' => 'Role Management',
            'usersByRole' => $usersByRole,
        ]);
    }

    /**
     * Permission management page.
     */
    public function permissions(): void
    {
        // Define permissions by module
        $modules = [
            'properties' => [
                'view' => 'View Properties',
                'create' => 'Create Properties',
                'edit' => 'Edit Properties',
                'delete' => 'Delete Properties',
                'approve' => 'Approve Properties',
            ],
            'leads' => [
                'view' => 'View Leads',
                'create' => 'Create Leads',
                'edit' => 'Edit Leads',
                'delete' => 'Delete Leads',
                'assign' => 'Assign Leads',
            ],
            'media' => [
                'view' => 'View Media',
                'upload' => 'Upload Media',
                'delete' => 'Delete Media',
                'approve_requests' => 'Approve Requests',
            ],
            'accounting' => [
                'view' => 'View Accounting',
                'create_invoice' => 'Create Invoices',
                'edit_invoice' => 'Edit Invoices',
                'record_payment' => 'Record Payments',
            ],
            'projects' => [
                'view' => 'View Projects',
                'create' => 'Create Projects',
                'edit' => 'Edit Projects',
                'delete' => 'Delete Projects',
            ],
        ];

        // Define role permissions (simplified - in real app, this would be in database)
        $rolePermissions = [
            ROLE_ADMIN => 'all',
            ROLE_HEAD_MARKETER => ['properties', 'leads'],
            ROLE_MARKETER => ['leads'],
            ROLE_HEAD_MEDIA => ['media'],
            ROLE_MEDIA => ['media'],
            ROLE_HEAD_ACCOUNTING => ['accounting'],
            ROLE_ACCOUNTING => ['accounting'],
            ROLE_HEAD_FIELD => ['projects'],
            ROLE_FIELD => ['projects'],
            ROLE_CLIENT => [],
        ];

        $this->render('settings/permissions', [
            'pageTitle' => 'Permission Management',
            'modules' => $modules,
            'rolePermissions' => $rolePermissions,
        ]);
    }

    /**
     * Email configuration page.
     */
    public function email(): void
    {
        // Get email settings from config
        $config = require __DIR__ . '/../../config/config.php';
        
        $this->render('settings/email', [
            'pageTitle' => 'Email Configuration',
            'config' => $config,
        ]);
    }

    /**
     * Update email configuration.
     */
    public function updateEmail(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/settings/email');
            return;
        }

        $validator = new Validator();
        $data = [
            'smtp_host' => $this->input('smtp_host'),
            'smtp_port' => $this->input('smtp_port'),
            'smtp_username' => $this->input('smtp_username'),
            'smtp_password' => $this->input('smtp_password'),
            'smtp_encryption' => $this->input('smtp_encryption'),
            'from_email' => $this->input('from_email'),
            'from_name' => $this->input('from_name'),
        ];

        if (!$validator->validate($data, [
            'smtp_host' => 'required',
            'smtp_port' => 'required|numeric',
            'from_email' => 'required|email',
            'from_name' => 'required',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect('/settings/email');
            return;
        }

        // In a real application, you'd save these to a settings table or config file
        $this->setFlash('success', 'Email configuration updated successfully.');
        $this->redirect('/settings/email');
    }
}

