<?php
$pageTitle = 'Leads';
$pageSubtitle = 'Manage sales leads';
$headerActions = [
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
                        <div class="col-md-3">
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
                    $tableHeaders = ['Name', 'Phone', 'Email', 'Interest', 'Source', 'Status', 'Score', 'Next Follow-up', 'Actions'];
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

                        $scoreBadge = '<span class="badge badge-warning">' . htmlspecialchars($lead['score']) . '</span>';

                        if ($lead['next_followup'] !== '-') {
                            $nextFollowup = '<span class="text-warning"><i class="zmdi zmdi-calendar-check"></i> ' . htmlspecialchars($lead['next_followup']) . '</span>';
                        } else {
                            $nextFollowup = '<span class="text-muted">-</span>';
                        }

                        ob_start();
                        partial('components/tables/table-actions', [
                            'viewUrl' => "/leads/{$lead['id']}",
                            'editUrl' => "/leads/{$lead['id']}/edit",
                            'deleteUrl' => "/leads/{$lead['id']}",
                            'deleteConfirm' => 'Are you sure you want to delete this lead?',
                            'showView' => true,
                            'showEdit' => true,
                            'showDelete' => true
                        ]);
                        $actions = ob_get_clean();

                        $tableRows[] = [
                            '<strong>' . htmlspecialchars($lead['full_name']) . '</strong>',
                            htmlspecialchars($lead['phone']),
                            htmlspecialchars($lead['email'] ?? '-'),
                            htmlspecialchars($lead['interest'] ?? '-'),
                            htmlspecialchars($lead['source'] ?? '-'),
                            $statusBadge,
                            $scoreBadge,
                            $nextFollowup,
                            $actions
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

