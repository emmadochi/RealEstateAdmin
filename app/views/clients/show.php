<?php
$pageTitle = 'Client Details';
$pageSubtitle = 'View client information and history';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><?php echo htmlspecialchars($client['full_name'] ?? 'Client'); ?></h2>
            <p class="text-muted">Client details and transaction history</p>
        </div>
        <div>
            <a href="<?php echo route_url("/clients/{$client['id']}/edit"); ?>" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit Client
            </a>
            <a href="<?php echo route_url('/clients'); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Client Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Name:</strong><br>
                    <?php echo htmlspecialchars($client['full_name'] ?? 'N/A'); ?>
                </div>
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    <?php echo htmlspecialchars($client['email'] ?? 'N/A'); ?>
                </div>
                <div class="mb-3">
                    <strong>Phone:</strong><br>
                    <?php echo htmlspecialchars($client['phone'] ?? '-'); ?>
                </div>
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    <?php if (($client['status'] ?? '') === 'active'): ?>
                        <span class="badge bg-success">Active</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Inactive</span>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <strong>Member Since:</strong><br>
                    <?php echo date('F d, Y', strtotime($client['created_at'] ?? 'now')); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Recent Invoices</h5>
            </div>
            <div class="card-body">
                <?php if (empty($invoices)): ?>
                    <p class="text-muted">No invoices found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invoices as $invoice): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($invoice['invoice_number'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($invoice['created_at'])); ?></td>
                                        <td>₦<?php echo number_format((float)($invoice['amount'] ?? 0) + (float)($invoice['tax'] ?? 0), 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo match($invoice['status'] ?? '') {
                                                    'paid' => 'success',
                                                    'pending' => 'warning',
                                                    'overdue' => 'danger',
                                                    default => 'secondary'
                                                };
                                            ?>">
                                                <?php echo ucfirst($invoice['status'] ?? 'pending'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo route_url("/accounting/invoices/{$invoice['invoice_id']}"); ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                View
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

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Payments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($payments)): ?>
                    <p class="text-muted">No payments found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Invoice #</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($payment['invoice_number'] ?? 'N/A'); ?></td>
                                        <td>₦<?php echo number_format((float)($payment['amount'] ?? 0), 2); ?></td>
                                        <td><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'] ?? 'N/A')); ?></td>
                                        <td><?php echo htmlspecialchars($payment['payment_reference'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

