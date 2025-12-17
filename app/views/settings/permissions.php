<?php
$pageTitle = 'Permission Management';
$pageSubtitle = 'View role permissions';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Permission Management</h3>
                <p class="text-muted mb-0">View permissions assigned to each role.</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <?php foreach ($modules as $moduleKey => $modulePerms): ?>
                                    <th><?php echo ucfirst($moduleKey); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $roleLabels = [
                                ROLE_ADMIN => 'Administrator',
                                ROLE_HEAD_MARKETER => 'Head of Marketing',
                                ROLE_MARKETER => 'Marketer',
                                ROLE_HEAD_MEDIA => 'Head of Media',
                                ROLE_MEDIA => 'Media Staff',
                                ROLE_HEAD_ACCOUNTING => 'Head of Accounting',
                                ROLE_ACCOUNTING => 'Accounting Staff',
                                ROLE_HEAD_FIELD => 'Head of Field',
                                ROLE_FIELD => 'Field Staff',
                                ROLE_CLIENT => 'Client',
                            ];
                            
                            foreach ($roleLabels as $role => $label): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($label); ?></strong></td>
                                    <?php foreach ($modules as $moduleKey => $modulePerms): ?>
                                        <td>
                                            <?php
                                            $hasAccess = false;
                                            if (isset($rolePermissions[$role])) {
                                                if ($rolePermissions[$role] === 'all') {
                                                    $hasAccess = true;
                                                } elseif (is_array($rolePermissions[$role]) && in_array($moduleKey, $rolePermissions[$role])) {
                                                    $hasAccess = true;
                                                }
                                            }
                                            ?>
                                            <?php if ($hasAccess): ?>
                                                <span class="badge bg-success">Full Access</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">No Access</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle"></i>
                    <strong>Note:</strong> Permissions are currently managed through role-based access control (RBAC) in the codebase. 
                    To modify permissions, update the role checks in controllers and middleware.
                </div>
            </div>
        </div>
    </div>
</div>

