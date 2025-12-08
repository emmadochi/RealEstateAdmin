<?php
$pageTitle = 'Payments';
$pageSubtitle = 'Track all recorded payments';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Payments</h2>
        <p class="text-muted">All recorded transactions tied to invoices.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo route_url('/accounting/payments/create'); ?>" class="btn btn-primary">
            <i class="bi bi-cash-coin"></i> Record Payment
        </a>
        <a href="<?php echo route_url('/accounting/receipts'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-receipt"></i> Receipts
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($payments)): ?>
            <div class="text-center py-5">
                <i class="bi bi-wallet2 fs-1 text-muted"></i>
                <p class="text-muted mt-3">No payments recorded yet.</p>
                <a href="<?php echo route_url('/accounting/payments/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Record Payment
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Payment Date</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($payment['invoice_number'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($payment['client_name'] ?? 'N/A'); ?></td>
                                <td>₦<?php echo number_format((float) $payment['amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-light text-dark text-uppercase">
                                        <?php echo str_replace('_', ' ', $payment['method']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($payment['reference_number'] ?? '-'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                <td><?php echo htmlspecialchars($payment['recorded_by_name'] ?? 'System'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>




























