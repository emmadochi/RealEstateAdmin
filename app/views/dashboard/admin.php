<?php
$pageTitle = 'Admin Dashboard';
$pageSubtitle = 'Overview of all system activities';
?>

<!-- Statistics Widgets -->
<div class="row clearfix">
    <?php
    partial('components/cards/widget-card', [
        'title' => 'Total Properties',
        'value' => $stats['total_properties'] ?? 0,
        'subtitle' => 'All properties in system',
        'progress' => null,
        'progressColor' => 'blue',
        'link' => '/properties'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Total Leads',
        'value' => $stats['total_leads'] ?? 0,
        'subtitle' => 'All leads tracked',
        'progress' => null,
        'progressColor' => 'turquoise',
        'link' => '/leads'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Total Invoices',
        'value' => $stats['total_invoices'] ?? 0,
        'subtitle' => 'All invoices generated',
        'progress' => null,
        'progressColor' => 'parpl',
        'link' => '/accounting/invoices'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Active Projects',
        'value' => $stats['total_projects'] ?? 0,
        'subtitle' => 'Projects in progress',
        'progress' => null,
        'progressColor' => 'amber',
        'link' => '/projects'
    ]);
    ?>
</div>

<div class="row clearfix">
    <?php
    partial('components/cards/widget-card', [
        'title' => 'Active Staff',
        'value' => $stats['active_staff'] ?? 0,
        'subtitle' => 'Staff members',
        'progress' => null,
        'progressColor' => 'blue',
        'link' => '/staff'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Pending Approvals',
        'value' => $stats['pending_approvals'] ?? 0,
        'subtitle' => 'Awaiting approval',
        'progress' => null,
        'progressColor' => 'amber',
        'link' => '/properties?status=pending'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Total Revenue',
        'value' => '₦' . number_format($stats['total_revenue'] ?? 0, 2),
        'subtitle' => 'Total revenue collected',
        'progress' => null,
        'progressColor' => 'turquoise',
        'link' => '/accounting/payments'
    ]);

    partial('components/cards/widget-card', [
        'title' => 'Pending Payments',
        'value' => $stats['pending_payments'] ?? 0,
        'subtitle' => 'Outstanding payments',
        'progress' => null,
        'progressColor' => 'parpl',
        'link' => '/accounting/invoices?status=pending'
    ]);
    ?>
</div>

<!-- Charts Section -->
<?php if (!empty($chartData)): ?>
<div class="row clearfix mb-4">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Revenue, Leads & Payments</strong> Overview</h2>
                <ul class="header-dropdown">
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <canvas id="revenueLeadsPaymentsChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Recent Activities -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Recent</strong> Activities</h2>
                <ul class="header-dropdown">
                    <li class="dropdown"> <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> <i class="zmdi zmdi-more"></i> </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li><a href="<?php echo route_url('/activity-logs'); ?>">View All</a></li>
                        </ul>
                    </li>
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body table-responsive">
                <?php if (empty($recentActivities)): ?>
                    <p class="text-muted text-center p-4">No recent activities</p>
                <?php else: ?>
                    <?php
                    $tableHeaders = ['User', 'Action', 'Description', 'Time'];
                    $tableRows = [];
                    foreach ($recentActivities as $activity) {
                        $tableRows[] = [
                            '<i class="zmdi zmdi-account-circle"></i> ' . htmlspecialchars($activity['full_name'] ?? 'Unknown'),
                            '<span class="badge badge-primary">' . htmlspecialchars($activity['action'] ?? '') . '</span>',
                            htmlspecialchars($activity['description'] ?? '-'),
                            '<small class="text-muted">' . date('M d, Y H:i', strtotime($activity['created_at'])) . '</small>'
                        ];
                    }
                    partial('components/tables/simple-table', [
                        'headers' => $tableHeaders,
                        'rows' => $tableRows,
                        'striped' => true,
                        'hover' => true,
                        'responsive' => false
                    ]);
                    ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($chartData)): ?>
<!-- Chart.js Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueLeadsPaymentsChart');
    if (!ctx) return;
    
    const chartData = {
        labels: <?php echo json_encode($chartData['months']); ?>,
        datasets: [
            {
                label: 'Revenue (₦)',
                data: <?php echo json_encode($chartData['revenue']); ?>,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                yAxisID: 'y',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Leads Count',
                data: <?php echo json_encode($chartData['leads']); ?>,
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                yAxisID: 'y1',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Payments Count',
                data: <?php echo json_encode($chartData['payments']); ?>,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                yAxisID: 'y1',
                tension: 0.4,
                fill: true
            }
        ]
    };
    
    new Chart(ctx, {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Revenue, Leads & Payments Trend (Last 12 Months)',
                    font: {
                        size: 16,
                        weight: 'bold'
                    }
                },
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.dataset.yAxisID === 'y') {
                                label += '₦' + new Intl.NumberFormat('en-NG').format(context.parsed.y);
                            } else {
                                label += context.parsed.y;
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Month'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Revenue (₦)'
                    },
                    ticks: {
                        callback: function(value) {
                            return '₦' + new Intl.NumberFormat('en-NG').format(value);
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Count'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
});
</script>
<?php endif; ?>

