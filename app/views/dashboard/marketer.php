<?php
$pageTitle = 'Marketing Dashboard';
$pageSubtitle = 'Your leads and properties overview';
?>

<!-- Statistics Widgets -->
<div class="row clearfix">
    <?php
    partial('components/cards/widget-card', [
        'title' => 'My Leads',
        'value' => $stats['my_leads'] ?? 0,
        'subtitle' => 'Leads assigned to me',
        'progress' => null,
        'progressColor' => 'blue',
        'link' => '/leads'
    ]);

    if (isset($stats['team_leads'])) {
        partial('components/cards/widget-card', [
            'title' => 'Team Leads',
            'value' => $stats['team_leads'] ?? 0,
            'subtitle' => 'All team leads',
            'progress' => null,
            'progressColor' => 'turquoise',
            'link' => '/leads?view=team'
        ]);
    }

    partial('components/cards/widget-card', [
        'title' => 'Assigned Properties',
        'value' => $stats['assigned_properties'] ?? 0,
        'subtitle' => 'Properties I manage',
        'progress' => null,
        'progressColor' => 'parpl',
        'link' => '/properties'
    ]);

    if (isset($stats['followups_due'])) {
        partial('components/cards/widget-card', [
            'title' => 'Follow-ups Due',
            'value' => $stats['followups_due'] ?? 0,
            'subtitle' => 'Requires attention',
            'progress' => null,
            'progressColor' => 'amber',
            'link' => '/leads?filter=followup_due'
        ]);
    }

    partial('components/cards/widget-card', [
        'title' => 'Converted Leads',
        'value' => $stats['converted_leads'] ?? 0,
        'subtitle' => 'Successfully converted',
        'progress' => null,
        'progressColor' => 'turquoise',
        'link' => '/leads?status=converted'
    ]);
    ?>
</div>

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
            <div class="body">
                <?php if (empty($recentActivities)): ?>
                    <p class="text-muted text-center p-4">No recent activities</p>
                <?php else: ?>
                    <ul class="list-unstyled">
                        <?php foreach (array_slice($recentActivities, 0, 5) as $activity): ?>
                            <li class="m-b-15">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="m-b-0"><?php echo htmlspecialchars($activity['action'] ?? ''); ?></h6>
                                        <p class="m-b-0"><?php echo htmlspecialchars($activity['description'] ?? '-'); ?></p>
                                        <small class="text-muted">By <?php echo htmlspecialchars($activity['full_name'] ?? 'Unknown'); ?></small>
                                    </div>
                                    <small class="text-muted"><?php echo date('M d, H:i', strtotime($activity['created_at'])); ?></small>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

