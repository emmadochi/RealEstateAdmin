<?php
$pageTitle = $pageTitle ?? 'Proposal Details';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Proposal Details</h2>
            <p class="text-muted">View and review proposal information</p>
        </div>
        <a href="<?php echo route_url('/proposals'); ?>" class="btn btn-outline-secondary">
            <i class="zmdi zmdi-arrow-left"></i> Back to Proposals
        </a>
    </div>
</div>

<div class="row">
    <!-- Proposal Information -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo htmlspecialchars($proposal['title']); ?></h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="text-muted mb-2">Description</h6>
                    <p><?php echo nl2br(htmlspecialchars($proposal['description'] ?? 'No description provided.')); ?></p>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Submitted By</h6>
                        <p><?php echo htmlspecialchars($proposal['submitter_name'] ?? 'Unknown'); ?></p>
                        <small class="text-muted"><?php echo htmlspecialchars($proposal['submitter_email'] ?? ''); ?></small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Status</h6>
                        <?php
                        $status = $proposal['status'] ?? 'pending';
                        $statusClass = $status === 'approved' ? 'badge-success' : ($status === 'rejected' ? 'badge-danger' : 'badge-warning');
                        ?>
                        <span class="badge <?php echo $statusClass; ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                            <?php echo ucfirst($status); ?>
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">File Information</h6>
                        <p>
                            <strong>File Name:</strong> <?php echo htmlspecialchars($proposal['file_name'] ?? 'N/A'); ?><br>
                            <strong>File Type:</strong> 
                            <?php
                            $fileType = $proposal['file_type'] ?? 'document';
                            $badgeClass = $fileType === 'image' ? 'badge-info' : ($fileType === 'pdf' ? 'badge-danger' : 'badge-secondary');
                            ?>
                            <span class="badge <?php echo $badgeClass; ?>">
                                <?php echo strtoupper($fileType); ?>
                            </span>
                            <?php if ($proposal['file_size']): ?>
                                <br><strong>File Size:</strong> <?php echo number_format($proposal['file_size'] / 1024, 2); ?> KB
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Dates</h6>
                        <p>
                            <strong>Submitted:</strong> <?php echo date('F d, Y h:i A', strtotime($proposal['created_at'])); ?><br>
                            <?php if ($proposal['reviewed_at']): ?>
                                <strong>Reviewed:</strong> <?php echo date('F d, Y h:i A', strtotime($proposal['reviewed_at'])); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <?php if ($proposal['reviewed_by']): ?>
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">Reviewed By</h6>
                        <p><?php echo htmlspecialchars($proposal['reviewer_name'] ?? 'Unknown'); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($proposal['review_notes']): ?>
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">Review Notes</h6>
                        <div class="alert alert-info">
                            <?php echo nl2br(htmlspecialchars($proposal['review_notes'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- File Preview/Download -->
                <div class="mt-4">
                    <h6 class="text-muted mb-3">Proposal File</h6>
                    <?php
                    $fileType = $proposal['file_type'] ?? 'document';
                    $filePath = $proposal['file_path'] ?? '';
                    
                    if ($fileType === 'image') {
                        $fileUrl = upload_url('uploads/images/' . $filePath);
                    } else {
                        $fileUrl = upload_url('uploads/documents/' . $filePath);
                    }
                    ?>
                    
                    <?php if ($fileType === 'image'): ?>
                        <div class="mb-3">
                            <img src="<?php echo $fileUrl; ?>" 
                                 alt="<?php echo htmlspecialchars($proposal['title']); ?>" 
                                 class="img-fluid rounded" 
                                 style="max-height: 500px;">
                        </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo $fileUrl; ?>" 
                       target="_blank" 
                       class="btn btn-primary">
                        <i class="zmdi zmdi-download"></i> Download/View File
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Actions (Right Sidebar) -->
    <?php if ($isAdmin && $proposal['status'] === 'pending'): ?>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Review Proposal</h5>
                </div>
                <div class="card-body">
                    <!-- Approve Form -->
                    <form method="POST" action="<?php echo route_url('/proposals/' . $proposal['id'] . '/approve'); ?>" class="mb-3">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="approve_notes">Approval Notes (Optional)</label>
                            <textarea 
                                class="form-control" 
                                id="approve_notes" 
                                name="review_notes" 
                                rows="3" 
                                placeholder="Add any notes or comments..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="zmdi zmdi-check"></i> Approve Proposal
                        </button>
                    </form>

                    <hr>

                    <!-- Reject Form -->
                    <form method="POST" action="<?php echo route_url('/proposals/' . $proposal['id'] . '/reject'); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="reject_notes">Rejection Reason<span class="text-danger">*</span></label>
                            <textarea 
                                class="form-control" 
                                id="reject_notes" 
                                name="review_notes" 
                                rows="3" 
                                placeholder="Please provide a reason for rejection..."
                                required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="zmdi zmdi-close"></i> Reject Proposal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

