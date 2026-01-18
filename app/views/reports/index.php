<?php
$pageTitle = 'Reports';
$pageSubtitle = 'Role-specific reports overview';

$sections = [
    ROLE_ADMIN => 'System-wide',
    ROLE_HEAD_MARKETER => 'Marketing',
    ROLE_MARKETER => 'Marketing',
    ROLE_HEAD_MEDIA => 'Media',
    ROLE_MEDIA => 'Media',
    ROLE_HEAD_ACCOUNTING => 'Accounting',
    ROLE_ACCOUNTING => 'Accounting',
    ROLE_HEAD_FIELD => 'Field / Projects',
    ROLE_FIELD => 'Field / Projects',
    ROLE_CLIENT => 'Client',
];

$section = $sections[$role] ?? 'General';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Reports</h2>
            <p class="text-muted">Role: <?php echo htmlspecialchars($roleLabel); ?> — <?php echo htmlspecialchars($section); ?> reports overview.</p>
        </div>
        <div>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="zmdi zmdi-download"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/reports/export/pdf?' . http_build_query($filters)); ?>">
                            <i class="zmdi zmdi-file-pdf"></i> Export as PDF
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/reports/export/csv?' . http_build_query($filters)); ?>">
                            <i class="zmdi zmdi-file-text"></i> Export as CSV
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/reports/export/excel?' . http_build_query($filters)); ?>">
                            <i class="zmdi zmdi-file"></i> Export as Excel
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Reports Navigation -->
<?php if (in_array($role, [ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING, ROLE_HEAD_MARKETER, ROLE_MARKETER, ROLE_HEAD_FIELD, ROLE_FIELD])): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Detailed Reports
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (in_array($role, [ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING])): ?>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="<?php echo route_url('/reports/financial?' . http_build_query($filters)); ?>" class="card text-decoration-none h-100 border-primary">
                            <div class="card-body text-center">
                                <i class="zmdi zmdi-money zmdi-hc-3x text-primary mb-3"></i>
                                <h5 class="card-title">Financial Analysis</h5>
                                <p class="card-text text-muted small">Revenue, invoices, payments, and profit margins</p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($role, [ROLE_ADMIN, ROLE_HEAD_MARKETER, ROLE_MARKETER])): ?>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="<?php echo route_url('/reports/lead-conversion?' . http_build_query($filters)); ?>" class="card text-decoration-none h-100 border-success">
                            <div class="card-body text-center">
                                <i class="zmdi zmdi-accounts zmdi-hc-3x text-success mb-3"></i>
                                <h5 class="card-title">Lead Conversion</h5>
                                <p class="card-text text-muted small">Conversion rates, funnel analysis, and source tracking</p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($role, [ROLE_ADMIN, ROLE_HEAD_FIELD, ROLE_FIELD])): ?>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="<?php echo route_url('/reports/project-performance?' . http_build_query($filters)); ?>" class="card text-decoration-none h-100 border-info">
                            <div class="card-body text-center">
                                <i class="zmdi zmdi-assignment zmdi-hc-3x text-info mb-3"></i>
                                <h5 class="card-title">Project Performance</h5>
                                <p class="card-text text-muted small">Completion rates, timelines, and project metrics</p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($role === ROLE_ADMIN): ?>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="<?php echo route_url('/reports/productivity?' . http_build_query($filters)); ?>" class="card text-decoration-none h-100 border-warning">
                            <div class="card-body text-center">
                                <i class="zmdi zmdi-chart-donut zmdi-hc-3x text-warning mb-3"></i>
                                <h5 class="card-title">Productivity Comparison</h5>
                                <p class="card-text text-muted small">Unit-by-unit productivity metrics</p>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Date Range Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="/reports" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo htmlspecialchars($filters['start_date'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo htmlspecialchars($filters['end_date'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="/reports" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php if (isset($stats['totals'])): ?>
        <?php foreach ($stats['totals'] as $key => $value): ?>
            <?php if (is_numeric($value)): ?>
                <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted text-uppercase mb-2"><?php echo ucwords(str_replace('_', ' ', $key)); ?></h6>
                            <h3 class="mb-0"><?php echo number_format($value); ?></h3>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($stats['financial'])): ?>
        <?php foreach ($stats['financial'] as $key => $value): ?>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2"><?php echo ucwords(str_replace('_', ' ', $key)); ?></h6>
                        <h3 class="mb-0">
                            <?php 
                            if (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || strpos($key, 'invoiced') !== false || strpos($key, 'outstanding') !== false) {
                                echo '₦' . number_format($value, 2);
                            } else {
                                echo number_format($value);
                            }
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($stats['status_breakdown'])): ?>
        <?php foreach ($stats['status_breakdown'] as $key => $value): ?>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2"><?php echo ucwords(str_replace('_', ' ', $key)); ?></h6>
                        <h3 class="mb-0"><?php echo number_format($value); ?></h3>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($stats['my_stats'])): ?>
        <?php foreach ($stats['my_stats'] as $key => $value): ?>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase mb-2"><?php echo ucwords(str_replace('_', ' ', $key)); ?></h6>
                        <h3 class="mb-0"><?php echo number_format($value); ?></h3>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Trends Section -->
<?php if (!empty($trends['months']) && !empty($trends['data'])): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">6-Month Trends</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <?php 
                                // Get all keys from the first data entry
                                $firstData = $trends['data'][0] ?? [];
                                foreach ($firstData as $key => $value): 
                                ?>
                                    <th><?php echo ucwords(str_replace('_', ' ', $key)); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trends['months'] as $index => $month): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($month); ?></strong></td>
                                    <?php foreach ($trends['data'][$index] ?? [] as $key => $value): ?>
                                        <td>
                                            <?php 
                                            if (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || strpos($key, 'payments') !== false) {
                                                echo '₦' . number_format($value, 2);
                                            } else {
                                                echo number_format($value);
                                            }
                                            ?>
                                        </td>
                                    <?php endforeach; ?>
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

<!-- Summary Section -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Report Summary</h5>
                <p class="text-muted">
                    This report covers the period from <strong><?php echo date('F d, Y', strtotime($filters['start_date'])); ?></strong> 
                    to <strong><?php echo date('F d, Y', strtotime($filters['end_date'])); ?></strong>.
                </p>
                <p class="text-muted">
                    <?php if ($role === ROLE_ADMIN): ?>
                        System-wide statistics showing all activities across the platform.
                    <?php elseif (in_array($role, [ROLE_HEAD_MARKETER, ROLE_MARKETER])): ?>
                        Marketing performance metrics including lead generation and conversion rates.
                    <?php elseif (in_array($role, [ROLE_HEAD_MEDIA, ROLE_MEDIA])): ?>
                        Media request and asset management statistics.
                    <?php elseif (in_array($role, [ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING])): ?>
                        Financial reports including invoices, payments, and revenue tracking.
                    <?php elseif (in_array($role, [ROLE_HEAD_FIELD, ROLE_FIELD])): ?>
                        Project and site report statistics for field operations.
                    <?php elseif ($role === ROLE_CLIENT): ?>
                        Your personal account summary including invoices and payment history.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>
