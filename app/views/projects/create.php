<?php
$isEdit = $isEdit ?? false;
$currentProject = $project ?? null;
$pageTitle = $isEdit ? 'Edit Project' : 'Create Project';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><?php echo $pageTitle; ?></h2>
            <p class="text-muted">
                <?php echo $isEdit ? 'Update project details and progress.' : 'Create a new construction or field project.'; ?>
            </p>
        </div>
        <a href="<?php echo route_url('/projects'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Projects
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php
            echo $isEdit
                ? route_url('/projects/' . $currentProject['id'])
                : route_url('/projects');
        ?>">
            <?php echo csrf_field(); ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Project Title <span class="text-danger">*</span></label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentProject['title'] ?? ''); ?>"
                           required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Property (optional)</label>
                    <select name="property_id" class="form-select">
                        <option value="">Select property</option>
                        <?php foreach ($properties as $property): ?>
                            <option value="<?php echo $property['property_id']; ?>"
                                <?php echo (($currentProject['property_id'] ?? '') == $property['property_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($property['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Stage <span class="text-danger">*</span></label>
                    <select name="stage" class="form-select" required>
                        <option value="<?php echo PROJECT_PLANNING; ?>" <?php echo (($currentProject['stage'] ?? PROJECT_PLANNING) === PROJECT_PLANNING) ? 'selected' : ''; ?>>Planning</option>
                        <option value="<?php echo PROJECT_FOUNDATION; ?>" <?php echo (($currentProject['stage'] ?? '') === PROJECT_FOUNDATION) ? 'selected' : ''; ?>>Foundation</option>
                        <option value="<?php echo PROJECT_CONSTRUCTION; ?>" <?php echo (($currentProject['stage'] ?? '') === PROJECT_CONSTRUCTION) ? 'selected' : ''; ?>>Construction</option>
                        <option value="<?php echo PROJECT_FINISHING; ?>" <?php echo (($currentProject['stage'] ?? '') === PROJECT_FINISHING) ? 'selected' : ''; ?>>Finishing</option>
                        <option value="<?php echo PROJECT_COMPLETED; ?>" <?php echo (($currentProject['stage'] ?? '') === PROJECT_COMPLETED) ? 'selected' : ''; ?>>Completed</option>
                        <option value="<?php echo PROJECT_ON_HOLD; ?>" <?php echo (($currentProject['stage'] ?? '') === PROJECT_ON_HOLD) ? 'selected' : ''; ?>>On Hold</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Progress (%)</label>
                    <input type="number"
                           name="progress"
                           class="form-control"
                           min="0"
                           max="100"
                           value="<?php echo htmlspecialchars($currentProject['progress'] ?? '0'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Budget (₦)</label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="budget"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentProject['budget'] ?? ''); ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentProject['start_date'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentProject['end_date'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assigned To</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">Unassigned</option>
                        <?php foreach ($fieldStaff as $staff): ?>
                            <option value="<?php echo $staff['id']; ?>"
                                <?php echo (($currentProject['assigned_to'] ?? '') == $staff['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($staff['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?php echo $isEdit ? 'Update Project' : 'Create Project'; ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

