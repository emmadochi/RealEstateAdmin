<?php
$pageTitle = 'Add New Lead';
$pageSubtitle = 'Create a new lead entry';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Add New</strong> Lead</h2>
                <ul class="header-dropdown">
                    <li><a href="<?php echo route_url('/leads'); ?>" class="btn btn-default"><i class="zmdi zmdi-arrow-left"></i> Back</a></li>
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form method="POST" action="<?php echo route_url('/leads'); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row clearfix">
                        <div class="col-md-6">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Full Name',
                                'name' => 'full_name',
                                'type' => 'text',
                                'value' => '',
                                'placeholder' => 'Enter full name',
                                'required' => true,
                                'icon' => 'account'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-6">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Phone Number',
                                'name' => 'phone',
                                'type' => 'text',
                                'value' => '',
                                'placeholder' => 'e.g., +234 801 234 5678',
                                'required' => true,
                                'icon' => 'phone'
                            ]);
                            ?>
                        </div>
                    </div>

                    <div class="row clearfix">
                        <div class="col-md-6">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Email Address',
                                'name' => 'email',
                                'type' => 'email',
                                'value' => '',
                                'placeholder' => 'Enter email address',
                                'icon' => 'email'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-6">
                            <?php
                            $sourceOptions = [
                                '' => 'Select Source',
                                'website' => 'Website',
                                'referral' => 'Referral',
                                'social_media' => 'Social Media',
                                'walk_in' => 'Walk-in',
                                'phone_call' => 'Phone Call',
                                'other' => 'Other',
                            ];
                            partial('components/forms/select-group', [
                                'label' => 'Source',
                                'name' => 'source',
                                'options' => $sourceOptions,
                                'value' => '',
                                'icon' => 'share'
                            ]);
                            ?>
                        </div>
                    </div>

                    <?php
                    partial('components/forms/form-field', [
                        'label' => 'Interest / Property Interest',
                        'name' => 'interest',
                        'type' => 'text',
                        'value' => '',
                        'placeholder' => 'e.g., 3-bedroom apartment in Lekki',
                        'icon' => 'home'
                    ]);
                    ?>

                    <div class="row clearfix">
                        <div class="col-md-4">
                            <?php
                            $statusOptions = [
                                'new' => 'New',
                                'contacted' => 'Contacted',
                                'qualified' => 'Qualified',
                                'converted' => 'Converted',
                                'lost' => 'Lost',
                            ];
                            partial('components/forms/select-group', [
                                'label' => 'Status',
                                'name' => 'status',
                                'options' => $statusOptions,
                                'value' => 'new',
                                'required' => true,
                                'icon' => 'flag'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-4">
                            <?php
                            $marketerOptions = ['' => 'Not Assigned'];
                            if (isset($marketers)) {
                                foreach ($marketers as $marketer) {
                                    $marketerOptions[$marketer['id']] = $marketer['full_name'];
                                }
                            }
                            partial('components/forms/select-group', [
                                'label' => 'Assign to Marketer',
                                'name' => 'marketer_id',
                                'options' => $marketerOptions,
                                'value' => '',
                                'icon' => 'account'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-4">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Next Follow-up Date',
                                'name' => 'next_followup',
                                'type' => 'date',
                                'value' => '',
                                'icon' => 'calendar'
                            ]);
                            ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-check"></i> Create Lead
                        </button>
                        <a href="<?php echo route_url('/leads'); ?>" class="btn btn-default btn-round waves-effect">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

