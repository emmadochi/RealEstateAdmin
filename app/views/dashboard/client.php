<?php
$pageTitle = 'Client Dashboard';
$pageSubtitle = 'Your account overview';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Client Dashboard</h2>
        <p class="text-muted">Welcome back! Here's an overview of your account.</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-2">Total Invoices</h6>
                <h3 class="mb-0"><?php echo number_format($stats['total_invoices'] ?? 0); ?></h3>
                <small class="text-muted">
                    <a href="<?php echo route_url('/accounting/invoices'); ?>" class="text-primary">View all</a>
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-2">Pending Invoices</h6>
                <h3 class="mb-0 text-warning"><?php echo number_format($stats['pending_invoices'] ?? 0); ?></h3>
                <small class="text-muted">Requires attention</small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-2">Outstanding Balance</h6>
                <h3 class="mb-0 text-danger">₦<?php echo number_format($stats['outstanding_balance'] ?? 0, 2); ?></h3>
                <small class="text-muted">Total amount due</small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted text-uppercase mb-2">Total Paid</h6>
                <h3 class="mb-0 text-success">₦<?php echo number_format($stats['total_paid'] ?? 0, 2); ?></h3>
                <small class="text-muted">All time payments</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="zmdi zmdi-receipt"></i> Invoices & Payments
                </h5>
                <p class="text-muted mb-3">Manage your invoices, view payment history, and download receipts.</p>
                <div class="d-flex gap-2">
                    <a href="<?php echo route_url('/accounting/invoices'); ?>" class="btn btn-primary btn-sm">
                        <i class="zmdi zmdi-receipt"></i> View Invoices
                    </a>
                    <a href="<?php echo route_url('/accounting/payments'); ?>" class="btn btn-outline-primary btn-sm">
                        <i class="zmdi zmdi-money"></i> Payment History
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="zmdi zmdi-city-alt"></i> My Properties
                </h5>
                <p class="text-muted mb-3">
                    View properties associated with your invoices.
                    <?php if (isset($stats['assigned_properties']) && $stats['assigned_properties'] > 0): ?>
                        <strong><?php echo $stats['assigned_properties']; ?> property(ies) assigned.</strong>
                    <?php endif; ?>
                </p>
                <a href="<?php echo route_url('/properties'); ?>" class="btn btn-primary btn-sm">
                    <i class="zmdi zmdi-city-alt"></i> View Properties
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Summary -->
<?php if (!empty($recentActivities)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Recent Activity</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Activity</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recentActivities, 0, 5) as $activity): ?>
                                <tr>
                                    <td><?php echo date('M d, Y h:i A', strtotime($activity['created_at'])); ?></td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?php echo htmlspecialchars(ucfirst($activity['action'] ?? 'unknown')); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($activity['description'] ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

