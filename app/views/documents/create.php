<?php
/**
 * Office Documents - Upload Form
 */

$pageTitle = $pageTitle ?? 'Upload Office Document';
?>

<div class="block-header">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <h2>Upload Office Document</h2>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 text-right">
            <a href="<?php echo route_url('/office-documents'); ?>" class="btn btn-secondary">
                <i class="zmdi zmdi-arrow-left"></i> Back to Documents
            </a>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-8 col-md-10 col-sm-12">
        <div class="card">
            <div class="body">
                <?php include __DIR__ . '/../partials/alert.php'; ?>

                <form method="POST" action="<?php echo route_url('/office-documents'); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" required minlength="3" maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="document">Document File <span class="text-danger">*</span></label>
                        <input type="file" name="document" id="document" class="form-control" required>
                        <small class="text-muted">
                            Allowed: PDF, Word, Excel, CSV, text (max size depends on server settings).
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="zmdi zmdi-upload"></i> Upload
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


