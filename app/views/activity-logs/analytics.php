<?php
$pageTitle = 'Activity Log Analytics';
$pageSubtitle = 'Insights and patterns from system activity';
$pageJS = [asset_url('js/pages/reports/charts.js')];
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Activity Log Analytics</h2>
            <p class="text-muted">Insights and patterns from system activity</p>
        </div>
        <div>
            <a href="<?php echo route_url('/activity-logs'); ?>" class="btn btn-outline-secondary">
                <i class="zmdi zmdi-arrow-left"></i> Back to Activity Logs
            </a>
        </div>
    </div>
</div>

<!-- Date Range Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="<?php echo route_url('/activity-logs/analytics'); ?>" class="row g-3">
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
                            <i class="zmdi zmdi-search"></i> Update Analytics
                        </button>
                        <a href="<?php echo route_url('/activity-logs/analytics'); ?>" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Total Activity</h6>
                <h2 class="mb-0"><?php echo number_format($analytics['summary']['total_activity'] ?? 0); ?></h2>
                <small><?php echo date('M d', strtotime($analytics['summary']['date_range']['start'])); ?> - <?php echo date('M d, Y', strtotime($analytics['summary']['date_range']['end'])); ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Active Users</h6>
                <h2 class="mb-0"><?php echo number_format($analytics['summary']['unique_users'] ?? 0); ?></h2>
                <small>Unique users with activity</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Daily Average</h6>
                <h2 class="mb-0"><?php echo number_format($analytics['summary']['avg_activity_per_day'] ?? 0, 1); ?></h2>
                <small>Activities per day</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-warning text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Peak Activity</h6>
                <h5 class="mb-0">
                    <?php
                    $peakTimes = $analytics['peak_times'] ?? [];
                    if (!empty($peakTimes)) {
                        echo htmlspecialchars($peakTimes[0]['time_period']);
                        echo "<br><small>(" . number_format($peakTimes[0]['count']) . " activities)</small>";
                    } else {
                        echo "No data";
                    }
                    ?>
                </h5>
                <small>Most active time period</small>
            </div>
        </div>
    </div>
</div>

<!-- Activity Trends -->
<div class="row mb-4">
    <!-- Daily Activity Trend -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-trending-up"></i> Daily Activity Trend
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="dailyActivityChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity by Role -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-account"></i> Activity by Role
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="roleActivityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Analytics -->
<div class="row mb-4">
    <!-- Action Distribution -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-flash"></i> Action Distribution
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="actionDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Model Type Distribution -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-view-module"></i> Activity by Module
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="modelDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Peak Activity Times and Top Users -->
<div class="row mb-4">
    <!-- Peak Activity Times -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-time"></i> Peak Activity Times
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Time Period</th>
                                <th>Activities</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalPeak = array_sum(array_column($analytics['peak_times'] ?? [], 'count'));
                            foreach ($analytics['peak_times'] ?? [] as $peak):
                                $percentage = $totalPeak > 0 ? ($peak['count'] / $totalPeak) * 100 : 0;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($peak['time_period']); ?></td>
                                    <td><?php echo number_format($peak['count']); ?></td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar"
                                                 style="width: <?php echo $percentage; ?>%"
                                                 aria-valuenow="<?php echo $percentage; ?>"
                                                 aria-valuemin="0" aria-valuemax="100">
                                                <?php echo number_format($percentage, 1); ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Active Users -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-accounts"></i> Most Active Users
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Activities</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($analytics['top_users'] ?? [] as $user): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['full_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            <?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary badge-lg">
                                            <?php echo number_format($user['activity_count']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($analytics['top_users'])): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No user activity data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Weekly Trends -->
<?php if (!empty($analytics['weekly_trends'])): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Weekly Activity Trends (Last 12 Weeks)
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="weeklyTrendsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
$(document).ready(function() {
    // Daily Activity Chart
    <?php if (!empty($analytics['daily_activity']['labels'])): ?>
    createLineChart('dailyActivityChart',
        <?php echo json_encode($analytics['daily_activity']['labels']); ?>,
        [{
            label: 'Daily Activities',
            data: <?php echo json_encode($analytics['daily_activity']['data']); ?>,
            borderColor: '#2a8ceb',
            backgroundColor: 'rgba(42, 140, 235, 0.1)',
            fill: true,
            tension: 0.4
        }],
        {
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Date'
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Activities'
                    },
                    beginAtZero: true
                }
            }
        }
    );
    <?php endif; ?>

    // Role Activity Chart
    <?php if (!empty($analytics['activity_by_role']['labels'])): ?>
    createPieChart('roleActivityChart',
        <?php
        $roleLabels = array_map(function($role) {
            return ucfirst(str_replace('_', ' ', $role));
        }, $analytics['activity_by_role']['labels'] ?? []);
        echo json_encode($roleLabels);
        ?>,
        <?php echo json_encode($analytics['activity_by_role']['data']); ?>,
        {
            colors: ['#2a8ceb', '#58a3eb', '#6fa6db', '#86b8e8', '#9dc7f0', '#b4d5f8']
        }
    );
    <?php endif; ?>

    // Action Distribution Chart
    <?php if (!empty($analytics['action_distribution']['labels'])): ?>
    createBarChart('actionDistributionChart',
        <?php
        $actionLabels = array_map(function($action) {
            return ucfirst($action);
        }, $analytics['action_distribution']['labels'] ?? []);
        echo json_encode($actionLabels);
        ?>,
        [{
            label: 'Action Count',
            data: <?php echo json_encode($analytics['action_distribution']['data']); ?>,
            backgroundColor: '#28a745'
        }]
    );
    <?php endif; ?>

    // Model Distribution Chart
    <?php if (!empty($analytics['model_distribution']['labels'])): ?>
    createDoughnutChart('modelDistributionChart',
        <?php
        $modelLabels = array_map(function($model) {
            return ucfirst(str_replace('_', ' ', $model));
        }, $analytics['model_distribution']['labels'] ?? []);
        echo json_encode($modelLabels);
        ?>,
        <?php echo json_encode($analytics['model_distribution']['data']); ?>,
        {
            colors: ['#ffc107', '#fd7e14', '#dc3545', '#6f42c1', '#e83e8c', '#20c997']
        }
    );
    <?php endif; ?>

    // Weekly Trends Chart
    <?php if (!empty($analytics['weekly_trends'])): ?>
    createLineChart('weeklyTrendsChart',
        <?php
        $weekLabels = array_map(function($trend) {
            $year = substr($trend['week'], 0, 4);
            $week = substr($trend['week'], 4);
            return "Week {$week}, {$year}";
        }, $analytics['weekly_trends']);
        echo json_encode($weekLabels);
        ?>,
        [{
            label: 'Weekly Activities',
            data: <?php echo json_encode(array_column($analytics['weekly_trends'], 'count')); ?>,
            borderColor: '#17a2b8',
            backgroundColor: 'rgba(23, 162, 184, 0.1)',
            fill: true,
            tension: 0.4
        }]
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

.progress {
    background-color: #e9ecef;
}

.progress-bar {
    background-color: #28a745;
}

.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
}
</style>



