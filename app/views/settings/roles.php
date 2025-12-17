<?php
$pageTitle = 'Role Management';
$pageSubtitle = 'View users by role';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Role Management</h3>
                <p class="text-muted mb-0">View all users organized by their roles.</p>
            </div>
            <div class="card-body">
                <?php foreach ($usersByRole as $role => $data): ?>
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <?php echo htmlspecialchars($data['label']); ?>
                            <span class="badge bg-secondary"><?php echo count($data['users']); ?> users</span>
                        </h5>
                        
                        <?php if (empty($data['users'])): ?>
                            <p class="text-muted">No users with this role.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Unit</th>
                                            <th>Status</th>
                                            <th>Last Login</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data['users'] as $user): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <?php if (!empty($user['unit'])): ?>
                                                        <span class="badge bg-info"><?php echo ucfirst($user['unit']); ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (($user['status'] ?? '') === 'active'): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($user['last_login'])): ?>
                                                        <?php echo date('M d, Y', strtotime($user['last_login'])); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Never</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo route_url("/staff/{$user['id']}"); ?>" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <hr>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

