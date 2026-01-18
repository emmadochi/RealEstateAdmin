<?php
$pageTitle = 'Activity Log Archives';
$pageSubtitle = 'Manage archived activity logs';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Activity Log Archives</h2>
            <p class="text-muted">Manage archived activity logs for compliance and performance</p>
        </div>
        <div>
            <a href="<?php echo route_url('/activity-logs'); ?>" class="btn btn-outline-secondary">
                <i class="zmdi zmdi-arrow-left"></i> Back to Activity Logs
            </a>
        </div>
    </div>
</div>

<!-- Archive Statistics -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Total Archived</h6>
                <h2 class="mb-0"><?php echo number_format($stats['total_archived'] ?? 0); ?></h2>
                <small>Logs in archive</small>
            </div>
        </div>
    </div>

    <?php
    $oldestLog = $stats['date_range']['oldest_log'] ?? null;
    $newestLog = $stats['date_range']['newest_log'] ?? null;
    $oldestArchive = $stats['date_range']['oldest_archive'] ?? null;
    $newestArchive = $stats['date_range']['newest_archive'] ?? null;
    ?>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Archive Date Range</h6>
                <h6 class="mb-0">
                    <?php echo $oldestArchive ? date('M Y', strtotime($oldestArchive)) : 'N/A'; ?> -
                    <?php echo $newestArchive ? date('M Y', strtotime($newestArchive)) : 'N/A'; ?>
                </h6>
                <small>When archived</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-warning text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Log Date Range</h6>
                <h6 class="mb-0">
                    <?php echo $oldestLog ? date('M Y', strtotime($oldestLog)) : 'N/A'; ?> -
                    <?php echo $newestLog ? date('M Y', strtotime($newestLog)) : 'N/A'; ?>
                </h6>
                <small>Original log dates</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase mb-2">Archive Actions</h6>
                <div class="btn-group-vertical btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-light btn-sm" onclick="performArchive()">
                        <i class="zmdi zmdi-archive"></i> Archive Now
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm" onclick="performCleanup()">
                        <i class="zmdi zmdi-delete"></i> Cleanup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Archive Charts/Stats -->
<div class="row mb-4">
    <!-- Archive by Reason -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-chart"></i> Archive Reasons
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Reason</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalByReason = array_sum(array_column($stats['by_reason'] ?? [], 'count'));
                            foreach ($stats['by_reason'] ?? [] as $reason):
                                $percentage = $totalByReason > 0 ? ($reason['count'] / $totalByReason) * 100 : 0;
                            ?>
                                <tr>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $reason['archive_reason'])); ?></td>
                                    <td><?php echo number_format($reason['count']); ?></td>
                                    <td><?php echo number_format($percentage, 1); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Archive by Year -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="zmdi zmdi-calendar"></i> Archives by Year
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Year</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['by_year'] ?? [] as $year): ?>
                                <tr>
                                    <td><?php echo $year['year']; ?></td>
                                    <td><?php echo number_format($year['count']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Archive Search Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="zmdi zmdi-search"></i> Search Archived Logs
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/activity-logs/archives'); ?>" class="row g-3">
            <div class="col-md-2">
                <label class="form-label">User</label>
                <select name="user_id" class="form-control">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php echo ($filters['user_id'] ?? '') == $user['id'] ? 'selected' : ''; ?>>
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
                        <option value="<?php echo htmlspecialchars($act['action']); ?>" <?php echo ($filters['action'] ?? '') === $act['action'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(ucfirst($act['action'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Model Type</label>
                <select name="model_type" class="form-control">
                    <option value="">All Types</option>
                    <?php foreach ($modelTypes as $type): ?>
                        <option value="<?php echo htmlspecialchars($type['model_type']); ?>" <?php echo ($filters['model_type'] ?? '') === $type['model_type'] ? 'selected' : ''; ?>>
                            <?php echo ucfirst(str_replace('_', ' ', $type['model_type'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($filters['date_from'] ?? ''); ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($filters['date_to'] ?? ''); ?>">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="zmdi zmdi-search"></i> Search
                </button>
                <a href="<?php echo route_url('/activity-logs/archives'); ?>" class="btn btn-outline-secondary">
                    <i class="zmdi zmdi-refresh"></i> Reset
                </a>
            </div>

            <div class="col-md-4">
                <label class="form-label">Search Text</label>
                <input type="text" name="search" class="form-control" placeholder="Search descriptions..."
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">Per Page</label>
                <select name="per_page" class="form-control">
                    <option value="25" <?php echo ($perPage ?? 50) == 25 ? 'selected' : ''; ?>>25</option>
                    <option value="50" <?php echo ($perPage ?? 50) == 50 ? 'selected' : ''; ?>>50</option>
                    <option value="100" <?php echo ($perPage ?? 50) == 100 ? 'selected' : ''; ?>>100</option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Archived Logs Results -->
<?php if (!empty($archiveResults['logs'])): ?>
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="zmdi zmdi-archive"></i> Archived Logs
            <span class="badge bg-secondary ms-2"><?php echo number_format($archiveResults['pagination']['total_records']); ?> results</span>
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Original Date</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Archived</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($archiveResults['logs'] as $log): ?>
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
                                <span class="badge badge-info">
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
                                <?php echo date('M d, Y', strtotime($log['archived_at'])); ?><br>
                                <small class="text-muted">
                                    <?php echo ucfirst(str_replace('_', ' ', $log['archive_reason'])); ?>
                                </small>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick="restoreLog(<?php echo $log['id']; ?>)">
                                    <i class="zmdi zmdi-refresh"></i> Restore
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination for archives -->
        <?php if ($archiveResults['pagination']['total_pages'] > 1): ?>
            <nav aria-label="Archived logs pagination" class="mt-4">
                <ul class="pagination justify-content-center">
                    <!-- Previous Button -->
                    <li class="page-item <?php echo !$archiveResults['pagination']['has_prev'] ? 'disabled' : ''; ?>">
                        <?php if ($archiveResults['pagination']['has_prev']): ?>
                            <a class="page-link" href="<?php echo route_url('/activity-logs/archives?' . http_build_query(array_merge($filters, ['page' => $currentPage - 1, 'per_page' => $perPage]))); ?>">
                                <i class="zmdi zmdi-chevron-left"></i> Previous
                            </a>
                        <?php else: ?>
                            <span class="page-link"><i class="zmdi zmdi-chevron-left"></i> Previous</span>
                        <?php endif; ?>
                    </li>

                    <!-- Page Numbers -->
                    <?php
                    $currentPage = $archiveResults['pagination']['current_page'];
                    $totalPages = $archiveResults['pagination']['total_pages'];
                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($totalPages, $currentPage + 2);

                    if ($startPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo route_url('/activity-logs/archives?' . http_build_query(array_merge($filters, ['page' => 1, 'per_page' => $perPage]))); ?>">1</a>
                        </li>
                        <?php if ($startPage > 2): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <li class="page-item <?php echo $i === $currentPage ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo route_url('/activity-logs/archives?' . http_build_query(array_merge($filters, ['page' => $i, 'per_page' => $perPage]))); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($endPage < $totalPages): ?>
                        <?php if ($endPage < $totalPages - 1): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo route_url('/activity-logs/archives?' . http_build_query(array_merge($filters, ['page' => $totalPages, 'per_page' => $perPage]))); ?>">
                                <?php echo $totalPages; ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- Next Button -->
                    <li class="page-item <?php echo !$archiveResults['pagination']['has_next'] ? 'disabled' : ''; ?>">
                        <?php if ($archiveResults['pagination']['has_next']): ?>
                            <a class="page-link" href="<?php echo route_url('/activity-logs/archives?' . http_build_query(array_merge($filters, ['page' => $currentPage + 1, 'per_page' => $perPage]))); ?>">
                                Next <i class="zmdi zmdi-chevron-right"></i>
                            </a>
                        <?php else: ?>
                            <span class="page-link">Next <i class="zmdi zmdi-chevron-right"></i></span>
                        <?php endif; ?>
                    </li>
                </ul>

                <!-- Pagination Info -->
                <div class="text-center text-muted mt-2">
                    Showing <?php echo (($currentPage - 1) * $perPage) + 1; ?>
                    to <?php echo min($currentPage * $perPage, $archiveResults['pagination']['total_records']); ?>
                    of <?php echo number_format($archiveResults['pagination']['total_records']); ?> archived records
                </div>
            </nav>
        <?php endif; ?>
    </div>
</div>
<?php elseif (!empty($filters) && array_filter($filters)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="zmdi zmdi-search zmdi-hc-4x text-muted mb-3"></i>
        <h5 class="text-muted">No archived logs found</h5>
        <p class="text-muted">Try adjusting your search filters</p>
        <a href="<?php echo route_url('/activity-logs/archives'); ?>" class="btn btn-secondary">
            <i class="zmdi zmdi-refresh"></i> Clear Filters
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Archive Operation Modals -->
<div class="modal fade" id="archiveModal" tabindex="-1" aria-labelledby="archiveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="archiveModalLabel">Archive Activity Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>This will archive activity logs older than the specified number of days to improve database performance.</p>
                <div class="mb-3">
                    <label for="archiveDays" class="form-label">Archive logs older than (days)</label>
                    <input type="number" class="form-control" id="archiveDays" value="365" min="30" max="3650">
                </div>
                <div class="mb-3">
                    <label for="archiveReason" class="form-label">Archive Reason</label>
                    <select class="form-control" id="archiveReason">
                        <option value="manual_archive">Manual Archive</option>
                        <option value="performance_optimization">Performance Optimization</option>
                        <option value="compliance">Compliance Requirement</option>
                    </select>
                </div>
                <div class="alert alert-warning">
                    <i class="zmdi zmdi-alert-triangle"></i>
                    This operation cannot be undone. Archived logs can be searched but not modified.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="confirmArchive()">Archive Logs</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cleanupModal" tabindex="-1" aria-labelledby="cleanupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cleanupModalLabel">Cleanup Old Archives</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>This will permanently delete archived logs older than the specified number of days.</p>
                <div class="mb-3">
                    <label for="cleanupDays" class="form-label">Delete archives older than (days)</label>
                    <input type="number" class="form-control" id="cleanupDays" value="2555" min="365" max="10000">
                    <small class="form-text text-muted">Default: 2555 days (7 years)</small>
                </div>
                <div class="alert alert-danger">
                    <i class="zmdi zmdi-alert-circle"></i>
                    This operation permanently deletes data and cannot be undone.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmCleanup()">Delete Archives</button>
            </div>
        </div>
    </div>
</div>

<script>
function performArchive() {
    const modal = new bootstrap.Modal(document.getElementById('archiveModal'));
    modal.show();
}

function performCleanup() {
    const modal = new bootstrap.Modal(document.getElementById('cleanupModal'));
    modal.show();
}

function confirmArchive() {
    const days = document.getElementById('archiveDays').value;
    const reason = document.getElementById('archiveReason').value;

    if (confirm(`Are you sure you want to archive logs older than ${days} days?`)) {
        // Show loading
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="zmdi zmdi-spinner zmdi-hc-spin"></i> Archiving...';
        btn.disabled = true;

        // Perform archive
        fetch('<?php echo route_url('/activity-logs/archive'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-Token': '<?php echo csrf_token(); ?>'
            },
            body: `days_old=${days}&reason=${reason}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Success: ${data.message}`);
                location.reload();
            } else {
                alert(`Error: ${data.message}`);
            }
        })
        .catch(error => {
            alert('Error performing archive operation');
            console.error(error);
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            bootstrap.Modal.getInstance(document.getElementById('archiveModal')).hide();
        });
    }
}

function confirmCleanup() {
    const days = document.getElementById('cleanupDays').value;

    if (confirm(`Are you sure you want to permanently delete archives older than ${days} days? This cannot be undone!`)) {
        // Show loading
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="zmdi zmdi-spinner zmdi-hc-spin"></i> Deleting...';
        btn.disabled = true;

        // Perform cleanup
        fetch('<?php echo route_url('/activity-logs/cleanup'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-Token': '<?php echo csrf_token(); ?>'
            },
            body: `days_old=${days}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Success: ${data.message}`);
                location.reload();
            } else {
                alert(`Error: ${data.message}`);
            }
        })
        .catch(error => {
            alert('Error performing cleanup operation');
            console.error(error);
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            bootstrap.Modal.getInstance(document.getElementById('cleanupModal')).hide();
        });
    }
}

function restoreLog(archiveId) {
    if (confirm('Are you sure you want to restore this archived log?')) {
        window.location.href = '<?php echo route_url('/activity-logs/archives/'); ?>' + archiveId + '/restore';
    }
}
</script>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}
</style>



