<?php
$pageTitle = 'My Invoices';
$pageSubtitle = 'View and track your invoices';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">My Invoices</h2>
        <p class="text-muted">View all your invoices and payment status.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <strong>Filters</strong>
    </div>
    <div class="card-body">
        <form class="row g-3" method="GET" action="<?php echo route_url('/clients/invoices'); ?>">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Invoice number or description"
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <?php
                    $statuses = [
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'cancelled' => 'Cancelled',
                    ];
                    foreach ($statuses as $value => $label): ?>
                        <option value="<?php echo $value; ?>"
                            <?php echo (($filters['status'] ?? '') === $value) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($invoices)): ?>
            <div class="text-center py-5">
                <i class="bi bi-receipt fs-1 text-muted"></i>
                <p class="text-muted mt-3">No invoices found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Outstanding</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $invoice): ?>
                            <?php
                            $statusClass = match($invoice['status']) {
                                'paid' => 'success',
                                'pending' => 'warning',
                                'overdue' => 'danger',
                                'cancelled' => 'secondary',
                                default => 'secondary'
                            };
                            $outstanding = (float)($invoice['outstanding_amount'] ?? 0);
                            $paid = (float)($invoice['paid_amount'] ?? 0);
                            $total = (float)($invoice['amount'] ?? 0) + (float)($invoice['tax'] ?? 0);
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($invoice['invoice_number'] ?? 'N/A'); ?></strong></td>
                                <td><?php echo date('M d, Y', strtotime($invoice['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($invoice['description'] ?? 'N/A'); ?></td>
                                <td>₦<?php echo number_format($total, 2); ?></td>
                                <td>₦<?php echo number_format($paid, 2); ?></td>
                                <td>
                                    <?php if ($outstanding > 0): ?>
                                        <span class="text-danger">₦<?php echo number_format($outstanding, 2); ?></span>
                                    <?php else: ?>
                                        <span class="text-success">₦0.00</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $statusClass; ?>">
                                        <?php echo ucfirst($invoice['status'] ?? 'pending'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($invoice['due_date']): ?>
                                        <?php echo date('M d, Y', strtotime($invoice['due_date'])); ?>
                                        <?php if ($invoice['status'] === 'overdue'): ?>
                                            <br><small class="text-danger">Overdue</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo route_url("/accounting/invoices/{$invoice['invoice_id']}"); ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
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

