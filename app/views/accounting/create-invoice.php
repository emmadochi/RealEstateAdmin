<?php
$isEdit = $isEdit ?? false;
$currentInvoice = $invoice ?? null;
$pageTitle = $isEdit ? 'Edit Invoice' : 'Create Invoice';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><?php echo $pageTitle; ?></h2>
            <p class="text-muted">
                <?php echo $isEdit ? 'Update invoice details for this client.' : 'Generate a new invoice for a client or property.'; ?>
            </p>
        </div>
        <a href="<?php echo route_url('/accounting/invoices'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Invoices
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php
            echo $isEdit
                ? route_url('/accounting/invoices/' . $currentInvoice['invoice_id'])
                : route_url('/accounting/invoices');
        ?>">
            <?php echo csrf_field(); ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label d-flex justify-content-between align-items-center">
                        <span>Client <span class="text-danger">*</span></span>
                        <a href="<?php echo route_url('/clients/create'); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="zmdi zmdi-plus"></i> Add Client
                        </a>
                    </label>
                    <select name="client_id" class="form-control" required>
                        <option value="">Select client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>"
                                <?php echo (($currentInvoice['client_id'] ?? '') == $client['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($client['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Property (optional)</label>
                    <select name="property_id" class="form-control">
                        <option value="">Select property</option>
                        <?php foreach ($properties as $property): ?>
                            <option value="<?php echo $property['property_id']; ?>"
                                <?php echo (($currentInvoice['property_id'] ?? '') == $property['property_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($property['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Amount (₦) <span class="text-danger">*</span></label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="amount"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentInvoice['amount'] ?? ''); ?>"
                           required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tax (₦)</label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="tax"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentInvoice['tax'] ?? '0'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due Date <span class="text-danger">*</span></label>
                    <input type="date"
                           name="due_date"
                           class="form-control"
                           value="<?php echo htmlspecialchars($currentInvoice['due_date'] ?? ''); ?>"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control" required>
                        <?php
                        $statuses = [
                            INVOICE_PENDING => 'Pending',
                            INVOICE_PAID => 'Paid',
                            INVOICE_OVERDUE => 'Overdue',
                            INVOICE_CANCELLED => 'Cancelled',
                        ];
                        foreach ($statuses as $value => $label): ?>
                            <option value="<?php echo $value; ?>"
                                <?php echo (($currentInvoice['status'] ?? INVOICE_PENDING) === $value) ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?php echo $isEdit ? 'Update Invoice' : 'Save Invoice'; ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>





