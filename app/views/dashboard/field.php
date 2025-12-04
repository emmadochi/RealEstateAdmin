<?php
$pageTitle = 'Field/Project Dashboard';
$pageSubtitle = 'Project progress and site reports';
?>

<!-- Statistics Widgets -->
<div class="row clearfix">
    <?php
    if (isset($stats['active_projects'])) {
        partial('components/cards/widget-card', [
            'title' => 'Active Projects',
            'value' => $stats['active_projects'] ?? 0,
            'subtitle' => 'Currently in progress',
            'progress' => null,
            'progressColor' => 'blue',
            'link' => '/projects'
        ]);
    }

    if (isset($stats['my_projects'])) {
        partial('components/cards/widget-card', [
            'title' => 'My Projects',
            'value' => $stats['my_projects'] ?? 0,
            'subtitle' => 'Assigned to me',
            'progress' => null,
            'progressColor' => 'turquoise',
            'link' => '/projects?my=1'
        ]);
    }

    if (isset($stats['site_reports'])) {
        partial('components/cards/widget-card', [
            'title' => "Today's Reports",
            'value' => $stats['site_reports'] ?? 0,
            'subtitle' => 'Reports submitted today',
            'progress' => null,
            'progressColor' => 'parpl',
            'link' => '/projects/reports'
        ]);
    }

    if (isset($stats['my_reports'])) {
        partial('components/cards/widget-card', [
            'title' => 'My Reports',
            'value' => $stats['my_reports'] ?? 0,
            'subtitle' => 'Reports I created',
            'progress' => null,
            'progressColor' => 'amber',
            'link' => '/projects/reports?my=1'
        ]);
    }

    if (isset($stats['projects_in_progress'])) {
        partial('components/cards/widget-card', [
            'title' => 'In Progress',
            'value' => $stats['projects_in_progress'] ?? 0,
            'subtitle' => 'Projects underway',
            'progress' => null,
            'progressColor' => 'amber',
            'link' => '/projects?status=in_progress'
        ]);
    }

    if (isset($stats['tasks_due'])) {
        partial('components/cards/widget-card', [
            'title' => 'Tasks Due',
            'value' => $stats['tasks_due'] ?? 0,
            'subtitle' => 'Requires attention',
            'progress' => null,
            'progressColor' => 'parpl',
            'link' => '/projects?filter=due'
        ]);
    }

    partial('components/cards/widget-card', [
        'title' => 'Completed Projects',
        'value' => $stats['completed_projects'] ?? 0,
        'subtitle' => 'Successfully completed',
        'progress' => null,
        'progressColor' => 'turquoise',
        'link' => '/projects?status=completed'
    ]);
    ?>
</div>

