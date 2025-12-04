<?php
$pageTitle = 'Request Media Asset';
$pageSubtitle = 'Create a new media request';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Request Media Asset</h2>
        <p class="text-muted">Submit a request for media creation</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/media/requests'); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Request Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="banner">Banner</option>
                            <option value="flyer">Flyer</option>
                            <option value="video">Video</option>
                            <option value="graphic">Graphic Design</option>
                            <option value="photography">Photography</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="title" 
                               name="title" 
                               required
                               placeholder="e.g., Property Listing Banner for Lekki Apartment">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  id="description" 
                                  name="description" 
                                  rows="5" 
                                  required
                                  placeholder="Provide detailed description of what you need..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Assign to Media Staff (Optional)</label>
                        <select class="form-select" id="assigned_to" name="assigned_to">
                            <option value="">Auto Assign</option>
                            <?php foreach ($mediaStaff as $staff): ?>
                                <option value="<?php echo $staff['id']; ?>">
                                    <?php echo htmlspecialchars($staff['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Leave empty to let the head of media assign it.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo route_url('/media/requests'); ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Request Guidelines</h5>
            </div>
            <div class="card-body">
                <ul class="small">
                    <li>Be specific about your requirements</li>
                    <li>Include dimensions if applicable</li>
                    <li>Mention any brand guidelines</li>
                    <li>Provide deadline if urgent</li>
                    <li>Requests require approval from Head of Media</li>
                </ul>
            </div>
        </div>
    </div>
</div>

