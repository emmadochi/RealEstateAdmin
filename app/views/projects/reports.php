<?php
$pageTitle = 'Site Reports';
$pageSubtitle = 'Manage site reports for projects';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Site Reports</h2>
                <p class="text-muted">View and manage all site reports</p>
            </div>
            <a href="<?php echo route_url('/projects/reports/create'); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Report
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/projects/reports'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Project</label>
                <select name="project_id" class="form-select">
                    <option value="">All Projects</option>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?php echo $project['id']; ?>"
                            <?php echo (($filters['project_id'] ?? '') == $project['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($project['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" 
                       name="start_date" 
                       class="form-control"
                       value="<?php echo htmlspecialchars($filters['start_date'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" 
                       name="end_date" 
                       class="form-control"
                       value="<?php echo htmlspecialchars($filters['end_date'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">My Reports</label>
                <select name="my" class="form-select">
                    <option value="">All Reports</option>
                    <option value="1" <?php echo ($filters['my'] ?? '') === '1' ? 'selected' : ''; ?>>My Reports Only</option>
                </select>
            </div>
            <div class="col-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="<?php echo route_url('/projects/reports'); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Reports Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($reports)): ?>
            <div class="text-center py-5">
                <i class="bi bi-file-text fs-1 text-muted"></i>
                <p class="text-muted mt-3">No site reports found.</p>
                <a href="<?php echo route_url('/projects/reports/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Your First Report
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Project</th>
                            <th>Report Date</th>
                            <th>Created By</th>
                            <th>File</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($report['title']); ?></strong>
                                    <?php if ($report['description']): ?>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars(substr($report['description'], 0, 100)); ?><?php echo strlen($report['description']) > 100 ? '...' : ''; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?php echo htmlspecialchars($report['project_title'] ?? 'Unknown'); ?>
                                    </span>
                                    <?php if ($report['project_stage']): ?>
                                        <br>
                                        <small class="text-muted"><?php echo ucfirst($report['project_stage']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($report['report_date'])); ?></td>
                                <td><?php echo htmlspecialchars($report['created_by_name'] ?? 'Unknown'); ?></td>
                                <td>
                                    <?php if ($report['file_path']): ?>
                                        <a href="<?php echo htmlspecialchars($report['file_path']); ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download"></i> Download
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">No file</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <form method="POST"
                                          action="<?php echo route_url('/projects/reports/' . $report['id']); ?>"
                                          onsubmit="return confirm('Delete this report?');"
                                          class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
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

