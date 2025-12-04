<?php
$pageTitle = 'My Profile';
$pageSubtitle = 'View and update your profile information';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">My Profile</h2>
        <p class="text-muted">Manage your account information and settings</p>
    </div>
</div>

<div class="row">
    <!-- Profile Information -->
    <div class="col-lg-8 col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/profile'); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <!-- Profile Image Upload -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label">Profile Image</label>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <?php if (!empty($user['profile_image'])): ?>
                                        <img src="<?php echo upload_url('uploads/images/' . $user['profile_image']); ?>" 
                                             alt="Profile" 
                                             class="rounded-circle"
                                             style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #dee2e6;">
                                    <?php else: ?>
                                        <img src="<?php echo asset_url('images/profile_av.jpg'); ?>" 
                                             alt="Profile" 
                                             class="rounded-circle"
                                             style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #dee2e6;">
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" 
                                           class="form-control" 
                                           id="profile_image" 
                                           name="profile_image"
                                           accept="image/*">
                                    <small class="form-text text-muted">Upload a new profile image (JPG, PNG, GIF, WebP). Max size: 5MB</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="full_name" 
                                       name="full_name" 
                                       required
                                       value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       required
                                       value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="phone" 
                                       name="phone"
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" 
                                       class="form-control" 
                                       readonly
                                       value="<?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $user['role'] ?? 'Staff'))); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <input type="text" 
                                       class="form-control" 
                                       readonly
                                       value="<?php echo htmlspecialchars(ucfirst($user['status'] ?? 'Active')); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Member Since</label>
                                <input type="text" 
                                       class="form-control" 
                                       readonly
                                       value="<?php echo !empty($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : 'N/A'; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="zmdi zmdi-check"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Change Password</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/profile/password'); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                        <input type="password" 
                               class="form-control" 
                               id="current_password" 
                               name="current_password" 
                               required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control" 
                                       id="new_password" 
                                       name="new_password" 
                                       required
                                       minlength="6">
                                <small class="form-text text-muted">Minimum 6 characters</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control" 
                                       id="confirm_password" 
                                       name="confirm_password" 
                                       required
                                       minlength="6">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="zmdi zmdi-lock"></i> Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4 col-md-12">
        <!-- Profile Summary -->
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <?php if (!empty($user['profile_image'])): ?>
                        <img src="<?php echo upload_url('uploads/images/' . $user['profile_image']); ?>" 
                             alt="Profile" 
                             class="rounded-circle"
                             style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #007bff;">
                    <?php else: ?>
                        <img src="<?php echo asset_url('images/profile_av.jpg'); ?>" 
                             alt="Profile" 
                             class="rounded-circle"
                             style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #dee2e6;">
                    <?php endif; ?>
                </div>
                <h4><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></h4>
                <p class="text-muted mb-2">
                    <i class="zmdi zmdi-email"></i> <?php echo htmlspecialchars($user['email'] ?? ''); ?>
                </p>
                <?php if (!empty($user['phone'])): ?>
                <p class="text-muted mb-2">
                    <i class="zmdi zmdi-phone"></i> <?php echo htmlspecialchars($user['phone']); ?>
                </p>
                <?php endif; ?>
                <p class="mb-0">
                    <span class="badge badge-<?php echo ($user['status'] ?? 'active') === 'active' ? 'success' : 'secondary'; ?>">
                        <?php echo htmlspecialchars(ucfirst($user['status'] ?? 'Active')); ?>
                    </span>
                </p>
            </div>
        </div>

        <!-- Recent Activities -->
        <?php if (!empty($recentActivities)): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Recent Activities</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($recentActivities as $activity): ?>
                    <li class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-1">
                                    <strong><?php echo htmlspecialchars($activity['description'] ?? $activity['action']); ?></strong>
                                </p>
                                <small class="text-muted">
                                    <i class="zmdi zmdi-time"></i> 
                                    <?php echo !empty($activity['created_at']) ? date('M d, Y H:i', strtotime($activity['created_at'])) : 'N/A'; ?>
                                </small>
                            </div>
                            <span class="badge badge-info">
                                <?php echo htmlspecialchars(ucfirst($activity['action'] ?? 'Action')); ?>
                            </span>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

