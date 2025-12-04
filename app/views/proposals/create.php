<?php
$pageTitle = $pageTitle ?? 'Submit Proposal';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Submit Proposal</h2>
            <p class="text-muted">Upload a proposal document for admin review</p>
        </div>
        <a href="<?php echo route_url('/proposals'); ?>" class="btn btn-outline-secondary">
            <i class="zmdi zmdi-arrow-left"></i> Back to Proposals
        </a>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-8 col-md-10">
        <div class="card">
            <div class="body">
                <form method="POST" action="<?php echo route_url('/proposals'); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="title">Proposal Title<span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="title" 
                            name="title" 
                            placeholder="e.g. Marketing Campaign Proposal Q1 2024" 
                            required>
                        <small class="form-text text-muted">Enter a clear, descriptive title for your proposal</small>
                    </div>

                    <div class="form-group mt-3">
                        <label for="description">Description<span class="text-danger">*</span></label>
                        <textarea 
                            class="form-control" 
                            id="description" 
                            name="description" 
                            rows="5" 
                            placeholder="Provide a detailed description of your proposal, objectives, expected outcomes, and any other relevant information..."
                            required></textarea>
                        <small class="form-text text-muted">Minimum 10 characters. Describe the purpose and details of your proposal.</small>
                    </div>

                    <div class="form-group mt-3">
                        <label for="proposal_file">Proposal File<span class="text-danger">*</span></label>
                        <input 
                            type="file" 
                            class="form-control" 
                            id="proposal_file" 
                            name="proposal_file" 
                            accept="image/*,.pdf,.doc,.docx"
                            required>
                        <small class="form-text text-muted">
                            Accepted formats: Images (JPG, PNG, GIF, WEBP), PDF, or Word documents (DOC, DOCX). 
                            Maximum file size: 5MB
                        </small>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="zmdi zmdi-info"></i>
                        <strong>Note:</strong> Your proposal will be reviewed by the admin. You will be notified once a decision is made.
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-upload"></i> Submit Proposal
                        </button>
                        <a href="<?php echo route_url('/proposals'); ?>" class="btn btn-default btn-round waves-effect">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

