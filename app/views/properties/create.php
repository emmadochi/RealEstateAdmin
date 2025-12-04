<?php
$pageTitle = 'Add New Property';
$pageSubtitle = 'Create a new property listing';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Add New</strong> Property</h2>
                <ul class="header-dropdown">
                    <li><a href="<?php echo route_url('/properties'); ?>" class="btn btn-default"><i class="zmdi zmdi-arrow-left"></i> Back</a></li>
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form method="POST" action="<?php echo route_url('/properties'); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row clearfix">
                        <div class="col-md-8">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Property Title',
                                'name' => 'title',
                                'type' => 'text',
                                'value' => '',
                                'placeholder' => 'e.g., Luxury 3-Bedroom Apartment in Lekki',
                                'required' => true,
                                'icon' => 'home'
                            ]);
                            
                            partial('components/forms/textarea-field', [
                                'label' => 'Description',
                                'name' => 'description',
                                'value' => '',
                                'placeholder' => 'Detailed description of the property...',
                                'rows' => 5,
                                'required' => true,
                                'resize' => false
                            ]);
                            ?>
                            
                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <?php
                                    $typeOptions = [
                                        '' => 'Select Type',
                                        'apartment' => 'Apartment',
                                        'house' => 'House',
                                        'land' => 'Land',
                                        'commercial' => 'Commercial',
                                        'office' => 'Office'
                                    ];
                                    partial('components/forms/select-group', [
                                        'label' => 'Property Type',
                                        'name' => 'type',
                                        'options' => $typeOptions,
                                        'value' => '',
                                        'required' => true,
                                        'icon' => 'city'
                                    ]);
                                    ?>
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
                                        'value' => 'available', // Default to 'available'
                                        'required' => true,
                                        'icon' => 'flag'
                                    ]);
                                    ?>
                                </div>
                            </div>
                            
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Location',
                                'name' => 'location',
                                'type' => 'text',
                                'value' => '',
                                'placeholder' => 'e.g., Lekki Phase 1, Lagos',
                                'icon' => 'pin'
                            ]);
                            ?>
                            
                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <?php
                                    partial('components/forms/form-field', [
                                        'label' => 'Bedrooms',
                                        'name' => 'bedrooms',
                                        'type' => 'number',
                                        'value' => '',
                                        'attributes' => ['min' => '0']
                                    ]);
                                    ?>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                    partial('components/forms/form-field', [
                                        'label' => 'Bathrooms',
                                        'name' => 'bathrooms',
                                        'type' => 'number',
                                        'value' => '',
                                        'attributes' => ['min' => '0']
                                    ]);
                                    ?>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                    partial('components/forms/form-field', [
                                        'label' => 'Area (sq ft)',
                                        'name' => 'area_sqft',
                                        'type' => 'number',
                                        'value' => '',
                                        'attributes' => ['min' => '0', 'step' => '0.01']
                                    ]);
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Price (₦)',
                                'name' => 'price',
                                'type' => 'number',
                                'value' => '',
                                'placeholder' => '0.00',
                                'required' => true,
                                'icon' => 'money',
                                'attributes' => ['min' => '0', 'step' => '0.01']
                            ]);
                            
                            $marketerOptions = ['' => 'Not Assigned'];
                            if (isset($marketers)) {
                                foreach ($marketers as $marketer) {
                                    $marketerOptions[$marketer['id']] = $marketer['full_name'];
                                }
                            }
                            partial('components/forms/select-group', [
                                'label' => 'Assign to Marketer',
                                'name' => 'assigned_to',
                                'options' => $marketerOptions,
                                'value' => '',
                                'icon' => 'account'
                            ]);
                            
                            partial('components/forms/file-upload', [
                                'name' => 'images[]',
                                'label' => 'Property Images',
                                'accept' => 'image/*',
                                'multiple' => true,
                                'helpText' => 'You can select multiple images. First image will be set as primary.',
                                'dropzone' => false
                            ]);
                            ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-check"></i> Create Property
                        </button>
                        <a href="<?php echo route_url('/properties'); ?>" class="btn btn-default btn-round waves-effect">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
