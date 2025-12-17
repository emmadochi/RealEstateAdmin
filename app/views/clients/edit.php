<?php
$pageTitle = 'Edit Client';
$pageSubtitle = 'Update client information';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Edit Client</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo route_url("/clients/{$client['id']}"); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="full_name" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($client['full_name'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($client['email'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" 
                               name="phone" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($client['phone'] ?? ''); ?>">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?php echo route_url("/clients/{$client['id']}"); ?>" class="btn btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Client
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

