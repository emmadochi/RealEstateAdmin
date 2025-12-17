<?php
$pageTitle = 'My Profile';
$pageSubtitle = 'Manage your account information';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Profile Information</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/clients/profile'); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" 
                               name="full_name" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                               disabled>
                        <small class="text-muted">Email cannot be changed. Contact support if you need to update it.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" 
                               name="phone" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Account Summary</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Account Status:</strong>
                    <span class="badge bg-success ms-2">Active</span>
                </div>
                <div class="mb-3">
                    <strong>Member Since:</strong><br>
                    <?php echo date('F Y', strtotime($user['created_at'] ?? 'now')); ?>
                </div>
                <div class="mb-3">
                    <strong>Last Login:</strong><br>
                    <?php 
                    if (!empty($user['last_login'])) {
                        echo date('M d, Y H:i', strtotime($user['last_login']));
                    } else {
                        echo 'Never';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

