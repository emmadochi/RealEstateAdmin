<?php
$pageTitle = 'Upload Media Asset';
$pageSubtitle = 'Upload a new media asset';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Upload Media Asset</h2>
        <p class="text-muted">Upload images, videos, or other media files</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?php echo route_url('/media/upload'); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Asset Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="title" 
                               name="title" 
                               placeholder="Enter asset title">
                        <small class="form-text text-muted">If left empty, filename will be used as title.</small>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">Media File <span class="text-danger">*</span></label>
                        <input type="file" 
                               class="form-control" 
                               id="file" 
                               name="file" 
                               required
                               accept="image/*,video/*">
                        <small class="form-text text-muted">
                            Supported: Images (JPG, PNG, GIF, WebP), Videos (MP4, MOV, AVI)
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="request_id" class="form-label">Link to Request (Optional)</label>
                        <input type="number" 
                               class="form-control" 
                               id="request_id" 
                               name="request_id"
                               placeholder="Request ID">
                        <small class="form-text text-muted">If this asset is for a specific request, enter the request ID.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo route_url('/media/assets'); ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload"></i> Upload Asset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Upload Guidelines</h5>
            </div>
            <div class="card-body">
                <ul class="small">
                    <li>Maximum file size: 5MB</li>
                    <li>Images will be automatically resized if too large</li>
                    <li>Videos should be in MP4, MOV, or AVI format</li>
                    <li>Use descriptive titles for easy searching</li>
                </ul>
            </div>
        </div>
    </div>
</div>

