<?php
$pageTitle = 'Activity Logs';
$pageSubtitle = 'System activity and audit trail';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Activity Logs</h2>
            <p class="text-muted">System activity and audit trail</p>
        </div>
        <div>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="zmdi zmdi-download"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/activity-logs/export/pdf?' . http_build_query($currentFilters)); ?>">
                            <i class="zmdi zmdi-file-pdf"></i> Export as PDF
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/activity-logs/export/csv?' . http_build_query($currentFilters)); ?>">
                            <i class="zmdi zmdi-file-text"></i> Export as CSV
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/activity-logs'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">User</label>
                <select name="user_id" class="form-control">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php echo ($currentFilters['user_id'] ?? '') == $user['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Action</label>
                <select name="action" class="form-control">
                    <option value="">All Actions</option>
                    <?php foreach ($actions as $act): ?>
                        <option value="<?php echo htmlspecialchars($act['action']); ?>" <?php echo ($currentFilters['action'] ?? '') === $act['action'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(ucfirst($act['action'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($currentFilters['date_from'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($currentFilters['date_to'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search description..." value="<?php echo htmlspecialchars($currentFilters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-12 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="zmdi zmdi-search"></i> Filter
                </button>
                <a href="<?php echo route_url('/activity-logs'); ?>" class="btn btn-outline-secondary">
                    <i class="zmdi zmdi-refresh"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Activity Logs Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5">
                <i class="zmdi zmdi-time" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No activity logs found</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <?php
                            $actionClass = 'badge-info';
                            switch ($log['action']) {
                                case 'create':
                                    $actionClass = 'badge-success';
                                    break;
                                case 'update':
                                    $actionClass = 'badge-primary';
                                    break;
                                case 'delete':
                                    $actionClass = 'badge-danger';
                                    break;
                                case 'login':
                                    $actionClass = 'badge-info';
                                    break;
                                case 'approve':
                                    $actionClass = 'badge-success';
                                    break;
                                case 'reject':
                                    $actionClass = 'badge-danger';
                                    break;
                            }
                            ?>
                            <tr>
                                <td>
                                    <?php echo date('M d, Y', strtotime($log['created_at'])); ?><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($log['created_at'])); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($log['full_name'] ?? 'Unknown'); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($log['email'] ?? ''); ?><br>
                                        <?php if ($log['role']): ?>
                                            <span class="badge badge-secondary"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['role']))); ?></span>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge <?php echo $actionClass; ?>">
                                        <?php echo htmlspecialchars(ucfirst($log['action'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($log['description'] ?? '-'); ?>
                                    <?php if ($log['model_type']): ?>
                                        <br><small class="text-muted">
                                            Type: <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['model_type']))); ?>
                                            <?php if ($log['model_id']): ?>
                                                (ID: <?php echo $log['model_id']; ?>)
                                            <?php endif; ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?php echo htmlspecialchars($log['ip_address'] ?? '-'); ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                <nav aria-label="Activity logs pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <!-- Previous Button -->
                        <li class="page-item <?php echo !$pagination['has_prev'] ? 'disabled' : ''; ?>">
                            <?php if ($pagination['has_prev']): ?>
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $pagination['current_page'] - 1]))); ?>">
                                    <i class="zmdi zmdi-chevron-left"></i> Previous
                                </a>
                            <?php else: ?>
                                <span class="page-link"><i class="zmdi zmdi-chevron-left"></i> Previous</span>
                            <?php endif; ?>
                        </li>
                        
                        <!-- Page Numbers -->
                        <?php
                        $currentPage = $pagination['current_page'];
                        $totalPages = $pagination['total_pages'];
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                        
                        if ($startPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => 1]))); ?>">1</a>
                            </li>
                            <?php if ($startPage > 2): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?php echo $i === $currentPage ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $i]))); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $totalPages]))); ?>">
                                    <?php echo $totalPages; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Next Button -->
                        <li class="page-item <?php echo !$pagination['has_next'] ? 'disabled' : ''; ?>">
                            <?php if ($pagination['has_next']): ?>
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $pagination['current_page'] + 1]))); ?>">
                                    Next <i class="zmdi zmdi-chevron-right"></i>
                                </a>
                            <?php else: ?>
                                <span class="page-link">Next <i class="zmdi zmdi-chevron-right"></i></span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
                
                <!-- Pagination Info -->
                <div class="text-center text-muted mt-2">
                    Showing <?php echo (($pagination['current_page'] - 1) * $pagination['per_page']) + 1; ?> 
                    to <?php echo min($pagination['current_page'] * $pagination['per_page'], $pagination['total_records']); ?> 
                    of <?php echo number_format($pagination['total_records']); ?> records
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

