<?php
$pageTitle = $report['title'] ?? 'Site Report';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><?php echo htmlspecialchars($report['title']); ?></h2>
            <p class="text-muted">Site report details</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo route_url('/projects/' . $report['project_id']); ?>" class="btn btn-outline-secondary">
                <i class="zmdi zmdi-arrow-left"></i> Back to Project
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Report Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Project:</strong>
                        <p class="mb-0"><?php echo htmlspecialchars($report['project_title'] ?? 'Unknown'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <strong>Report Date:</strong>
                        <p class="mb-0"><?php echo date('M d, Y', strtotime($report['report_date'])); ?></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Created By:</strong>
                        <p class="mb-0"><?php echo htmlspecialchars($report['created_by_name'] ?? 'Unknown'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <strong>Created On:</strong>
                        <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($report['created_at'])); ?></p>
                    </div>
                </div>

                <?php if (!empty($report['description'])): ?>
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                </div>
                <?php endif; ?>

                <?php if (!empty($report['file_path'])): ?>
                <div class="mb-3">
                    <strong>Attached File:</strong>
                    <div class="mt-2">
                        <a href="<?php echo upload_url($report['file_path']); ?>" 
                           target="_blank" 
                           class="btn btn-primary">
                            <i class="zmdi zmdi-download"></i> Download File
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Uploaded Images Section -->
        <?php if (!empty($report['file_path'])): ?>
            <?php
            // Check if file is an image
            $fileExtension = strtolower(pathinfo($report['file_path'], PATHINFO_EXTENSION));
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $isImage = in_array($fileExtension, $imageExtensions);
            ?>
            <?php if ($isImage): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Uploaded Images</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <div class="position-relative">
                                <a href="<?php echo upload_url($report['file_path']); ?>" 
                                   target="_blank"
                                   title="Click to view full size">
                                    <img src="<?php echo upload_url($report['file_path']); ?>" 
                                         class="img-fluid rounded shadow-sm" 
                                         alt="Report image"
                                         style="height: 200px; width: 100%; object-fit: cover; cursor: pointer; border: 1px solid #ddd;">
                                </a>
                                <div class="position-absolute top-0 end-0 m-2">
                                    <a href="<?php echo upload_url($report['file_path']); ?>" 
                                       target="_blank" 
                                       class="btn btn-sm btn-light shadow"
                                       download
                                       title="Download image">
                                        <i class="zmdi zmdi-download"></i>
                                    </a>
                                </div>
                            </div>
                            <p class="text-center mt-2 mb-0">
                                <small class="text-muted">Click image to view full size</small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Project Details</h5>
            </div>
            <div class="card-body">
                <?php if ($project): ?>
                    <p><strong>Project:</strong><br>
                       <a href="<?php echo route_url('/projects/' . $project['id']); ?>">
                           <?php echo htmlspecialchars($project['title']); ?>
                       </a>
                    </p>
                    <p><strong>Stage:</strong><br>
                       <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $project['stage'] ?? 'N/A'))); ?>
                    </p>
                    <p><strong>Progress:</strong><br>
                       <?php echo $project['progress'] ?? 0; ?>%
                    </p>
                <?php else: ?>
                    <p class="text-muted">Project information not available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

