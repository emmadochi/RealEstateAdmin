<?php
$pageTitle = 'My Properties';
$pageSubtitle = 'View properties assigned to you';
?>

<?php include __DIR__ . '/../partials/alert.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">My Properties</h2>
        <p class="text-muted">View all properties assigned to you.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <strong>Filters</strong>
    </div>
    <div class="card-body">
        <form class="row g-3" method="GET" action="<?php echo route_url('/clients/properties'); ?>">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Property title, address, or description"
                       value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <?php
                    $statuses = [
                        'available' => 'Available',
                        'coming_soon' => 'Coming Soon',
                        'listed' => 'Listed',
                        'under_offer' => 'Under Offer',
                        'reserved' => 'Reserved',
                        'sold' => 'Sold',
                        'rented' => 'Rented',
                    ];
                    foreach ($statuses as $value => $label): ?>
                        <option value="<?php echo $value; ?>"
                            <?php echo (($filters['status'] ?? '') === $value) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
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

<div class="row">
    <?php if (empty($properties)): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-building fs-1 text-muted"></i>
                    <p class="text-muted mt-3">No properties assigned to you.</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($properties as $property): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <?php if (!empty($property['primary_image'])): ?>
                        <img src="<?php echo upload_url('uploads/properties/' . $property['primary_image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($property['title'] ?? ''); ?>"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-building fs-1 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($property['title'] ?? 'Untitled Property'); ?></h5>
                        <p class="card-text text-muted">
                            <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($property['address'] ?? 'N/A'); ?>
                        </p>
                        <p class="card-text">
                            <strong>₦<?php echo number_format((float)($property['price'] ?? 0), 2); ?></strong>
                            <?php if (!empty($property['type'])): ?>
                                <span class="badge bg-secondary ms-2"><?php echo ucfirst($property['type']); ?></span>
                            <?php endif; ?>
                        </p>
                        <p class="card-text">
                            <span class="badge bg-<?php 
                                echo match($property['status'] ?? '') {
                                    'available', 'sold', 'rented' => 'success',
                                    'coming_soon', 'listed' => 'info',
                                    'under_offer', 'reserved' => 'warning',
                                    default => 'secondary'
                                };
                            ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $property['status'] ?? 'N/A')); ?>
                            </span>
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?php echo route_url("/properties/{$property['id']}"); ?>" 
                           class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

