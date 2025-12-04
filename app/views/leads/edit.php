<?php
$pageTitle = 'Edit Lead';
$pageSubtitle = 'Update lead information';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Edit</strong> Lead</h2>
                <ul class="header-dropdown">
                    <li><a href="<?php echo route_url('/leads'); ?>" class="btn btn-default"><i class="zmdi zmdi-arrow-left"></i> Back</a></li>
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form method="POST" action="<?php echo route_url("/leads/{$lead['id']}"); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row clearfix">
                        <div class="col-md-6">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Full Name',
                                'name' => 'full_name',
                                'type' => 'text',
                                'value' => $lead['full_name'] ?? '',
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
                                'value' => $lead['phone'] ?? '',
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
                                'value' => $lead['email'] ?? '',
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
                                'value' => $lead['source'] ?? '',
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
                        'value' => $lead['interest'] ?? '',
                        'icon' => 'home'
                    ]);
                    ?>

                    <div class="row clearfix">
                        <div class="col-md-3">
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
                                'value' => $lead['status'] ?? 'new',
                                'required' => true,
                                'icon' => 'flag'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-3">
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
                                'value' => $lead['marketer_id'] ?? '',
                                'icon' => 'account'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-3">
                            <?php
                            partial('components/forms/form-field', [
                                'label' => 'Lead Score',
                                'name' => 'score',
                                'type' => 'number',
                                'value' => $lead['score'] ?? 0,
                                'attributes' => ['min' => '0', 'max' => '100']
                            ]);
                            ?>
                        </div>
                        <div class="col-md-3">
                            <?php
                            $nextFollowupValue = !empty($lead['next_followup']) ? date('Y-m-d', strtotime($lead['next_followup'])) : '';
                            partial('components/forms/form-field', [
                                'label' => 'Next Follow-up Date',
                                'name' => 'next_followup',
                                'type' => 'date',
                                'value' => $nextFollowupValue,
                                'icon' => 'calendar'
                            ]);
                            ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-check"></i> Update Lead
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

