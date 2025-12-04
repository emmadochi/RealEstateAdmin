<?php
$pageTitle = $pageTitle ?? 'Staff Details';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Staff Details</h2>
            <p class="text-muted">View staff member information and activity</p>
        </div>
        <a href="<?php echo route_url('/staff'); ?>" class="btn btn-outline-secondary">
            <i class="zmdi zmdi-arrow-left"></i> Back to Staff
        </a>
    </div>
</div>

<div class="row">
    <!-- Staff Information -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="<?php echo asset_url('images/profile_av.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($staff['full_name']); ?>"
                     class="rounded-circle mb-3"
                     style="width: 120px; height: 120px; object-fit: cover;">
                <h4><?php echo htmlspecialchars($staff['full_name']); ?></h4>
                <p class="text-muted"><?php echo htmlspecialchars($staff['email']); ?></p>
                
                <div class="mt-4">
                    <p><strong>Role:</strong> 
                        <span class="badge badge-info"><?php echo htmlspecialchars($staff['role'] ?? 'N/A'); ?></span>
                    </p>
                    <p><strong>Unit:</strong> <?php echo htmlspecialchars($staff['unit'] ?? 'N/A'); ?></p>
                    <p><strong>Status:</strong> 
                        <?php if ($staff['status'] === 'active'): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Inactive</span>
                        <?php endif; ?>
                    </p>
                    <p><strong>Member Since:</strong><br>
                        <?php echo date('F d, Y', strtotime($staff['created_at'])); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tasks + Activity -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Assigned Tasks & Targets</h5>
            </div>
            <div class="card-body">
                <!-- Assign Task Form -->
                <form method="POST" action="<?php echo route_url('/staff/' . $staff['id'] . '/tasks'); ?>" class="mb-4">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Task Title<span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Close 5 leads this week" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Target Type</label>
                            <select name="target_type" class="form-control">
                                <option value="custom">Custom</option>
                                <option value="leads">Leads</option>
                                <option value="properties">Properties</option>
                                <option value="revenue">Revenue</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Target Value</label>
                            <input type="number" step="0.01" name="target_value" class="form-control" placeholder="e.g. 10">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-control">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Additional details or expectations..."></textarea>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="zmdi zmdi-plus"></i> Assign Task
                        </button>
                    </div>
                </form>

                <!-- Task List -->
                <?php if (empty($tasks)): ?>
                    <p class="text-muted mb-0">No tasks assigned yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Target</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                    <th>Due</th>
                                    <th>Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($task['title']); ?></strong><br>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars($task['description'] ?? ''); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($task['target_value'] !== null): ?>
                                                <span class="badge badge-info">
                                                    <?php echo htmlspecialchars(ucfirst($task['target_type'])); ?>:
                                                    <?php echo (float)$task['target_value']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="min-width: 140px;">
                                            <div class="d-flex align-items-center mb-1">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: <?php echo (int)($task['progress_percent'] ?? 0); ?>%;"
                                                         aria-valuenow="<?php echo (int)($task['progress_percent'] ?? 0); ?>"
                                                         aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <small class="ms-2">
                                                    <?php echo (int)($task['progress_percent'] ?? 0); ?>%
                                                </small>
                                            </div>
                                            <?php if ($task['current_progress'] !== null && $task['target_value'] !== null): ?>
                                                <small class="text-muted">
                                                    <?php echo (float)$task['current_progress']; ?> / <?php echo (float)$task['target_value']; ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                                $statusLabelClass = 'badge-secondary';
                                                if ($task['status'] === 'pending') $statusLabelClass = 'badge-warning';
                                                elseif ($task['status'] === 'in_progress') $statusLabelClass = 'badge-info';
                                                elseif ($task['status'] === 'completed') $statusLabelClass = 'badge-success';
                                                elseif ($task['status'] === 'cancelled') $statusLabelClass = 'badge-secondary';
                                            ?>
                                            <span class="badge <?php echo $statusLabelClass; ?>">
                                                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $task['status']))); ?>
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars(ucfirst($task['priority'])); ?> priority
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($task['due_date']): ?>
                                                <?php
                                                    $dueDate = strtotime($task['due_date']);
                                                    $isOverdue = $task['status'] !== 'completed' && $dueDate < strtotime(date('Y-m-d'));
                                                ?>
                                                <span class="<?php echo $isOverdue ? 'text-danger' : ''; ?>">
                                                    <?php echo date('M d, Y', $dueDate); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">No due date</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="min-width: 140px;">
                                            <form method="POST" action="<?php echo route_url('/staff/' . $staff['id'] . '/tasks/' . $task['id']); ?>" class="d-flex flex-column gap-1">
                                                <?php echo csrf_field(); ?>
                                                <div class="d-flex mb-1">
                                                    <input type="number" step="0.01" name="current_progress"
                                                           class="form-control form-control-sm me-1"
                                                           placeholder="Progress"
                                                           value="">
                                                    <input type="number" name="progress_percent"
                                                           class="form-control form-control-sm"
                                                           placeholder="%"
                                                           min="0" max="100"
                                                           value="">
                                                </div>
                                                <div class="d-flex">
                                                    <select name="status" class="form-control form-control-sm me-1">
                                                        <option value="">Keep</option>
                                                        <option value="pending">Pending</option>
                                                        <option value="in_progress">In Progress</option>
                                                        <option value="completed">Completed</option>
                                                        <option value="cancelled">Cancelled</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="zmdi zmdi-save"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                <?php if (empty($activities)): ?>
                    <p class="text-muted text-center py-4">No activity recorded</p>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($activities as $activity): ?>
                            <div class="timeline-item mb-3">
                                <div class="d-flex">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($activity['action'] ?? 'Action'); ?></h6>
                                        <p class="text-muted small mb-0">
                                            <?php echo date('M d, Y h:i A', strtotime($activity['timestamp'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item {
    position: relative;
    padding-left: 2rem;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0.5rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 5px;
    top: 1.5rem;
    width: 2px;
    height: calc(100% + 0.5rem);
    background: #e0e0e0;
}
</style>

