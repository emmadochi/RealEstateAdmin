<?php
/**
 * Invoice Model
 *
 * Handles invoice data operations and payment allocations.
 */

namespace App\Models;

use App\Core\BaseModel;

class Invoice extends BaseModel
{
    protected $table = 'invoices';
    protected $primaryKey = 'invoice_id';

    /**
     * Get invoices by status.
     */
    public function getByStatus(string $status): array
    {
        return $this->findAll(['status' => $status], 'due_date ASC');
    }

    /**
     * Generate a unique invoice number.
     */
    public function generateInvoiceNumber(): string
    {
        $prefix = 'INV-' . date('Ymd');
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE DATE(created_at) = CURDATE()";
        $count = $this->getDb()->fetch($sql)['total'] ?? 0;
        $sequence = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$sequence}";
    }

    /**
     * Calculate outstanding amount for an invoice.
     */
    public function getOutstandingAmount(int $invoiceId): float
    {
        $invoice = $this->find($invoiceId);
        if (!$invoice) {
            return 0.0;
        }

        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE invoice_id = ?";
        $paid = $this->getDb()->fetch($sql, [$invoiceId]);
        $paidTotal = (float) ($paid['total'] ?? 0);

        return max(((float) $invoice['total_amount']) - $paidTotal, 0.0);
    }

    /**
     * Get total outstanding for all invoices.
     */
    public function getOutstandingTotal(): float
    {
        $sql = "SELECT invoice_id, total_amount FROM {$this->table}";
        $invoices = $this->getDb()->fetchAll($sql);

        $total = 0.0;
        foreach ($invoices as $invoice) {
            $total += $this->getOutstandingAmount((int) $invoice['invoice_id']);
        }

        return $total;
    }

    /**
     * Sync invoice status based on outstanding amount and due date.
     */
    public function updateStatusFromPayments(int $invoiceId): void
    {
        $invoice = $this->find($invoiceId);
        if (!$invoice) {
            return;
        }

        $outstanding = $this->getOutstandingAmount($invoiceId);
        $status = INVOICE_PENDING;

        if ($outstanding <= 0.01) {
            $status = INVOICE_PAID;
        } elseif (!empty($invoice['due_date']) && strtotime($invoice['due_date']) < strtotime(date('Y-m-d'))) {
            $status = INVOICE_OVERDUE;
        }

        $this->update($invoiceId, ['status' => $status]);
    }

    /**
     * Allocate payment (helper to update status and return balance).
     */
    public function allocatePayment(int $invoiceId, float $amount): array
    {
        $outstandingBefore = $this->getOutstandingAmount($invoiceId);
        $remaining = max($outstandingBefore - $amount, 0);

        $this->updateStatusFromPayments($invoiceId);

        return [
            'before' => $outstandingBefore,
            'remaining' => $remaining,
        ];
    }

    /**
     * Get invoice with related client and property information.
     */
    public function getWithRelations(int $invoiceId): ?array
    {
        $sql = "SELECT i.*, 
                       c.full_name AS client_name,
                       c.email AS client_email,
                       p.title AS property_title
                FROM {$this->table} i
                LEFT JOIN users c ON i.client_id = c.id
                LEFT JOIN properties p ON i.property_id = p.property_id
                WHERE i.invoice_id = ?
                LIMIT 1";

        return $this->getDb()->fetch($sql, [$invoiceId]);
    }
}




























