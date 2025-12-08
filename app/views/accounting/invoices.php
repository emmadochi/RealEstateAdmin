<?php
$pageTitle = 'Invoices';
$pageSubtitle = 'Manage billing and outstanding payments';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Invoices</h2>
        <p class="text-muted">Track all invoices, their statuses, and balances.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo route_url('/accounting/payments/create'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-cash-coin"></i> Record Payment
        </a>
        <a href="<?php echo route_url('/accounting/invoices/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Invoice
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <strong>Filters</strong>
    </div>
    <div class="card-body">
        <form class="row g-3" method="GET" action="<?php echo route_url('/accounting/invoices'); ?>">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Invoice number or property"
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <?php
                    $statuses = [
                        INVOICE_PENDING => 'Pending',
                        INVOICE_PAID => 'Paid',
                        INVOICE_OVERDUE => 'Overdue',
                        INVOICE_CANCELLED => 'Cancelled',
                    ];
                    foreach ($statuses as $value => $label): ?>
                        <option value="<?php echo $value; ?>"
                            <?php echo (($filters['status'] ?? '') === $value) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Client</label>
                <select name="client_id" class="form-select">
                    <option value="">All Clients</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?php echo $client['id']; ?>"
                            <?php echo (($filters['client_id'] ?? '') == $client['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($client['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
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
        <?php if (empty($invoices)): ?>
            <div class="text-center py-5">
                <i class="bi bi-receipt fs-1 text-muted"></i>
                <p class="text-muted mt-3">No invoices found. Create your first invoice to get started.</p>
                <a href="<?php echo route_url('/accounting/invoices/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Invoice
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Client</th>
                            <th>Property</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Outstanding</th>
                            <th>Due Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($invoice['invoice_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($invoice['client_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($invoice['property_title'] ?? '-'); ?></td>
                                <td>
                                    <?php
                                    $badge = [
                                        INVOICE_PENDING => 'warning',
                                        INVOICE_PAID => 'success',
                                        INVOICE_OVERDUE => 'danger',
                                        INVOICE_CANCELLED => 'secondary',
                                    ][$invoice['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $badge; ?>">
                                        <?php echo ucfirst($invoice['status']); ?>
                                    </span>
                                </td>
                                <td>₦<?php echo number_format((float) $invoice['total_amount'], 2); ?></td>
                                <td>₦<?php echo number_format((float) ($invoice['paid_amount'] ?? 0), 2); ?></td>
                                <td>
                                    <?php if ($invoice['outstanding'] <= 0): ?>
                                        <span class="text-success fw-bold">Paid</span>
                                    <?php else: ?>
                                        ₦<?php echo number_format($invoice['outstanding'], 2); ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $invoice['due_date'] ? date('M d, Y', strtotime($invoice['due_date'])) : '-'; ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?php echo route_url('/accounting/invoices/' . $invoice['invoice_id'] . '/edit'); ?>"
                                           class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?php echo route_url('/accounting/payments/create?invoice_id=' . $invoice['invoice_id']); ?>"
                                           class="btn btn-outline-primary" title="Record Payment">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                        <form method="POST"
                                              action="<?php echo route_url('/accounting/invoices/' . $invoice['invoice_id']); ?>"
                                              onsubmit="return confirm('Delete this invoice?');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button class="btn btn-outline-danger" type="submit" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>




























