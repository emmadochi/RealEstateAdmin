<?php
$pageTitle = 'Receipts';
$pageSubtitle = 'Download PDF receipts for recorded payments';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Receipts</h2>
        <p class="text-muted">Download official receipts for clients.</p>
    </div>
    <a href="<?php echo route_url('/accounting/payments'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Payments
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($receipts)): ?>
            <div class="text-center py-5">
                <i class="bi bi-receipt fs-1 text-muted"></i>
                <p class="text-muted mt-3">No receipts available yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th class="text-end">Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($receipts as $receipt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($receipt['invoice_number']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($receipt['client_name'] ?? 'N/A'); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($receipt['client_email'] ?? ''); ?></small>
                                </td>
                                <td>₦<?php echo number_format((float) $receipt['amount'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($receipt['payment_date'])); ?></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', $receipt['method'])); ?></td>
                                <td class="text-end">
                                    <a href="<?php echo route_url('/accounting/receipts/' . $receipt['payment_id']); ?>"
                                       class="btn btn-outline-primary btn-sm"
                                       target="_blank">
                                        <i class="bi bi-download"></i> Download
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




























