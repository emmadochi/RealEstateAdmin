<?php
$pageTitle = 'Financial Analysis Report';
$pageJS = [asset_url('js/pages/reports/charts.js')];
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Financial Analysis Report</h2>
            <p class="text-muted">Comprehensive financial metrics and analytics</p>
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
                <form method="GET" action="<?php echo route_url('/reports/financial'); ?>" class="row g-3">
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
                        <a href="<?php echo route_url('/reports/financial'); ?>" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Financial Summary Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Total Revenue</h6>
                <h2 class="mb-0">₦<?php echo number_format($data['revenue'] ?? 0, 2); ?></h2>
                <small>Period: <?php echo date('M d', strtotime($data['period']['start'])); ?> - <?php echo date('M d, Y', strtotime($data['period']['end'])); ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Total Invoiced</h6>
                <h2 class="mb-0">₦<?php echo number_format($data['invoiced'] ?? 0, 2); ?></h2>
                <small>Average Invoice: ₦<?php echo number_format($data['average_invoice'] ?? 0, 2); ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-warning text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Outstanding</h6>
                <h2 class="mb-0">₦<?php echo number_format($data['outstanding'] ?? 0, 2); ?></h2>
                <small>Pending payments</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Profit Margin</h6>
                <h2 class="mb-0"><?php echo number_format($data['profit_margin'] ?? 0, 2); ?>%</h2>
                <small>Average Payment: ₦<?php echo number_format($data['average_payment'] ?? 0, 2); ?></small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row mb-4">
    <!-- Payment Methods Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Payment Methods Distribution
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Status Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Invoice Status Breakdown
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="invoiceStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Trend Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-trending-up"></i> Revenue Trend by Month
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 400px;">
                    <canvas id="revenueTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Tables -->
<div class="row">
    <!-- Payment Methods Table -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Payment Methods Summary</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Payment Method</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalPayments = array_sum(array_column($data['payment_methods'] ?? [], 'total'));
                            foreach ($data['payment_methods'] ?? [] as $method): 
                                $percentage = $totalPayments > 0 ? ($method['total'] / $totalPayments) * 100 : 0;
                            ?>
                                <tr>
                                    <td><strong><?php echo ucfirst(str_replace('_', ' ', $method['payment_method'])); ?></strong></td>
                                    <td><?php echo number_format($method['count']); ?></td>
                                    <td>₦<?php echo number_format($method['total'], 2); ?></td>
                                    <td><?php echo number_format($percentage, 1); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['payment_methods'])): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No payment data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Status Table -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Invoice Status Summary</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalInvoiced = array_sum(array_column($data['invoice_status'] ?? [], 'total'));
                            foreach ($data['invoice_status'] ?? [] as $status): 
                                $percentage = $totalInvoiced > 0 ? ($status['total'] / $totalInvoiced) * 100 : 0;
                            ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo match($status['status']) {
                                                'paid' => 'success',
                                                'pending' => 'warning',
                                                'overdue' => 'danger',
                                                default => 'secondary'
                                            };
                                        ?>">
                                            <?php echo ucfirst($status['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($status['count']); ?></td>
                                    <td>₦<?php echo number_format($status['total'], 2); ?></td>
                                    <td><?php echo number_format($percentage, 1); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['invoice_status'])): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No invoice data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Payment Methods Chart
    <?php if (!empty($chartData['payment_methods']['labels'])): ?>
    createPieChart('paymentMethodsChart', 
        <?php echo json_encode($chartData['payment_methods']['labels']); ?>,
        <?php echo json_encode($chartData['payment_methods']['data']); ?>,
        {
            colors: ['#2a8ceb', '#58a3eb', '#6fa6db', '#86b8e8', '#9dc7f0']
        }
    );
    <?php endif; ?>

    // Invoice Status Chart
    <?php if (!empty($chartData['invoice_status']['labels'])): ?>
    createDoughnutChart('invoiceStatusChart',
        <?php echo json_encode($chartData['invoice_status']['labels']); ?>,
        <?php echo json_encode($chartData['invoice_status']['data']); ?>,
        {
            colors: ['#28a745', '#ffc107', '#dc3545', '#6c757d']
        }
    );
    <?php endif; ?>

    // Revenue Trend Chart
    <?php if (!empty($chartData['revenue_by_month']['labels'])): ?>
    createLineChart('revenueTrendChart',
        <?php echo json_encode($chartData['revenue_by_month']['labels']); ?>,
        [{
            label: 'Revenue',
            data: <?php echo json_encode($chartData['revenue_by_month']['data']); ?>,
            borderColor: '#2a8ceb',
            backgroundColor: 'rgba(42, 140, 235, 0.1)',
            fill: true,
            tension: 0.4
        }],
        {
            currency: true
        }
    );
    <?php endif; ?>
});
</script>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}
</style>



