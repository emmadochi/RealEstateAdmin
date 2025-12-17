<?php
$pageTitle = 'AI Insights';
?>

<div class="row clearfix">
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="card">
            <div class="body">
                <h6 class="text-muted">Average Lead Score</h6>
                <h2 class="mb-0"><?php echo $avgScore; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="card">
            <div class="body">
                <h6 class="text-muted">Hot Leads (80+)</h6>
                <h2 class="text-danger mb-0"><?php echo $bands['hot']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="card">
            <div class="body">
                <h6 class="text-muted">Warm Leads (60-79)</h6>
                <h2 class="text-warning mb-0"><?php echo $bands['warm']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="card">
            <div class="body">
                <h6 class="text-muted">Cool/Cold Leads</h6>
                <h2 class="text-info mb-0"><?php echo $bands['cool'] + $bands['cold']; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-6 col-md-12">
        <div class="card">
            <div class="header">
                <h2><strong>Top</strong> Leads</h2>
            </div>
            <div class="body">
                <?php if (empty($topLeads)): ?>
                    <p class="text-muted text-center p-3">No scored leads yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Score</th>
                                    <th>Last Scored</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topLeads as $lead): ?>
                                    <?php
                                        $score = (int) $lead['score'];
                                        $badge = $score >= 80 ? 'danger' : ($score >= 60 ? 'warning' : ($score >= 40 ? 'info' : 'secondary'));
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="<?php echo route_url('/leads/' . $lead['lead_id']); ?>">
                                                <?php echo htmlspecialchars($lead['full_name']); ?>
                                            </a>
                                            <br>
                                            <small class="text-muted"><?php echo htmlspecialchars($lead['email'] ?? ''); ?></small>
                                        </td>
                                        <td><span class="badge badge-secondary"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $lead['status']))); ?></span></td>
                                        <td><span class="badge badge-<?php echo $badge; ?>"><?php echo $score; ?></span></td>
                                        <td><small><?php echo date('M d, Y', strtotime($lead['calculated_at'])); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-12">
        <div class="card">
            <div class="header">
                <h2><strong>Score</strong> Trend (Last 6 Months)</h2>
            </div>
            <div class="body">
                <?php if (empty($trend)): ?>
                    <p class="text-muted text-center p-3">No trend data yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Avg Score</th>
                                    <th>Scored Leads</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($trend as $row): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['month']); ?></td>
                                        <td><?php echo round($row['avg_score'], 1); ?></td>
                                        <td><?php echo $row['scored']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="header">
                <h2><strong>AI</strong> Recommendations</h2>
            </div>
            <div class="body">
                <?php if (empty($recommendations)): ?>
                    <p class="text-muted text-center p-3">No recommendations right now.</p>
                <?php else: ?>
                    <ul class="list-unstyled m-0">
                        <?php foreach ($recommendations as $rec): ?>
                            <?php
                                $badge = $rec['severity'] === 'high' ? 'danger' : ($rec['severity'] === 'medium' ? 'warning' : 'info');
                            ?>
                            <li class="mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?php echo htmlspecialchars($rec['title']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($rec['detail']); ?></small>
                                    </div>
                                    <span class="badge badge-<?php echo $badge; ?>"><?php echo ucfirst($rec['severity']); ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

