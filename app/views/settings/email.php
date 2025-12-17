<?php
$pageTitle = 'Email Configuration';
$pageSubtitle = 'Configure email settings';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Email Configuration</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/settings/email'); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <h5 class="mb-3">SMTP Settings</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" 
                                   name="smtp_host" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($config['email_service']['provider'] === 'sendgrid' ? 'smtp.sendgrid.net' : ''); ?>" 
                                   placeholder="smtp.example.com" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Port</label>
                            <input type="number" 
                                   name="smtp_port" 
                                   class="form-control" 
                                   value="587" 
                                   required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" 
                                   name="smtp_username" 
                                   class="form-control" 
                                   value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" 
                                   name="smtp_password" 
                                   class="form-control" 
                                   value="" 
                                   placeholder="Leave blank to keep current">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Encryption</label>
                            <select name="smtp_encryption" class="form-select">
                                <option value="tls" selected>TLS</option>
                                <option value="ssl">SSL</option>
                                <option value="">None</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-3">Email Service Settings</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">From Email</label>
                            <input type="email" 
                                   name="from_email" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($config['email_service']['from_email'] ?? $config['mail']['from_email'] ?? ''); ?>" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">From Name</label>
                            <input type="text" 
                                   name="from_name" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($config['email_service']['from_name'] ?? $config['mail']['from_name'] ?? ''); ?>" 
                                   required>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Note:</strong> Currently using email service provider (<?php echo htmlspecialchars($config['email_service']['provider'] ?? 'sendgrid'); ?>). 
                        SMTP settings above are for future use.
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Email Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

