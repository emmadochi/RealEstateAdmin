<?php
$pageTitle = 'My Payment History';
$pageSubtitle = 'View all your payment records';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">My Payment History</h2>
        <p class="text-muted">Track all your payments and receipts.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <strong>Filters</strong>
    </div>
    <div class="card-body">
        <form class="row g-3" method="GET" action="<?php echo route_url('/clients/payments'); ?>">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Reference or invoice number"
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date"
                       name="start_date"
                       class="form-control"
                       value="<?php echo htmlspecialchars($filters['start_date'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date"
                       name="end_date"
                       class="form-control"
                       value="<?php echo htmlspecialchars($filters['end_date'] ?? ''); ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($payments)): ?>
            <div class="text-center py-5">
                <i class="bi bi-cash-coin fs-1 text-muted"></i>
                <p class="text-muted mt-3">No payment records found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Invoice #</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Reference</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                <td>
                                    <a href="<?php echo route_url("/accounting/invoices/{$payment['invoice_id']}"); ?>">
                                        <?php echo htmlspecialchars($payment['invoice_number'] ?? 'N/A'); ?>
                                    </a>
                                </td>
                                <td><strong>₦<?php echo number_format((float)($payment['amount'] ?? 0), 2); ?></strong></td>
                                <td>
                                    <?php
                                    $methodLabels = [
                                        'cash' => 'Cash',
                                        'bank_transfer' => 'Bank Transfer',
                                        'cheque' => 'Cheque',
                                        'card' => 'Card Payment',
                                    ];
                                    echo $methodLabels[$payment['payment_method'] ?? 'cash'] ?? ucfirst($payment['payment_method'] ?? 'N/A');
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($payment['payment_reference'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($payment['notes'] ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo route_url("/accounting/receipts/{$payment['payment_id']}"); ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i> Receipt
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

