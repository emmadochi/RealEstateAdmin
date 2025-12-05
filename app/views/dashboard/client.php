<?php
$pageTitle = 'Client Dashboard';
$pageSubtitle = 'Your invoices and properties';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Client Dashboard</h2>
        <p class="text-muted">Welcome back! View your invoices and assigned properties.</p>
    </div>
<?php include __DIR__ . '/../partials/alert.php'; ?>
<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="card">
            <div class="body">
                <h5 class="mb-2">Invoices</h5>
                <p class="text-muted mb-3">View your invoices and payment history.</p>
                <a href="<?php echo route_url('/accounting/invoices'); ?>" class="btn btn-primary btn-sm">
                    Go to Invoices
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="card">
            <div class="body">
                <h5 class="mb-2">Properties</h5>
                <p class="text-muted mb-3">View properties assigned to you.</p>
                <a href="<?php echo route_url('/properties'); ?>" class="btn btn-primary btn-sm">
                    View Properties
                </a>
            </div>
        </div>
    </div>
</div>

