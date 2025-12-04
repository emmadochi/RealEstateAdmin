<?php
$pageTitle = $property['title'];
$pageSubtitle = 'Property Details';

// Get current user/role from session for permission checks
$session = \App\Core\SessionManager::getInstance();
$currentUser = $session->get('user');
$currentUserRole = $session->get('user_role');
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0"><?php echo htmlspecialchars($property['title']); ?></h2>
                <p class="text-muted">Property Details</p>
            </div>
            <div>
                <a href="<?php echo route_url("/properties/{$property['property_id']}/edit"); ?>" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <?php if (
                    !$property['approved_by'] 
                    && $currentUserRole 
                    && in_array($currentUserRole, [ROLE_ADMIN, ROLE_HEAD_MARKETER], true)
                ): ?>
                    <form method="POST" 
                          action="<?php echo route_url("/properties/{$property['property_id']}/approve"); ?>" 
                          class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Approve
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Property Images -->
        <?php if (!empty($property['images'])): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Property Images</h5>
                    <div class="row g-3">
                        <?php foreach ($property['images'] as $image): ?>
                            <div class="col-md-4">
                                <div class="position-relative">
                                    <img src="<?php echo upload_url('uploads/images/' . $image['file_path']); ?>" 
                                         class="img-fluid rounded" 
                                         alt="Property image"
                                         style="height: 200px; width: 100%; object-fit: cover;">
                                    <?php if ($image['is_primary']): ?>
                                        <span class="badge bg-primary position-absolute top-0 start-0 m-2">Primary</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Description -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Description</h5>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($property['description'] ?? 'No description provided.')); ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Property Details -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Property Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Price:</strong></td>
                        <td>₦<?php echo number_format($property['price'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td><?php echo htmlspecialchars(ucfirst($property['type'] ?? '-')); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <?php
                            $statusClass = match($property['status']) {
                                'available' => 'success',
                                'coming_soon' => 'info',
                                'listed' => 'primary',
                                'under_offer' => 'warning',
                                'negotiating' => 'warning',
                                'reserved' => 'info',
                                'pending' => 'warning',
                                'pending_approval' => 'warning',
                                'sold' => 'success',
                                'rented' => 'info',
                                'withheld' => 'secondary',
                                'maintenance' => 'danger',
                                'unlisted' => 'secondary',
                                'off_market' => 'secondary',
                                default => 'secondary'
                            };
                            ?>
                            <span class="badge bg-<?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $property['status']))); ?>
                            </span>
                        </td>
                    </tr>
                    <?php if ($property['location']): ?>
                    <tr>
                        <td><strong>Location:</strong></td>
                        <td><?php echo htmlspecialchars($property['location']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($property['bedrooms']): ?>
                    <tr>
                        <td><strong>Bedrooms:</strong></td>
                        <td><?php echo htmlspecialchars($property['bedrooms']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($property['bathrooms']): ?>
                    <tr>
                        <td><strong>Bathrooms:</strong></td>
                        <td><?php echo htmlspecialchars($property['bathrooms']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($property['area_sqft']): ?>
                    <tr>
                        <td><strong>Area:</strong></td>
                        <td><?php echo number_format($property['area_sqft'], 2); ?> sq ft</td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Assignment Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Assignment</h5>
            </div>
            <div class="card-body">
                <p><strong>Created by:</strong><br>
                   <?php echo htmlspecialchars($property['creator_name'] ?? 'Unknown'); ?></p>
                <?php if ($property['assigned_to']): ?>
                    <p><strong>Assigned to:</strong><br>
                       <?php echo htmlspecialchars($property['assignee_name'] ?? 'Unknown'); ?></p>
                <?php else: ?>
                    <p class="text-muted">Not assigned to any marketer</p>
                <?php endif; ?>
                <?php if ($property['approved_by']): ?>
                    <p><strong>Approved:</strong><br>
                       <?php echo date('M d, Y', strtotime($property['approved_at'])); ?></p>
                <?php else: ?>
                    <p class="text-warning"><strong>Pending Approval</strong></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

