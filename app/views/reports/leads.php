<?php
$pageTitle = 'Lead Conversion Analysis Report';
$pageJS = [asset_url('js/pages/reports/charts.js')];
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Lead Conversion Analysis</h2>
            <p class="text-muted">Comprehensive lead conversion metrics and funnel analysis</p>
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
                <form method="GET" action="<?php echo route_url('/reports/lead-conversion'); ?>" class="row g-3">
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
                        <label for="source" class="form-label">Source</label>
                        <select class="form-control" id="source" name="source">
                            <option value="">All Sources</option>
                            <?php
                            // You would fetch sources from database
                            $sources = ['website', 'referral', 'social_media', 'advertising', 'other'];
                            foreach ($sources as $source):
                            ?>
                                <option value="<?php echo $source; ?>" 
                                        <?php echo ($filters['source'] ?? '') === $source ? 'selected' : ''; ?>>
                                    <?php echo ucfirst(str_replace('_', ' ', $source)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="zmdi zmdi-search"></i> Filter
                        </button>
                        <a href="<?php echo route_url('/reports/lead-conversion'); ?>" class="btn btn-secondary">Reset</a>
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
                <h6 class="text-uppercase mb-2">Total Leads</h6>
                <h2 class="mb-0"><?php echo number_format($data['total_leads'] ?? 0); ?></h2>
                <small>Period: <?php echo date('M d', strtotime($data['period']['start'])); ?> - <?php echo date('M d, Y', strtotime($data['period']['end'])); ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Converted Leads</h6>
                <h2 class="mb-0"><?php echo number_format($data['converted_leads'] ?? 0); ?></h2>
                <small>Conversion Count</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Conversion Rate</h6>
                <h2 class="mb-0"><?php echo number_format($data['conversion_rate'] ?? 0, 2); ?>%</h2>
                <small>Success rate</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-warning text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Avg Conversion Time</h6>
                <h2 class="mb-0"><?php echo number_format($data['average_conversion_time'] ?? 0, 1); ?> days</h2>
                <small>Time to convert</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row mb-4">
    <!-- Conversion Funnel Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-filter-list"></i> Conversion Funnel
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="conversionFunnelChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Leads by Status Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Leads by Status
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="leadsByStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row mb-4">
    <!-- Leads by Source Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Leads by Source
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="leadsBySourceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Source Conversion Rate Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-trending-up"></i> Source Conversion Rates
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="sourceConversionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Performers Table -->
<div class="row">
    <!-- Top Marketers -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top Performing Marketers</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Marketer</th>
                                <th>Total Leads</th>
                                <th>Converted</th>
                                <th>Conversion Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['leads_by_marketer'] ?? [] as $marketer): 
                                $rate = $marketer['total_leads'] > 0 
                                    ? round(($marketer['converted'] / $marketer['total_leads']) * 100, 2) 
                                    : 0;
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($marketer['full_name'] ?? 'Unknown'); ?></strong></td>
                                    <td><?php echo number_format($marketer['total_leads']); ?></td>
                                    <td><?php echo number_format($marketer['converted']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $rate >= 20 ? 'success' : ($rate >= 10 ? 'warning' : 'danger'); ?>">
                                            <?php echo $rate; ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['leads_by_marketer'])): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No marketer data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Leads by Source Table -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Leads by Source</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Source</th>
                                <th>Total Leads</th>
                                <th>Converted</th>
                                <th>Conversion Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['leads_by_source'] ?? [] as $source): 
                                $rate = $source['count'] > 0 
                                    ? round(($source['converted'] / $source['count']) * 100, 2) 
                                    : 0;
                            ?>
                                <tr>
                                    <td><strong><?php echo ucfirst(str_replace('_', ' ', $source['source'] ?? 'Unknown')); ?></strong></td>
                                    <td><?php echo number_format($source['count']); ?></td>
                                    <td><?php echo number_format($source['converted']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $rate >= 20 ? 'success' : ($rate >= 10 ? 'warning' : 'danger'); ?>">
                                            <?php echo $rate; ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['leads_by_source'])): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No source data available</td>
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
    // Conversion Funnel Chart
    <?php if (!empty($chartData['conversion_funnel']['labels'])): ?>
    createBarChart('conversionFunnelChart',
        <?php echo json_encode($chartData['conversion_funnel']['labels']); ?>,
        [{
            label: 'Leads',
            data: <?php echo json_encode($chartData['conversion_funnel']['data']); ?>,
            backgroundColor: '#2a8ceb'
        }]
    );
    <?php endif; ?>

    // Leads by Status Chart
    <?php if (!empty($chartData['leads_by_status']['labels'])): ?>
    createPieChart('leadsByStatusChart',
        <?php echo json_encode($chartData['leads_by_status']['labels']); ?>,
        <?php echo json_encode($chartData['leads_by_status']['data']); ?>,
        {
            colors: ['#2a8ceb', '#58a3eb', '#28a745', '#ffc107', '#dc3545']
        }
    );
    <?php endif; ?>

    // Leads by Source Chart
    <?php if (!empty($chartData['leads_by_source']['labels'])): ?>
    createBarChart('leadsBySourceChart',
        <?php echo json_encode($chartData['leads_by_source']['labels']); ?>,
        [{
            label: 'Total Leads',
            data: <?php echo json_encode($chartData['leads_by_source']['data']); ?>,
            backgroundColor: '#58a3eb'
        }]
    );
    <?php endif; ?>

    // Source Conversion Rate Chart
    <?php 
    if (!empty($data['leads_by_source'])) {
        $sourceLabels = [];
        $conversionRates = [];
        foreach ($data['leads_by_source'] as $source) {
            $sourceLabels[] = ucfirst(str_replace('_', ' ', $source['source']));
            $rate = $source['count'] > 0 ? round(($source['converted'] / $source['count']) * 100, 2) : 0;
            $conversionRates[] = $rate;
        }
    }
    ?>
    <?php if (!empty($sourceLabels)): ?>
    createBarChart('sourceConversionChart',
        <?php echo json_encode($sourceLabels); ?>,
        [{
            label: 'Conversion Rate (%)',
            data: <?php echo json_encode($conversionRates); ?>,
            backgroundColor: '#28a745'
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



