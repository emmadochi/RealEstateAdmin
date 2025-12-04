<?php
$pageTitle = $pageTitle ?? 'Add Staff Member';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Add Staff Member</h2>
            <p class="text-muted">Create a new staff account with role and unit assignment</p>
        </div>
        <a href="<?php echo route_url('/staff'); ?>" class="btn btn-outline-secondary">
            <i class="zmdi zmdi-arrow-left"></i> Back to Staff
        </a>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-8 col-md-10">
        <div class="card">
            <div class="body">
                <form method="POST" action="<?php echo route_url('/staff'); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="row clearfix">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="full_name">Full Name<span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="full_name" 
                                    name="full_name" 
                                    placeholder="e.g. John Doe" 
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email Address<span class="text-danger">*</span></label>
                                <input 
                                    type="email" 
                                    class="form-control" 
                                    id="email" 
                                    name="email" 
                                    placeholder="name@example.com" 
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="row clearfix">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="phone" 
                                    name="phone" 
                                    placeholder="+234...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="role">Role<span class="text-danger">*</span></label>
                                <select id="role" name="role" class="form-control" required>
                                    <option value="">Select role</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?php echo htmlspecialchars($role['role_name']); ?>">
                                            <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $role['role_name']))); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="unit">Unit</label>
                                <select id="unit" name="unit" class="form-control">
                                    <option value="">Select unit</option>
                                    <?php foreach ($units as $unit): ?>
                                        <option value="<?php echo htmlspecialchars($unit['unit_name']); ?>">
                                            <?php echo htmlspecialchars($unit['unit_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row clearfix">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status<span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-control" required>
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="password">Password<span class="text-danger">*</span></label>
                                <input 
                                    type="password" 
                                    class="form-control" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Minimum 6 characters" 
                                    required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="password_confirmation">Confirm Password<span class="text-danger">*</span></label>
                                <input 
                                    type="password" 
                                    class="form-control" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-check"></i> Create Staff
                        </button>
                        <a href="<?php echo route_url('/staff'); ?>" class="btn btn-default btn-round waves-effect">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


