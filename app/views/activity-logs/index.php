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
        <?php endif; ?>
    </div>
</div>

