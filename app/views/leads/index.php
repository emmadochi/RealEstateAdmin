<?php
$pageTitle = 'Leads';
$pageSubtitle = 'Manage sales leads';
$headerActions = [
    ['url' => '/leads/email/compose', 'icon' => 'email', 'type' => 'info', 'title' => 'Send Email'],
    ['url' => '/leads/import', 'icon' => 'upload', 'type' => 'secondary', 'title' => 'Import CSV'],
    ['url' => '/leads/export', 'icon' => 'download', 'type' => 'default', 'title' => 'Export'],
    ['url' => '/leads/create', 'icon' => 'plus', 'type' => 'primary', 'title' => 'Add New Lead'],
];
?>

<!-- Filters -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Filter</strong> Leads</h2>
                <ul class="header-dropdown">
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form method="GET" action="<?php echo route_url('/leads'); ?>">
                    <div class="row clearfix">
                        <div class="col-md-3">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Search',
                                'name' => 'search',
                                'type' => 'text',
                                'value' => $currentFilters['search'] ?? '',
                                'placeholder' => 'Search leads...',
                                'icon' => 'search'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-2">
                            <?php
                            $statusOptions = [
                                '' => 'All Statuses',
                                'new' => 'New',
                                'contacted' => 'Contacted',
                                'qualified' => 'Qualified',
                                'converted' => 'Converted',
                                'lost' => 'Lost',
                            ];
                            partial('components/forms/select-group', [
                                'label' => 'Status',
                                'name' => 'status',
                                'options' => $statusOptions,
                                'value' => $currentFilters['status'] ?? '',
                                'icon' => 'flag'
                            ]);
                            ?>
                        </div>
                        <?php if (isset($marketers) && !empty($marketers)): ?>
                        <div class="col-md-2">
                            <?php
                            $marketerOptions = ['' => 'All Marketers'];
                            foreach ($marketers as $marketer) {
                                $marketerOptions[$marketer['id']] = $marketer['full_name'];
                            }
                            partial('components/forms/select-group', [
                                'label' => 'Marketer',
                                'name' => 'marketer_id',
                                'options' => $marketerOptions,
                                'value' => $currentFilters['marketer_id'] ?? '',
                                'icon' => 'account'
                            ]);
                            ?>
                        </div>
                        <?php endif; ?>
                        <div class="col-md-2">
                            <?php
                            $followupOptions = [
                                '' => 'All Leads',
                                '1' => 'Follow-ups Due',
                            ];
                            partial('components/forms/select-group', [
                                'label' => 'Follow-up',
                                'name' => 'followup_due',
                                'options' => $followupOptions,
                                'value' => $currentFilters['followup_due'] ?? '',
                                'icon' => 'calendar'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-2">
                            <?php
                            $scoreOptions = [
                                '' => 'All Scores',
                                'hot' => 'Hot Leads (80+)',
                                'warm' => 'Warm Leads (60-79)',
                                'cool' => 'Cool Leads (40-59)',
                                'cold' => 'Cold Leads (<40)',
                            ];
                            partial('components/forms/select-group', [
                                'label' => 'Score Range',
                                'name' => 'score_range',
                                'options' => $scoreOptions,
                                'value' => $currentFilters['score_range'] ?? '',
                                'icon' => 'star'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="zmdi zmdi-filter-list"></i> Filter
                                </button>
                                <a href="<?php echo route_url('/leads'); ?>" class="btn btn-default btn-block">
                                    <i class="zmdi zmdi-close"></i> Clear
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Leads Table -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0"><strong>Leads</strong> List</h2>
                </div>
                <div class="d-flex align-items-center">
                    <div class="btn-group m-r-10" role="group">
                        <a href="<?php echo route_url('/leads?sort_by=score&sort_order=DESC'); ?>" 
                           class="btn btn-sm btn-outline-info" 
                           title="Sort by Score (Highest First)">
                            <i class="zmdi zmdi-star"></i> Sort by Score
                        </a>
                    </div>
                    <button type="submit" form="leadBulkForm" class="btn btn-sm btn-success m-r-10">
                        <i class="zmdi zmdi-mail-send"></i> Send Bulk Email
                    </button>
                    <a href="<?php echo route_url('/leads/create'); ?>" class="btn btn-primary btn-sm m-r-10">
                        <i class="zmdi zmdi-plus"></i> Add Lead
                    </a>
                    <ul class="header-dropdown m-0">
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <i class="zmdi zmdi-more"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-right">
                                <li><a href="<?php echo route_url('/leads/import'); ?>">Import CSV</a></li>
                                <li><a href="<?php echo route_url('/leads/export'); ?>">Export</a></li>
                            </ul>
                        </li>
                        <li class="remove">
                            <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="body table-responsive">
                <form id="leadBulkForm" method="POST" action="<?php echo route_url('/leads/email/bulk-send'); ?>">
                    <?php echo csrf_field(); ?>
                <?php if (empty($leads)): ?>
                    <div class="text-center p-5">
                        <i class="zmdi zmdi-inbox zmdi-hc-5x col-blue m-b-20"></i>
                        <p class="text-muted">No leads found.</p>
                        <a href="<?php echo route_url('/leads/create'); ?>" class="btn btn-primary">
                            <i class="zmdi zmdi-plus"></i> Add Your First Lead
                        </a>
                    </div>
                <?php else: ?>
                    <?php
                    $tableHeaders = [
                        ['label' => '<input type="checkbox" id="selectAllLeads">', 'raw' => true, 'class' => 'text-center'],
                        ['label' => 'Name', 'class' => 'align-middle'],
                        ['label' => 'Phone', 'class' => 'align-middle'],
                        ['label' => 'Email', 'class' => 'align-middle'],
                        ['label' => 'Interest', 'class' => 'align-middle'],
                        ['label' => 'Source', 'class' => 'align-middle'],
                        ['label' => 'Status', 'class' => 'align-middle'],
                        ['label' => 'Score', 'class' => 'align-middle'],
                        ['label' => 'Email Status', 'class' => 'align-middle'],
                        ['label' => 'Next Follow-up', 'class' => 'align-middle'],
                        ['label' => 'Actions', 'class' => 'align-middle text-center'],
                    ];
                    $tableRows = [];
                    foreach ($leads as $lead) {
                        $statusClass = match($lead['status']) {
                            'new' => 'secondary',
                            'contacted' => 'info',
                            'qualified' => 'primary',
                            'converted' => 'success',
                            'lost' => 'danger',
                            default => 'secondary'
                        };
                        $statusBadge = '<span class="badge badge-' . $statusClass . '">' . htmlspecialchars(ucfirst(str_replace('_', ' ', $lead['status']))) . '</span>';

                        // Score badge with color coding
                        $score = $lead['score'] ?? 0;
                        $grade = $lead['grade'] ?? 'D';
                        $scoreClass = 'secondary';
                        if ($score >= 80) {
                            $scoreClass = 'danger'; // Hot lead - red
                        } elseif ($score >= 60) {
                            $scoreClass = 'warning'; // Warm lead - orange/yellow
                        } elseif ($score >= 40) {
                            $scoreClass = 'info'; // Cool lead - blue
                        }
                        $scoreBadge = '<span class="badge badge-' . $scoreClass . '" title="Grade: ' . htmlspecialchars($grade) . '">' . htmlspecialchars($score) . ' (' . htmlspecialchars($grade) . ')</span>';

                        if ($lead['next_followup'] !== '-') {
                            $nextFollowup = '<span class="text-warning"><i class="zmdi zmdi-calendar-check"></i> ' . htmlspecialchars($lead['next_followup']) . '</span>';
                        } else {
                            $nextFollowup = '<span class="text-muted">-</span>';
                        }

                        ob_start();
                        ?>
                        <div class="btn-group" role="group">
                            <a href="<?php echo route_url("/leads/{$lead['id']}"); ?>" class="btn btn-sm btn-info" title="View">
                                <i class="zmdi zmdi-eye"></i>
                            </a>
                            <?php if (!empty($lead['email'])): ?>
                            <a href="<?php echo route_url("/leads/{$lead['id']}/email/compose"); ?>" class="btn btn-sm btn-success" title="Send Email">
                                <i class="zmdi zmdi-email"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo route_url("/leads/{$lead['id']}/edit"); ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="zmdi zmdi-edit"></i>
                            </a>
                            <form method="POST" action="<?php echo route_url("/leads/{$lead['id']}"); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this lead?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="zmdi zmdi-delete"></i>
                                </button>
                            </form>
                        </div>
                        <?php
                        $actions = ob_get_clean();

                        // Get score from lead data (now includes grade)
                        $score = $lead['score'] ?? 0;
                        $grade = $lead['grade'] ?? 'D';
                        $scoreClass = 'secondary';
                        if ($score >= 80) {
                            $scoreClass = 'danger'; // Hot lead - red
                        } elseif ($score >= 60) {
                            $scoreClass = 'warning'; // Warm lead - orange/yellow
                        } elseif ($score >= 40) {
                            $scoreClass = 'info'; // Cool lead - blue
                        }
                        $scoreBadge = '<span class="badge badge-' . $scoreClass . '" title="Grade: ' . htmlspecialchars($grade) . '">' . htmlspecialchars($score) . ' (' . htmlspecialchars($grade) . ')</span>';

                        // Email status badges
                        $emailStatus = $lead['last_email_status'] ?? null;
                        $emailOpened = $lead['last_email_opened_at'] ?? null;
                        $emailClicked = $lead['last_email_clicked_at'] ?? null;
                        $emailStatusBadge = '<span class="badge badge-secondary">No emails</span>';
                        if ($emailStatus) {
                            $badgeClass = match($emailStatus) {
                                'sent', 'delivered' => 'success',
                                'bounced', 'failed' => 'danger',
                                'pending' => 'warning',
                                default => 'secondary'
                            };
                            $emailStatusBadge = '<span class="badge badge-' . $badgeClass . '">' . htmlspecialchars(ucfirst($emailStatus)) . '</span>';
                        }
                        $openBadge = $emailOpened
                            ? '<span class="badge badge-success"><i class="zmdi zmdi-eye"></i> Opened</span>'
                            : '<span class="badge badge-secondary"><i class="zmdi zmdi-eye-off"></i> Not opened</span>';
                        $clickBadge = $emailClicked
                            ? '<span class="badge badge-primary mt-1"><i class="zmdi zmdi-link"></i> Clicked</span>'
                            : '<span class="badge badge-secondary mt-1"><i class="zmdi zmdi-link"></i> No clicks</span>';
                        $emailBadges = '<div class="d-flex flex-column">' . $emailStatusBadge . '<span class="mt-1">' . $openBadge . '</span><span class="mt-1">' . $clickBadge . '</span></div>';

                        $tableRows[] = [
                            '<input type="checkbox" class="lead-checkbox" name="lead_ids[]" value="' . htmlspecialchars($lead['id']) . '">',
                            '<div class="align-middle"><strong>' . htmlspecialchars($lead['full_name']) . '</strong></div>',
                            '<div class="align-middle">' . htmlspecialchars($lead['phone']) . '</div>',
                            '<div class="align-middle">' . htmlspecialchars($lead['email'] ?? '-') . '</div>',
                            '<div class="align-middle">' . htmlspecialchars($lead['interest'] ?? '-') . '</div>',
                            '<div class="align-middle">' . htmlspecialchars($lead['source'] ?? '-') . '</div>',
                            '<div class="align-middle">' . $statusBadge . '</div>',
                            '<div class="align-middle">' . $scoreBadge . '</div>',
                            '<div class="align-middle">' . $emailBadges . '</div>',
                            '<div class="align-middle">' . $nextFollowup . '</div>',
                            '<div class="align-middle text-center">' . $actions . '</div>',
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
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAllLeads');
    const checkboxes = document.querySelectorAll('.lead-checkbox');
    const bulkForm = document.getElementById('leadBulkForm');

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        });
    }

    if (bulkForm) {
        bulkForm.addEventListener('submit', function(e) {
            const anySelected = Array.from(checkboxes).some(cb => cb.checked);
            if (!anySelected) {
                e.preventDefault();
                alert('Select at least one lead to send bulk email.');
            }
        });
    }
});
</script>

