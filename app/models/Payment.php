<?php
/**
 * Payment Model
 *
 * Handles payment records for invoices.
 */

namespace App\Models;

use App\Core\BaseModel;

class Payment extends BaseModel
{
    protected $table = 'payments';
    protected $primaryKey = 'payment_id';

    /**
     * Get payments for an invoice.
     */
    public function getByInvoice(int $invoiceId): array
    {
        return $this->findAll(['invoice_id' => $invoiceId], 'payment_date DESC');
    }

    /**
     * Get total amount paid for an invoice.
     */
    public function getTotalPaid(int $invoiceId): float
    {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE invoice_id = ?";
        $result = $this->getDb()->fetch($sql, [$invoiceId]);

        return (float) ($result['total'] ?? 0);
    }

    /**
     * Get payments within a date range.
     */
    public function getByDateRange(string $startDate, string $endDate): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE payment_date BETWEEN ? AND ?
                ORDER BY payment_date DESC";

        return $this->getDb()->fetchAll($sql, [$startDate, $endDate]);
    }

    /**
     * Get recent payments.
     */
    public function getRecent(int $limit = 10): array
    {
        $sql = "SELECT p.*, i.invoice_number
                FROM {$this->table} p
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id
                ORDER BY p.created_at DESC
                LIMIT ?";

        return $this->getDb()->fetchAll($sql, [$limit]);
    }
}




























