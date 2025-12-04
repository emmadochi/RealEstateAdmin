<?php
$pageTitle = 'Edit Property';
$pageSubtitle = 'Update property information';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Edit Property</h2>
        <p class="text-muted">Update property details</p>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?php echo route_url("/properties/{$property['property_id']}"); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label">Property Title <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="title" 
                                       name="title" 
                                       required
                                       value="<?php echo htmlspecialchars($property['title'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" 
                                          id="description" 
                                          name="description" 
                                          rows="5" 
                                          required><?php echo htmlspecialchars($property['description'] ?? ''); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="type" class="form-label">Property Type <span class="text-danger">*</span></label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="">Select Type</option>
                                            <option value="apartment" <?php echo ($property['type'] ?? '') === 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                                            <option value="house" <?php echo ($property['type'] ?? '') === 'house' ? 'selected' : ''; ?>>House</option>
                                            <option value="land" <?php echo ($property['type'] ?? '') === 'land' ? 'selected' : ''; ?>>Land</option>
                                            <option value="commercial" <?php echo ($property['type'] ?? '') === 'commercial' ? 'selected' : ''; ?>>Commercial</option>
                                            <option value="office" <?php echo ($property['type'] ?? '') === 'office' ? 'selected' : ''; ?>>Office</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <?php
                                    $statusOptions = [
                                        'available' => 'Available',
                                        'coming_soon' => 'Coming Soon',
                                        'listed' => 'Listed',
                                        'under_offer' => 'Under Offer',
                                        'negotiating' => 'Negotiating',
                                        'reserved' => 'Reserved',
                                        'pending' => 'Pending',
                                        'pending_approval' => 'Pending Approval',
                                        'sold' => 'Sold',
                                        'rented' => 'Rented',
                                        'withheld' => 'Withheld',
                                        'maintenance' => 'Maintenance',
                                        'unlisted' => 'Unlisted',
                                        'off_market' => 'Off Market'
                                    ];
                                    partial('components/forms/select-group', [
                                        'label' => 'Status',
                                        'name' => 'status',
                                        'options' => $statusOptions,
                                        'value' => $property['status'] ?? 'available',
                                        'required' => true,
                                        'icon' => 'flag'
                                    ]);
                                    ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="location" 
                                       name="location"
                                       value="<?php echo htmlspecialchars($property['location'] ?? ''); ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="bedrooms" class="form-label">Bedrooms</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="bedrooms" 
                                               name="bedrooms"
                                               min="0"
                                               value="<?php echo htmlspecialchars($property['bedrooms'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="bathrooms" class="form-label">Bathrooms</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="bathrooms" 
                                               name="bathrooms"
                                               min="0"
                                               value="<?php echo htmlspecialchars($property['bathrooms'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="area_sqft" class="form-label">Area (sq ft)</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="area_sqft" 
                                               name="area_sqft"
                                               min="0"
                                               step="0.01"
                                               value="<?php echo htmlspecialchars($property['area_sqft'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="price" class="form-label">Price (₦) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control" 
                                       id="price" 
                                       name="price" 
                                       required
                                       min="0"
                                       step="0.01"
                                       value="<?php echo htmlspecialchars($property['price'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="assigned_to" class="form-label">Assign to Marketer</label>
                                <select class="form-select" id="assigned_to" name="assigned_to">
                                    <option value="">Not Assigned</option>
                                    <?php foreach ($marketers as $marketer): ?>
                                        <option value="<?php echo $marketer['id']; ?>"
                                                <?php echo ($property['assigned_to'] ?? '') == $marketer['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($marketer['full_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="images" class="form-label">Add More Images</label>
                                <input type="file" 
                                       class="form-control" 
                                       id="images" 
                                       name="images[]" 
                                       multiple
                                       accept="image/*">
                                <small class="form-text text-muted">Select additional images to upload.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Images -->
                    <?php if (!empty($property['images'])): ?>
                        <div class="mb-4">
                            <label class="form-label">Current Images</label>
                            <div class="row g-3">
                                <?php foreach ($property['images'] as $image): ?>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <img src="<?php echo upload_url('uploads/images/' . $image['file_path']); ?>" 
                                                 class="card-img-top" 
                                                 alt="Property image"
                                                 style="height: 150px; object-fit: cover;">
                                            <div class="card-body p-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <?php if ($image['is_primary']): ?>
                                                        <span class="badge bg-primary">Primary</span>
                                                    <?php else: ?>
                                                        <form method="POST" 
                                                              action="<?php echo route_url("/properties/{$property['property_id']}/images/{$image['image_id']}/set-primary"); ?>"
                                                              class="d-inline">
                                                            <?php echo csrf_field(); ?>
                                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                                Set Primary
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <form method="POST" 
                                                          action="<?php echo route_url("/properties/{$property['property_id']}/images/{$image['image_id']}"); ?>"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Delete this image?');">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo route_url('/properties'); ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Property
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

