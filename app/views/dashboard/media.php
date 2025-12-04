<?php
$pageTitle = 'Media Dashboard';
$pageSubtitle = 'Media assets and requests overview';
?>

<!-- Statistics Widgets -->
<div class="row clearfix">
    <?php
    if (isset($stats['pending_requests'])) {
        partial('components/cards/widget-card', [
            'title' => 'Pending Requests',
            'value' => $stats['pending_requests'] ?? 0,
            'subtitle' => 'Awaiting processing',
            'progress' => null,
            'progressColor' => 'amber',
            'link' => '/media/requests?status=pending'
        ]);
    }

    if (isset($stats['my_requests'])) {
        partial('components/cards/widget-card', [
            'title' => 'My Requests',
            'value' => $stats['my_requests'] ?? 0,
            'subtitle' => 'Requests I created',
            'progress' => null,
            'progressColor' => 'blue',
            'link' => '/media/requests?my=1'
        ]);
    }

    partial('components/cards/widget-card', [
        'title' => 'Total Assets',
        'value' => $stats['total_assets'] ?? 0,
        'subtitle' => 'All media assets',
        'progress' => null,
        'progressColor' => 'turquoise',
        'link' => '/media/assets'
    ]);

    if (isset($stats['awaiting_approval'])) {
        partial('components/cards/widget-card', [
            'title' => 'Awaiting Approval',
            'value' => $stats['awaiting_approval'] ?? 0,
            'subtitle' => 'Needs review',
            'progress' => null,
            'progressColor' => 'amber',
            'link' => '/media/requests?status=pending'
        ]);
    }

    if (isset($stats['assigned_to_me'])) {
        partial('components/cards/widget-card', [
            'title' => 'Assigned to Me',
            'value' => $stats['assigned_to_me'] ?? 0,
            'subtitle' => 'My assignments',
            'progress' => null,
            'progressColor' => 'turquoise',
            'link' => '/media/requests?assigned=1'
        ]);
    }

    if (isset($stats['completed_this_month'])) {
        partial('components/cards/widget-card', [
            'title' => 'Completed This Month',
            'value' => $stats['completed_this_month'] ?? 0,
            'subtitle' => 'This month\'s completions',
            'progress' => null,
            'progressColor' => 'turquoise',
            'link' => '/media/requests?status=completed'
        ]);
    }
    ?>
</div>

