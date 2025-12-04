<?php
$pageTitle = 'Media Requests';
$pageSubtitle = 'Manage media creation requests';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Media Requests</h2>
                <p class="text-muted">Manage media creation and design requests</p>
            </div>
            <a href="<?php echo route_url('/media/requests/create'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Request
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/media/requests'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo ($currentFilters['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="approved" <?php echo ($currentFilters['status'] ?? '') === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo ($currentFilters['status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    <option value="completed" <?php echo ($currentFilters['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">View</label>
                <select name="my" class="form-select">
                    <option value="">All Requests</option>
                    <option value="1" <?php echo ($currentFilters['my'] ?? '') == '1' ? 'selected' : ''; ?>>My Requests</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="<?php echo route_url('/media/requests'); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Requests Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($requests)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-3">No requests found.</p>
                <a href="<?php echo route_url('/media/requests/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Your First Request
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Requested By</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($request['title']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars(ucfirst($request['type'])); ?></td>
                                <td><?php echo htmlspecialchars($request['requester_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['assignee_name'] ?? 'Not Assigned'); ?></td>
                                <td>
                                    <?php
                                    $statusClass = match($request['status']) {
                                        'pending' => 'warning',
                                        'approved' => 'info',
                                        'rejected' => 'danger',
                                        'completed' => 'success',
                                        default => 'secondary'
                                    };
                                    ?>
                                    <span class="badge bg-<?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars(ucfirst($request['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?php echo route_url("/media/requests/{$request['id']}"); ?>" 
                                           class="btn btn-outline-primary" 
                                           data-bs-toggle="tooltip" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($request['status'] === 'pending' && in_array($user['role'], [ROLE_HEAD_MEDIA, ROLE_ADMIN])): ?>
                                            <form method="POST" 
                                                  action="<?php echo route_url("/media/requests/{$request['id']}/approve"); ?>" 
                                                  class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" 
                                                        class="btn btn-outline-success" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Approve">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                            <form method="POST" 
                                                  action="<?php echo route_url("/media/requests/{$request['id']}/reject"); ?>" 
                                                  class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Reject">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

