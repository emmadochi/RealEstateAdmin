<?php
$pageTitle = 'Project Performance Analysis';
$pageJS = [asset_url('js/pages/reports/charts.js')];
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Project Performance Analysis</h2>
            <p class="text-muted">Comprehensive project metrics and performance analytics</p>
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
                <form method="GET" action="<?php echo route_url('/reports/project-performance'); ?>" class="row g-3">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="<?php echo htmlspecialchars($filters['start_date'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="<?php echo htmlspecialchars($filters['end_date'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="stage" class="form-label">Stage</label>
                        <select class="form-control" id="stage" name="stage">
                            <option value="">All Stages</option>
                            <option value="planning" <?php echo ($filters['stage'] ?? '') === 'planning' ? 'selected' : ''; ?>>Planning</option>
                            <option value="foundation" <?php echo ($filters['stage'] ?? '') === 'foundation' ? 'selected' : ''; ?>>Foundation</option>
                            <option value="construction" <?php echo ($filters['stage'] ?? '') === 'construction' ? 'selected' : ''; ?>>Construction</option>
                            <option value="finishing" <?php echo ($filters['stage'] ?? '') === 'finishing' ? 'selected' : ''; ?>>Finishing</option>
                            <option value="completed" <?php echo ($filters['stage'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="on_hold" <?php echo ($filters['stage'] ?? '') === 'on_hold' ? 'selected' : ''; ?>>On Hold</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="zmdi zmdi-search"></i> Filter
                        </button>
                        <a href="<?php echo route_url('/reports/project-performance'); ?>" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Key Metrics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Total Projects</h6>
                <h2 class="mb-0"><?php echo number_format($data['total_projects'] ?? 0); ?></h2>
                <small>Period: <?php echo date('M d', strtotime($data['period']['start'])); ?> - <?php echo date('M d, Y', strtotime($data['period']['end'])); ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Completed Projects</h6>
                <h2 class="mb-0"><?php echo number_format($data['completed_projects'] ?? 0); ?></h2>
                <small>Successfully finished</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Completion Rate</h6>
                <h2 class="mb-0"><?php echo number_format($data['completion_rate'] ?? 0, 2); ?>%</h2>
                <small>Average Progress: <?php echo number_format($data['average_progress'] ?? 0, 1); ?>%</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-warning text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Site Reports</h6>
                <h2 class="mb-0"><?php echo number_format($data['site_reports'] ?? 0); ?></h2>
                <small>Field reports generated</small>
            </div>
        </div>
    </div>
</div>

<!-- Timeline Status Cards -->
<div class="row mb-4">
    <div class="col-lg-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <h5 class="card-title">On Time Projects</h5>
                <h2 class="text-success mb-0"><?php echo number_format($data['on_time_projects'] ?? 0); ?></h2>
                <small class="text-muted">Projects within deadline</small>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h5 class="card-title">Overdue Projects</h5>
                <h2 class="text-danger mb-0"><?php echo number_format($data['overdue_projects'] ?? 0); ?></h2>
                <small class="text-muted">Projects past deadline</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Projects by Stage Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Projects by Stage
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="projectsByStageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Stage Progress Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-trending-up"></i> Average Progress by Stage
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="stageProgressChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Tables -->
<div class="row">
    <!-- Projects by Stage Table -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Projects by Stage Summary</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Stage</th>
                                <th>Count</th>
                                <th>Avg Progress</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalProjects = array_sum(array_column($data['projects_by_stage'] ?? [], 'count'));
                            foreach ($data['projects_by_stage'] ?? [] as $stage): 
                                $percentage = $totalProjects > 0 ? ($stage['count'] / $totalProjects) * 100 : 0;
                            ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo match($stage['stage']) {
                                                'completed' => 'success',
                                                'finishing' => 'info',
                                                'construction' => 'primary',
                                                'foundation' => 'warning',
                                                'planning' => 'secondary',
                                                default => 'danger'
                                            };
                                        ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $stage['stage'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($stage['count']); ?></td>
                                    <td><?php echo number_format($stage['avg_progress'], 1); ?>%</td>
                                    <td><?php echo number_format($percentage, 1); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['projects_by_stage'])): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No project data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Statistics -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Project Statistics</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td><strong>Total Projects</strong></td>
                                <td><?php echo number_format($data['total_projects'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Completed Projects</strong></td>
                                <td><?php echo number_format($data['completed_projects'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Completion Rate</strong></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        $rate = $data['completion_rate'] ?? 0;
                                        echo $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger');
                                    ?>">
                                        <?php echo number_format($rate, 2); ?>%
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Average Progress</strong></td>
                                <td><?php echo number_format($data['average_progress'] ?? 0, 1); ?>%</td>
                            </tr>
                            <tr>
                                <td><strong>On Time Projects</strong></td>
                                <td class="text-success"><?php echo number_format($data['on_time_projects'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Overdue Projects</strong></td>
                                <td class="text-danger"><?php echo number_format($data['overdue_projects'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Site Reports</strong></td>
                                <td><?php echo number_format($data['site_reports'] ?? 0); ?></td>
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
    // Projects by Stage Chart
    <?php if (!empty($chartData['projects_by_stage']['labels'])): ?>
    createPieChart('projectsByStageChart',
        <?php echo json_encode($chartData['projects_by_stage']['labels']); ?>,
        <?php echo json_encode($chartData['projects_by_stage']['data']); ?>,
        {
            colors: ['#28a745', '#17a2b8', '#2a8ceb', '#ffc107', '#6c757d', '#dc3545']
        }
    );
    <?php endif; ?>

    // Stage Progress Chart
    <?php 
    if (!empty($data['projects_by_stage'])) {
        $stageLabels = [];
        $avgProgress = [];
        foreach ($data['projects_by_stage'] as $stage) {
            $stageLabels[] = ucfirst(str_replace('_', ' ', $stage['stage']));
            $avgProgress[] = (float)$stage['avg_progress'];
        }
    }
    ?>
    <?php if (!empty($stageLabels)): ?>
    createBarChart('stageProgressChart',
        <?php echo json_encode($stageLabels); ?>,
        [{
            label: 'Average Progress (%)',
            data: <?php echo json_encode($avgProgress); ?>,
            backgroundColor: '#17a2b8'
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
</style>



