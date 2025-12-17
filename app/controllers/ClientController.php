<?php
/**
 * Client Controller
 *
 * Manages simple client records for invoicing (stored in users table with role=client).
 * Also handles client portal features for clients to view their own data.
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Utilities\Validator;
use App\Utilities\Security;

class ClientController extends BaseController
{
    private $db;
    private $invoiceModel;
    private $paymentModel;
    private $propertyModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->db = Database::getInstance();
        $this->invoiceModel = new Invoice();
        $this->paymentModel = new Payment();
        $this->propertyModel = new Property();
    }

    /**
     * List all clients (Admin/Accounting only).
     */
    public function index(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $search = $this->input('search');
        $status = $this->input('status', 'active');

        $conditions = ['role' => ROLE_CLIENT];
        $params = [];

        if ($status) {
            $conditions['status'] = $status;
        }

        $clients = $this->userModel->findAll($conditions, 'full_name ASC');

        // Filter by search if provided
        if ($search) {
            $clients = array_filter($clients, function($client) use ($search) {
                return stripos($client['full_name'] ?? '', $search) !== false ||
                       stripos($client['email'] ?? '', $search) !== false ||
                       stripos($client['phone'] ?? '', $search) !== false;
            });
        }

        $this->render('clients/index', [
            'pageTitle' => 'Clients',
            'clients' => $clients,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show client details (Admin/Accounting only).
     */
    public function show(int $id): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $client = $this->userModel->find($id);

        if (!$client || $client['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'Client not found.');
            $this->redirect('/clients');
            return;
        }

        // Get client invoices
        $invoices = $this->db->fetchAll(
            "SELECT * FROM invoices WHERE client_id = ? ORDER BY created_at DESC LIMIT 10",
            [$id]
        );

        // Get client payments
        $payments = $this->db->fetchAll(
            "SELECT p.*, i.invoice_number 
             FROM payments p 
             INNER JOIN invoices i ON p.invoice_id = i.invoice_id 
             WHERE i.client_id = ? 
             ORDER BY p.payment_date DESC LIMIT 10",
            [$id]
        );

        $this->render('clients/show', [
            'pageTitle' => 'Client Details',
            'client' => $client,
            'invoices' => $invoices,
            'payments' => $payments,
        ]);
    }

    /**
     * Show create client form (Admin/Accounting only).
     */
    public function create(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $this->render('clients/create', [
            'pageTitle' => 'Add Client',
        ]);
    }

    /**
     * Show edit client form (Admin/Accounting only).
     */
    public function edit(int $id): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $client = $this->userModel->find($id);

        if (!$client || $client['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'Client not found.');
            $this->redirect('/clients');
            return;
        }

        $this->render('clients/edit', [
            'pageTitle' => 'Edit Client',
            'client' => $client,
        ]);
    }

    /**
     * Update client (Admin/Accounting only).
     */
    public function update(int $id): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/clients/{$id}/edit");
            return;
        }

        $client = $this->userModel->find($id);
        if (!$client || $client['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'Client not found.');
            $this->redirect('/clients');
            return;
        }

        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'email' => 'required|email',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect("/clients/{$id}/edit");
            return;
        }

        // Check if email is already taken by another user
        $existingUser = $this->userModel->findByEmail($data['email']);
        if ($existingUser && $existingUser['id'] != $id) {
            $this->setFlash('error', 'A client with that email already exists.');
            $this->redirect("/clients/{$id}/edit");
            return;
        }

        $sanitized = Security::sanitize($data);

        $updated = $this->userModel->update($id, [
            'full_name' => $sanitized['full_name'],
            'email' => $sanitized['email'],
            'phone' => $sanitized['phone'] ?? null,
        ]);

        if ($updated) {
            $this->setFlash('success', 'Client updated successfully.');
            $this->redirect("/clients/{$id}");
        } else {
            $this->setFlash('error', 'Failed to update client. Please try again.');
            $this->redirect("/clients/{$id}/edit");
        }
    }

    /**
     * Delete client (Admin only).
     */
    public function delete(int $id): void
    {
        $this->requireRole([ROLE_ADMIN]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/clients');
            return;
        }

        $client = $this->userModel->find($id);
        if (!$client || $client['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'Client not found.');
            $this->redirect('/clients');
            return;
        }

        // Check if client has invoices
        $invoiceCount = $this->db->fetch(
            "SELECT COUNT(*) as total FROM invoices WHERE client_id = ?",
            [$id]
        )['total'] ?? 0;

        if ($invoiceCount > 0) {
            $this->setFlash('error', 'Cannot delete client with existing invoices. Please deactivate instead.');
            $this->redirect("/clients/{$id}");
            return;
        }

        $deleted = $this->userModel->delete($id);

        if ($deleted) {
            $this->setFlash('success', 'Client deleted successfully.');
        } else {
            $this->setFlash('error', 'Failed to delete client. Please try again.');
        }

        $this->redirect('/clients');
    }

    /**
     * Store new client (Admin/Accounting only).
     */
    public function store(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/clients/create');
            return;
        }

        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'email' => 'required|email',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect('/clients/create');
            return;
        }

        $userModel = new User();

        // Ensure email is unique
        if ($userModel->findByEmail($data['email'])) {
            $this->setFlash('error', 'A client with that email already exists.');
            $this->redirect('/clients/create');
            return;
        }

        $sanitized = Security::sanitize($data);

        $payload = [
            'full_name' => $sanitized['full_name'],
            'email' => $sanitized['email'],
            'phone' => $sanitized['phone'] ?? null,
            'role' => ROLE_CLIENT,
            'unit' => null,
            'status' => USER_ACTIVE,
            // Generate a random password; client login can be added later if needed
            'password' => Security::hashPassword(Security::generateToken(8)),
        ];

        $userId = $userModel->create($payload);

        if (!$userId) {
            $this->setFlash('error', 'Failed to create client. Please try again.');
            $this->redirect('/clients/create');
            return;
        }

        $this->setFlash('success', 'Client added successfully. You can now select them when creating invoices.');
        $this->redirect('/accounting/invoices/create');
    }

    /**
     * Client Portal: View own invoices.
     */
    public function invoices(): void
    {
        $user = $this->getUser();
        
        // Only clients can access this, or admin/accounting can view all
        if ($user['role'] === ROLE_CLIENT) {
            $clientId = $user['id'];
        } elseif (in_array($user['role'], [ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING])) {
            // Admin/Accounting can view all clients' invoices
            $clientId = $this->input('client_id');
        } else {
            $this->setFlash('error', 'You do not have permission to view invoices.');
            $this->redirect('/dashboard');
            return;
        }

        // Get filters
        $status = $this->input('status');
        $search = $this->input('search');
        
        // Build query
        $conditions = [];
        $params = [];

        if ($user['role'] === ROLE_CLIENT) {
            $conditions[] = "client_id = ?";
            $params[] = $clientId;
        } elseif ($clientId) {
            $conditions[] = "client_id = ?";
            $params[] = $clientId;
        }

        if ($status) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if ($search) {
            $conditions[] = "(invoice_number LIKE ? OR description LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        $sql = "SELECT i.*, 
                COALESCE(SUM(p.amount), 0) as paid_amount,
                (i.amount + i.tax - COALESCE(SUM(p.amount), 0)) as outstanding_amount
                FROM invoices i
                LEFT JOIN payments p ON i.invoice_id = p.invoice_id
                {$whereClause}
                GROUP BY i.invoice_id
                ORDER BY i.created_at DESC";

        $invoices = $this->db->fetchAll($sql, $params);

        // Get client info if viewing specific client
        $client = null;
        if ($clientId && $user['role'] !== ROLE_CLIENT) {
            $userModel = new User();
            $client = $userModel->find($clientId);
        }

        $this->render('clients/invoices', [
            'pageTitle' => $user['role'] === ROLE_CLIENT ? 'My Invoices' : 'Client Invoices',
            'invoices' => $invoices,
            'client' => $client,
            'filters' => [
                'status' => $status,
                'search' => $search,
                'client_id' => $clientId,
            ],
        ]);
    }

    /**
     * Client Portal: View payment history.
     */
    public function payments(): void
    {
        $user = $this->getUser();
        
        // Only clients can access this, or admin/accounting can view all
        if ($user['role'] === ROLE_CLIENT) {
            $clientId = $user['id'];
        } elseif (in_array($user['role'], [ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING])) {
            $clientId = $this->input('client_id');
        } else {
            $this->setFlash('error', 'You do not have permission to view payments.');
            $this->redirect('/dashboard');
            return;
        }

        // Get filters
        $startDate = $this->input('start_date');
        $endDate = $this->input('end_date');
        $search = $this->input('search');
        
        // Build query
        $conditions = [];
        $params = [];

        if ($user['role'] === ROLE_CLIENT || $clientId) {
            $conditions[] = "i.client_id = ?";
            $params[] = $clientId;
        }

        if ($startDate) {
            $conditions[] = "p.payment_date >= ?";
            $params[] = $startDate;
        }

        if ($endDate) {
            $conditions[] = "p.payment_date <= ?";
            $params[] = $endDate;
        }

        if ($search) {
            $conditions[] = "(p.payment_reference LIKE ? OR i.invoice_number LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        $sql = "SELECT p.*, i.invoice_number, i.invoice_id, i.amount as invoice_amount, i.tax as invoice_tax
                FROM payments p
                INNER JOIN invoices i ON p.invoice_id = i.invoice_id
                {$whereClause}
                ORDER BY p.payment_date DESC";

        $payments = $this->db->fetchAll($sql, $params);

        // Get client info if viewing specific client
        $client = null;
        if ($clientId && $user['role'] !== ROLE_CLIENT) {
            $userModel = new User();
            $client = $userModel->find($clientId);
        }

        $this->render('clients/payments', [
            'pageTitle' => $user['role'] === ROLE_CLIENT ? 'My Payment History' : 'Client Payments',
            'payments' => $payments,
            'client' => $client,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'search' => $search,
                'client_id' => $clientId,
            ],
        ]);
    }

    /**
     * Client Portal: View assigned properties.
     */
    public function properties(): void
    {
        $user = $this->getUser();
        
        // Only clients can access this
        if ($user['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'You do not have permission to view this page.');
            $this->redirect('/dashboard');
            return;
        }

        $clientId = $user['id'];

        // Get filters
        $status = $this->input('status');
        $search = $this->input('search');
        
        // Build query - properties assigned to this client
        $conditions = ["client_id = ?"];
        $params = [$clientId];

        if ($status) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }

        if ($search) {
            $conditions[] = "(title LIKE ? OR address LIKE ? OR description LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = "WHERE " . implode(" AND ", $conditions);

        $sql = "SELECT * FROM properties {$whereClause} ORDER BY created_at DESC";
        $properties = $this->db->fetchAll($sql, $params);

        $this->render('clients/properties', [
            'pageTitle' => 'My Properties',
            'properties' => $properties,
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Client Portal: View profile.
     */
    public function profile(): void
    {
        $user = $this->getUser();
        
        // Only clients can access this
        if ($user['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'You do not have permission to view this page.');
            $this->redirect('/dashboard');
            return;
        }

        $this->render('clients/profile', [
            'pageTitle' => 'My Profile',
            'user' => $user,
        ]);
    }

    /**
     * Client Portal: Update profile.
     */
    public function updateProfile(): void
    {
        $user = $this->getUser();
        
        // Only clients can access this
        if ($user['role'] !== ROLE_CLIENT) {
            $this->setFlash('error', 'You do not have permission to perform this action.');
            $this->redirect('/dashboard');
            return;
        }

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/clients/profile');
            return;
        }

        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'phone' => $this->input('phone'),
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect('/clients/profile');
            return;
        }

        $userModel = new User();
        $sanitized = Security::sanitize($data);

        $updated = $userModel->update($user['id'], [
            'full_name' => $sanitized['full_name'],
            'phone' => $sanitized['phone'] ?? null,
        ]);

        if ($updated) {
            // Update session
            $updatedUser = $userModel->find($user['id']);
            $session = \App\Core\SessionManager::getInstance();
            $session->set('user', $updatedUser);
            
            $this->setFlash('success', 'Profile updated successfully.');
        } else {
            $this->setFlash('error', 'Failed to update profile. Please try again.');
        }

        $this->redirect('/clients/profile');
    }
}


