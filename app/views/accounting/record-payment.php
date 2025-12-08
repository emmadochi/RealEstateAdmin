<?php
$pageTitle = 'Record Payment';
$selectedInvoiceId = $selectedInvoiceId ?? null;
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Record Payment</h2>
            <p class="text-muted">Log payments received for invoices.</p>
        </div>
        <a href="<?php echo route_url('/accounting/payments'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Payments
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php echo route_url('/accounting/payments'); ?>">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Invoice <span class="text-danger">*</span></label>
                    <select name="invoice_id" class="form-select" required>
                        <option value="">Select invoice</option>
                        <?php foreach ($invoices as $invoice): ?>
                            <option value="<?php echo $invoice['invoice_id']; ?>"
                                <?php echo ($selectedInvoiceId == $invoice['invoice_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                                (₦<?php echo number_format((float) $invoice['total_amount'], 2); ?> –
                                Outstanding: ₦<?php echo number_format((float) $invoice['outstanding'], 2); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Amount (₦) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0"
                           class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                    <input type="date" name="payment_date" class="form-control"
                           value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Method <span class="text-danger">*</span></label>
                    <select name="method" class="form-select" required>
                        <option value="">Select method</option>
                        <option value="<?php echo PAYMENT_CASH; ?>">Cash</option>
                        <option value="<?php echo PAYMENT_BANK_TRANSFER; ?>">Bank Transfer</option>
                        <option value="<?php echo PAYMENT_CHEQUE; ?>">Cheque</option>
                        <option value="<?php echo PAYMENT_CARD; ?>">Card</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Reference</label>
                    <input type="text" name="reference_number" class="form-control"
                           placeholder="Transaction reference (optional)">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control" placeholder="Optional note">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Payment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>




























