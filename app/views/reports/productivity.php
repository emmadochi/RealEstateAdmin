<?php
$pageTitle = 'Unit Productivity Comparison';
$pageJS = [asset_url('js/pages/reports/charts.js')];
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Unit Productivity Comparison</h2>
            <p class="text-muted">Compare productivity metrics across all units</p>
        </div>
        <div>
            <a href="<?php echo route_url('/reports'); ?>" class="btn btn-outline-secondary">
                <i class="zmdi zmdi-arrow-left"></i> Back to Reports
            </a>
        </div>
    </div>
</div>

<!-- Date Range Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="<?php echo route_url('/reports/productivity'); ?>" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="<?php echo htmlspecialchars($filters['start_date'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="<?php echo htmlspecialchars($filters['end_date'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="zmdi zmdi-search"></i> Filter
                        </button>
                        <a href="<?php echo route_url('/reports/productivity'); ?>" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Unit Cards -->
<div class="row mb-4">
    <!-- Marketing Unit -->
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Marketing Unit
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Total Leads</h6>
                        <h3 class="mb-0"><?php echo number_format($data['marketing']['leads'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Converted</h6>
                        <h3 class="mb-0"><?php echo number_format($data['marketing']['converted'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Conversion Rate</h6>
                        <h3 class="mb-0 text-success"><?php echo number_format($data['marketing']['conversion_rate'] ?? 0, 2); ?>%</h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Staff Count</h6>
                        <h3 class="mb-0"><?php echo number_format($data['marketing']['staff_count'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Unit -->
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-image"></i> Media Unit
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Total Requests</h6>
                        <h3 class="mb-0"><?php echo number_format($data['media']['requests'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Completed</h6>
                        <h3 class="mb-0"><?php echo number_format($data['media']['completed'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Completion Rate</h6>
                        <h3 class="mb-0 text-success"><?php echo number_format($data['media']['completion_rate'] ?? 0, 2); ?>%</h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Assets Created</h6>
                        <h3 class="mb-0"><?php echo number_format($data['media']['assets'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Staff Count</h6>
                        <h3 class="mb-0"><?php echo number_format($data['media']['staff_count'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Accounting Unit -->
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-money"></i> Accounting Unit
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Invoices</h6>
                        <h3 class="mb-0"><?php echo number_format($data['accounting']['invoices'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Payments</h6>
                        <h3 class="mb-0"><?php echo number_format($data['accounting']['payments'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Total Revenue</h6>
                        <h3 class="mb-0 text-success">₦<?php echo number_format($data['accounting']['revenue'] ?? 0, 2); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Staff Count</h6>
                        <h3 class="mb-0"><?php echo number_format($data['accounting']['staff_count'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Field Unit -->
    <div class="col-lg-6 col-md-12 mb-4">
        <div class="card border-warning">
            <div class="card-header bg-warning text-white">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-assignment"></i> Field Unit
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Total Projects</h6>
                        <h3 class="mb-0"><?php echo number_format($data['field']['projects'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Completed</h6>
                        <h3 class="mb-0"><?php echo number_format($data['field']['completed'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Completion Rate</h6>
                        <h3 class="mb-0 text-success"><?php echo number_format($data['field']['completion_rate'] ?? 0, 2); ?>%</h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Site Reports</h6>
                        <h3 class="mb-0"><?php echo number_format($data['field']['site_reports'] ?? 0); ?></h3>
                    </div>
                    <div class="col-6 mb-3">
                        <h6 class="text-muted mb-1">Staff Count</h6>
                        <h3 class="mb-0"><?php echo number_format($data['field']['staff_count'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comparison Charts -->
<div class="row mb-4">
    <!-- Productivity Comparison Chart -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Productivity Comparison (Conversion/Completion Rates)
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 400px;">
                    <canvas id="productivityComparisonChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Productivity Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Unit Productivity Summary</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Unit</th>
                                <th>Primary Metric</th>
                                <th>Success Count</th>
                                <th>Success Rate</th>
                                <th>Staff Count</th>
                                <th>Per Staff Avg</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Marketing -->
                            <tr>
                                <td><strong>Marketing</strong></td>
                                <td>Leads</td>
                                <td><?php echo number_format($data['marketing']['leads'] ?? 0); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        $rate = $data['marketing']['conversion_rate'] ?? 0;
                                        echo $rate >= 20 ? 'success' : ($rate >= 10 ? 'warning' : 'danger');
                                    ?>">
                                        <?php echo number_format($rate, 2); ?>%
                                    </span>
                                </td>
                                <td><?php echo number_format($data['marketing']['staff_count'] ?? 0); ?></td>
                                <td><?php 
                                    $staffCount = $data['marketing']['staff_count'] ?? 1;
                                    echo number_format(($data['marketing']['leads'] ?? 0) / $staffCount, 1); 
                                ?> leads/staff</td>
                            </tr>
                            <!-- Media -->
                            <tr>
                                <td><strong>Media</strong></td>
                                <td>Requests</td>
                                <td><?php echo number_format($data['media']['requests'] ?? 0); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        $rate = $data['media']['completion_rate'] ?? 0;
                                        echo $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger');
                                    ?>">
                                        <?php echo number_format($rate, 2); ?>%
                                    </span>
                                </td>
                                <td><?php echo number_format($data['media']['staff_count'] ?? 0); ?></td>
                                <td><?php 
                                    $staffCount = $data['media']['staff_count'] ?? 1;
                                    echo number_format(($data['media']['requests'] ?? 0) / $staffCount, 1); 
                                ?> requests/staff</td>
                            </tr>
                            <!-- Accounting -->
                            <tr>
                                <td><strong>Accounting</strong></td>
                                <td>Invoices</td>
                                <td><?php echo number_format($data['accounting']['invoices'] ?? 0); ?></td>
                                <td>
                                    <span class="badge badge-info">
                                        <?php 
                                        $invoiceCount = $data['accounting']['invoices'] ?? 0;
                                        $paymentCount = $data['accounting']['payments'] ?? 0;
                                        $rate = $invoiceCount > 0 ? ($paymentCount / $invoiceCount) * 100 : 0;
                                        echo number_format($rate, 2); 
                                        ?>%
                                    </span>
                                </td>
                                <td><?php echo number_format($data['accounting']['staff_count'] ?? 0); ?></td>
                                <td>₦<?php 
                                    $staffCount = $data['accounting']['staff_count'] ?? 1;
                                    echo number_format(($data['accounting']['revenue'] ?? 0) / $staffCount, 2); 
                                ?>/staff</td>
                            </tr>
                            <!-- Field -->
                            <tr>
                                <td><strong>Field</strong></td>
                                <td>Projects</td>
                                <td><?php echo number_format($data['field']['projects'] ?? 0); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        $rate = $data['field']['completion_rate'] ?? 0;
                                        echo $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger');
                                    ?>">
                                        <?php echo number_format($rate, 2); ?>%
                                    </span>
                                </td>
                                <td><?php echo number_format($data['field']['staff_count'] ?? 0); ?></td>
                                <td><?php 
                                    $staffCount = $data['field']['staff_count'] ?? 1;
                                    echo number_format(($data['field']['projects'] ?? 0) / $staffCount, 1); 
                                ?> projects/staff</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Productivity Comparison Chart
    <?php if (!empty($chartData['units'])): ?>
    createBarChart('productivityComparisonChart',
        <?php echo json_encode($chartData['units']); ?>,
        [{
            label: 'Success Rate (%)',
            data: <?php echo json_encode($chartData['productivity_metrics']['conversion_rate'] ?? []); ?>,
            backgroundColor: ['#2a8ceb', '#17a2b8', '#28a745', '#ffc107']
        }]
    );
    <?php endif; ?>
});
</script>

<style>
.border-primary { border-left: 4px solid #2a8ceb !important; }
.border-info { border-left: 4px solid #17a2b8 !important; }
.border-success { border-left: 4px solid #28a745 !important; }
.border-warning { border-left: 4px solid #ffc107 !important; }
</style>



