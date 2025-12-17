<?php
$pageTitle = 'System Settings';
$pageSubtitle = 'Configure system-wide settings';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">System Settings</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/settings/system'); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" 
                                   name="company_name" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($config['app_name'] ?? 'Real Estate Admin Portal'); ?>" 
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Email</label>
                            <input type="email" 
                                   name="company_email" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($config['mail']['from_email'] ?? ''); ?>" 
                                   required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Phone</label>
                            <input type="text" 
                                   name="company_phone" 
                                   class="form-control" 
                                   value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <select name="timezone" class="form-select" required>
                                <?php
                                $timezones = [
                                    'Africa/Lagos' => 'Lagos (WAT)',
                                    'Africa/Abidjan' => 'Abidjan (GMT)',
                                    'America/New_York' => 'New York (EST)',
                                    'Europe/London' => 'London (GMT)',
                                    'Asia/Dubai' => 'Dubai (GST)',
                                ];
                                foreach ($timezones as $value => $label): ?>
                                    <option value="<?php echo $value; ?>"
                                        <?php echo (($config['timezone'] ?? 'Africa/Lagos') === $value) ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Company Address</label>
                        <textarea name="company_address" 
                                  class="form-control" 
                                  rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

