<?php
$pageTitle = 'Properties';
$pageSubtitle = 'Manage property listings';
$headerActions = [
    ['url' => '/properties/create', 'icon' => 'plus', 'type' => 'primary', 'title' => 'Add New Property']
];
?>

<!-- Advanced Filters -->
<?php if (isset($filterConfig)): ?>
    <?php partial('partials/filter_panel', ['filterConfig' => $filterConfig]); ?>
<?php endif; ?>

<!-- Properties Table -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0"><strong>Properties</strong> List</h2>
                </div>
                <div class="d-flex align-items-center">
                    <a href="<?php echo route_url('/properties/create'); ?>" class="btn btn-primary btn-sm m-r-10">
                        <i class="zmdi zmdi-plus"></i> Add Property
                    </a>
                    <ul class="header-dropdown m-0">
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <i class="zmdi zmdi-more"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-right">
                                <li><a href="<?php echo route_url('/properties/create'); ?>">Add New Property</a></li>
                                <li><a href="javascript:void(0);">Export</a></li>
                            </ul>
                        </li>
                        <li class="remove">
                            <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="body table-responsive">
                <?php if (empty($properties)): ?>
                    <div class="text-center p-5">
                        <i class="zmdi zmdi-inbox zmdi-hc-5x col-blue m-b-20"></i>
                        <p class="text-muted">No properties found.</p>
                        <a href="<?php echo route_url('/properties/create'); ?>" class="btn btn-primary">
                            <i class="zmdi zmdi-plus"></i> Add Your First Property
                        </a>
                    </div>
                <?php else: ?>
                    <?php
                    $tableHeaders = ['Title', 'Type', 'Location', 'Price', 'Status', 'Created', 'Actions'];
                    $tableRows = [];
                    foreach ($properties as $property) {
                        $statusClass = match($property['status']) {
                            'available' => 'success',
                            'coming_soon' => 'info',
                            'listed' => 'primary',
                            'under_offer' => 'warning',
                            'negotiating' => 'warning',
                            'reserved' => 'info',
                            'pending' => 'warning',
                            'pending_approval' => 'warning',
                            'sold' => 'success',
                            'rented' => 'info',
                            'withheld' => 'secondary',
                            'maintenance' => 'danger',
                            'unlisted' => 'secondary',
                            'off_market' => 'secondary',
                            default => 'secondary'
                        };
                        $statusBadge = '<span class="badge badge-' . $statusClass . '">' . htmlspecialchars(ucfirst(str_replace('_', ' ', $property['status']))) . '</span>';
                        
                        // Build actions HTML
                        ob_start();
                        partial('components/tables/table-actions', [
                            'viewUrl' => "/properties/{$property['id']}",
                            'editUrl' => "/properties/{$property['id']}/edit",
                            'deleteUrl' => "/properties/{$property['id']}",
                            'deleteConfirm' => 'Are you sure you want to delete this property?',
                            'showView' => true,
                            'showEdit' => true,
                            'showDelete' => true
                        ]);
                        $actions = ob_get_clean();
                        
                        $tableRows[] = [
                            '<strong>' . htmlspecialchars($property['title']) . '</strong>',
                            htmlspecialchars(ucfirst($property['type'])),
                            htmlspecialchars($property['location'] ?? '-'),
                            $property['price'] > 0 ? '₦' . number_format((float)$property['price'], 2) : '<span class="text-muted">Not set</span>',
                            $statusBadge,
                            htmlspecialchars($property['created_at']),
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

