<?php
$pageTitle = 'Create Site Report';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Create Site Report</h2>
            <p class="text-muted">Record a new site report for a project</p>
        </div>
        <a href="<?php echo route_url('/projects/reports'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Reports
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php echo route_url('/projects/reports'); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Project <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-select" required>
                        <option value="">Select project</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?php echo $project['id']; ?>"
                                <?php echo (($selectedProjectId ?? '') == $project['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($project['title']); ?>
                                <?php if (!empty($project['property_title'])): ?>
                                    - <?php echo htmlspecialchars($project['property_title']); ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Report Date <span class="text-danger">*</span></label>
                    <input type="date"
                           name="report_date"
                           class="form-control"
                           value="<?php echo date('Y-m-d'); ?>"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="e.g., Foundation Progress Report"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="5"
                              placeholder="Describe the site conditions, progress, issues, etc."></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Attach File (optional)</label>
                    <input type="file"
                           name="file"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="text-muted">Supported formats: PDF, DOC, DOCX, JPG, PNG (Max 10MB)</small>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Create Report
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

