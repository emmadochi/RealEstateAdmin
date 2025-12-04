<?php
$pageTitle = $pageTitle ?? 'Add Client';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Add Client</h2>
            <p class="text-muted">Create a new client that can be billed on invoices.</p>
        </div>
        <a href="<?php echo route_url('/accounting/invoices/create'); ?>" class="btn btn-outline-secondary">
            <i class="zmdi zmdi-arrow-left"></i> Back to Invoice
        </a>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-6 col-md-8">
        <div class="card">
            <div class="body">
                <form method="POST" action="<?php echo route_url('/clients'); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="full_name">Full Name <span class="text-danger">*</span></label>
                        <input type="text"
                               id="full_name"
                               name="full_name"
                               class="form-control"
                               placeholder="e.g. John Doe"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control"
                               placeholder="client@example.com"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               class="form-control"
                               placeholder="+234...">
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-check"></i> Save Client
                        </button>
                        <a href="<?php echo route_url('/accounting/invoices/create'); ?>" class="btn btn-default btn-round waves-effect">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


