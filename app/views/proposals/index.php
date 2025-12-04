<?php
$pageTitle = $pageTitle ?? 'Proposals';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Proposals</h2>
            <p class="text-muted">Submit and review department proposals</p>
        </div>
        <?php
        $user = \App\Core\SessionManager::getInstance()->get('user');
        $userRole = $user['role'] ?? '';
        $allowedRoles = [ROLE_HEAD_MARKETER, ROLE_HEAD_MEDIA, ROLE_HEAD_ACCOUNTING, ROLE_HEAD_FIELD, ROLE_ADMIN];
        if (in_array($userRole, $allowedRoles)):
        ?>
            <a href="<?php echo route_url('/proposals/create'); ?>" class="btn btn-primary">
                <i class="zmdi zmdi-plus"></i> Submit Proposal
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/proposals'); ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo ($currentFilters['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="approved" <?php echo ($currentFilters['status'] ?? '') === 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo ($currentFilters['status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">View</label>
                <select name="my" class="form-control">
                    <option value="">All Proposals</option>
                    <option value="1" <?php echo ($currentFilters['my'] ?? '') == '1' ? 'selected' : ''; ?>>My Proposals</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="zmdi zmdi-search"></i> Filter
                </button>
                <a href="<?php echo route_url('/proposals'); ?>" class="btn btn-outline-secondary">
                    <i class="zmdi zmdi-refresh"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Proposals Grid -->
<div class="card">
    <div class="card-body">
        <?php if (empty($proposals)): ?>
            <div class="text-center py-5">
                <i class="zmdi zmdi-file-text" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No proposals found</p>
                <?php if (in_array($userRole, $allowedRoles)): ?>
                    <a href="<?php echo route_url('/proposals/create'); ?>" class="btn btn-primary">
                        <i class="zmdi zmdi-plus"></i> Submit Your First Proposal
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($proposals as $proposal): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="mb-0">
                                        <?php echo htmlspecialchars($proposal['title']); ?>
                                    </h5>
                                    <?php
                                    $fileType = $proposal['file_type'] ?? 'document';
                                    $fileBadgeClass = $fileType === 'image'
                                        ? 'badge-info'
                                        : ($fileType === 'pdf' ? 'badge-danger' : 'badge-secondary');
                                    ?>
                                    <span class="badge <?php echo $fileBadgeClass; ?>">
                                        <?php echo strtoupper($fileType); ?>
                                    </span>
                                </div>

                                <?php if (!empty($proposal['description'])): ?>
                                    <p class="text-muted small mb-3">
                                        <?php
                                        $desc = trim($proposal['description']);
                                        $short = mb_substr($desc, 0, 100);
                                        echo htmlspecialchars($short . (mb_strlen($desc) > 100 ? '...' : ''));
                                        ?>
                                    </p>
                                <?php endif; ?>

                                <div class="mb-2">
                                    <small class="text-muted">Submitted by</small><br>
                                    <span><?php echo htmlspecialchars($proposal['submitter_name'] ?? 'Unknown'); ?></span>
                                </div>

                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block">Status</small>
                                        <?php
                                        $status = $proposal['status'] ?? 'pending';
                                        $statusClass = $status === 'approved'
                                            ? 'badge-success'
                                            : ($status === 'rejected' ? 'badge-danger' : 'badge-warning');
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($status); ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block">Created</small>
                                        <span><?php echo date('M d, Y', strtotime($proposal['created_at'])); ?></span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <small class="text-muted d-block">Reviewed by</small>
                                    <span>
                                        <?php echo htmlspecialchars($proposal['reviewer_name'] ?? '-'); ?>
                                    </span>
                                    <?php if (!empty($proposal['reviewed_at'])): ?>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo date('M d, Y', strtotime($proposal['reviewed_at'])); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="<?php echo route_url('/proposals/' . $proposal['id']); ?>"
                                       class="btn btn-sm btn-info">
                                        <i class="zmdi zmdi-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

