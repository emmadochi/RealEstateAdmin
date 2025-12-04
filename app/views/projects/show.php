<?php
$pageTitle = $project['title'] ?? 'Project Details';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><?php echo htmlspecialchars($project['title']); ?></h2>
            <p class="text-muted">Project details and site reports</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo route_url('/projects/' . $project['id'] . '/edit'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="<?php echo route_url('/projects'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Project Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Stage:</strong>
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
                        <span class="badge bg-<?php echo $badge; ?> ms-2">
                            <?php echo ucfirst(str_replace('_', ' ', $project['stage'])); ?>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Progress:</strong>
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
                        <div class="mt-2">
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar <?php echo $progressClass; ?>" 
                                     role="progressbar" 
                                     style="width: <?php echo $progress; ?>%"
                                     aria-valuenow="<?php echo $progress; ?>" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    <strong><?php echo $progress; ?>%</strong>
                                </div>
                            </div>
                            <form method="POST" 
                                  action="<?php echo route_url('/projects/' . $project['id'] . '/progress'); ?>" 
                                  class="mt-2"
                                  id="progressForm">
                                <?php echo csrf_field(); ?>
                                <div class="input-group input-group-sm">
                                    <input type="number" 
                                           name="progress" 
                                           class="form-control" 
                                           min="0" 
                                           max="100" 
                                           value="<?php echo $progress; ?>"
                                           style="max-width: 80px;"
                                           required>
                                    <span class="input-group-addon"><i class="zmdi zmdi-percent"></i></span>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="zmdi zmdi-check"></i> Update
                                    </button>
                                </div>
                            </form>
                            <script>
                            document.getElementById('progressForm').addEventListener('submit', function(e) {
                                e.preventDefault();
                                var form = this;
                                var formData = new FormData(form);
                                var submitBtn = form.querySelector('button[type="submit"]');
                                var originalText = submitBtn.innerHTML;
                                
                                submitBtn.disabled = true;
                                submitBtn.innerHTML = '<i class="zmdi zmdi-spin zmdi-refresh"></i> Updating...';
                                
                                fetch(form.action, {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        location.reload();
                                    } else {
                                        alert(data.message || 'Failed to update progress');
                                        submitBtn.disabled = false;
                                        submitBtn.innerHTML = originalText;
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('An error occurred while updating progress');
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalText;
                                });
                            });
                            </script>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Property:</strong>
                        <p class="mb-0"><?php echo htmlspecialchars($project['property_title'] ?? 'Not linked'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <strong>Assigned To:</strong>
                        <p class="mb-0"><?php echo htmlspecialchars($project['assigned_to_name'] ?? 'Unassigned'); ?></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Start Date:</strong>
                        <p class="mb-0"><?php echo $project['start_date'] ? date('M d, Y', strtotime($project['start_date'])) : 'Not set'; ?></p>
                    </div>
                    <div class="col-md-4">
                        <strong>End Date:</strong>
                        <p class="mb-0">
                            <?php 
                            if ($project['end_date']) {
                                echo date('M d, Y', strtotime($project['end_date']));
                                $endDate = strtotime($project['end_date']);
                                $today = strtotime('today');
                                $daysLeft = ($endDate - $today) / 86400;
                                
                                if ($daysLeft < 7 && $daysLeft >= 0 && $project['progress'] < 100) {
                                    echo ' <span class="badge bg-warning">Due Soon</span>';
                                } elseif ($daysLeft < 0 && $project['progress'] < 100) {
                                    echo ' <span class="badge bg-danger">Overdue</span>';
                                }
                            } else {
                                echo 'Not set';
                            }
                            ?>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <strong>Budget:</strong>
                        <p class="mb-0"><?php echo $project['budget'] ? '₦' . number_format($project['budget'], 2) : 'Not set'; ?></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <strong>Created By:</strong>
                        <p class="mb-0"><?php echo htmlspecialchars($project['created_by_name'] ?? 'Unknown'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Site Reports -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Site Reports</h5>
                <a href="<?php echo route_url('/projects/reports/create?project_id=' . $project['id']); ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Report
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($reports)): ?>
                    <p class="text-muted text-center py-4">No site reports yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Date</th>
                                    <th>Created By</th>
                                    <th>File</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports as $report): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($report['title']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($report['report_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($report['created_by_name'] ?? 'Unknown'); ?></td>
                                        <td>
                                            <?php if (!empty($report['file_path'])): ?>
                                                <a href="<?php echo upload_url($report['file_path']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="zmdi zmdi-download"></i> Download
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">No file</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo route_url('/projects/reports/' . $report['id']); ?>" 
                                                   class="btn btn-sm btn-info" 
                                                   title="View Report">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </a>
                                                <form method="POST"
                                                      action="<?php echo route_url('/projects/reports/' . $report['id']); ?>"
                                                      onsubmit="return confirm('Are you sure you want to delete this report?');"
                                                      class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button class="btn btn-sm btn-danger" type="submit" title="Delete">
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
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="<?php echo route_url('/projects/reports/create?project_id=' . $project['id']); ?>" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-file-text"></i> Create Site Report
                </a>
                <a href="<?php echo route_url('/projects/' . $project['id'] . '/edit'); ?>" class="btn btn-outline-secondary w-100 mb-2">
                    <i class="bi bi-pencil"></i> Edit Project
                </a>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Total Reports:</strong> 
                    <span class="badge bg-info"><?php echo $project['reports_count'] ?? count($reports); ?></span>
                </p>
                <p class="mb-0">
                    <strong>Status:</strong>
                    <?php if ($project['progress'] >= 100): ?>
                        <span class="badge bg-success">Completed</span>
                    <?php elseif ($project['progress'] > 0): ?>
                        <span class="badge bg-primary">In Progress</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Not Started</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

