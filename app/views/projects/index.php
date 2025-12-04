<?php
$pageTitle = 'Projects';
$pageSubtitle = 'Manage construction and field projects';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Projects</h2>
                <p class="text-muted">Manage all construction and field projects</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo route_url('/projects/reports'); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-file-text"></i> Site Reports
                </a>
                <a href="<?php echo route_url('/projects/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> New Project
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/projects'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search projects..."
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Stage</label>
                <select name="stage" class="form-select">
                    <option value="">All Stages</option>
                    <option value="<?php echo PROJECT_PLANNING; ?>" <?php echo ($filters['stage'] ?? '') === PROJECT_PLANNING ? 'selected' : ''; ?>>Planning</option>
                    <option value="<?php echo PROJECT_FOUNDATION; ?>" <?php echo ($filters['stage'] ?? '') === PROJECT_FOUNDATION ? 'selected' : ''; ?>>Foundation</option>
                    <option value="<?php echo PROJECT_CONSTRUCTION; ?>" <?php echo ($filters['stage'] ?? '') === PROJECT_CONSTRUCTION ? 'selected' : ''; ?>>Construction</option>
                    <option value="<?php echo PROJECT_FINISHING; ?>" <?php echo ($filters['stage'] ?? '') === PROJECT_FINISHING ? 'selected' : ''; ?>>Finishing</option>
                    <option value="<?php echo PROJECT_COMPLETED; ?>" <?php echo ($filters['stage'] ?? '') === PROJECT_COMPLETED ? 'selected' : ''; ?>>Completed</option>
                    <option value="<?php echo PROJECT_ON_HOLD; ?>" <?php echo ($filters['stage'] ?? '') === PROJECT_ON_HOLD ? 'selected' : ''; ?>>On Hold</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="in_progress" <?php echo ($filters['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="completed" <?php echo ($filters['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="due" <?php echo ($filters['status'] ?? '') === 'due' ? 'selected' : ''; ?>>Due Soon</option>
                </select>
            </div>
            <?php if (isset($fieldStaff) && !empty($fieldStaff)): ?>
            <div class="col-md-2">
                <label class="form-label">My Projects</label>
                <select name="my" class="form-select">
                    <option value="">All Projects</option>
                    <option value="1" <?php echo ($filters['my'] ?? '') === '1' ? 'selected' : ''; ?>>My Projects Only</option>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="<?php echo route_url('/projects'); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Projects Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($projects)): ?>
            <div class="text-center py-5">
                <i class="bi bi-folder fs-1 text-muted"></i>
                <p class="text-muted mt-3">No projects found.</p>
                <a href="<?php echo route_url('/projects/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Your First Project
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Property</th>
                            <th>Stage</th>
                            <th>Progress</th>
                            <th>Assigned To</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($project['title']); ?></strong>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($project['property_title'] ?? '-'); ?>
                                </td>
                                <td>
                                    <?php
                                    $stageBadges = [
                                        PROJECT_PLANNING => 'secondary',
                                        PROJECT_FOUNDATION => 'info',
                                        PROJECT_CONSTRUCTION => 'primary',
                                        PROJECT_FINISHING => 'warning',
                                        PROJECT_COMPLETED => 'success',
                                        PROJECT_ON_HOLD => 'danger',
                                    ];
                                    $badge = $stageBadges[$project['stage']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $badge; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $project['stage'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $progress = (int)($project['progress'] ?? 0);
                                    // Determine progress bar color based on percentage
                                    if ($progress == 0) {
                                        $progressClass = 'bg-secondary';
                                    } elseif ($progress <= 25) {
                                        $progressClass = 'bg-danger';
                                    } elseif ($progress <= 50) {
                                        $progressClass = 'bg-warning';
                                    } elseif ($progress <= 75) {
                                        $progressClass = 'bg-info';
                                    } else {
                                        $progressClass = 'bg-success';
                                    }
                                    ?>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                            <div class="progress-bar <?php echo $progressClass; ?>" 
                                                 role="progressbar" 
                                                 style="width: <?php echo $progress; ?>%"
                                                 aria-valuenow="<?php echo $progress; ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                <?php echo $progress; ?>%
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($project['assigned_to_name'] ?? 'Unassigned'); ?></td>
                                <td><?php echo $project['start_date'] ? date('M d, Y', strtotime($project['start_date'])) : '-'; ?></td>
                                <td>
                                    <?php 
                                    if ($project['end_date']) {
                                        $endDate = strtotime($project['end_date']);
                                        $today = strtotime('today');
                                        $daysLeft = ($endDate - $today) / 86400;
                                        
                                        echo date('M d, Y', $endDate);
                                        if ($daysLeft < 7 && $daysLeft >= 0 && $project['progress'] < 100) {
                                            echo ' <span class="badge bg-warning">Due Soon</span>';
                                        } elseif ($daysLeft < 0 && $project['progress'] < 100) {
                                            echo ' <span class="badge bg-danger">Overdue</span>';
                                        }
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo route_url('/projects/' . $project['id']); ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="View"
                                           data-toggle="tooltip">
                                            <i class="zmdi zmdi-eye"></i>
                                        </a>
                                        <a href="<?php echo route_url('/projects/' . $project['id'] . '/edit'); ?>" 
                                           class="btn btn-sm btn-primary" 
                                           title="Edit"
                                           data-toggle="tooltip">
                                            <i class="zmdi zmdi-edit"></i>
                                        </a>
                                        <form method="POST"
                                              action="<?php echo route_url('/projects/' . $project['id']); ?>"
                                              onsubmit="return confirm('Are you sure you want to delete this project?');"
                                              style="display: inline-block;">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button class="btn btn-sm btn-danger" 
                                                    type="submit" 
                                                    title="Delete"
                                                    data-toggle="tooltip">
                                                <i class="zmdi zmdi-delete"></i>
                                            </button>
                                        </form>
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

