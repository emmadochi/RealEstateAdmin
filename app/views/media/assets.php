<?php
$pageTitle = 'Media Assets';
$pageSubtitle = 'Browse and manage media assets';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Media Assets</h2>
                <p class="text-muted">Browse and manage all media assets</p>
            </div>
            <a href="<?php echo route_url('/media/upload'); ?>" class="btn btn-primary">
                <i class="bi bi-upload"></i> Upload Asset
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/media/assets'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search assets..."
                       value="<?php echo htmlspecialchars($currentFilters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">File Type</label>
                <select name="file_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="image" <?php echo ($currentFilters['file_type'] ?? '') === 'image' ? 'selected' : ''; ?>>Images</option>
                    <option value="video" <?php echo ($currentFilters['file_type'] ?? '') === 'video' ? 'selected' : ''; ?>>Videos</option>
                    <option value="document" <?php echo ($currentFilters['file_type'] ?? '') === 'document' ? 'selected' : ''; ?>>Documents</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" 
                       name="date_from" 
                       class="form-control"
                       value="<?php echo htmlspecialchars($currentFilters['date_from'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" 
                       name="date_to" 
                       class="form-control"
                       value="<?php echo htmlspecialchars($currentFilters['date_to'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="<?php echo route_url('/media/assets'); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Assets Gallery -->
<?php if (empty($assets)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted"></i>
            <p class="text-muted mt-3">No media assets found.</p>
            <a href="<?php echo route_url('/media/upload'); ?>" class="btn btn-primary">
                <i class="bi bi-upload"></i> Upload Your First Asset
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($assets as $asset): ?>
            <div class="col-md-3">
                <div class="card">
                    <?php if (strpos($asset['file_type'], 'image/') === 0): ?>
                        <img src="<?php echo asset_url('../uploads/media/' . $asset['file_path']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($asset['title']); ?>"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-file-earmark fs-1 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h6 class="card-title"><?php echo htmlspecialchars($asset['title']); ?></h6>
                        <p class="card-text small text-muted mb-2">
                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($asset['uploader_name']); ?><br>
                            <i class="bi bi-calendar"></i> <?php echo date('M d, Y', strtotime($asset['created_at'])); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?php echo htmlspecialchars($asset['file_type']); ?></small>
                            <form method="POST" 
                                  action="<?php echo route_url("/media/assets/{$asset['id']}"); ?>"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this asset?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

