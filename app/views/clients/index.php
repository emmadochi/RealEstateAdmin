<?php
$pageTitle = 'Clients';
$pageSubtitle = 'Manage client records';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Clients</h2>
        <p class="text-muted">Manage client records for invoicing.</p>
    </div>
    <a href="<?php echo route_url('/clients/create'); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Client
    </a>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <strong>Filters</strong>
    </div>
    <div class="card-body">
        <form class="row g-3" method="GET" action="<?php echo route_url('/clients'); ?>">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Name, email, or phone"
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" <?php echo (($filters['status'] ?? '') === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo (($filters['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($clients)): ?>
            <div class="text-center py-5">
                <i class="bi bi-people fs-1 text-muted"></i>
                <p class="text-muted mt-3">No clients found.</p>
                <a href="<?php echo route_url('/clients/create'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Your First Client
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($client['full_name'] ?? 'N/A'); ?></strong></td>
                                <td><?php echo htmlspecialchars($client['email'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($client['phone'] ?? '-'); ?></td>
                                <td>
                                    <?php if (($client['status'] ?? '') === 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($client['created_at'] ?? 'now')); ?></td>
                                <td>
                                    <a href="<?php echo route_url("/clients/{$client['id']}"); ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <a href="<?php echo route_url("/clients/{$client['id']}/edit"); ?>" 
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

