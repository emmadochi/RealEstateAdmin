<?php
/**
 * Accounting Controller
 *
 * Handles invoice management, payments, and receipt generation.
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use App\Utilities\Validator;
use App\Utilities\Security;
use App\Utilities\PDFGenerator;
use RuntimeException;

class AccountingController extends BaseController
{
    private Invoice $invoiceModel;
    private Payment $paymentModel;
    private User $userModel;
    private Property $propertyModel;
    private ActivityLog $activityLog;
    private Database $db;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        // Allow clients to view their own invoices/payments; creation/edit remains restricted in methods
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING, ROLE_CLIENT]);

        $this->invoiceModel = new Invoice();
        $this->paymentModel = new Payment();
        $this->userModel = new User();
        $this->propertyModel = new Property();
        $this->activityLog = new ActivityLog();
        $this->db = Database::getInstance();
    }

    /**
     * List invoices with filters.
     */
    public function invoices(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';
        $status = $this->input('status');
        $search = $this->input('search');
        $clientId = $this->input('client_id');

        $sql = "SELECT i.*, 
                       c.full_name AS client_name, 
                       p.title AS property_title,
                       (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE invoice_id = i.invoice_id) AS paid_amount
                FROM invoices i
                LEFT JOIN users c ON i.client_id = c.id
                LEFT JOIN properties p ON i.property_id = p.property_id
                WHERE 1 = 1";
        $params = [];

        if (!empty($status)) {
            $sql .= " AND i.status = ?";
            $params[] = $status;
        }

        if ($userRole === ROLE_CLIENT) {
            // Force client scope to self
            $sql .= " AND i.client_id = ?";
            $params[] = $user['id'];
        } elseif (!empty($clientId)) {
            $sql .= " AND i.client_id = ?";
            $params[] = $clientId;
        }

        if (!empty($search)) {
            $sql .= " AND (i.invoice_number LIKE ? OR p.title LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $sql .= " ORDER BY i.created_at DESC";
        $invoices = $this->db->fetchAll($sql, $params);

        foreach ($invoices as &$invoice) {
            $invoice['outstanding'] = $this->invoiceModel->getOutstandingAmount((int) $invoice['invoice_id']);
        }
        unset($invoice);

        $clients = $this->userModel->getByRole(ROLE_CLIENT);

        $this->render('accounting/invoices', [
            'pageTitle' => 'Invoices',
            'invoices' => $invoices,
            'clients' => $clients,
            'filters' => [
                'status' => $status,
                'search' => $search,
                'client_id' => $clientId,
            ],
        ]);
    }

    /**
     * Show create invoice form.
     */
    public function createInvoice(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $clients = $this->userModel->getByRole(ROLE_CLIENT);
        $properties = $this->propertyModel->findAll([], 'created_at DESC');

        $this->render('accounting/create-invoice', [
            'pageTitle' => 'Create Invoice',
            'clients' => $clients,
            'properties' => $properties,
            'invoice' => null,
        ]);
    }

    /**
     * Save new invoice.
     */
    public function storeInvoice(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/accounting/invoices/create');
            return;
        }

        $data = [
            'client_id' => (int) $this->input('client_id'),
            'property_id' => $this->input('property_id') ?: null,
            'amount' => (float) $this->input('amount'),
            'tax' => (float) $this->input('tax', 0),
            'status' => $this->input('status', INVOICE_PENDING),
            'due_date' => $this->input('due_date'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'client_id' => 'required',
            'amount' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,paid,overdue,cancelled',
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/accounting/invoices/create');
            return;
        }

        if ($data['amount'] <= 0) {
            $this->setFlash('error', 'Amount must be greater than zero.');
            $this->redirect('/accounting/invoices/create');
            return;
        }

        $payload = Security::sanitize([
            'invoice_number' => $this->invoiceModel->generateInvoiceNumber(),
            'client_id' => $data['client_id'],
            'property_id' => $data['property_id'] ?: null,
            'amount' => $data['amount'],
            'tax' => $data['tax'],
            'total_amount' => $data['amount'] + $data['tax'],
            'status' => $data['status'],
            'due_date' => $data['due_date'],
            'issued_by' => $this->getUserId(),
        ]);

        $invoiceId = $this->invoiceModel->create($payload);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'invoices',
            (int) $invoiceId,
            "Created invoice {$payload['invoice_number']}"
        );

        $this->setFlash('success', 'Invoice created successfully.');
        $this->redirect('/accounting/invoices');
    }

    /**
     * Show edit invoice form.
     */
    public function editInvoice(int $invoiceId): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $invoice = $this->invoiceModel->find($invoiceId);
        if (!$invoice) {
            $this->setFlash('error', 'Invoice not found.');
            $this->redirect('/accounting/invoices');
            return;
        }

        $clients = $this->userModel->getByRole(ROLE_CLIENT);
        $properties = $this->propertyModel->findAll([], 'created_at DESC');

        $this->render('accounting/create-invoice', [
            'pageTitle' => 'Edit Invoice',
            'clients' => $clients,
            'properties' => $properties,
            'invoice' => $invoice,
            'isEdit' => true,
        ]);
    }

    /**
     * Update invoice record.
     */
    public function updateInvoice(int $invoiceId): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/accounting/invoices/{$invoiceId}/edit");
            return;
        }

        $invoice = $this->invoiceModel->find($invoiceId);
        if (!$invoice) {
            $this->setFlash('error', 'Invoice not found.');
            $this->redirect('/accounting/invoices');
            return;
        }

        $data = [
            'client_id' => (int) $this->input('client_id'),
            'property_id' => $this->input('property_id') ?: null,
            'amount' => (float) $this->input('amount'),
            'tax' => (float) $this->input('tax', 0),
            'status' => $this->input('status', INVOICE_PENDING),
            'due_date' => $this->input('due_date'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'client_id' => 'required',
            'amount' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,paid,overdue,cancelled',
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect("/accounting/invoices/{$invoiceId}/edit");
            return;
        }

        $payload = Security::sanitize([
            'client_id' => $data['client_id'],
            'property_id' => $data['property_id'] ?: null,
            'amount' => $data['amount'],
            'tax' => $data['tax'],
            'total_amount' => $data['amount'] + $data['tax'],
            'status' => $data['status'],
            'due_date' => $data['due_date'],
        ]);

        $this->invoiceModel->update($invoiceId, $payload);
        $this->invoiceModel->updateStatusFromPayments($invoiceId);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_UPDATE,
            'invoices',
            $invoiceId,
            "Updated invoice {$invoice['invoice_number']}"
        );

        $this->setFlash('success', 'Invoice updated successfully.');
        $this->redirect('/accounting/invoices');
    }

    /**
     * Delete invoice.
     */
    public function deleteInvoice(int $invoiceId): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/accounting/invoices');
            return;
        }

        $invoice = $this->invoiceModel->find($invoiceId);
        if (!$invoice) {
            $this->setFlash('error', 'Invoice not found.');
            $this->redirect('/accounting/invoices');
            return;
        }

        $payments = $this->paymentModel->getByInvoice($invoiceId);
        if (!empty($payments)) {
            $this->setFlash('error', 'Cannot delete invoice with recorded payments.');
            $this->redirect('/accounting/invoices');
            return;
        }

        $this->invoiceModel->delete($invoiceId);
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'invoices',
            $invoiceId,
            "Deleted invoice {$invoice['invoice_number']}"
        );

        $this->setFlash('success', 'Invoice deleted.');
        $this->redirect('/accounting/invoices');
    }

    /**
     * List payments.
     */
    public function payments(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        $params = [];
        $where = '';
        if ($userRole === ROLE_CLIENT) {
            $where = "WHERE i.client_id = ?";
            $params[] = $user['id'];
        }

        $sql = "SELECT p.*, 
                       i.invoice_number, 
                       i.client_id,
                       u.full_name AS client_name,
                       ru.full_name AS recorded_by_name
                FROM payments p
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id
                LEFT JOIN users u ON i.client_id = u.id
                LEFT JOIN users ru ON p.recorded_by = ru.id
                {$where}
                ORDER BY p.payment_date DESC";

        $payments = $this->db->fetchAll($sql, $params);
        $this->render('accounting/payments', [
            'pageTitle' => 'Payments',
            'payments' => $payments,
        ]);
    }

    /**
     * Show record payment form.
     */
    public function recordPaymentForm(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $invoiceId = $this->input('invoice_id');
        $invoices = $this->invoiceModel->findAll([], 'created_at DESC');

        foreach ($invoices as &$invoice) {
            $invoice['outstanding'] = $this->invoiceModel->getOutstandingAmount((int) $invoice['invoice_id']);
        }
        unset($invoice);

        $this->render('accounting/record-payment', [
            'pageTitle' => 'Record Payment',
            'invoices' => $invoices,
            'selectedInvoiceId' => $invoiceId,
        ]);
    }

    /**
     * Store payment and update invoice status.
     */
    public function storePayment(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/accounting/payments/create');
            return;
        }

        $invoiceId = (int) $this->input('invoice_id');
        $invoice = $this->invoiceModel->find($invoiceId);
        if (!$invoice) {
            $this->setFlash('error', 'Invoice not found.');
            $this->redirect('/accounting/payments/create');
            return;
        }

        $data = [
            'invoice_id' => $invoiceId,
            'amount' => (float) $this->input('amount'),
            'method' => $this->input('method'),
            'reference_number' => $this->input('reference_number'),
            'payment_date' => $this->input('payment_date'),
            'notes' => $this->input('notes'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'invoice_id' => 'required',
            'amount' => 'required',
            'method' => 'required|in:cash,bank_transfer,cheque,card',
            'payment_date' => 'required|date',
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/accounting/payments/create');
            return;
        }

        $outstanding = $this->invoiceModel->getOutstandingAmount($invoiceId);
        if ($data['amount'] > $outstanding) {
            $data['amount'] = $outstanding;
        }

        if ($data['amount'] <= 0) {
            $this->setFlash('error', 'Payment amount must be greater than zero.');
            $this->redirect('/accounting/payments/create');
            return;
        }

        $payload = Security::sanitize([
            'invoice_id' => $data['invoice_id'],
            'amount' => $data['amount'],
            'method' => $data['method'],
            'reference_number' => $data['reference_number'] ?? null,
            'payment_date' => $data['payment_date'],
            'recorded_by' => $this->getUserId(),
            'notes' => $data['notes'] ?? null,
        ]);

        $paymentId = $this->paymentModel->create($payload);
        $this->invoiceModel->updateStatusFromPayments($invoiceId);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'payments',
            (int) $paymentId,
            "Recorded payment for invoice {$invoice['invoice_number']}"
        );

        $this->setFlash('success', 'Payment recorded successfully.');
        $this->redirect('/accounting/payments');
    }

    /**
     * Receipts listing view.
     */
    public function receipts(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';
        $params = [];
        $where = '';
        if ($userRole === ROLE_CLIENT) {
            $where = "WHERE i.client_id = ?";
            $params[] = $user['id'];
        }

        $sql = "SELECT p.*, 
                       i.invoice_number,
                       u.full_name AS client_name,
                       u.email AS client_email
                FROM payments p
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id
                LEFT JOIN users u ON i.client_id = u.id
                {$where}
                ORDER BY p.created_at DESC";

        $receipts = $this->db->fetchAll($sql, $params);

        $this->render('accounting/receipts', [
            'pageTitle' => 'Receipts',
            'receipts' => $receipts,
        ]);
    }

    /**
     * Generate/download receipt PDF.
     */
    public function downloadReceipt(int $paymentId): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        $sql = "SELECT p.*, 
                       i.invoice_number, 
                       i.total_amount,
                       i.due_date,
                       c.full_name AS client_name,
                       c.email AS client_email,
                       c.phone AS client_phone,
                       ru.full_name AS recorded_by_name
                FROM payments p
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id
                LEFT JOIN users c ON i.client_id = c.id
                LEFT JOIN users ru ON p.recorded_by = ru.id
                WHERE p.payment_id = ?
                LIMIT 1";

        $payment = $this->db->fetch($sql, [$paymentId]);
        if (!$payment) {
            $this->setFlash('error', 'Receipt not found.');
            $this->redirect('/accounting/receipts');
            return;
        }

        // If client, ensure the receipt belongs to them
        if ($userRole === ROLE_CLIENT && (int)$payment['client_id'] !== (int)$user['id']) {
            $this->setFlash('error', 'You do not have permission to view this receipt.');
            $this->redirect('/accounting/receipts');
            return;
        }

        try {
            $pdf = new PDFGenerator();
            $fileName = "receipt-{$payment['invoice_number']}-{$payment['payment_id']}.pdf";
            $pdf->renderView('accounting/pdf/receipt', [
                'payment' => $payment,
            ], $fileName, true);
        } catch (RuntimeException $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect('/accounting/receipts');
        }
    }
}


