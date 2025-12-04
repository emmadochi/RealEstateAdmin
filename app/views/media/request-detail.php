<?php
$pageTitle = $request['title'];
$pageSubtitle = 'Request Details';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><?php echo htmlspecialchars($request['title']); ?></h2>
                <p class="text-muted">Media Request Details</p>
            </div>
            <div>
                <?php if ($request['status'] === 'pending' && in_array($user['role'], [ROLE_HEAD_MEDIA, ROLE_ADMIN])): ?>
                    <form method="POST" 
                          action="<?php echo route_url("/media/requests/{$request['id']}/approve"); ?>" 
                          class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Approve
                        </button>
                    </form>
                    <form method="POST" 
                          action="<?php echo route_url("/media/requests/{$request['id']}/reject"); ?>" 
                          class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Reject
                        </button>
                    </form>
                <?php endif; ?>
                <?php if ($request['status'] === 'approved' && $request['assigned_to'] == $user['id']): ?>
                    <form method="POST" 
                          action="<?php echo route_url("/media/requests/{$request['id']}/complete"); ?>"
                          class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-all"></i> Mark Complete
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Request Description -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Description</h5>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($request['description'] ?? 'No description provided.')); ?></p>
            </div>
        </div>

        <!-- Attached Assets -->
        <?php if (!empty($request['assets'])): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Attached Assets</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($request['assets'] as $asset): ?>
                            <div class="col-md-4">
                                <div class="card">
                                    <?php if (strpos($asset['file_type'], 'image/') === 0): ?>
                                        <img src="<?php echo asset_url('../uploads/media/' . $asset['file_path']); ?>" 
                                             class="card-img-top" 
                                             alt="<?php echo htmlspecialchars($asset['title']); ?>"
                                             style="height: 150px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                            <i class="bi bi-file-earmark fs-1 text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-body p-2">
                                        <h6 class="card-title small"><?php echo htmlspecialchars($asset['title']); ?></h6>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <!-- Request Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Request Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td><?php echo htmlspecialchars(ucfirst($request['type'])); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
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
                    </tr>
                    <tr>
                        <td><strong>Requested By:</strong></td>
                        <td><?php echo htmlspecialchars($request['requester_name']); ?></td>
                    </tr>
                    <?php if ($request['assigned_to']): ?>
                    <tr>
                        <td><strong>Assigned To:</strong></td>
                        <td><?php echo htmlspecialchars($request['assignee_name'] ?? 'Unknown'); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($request['approved_by']): ?>
                    <tr>
                        <td><strong>Approved By:</strong></td>
                        <td><?php echo htmlspecialchars($request['approver_name'] ?? 'Unknown'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Approved At:</strong></td>
                        <td><?php echo date('M d, Y H:i', strtotime($request['approved_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($request['completed_at']): ?>
                    <tr>
                        <td><strong>Completed At:</strong></td>
                        <td><?php echo date('M d, Y H:i', strtotime($request['completed_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>Created:</strong></td>
                        <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Upload Asset for Request -->
        <?php if ($request['status'] === 'approved'): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Upload Asset</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo route_url('/media/upload'); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                        
                        <div class="mb-2">
                            <input type="text" 
                                   class="form-control form-control-sm" 
                                   name="title" 
                                   placeholder="Asset title">
                        </div>
                        <div class="mb-2">
                            <input type="file" 
                                   class="form-control form-control-sm" 
                                   name="file" 
                                   required
                                   accept="image/*,video/*">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-upload"></i> Upload
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

