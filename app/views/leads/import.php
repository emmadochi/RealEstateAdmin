<?php
$pageTitle = 'Import Leads';
$pageSubtitle = 'Import leads from CSV file';
?>

<div class="row clearfix">
    <div class="col-lg-8 col-md-8 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>CSV</strong> Import</h2>
                <ul class="header-dropdown">
                    <li><a href="<?php echo route_url('/leads'); ?>" class="btn btn-default"><i class="zmdi zmdi-arrow-left"></i> Back</a></li>
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <form method="POST" action="<?php echo route_url('/leads/import'); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <?php
                    partial('components/forms/file-upload', [
                        'name' => 'csv_file',
                        'label' => 'CSV File',
                        'accept' => '.csv',
                        'multiple' => false,
                        'required' => true,
                        'dropzone' => false,
                        'helpText' => 'Select a CSV file to import leads.'
                    ]);
                    ?>

                    <div class="alert alert-info">
                        <h6><i class="zmdi zmdi-info"></i> CSV Format Requirements:</h6>
                        <ul class="mb-0">
                            <li><strong>Required columns:</strong> full_name, phone</li>
                            <li><strong>Optional columns:</strong> email, interest, source, status, marketer_id, next_followup</li>
                            <li>First row should contain column headers</li>
                            <li>Duplicate leads (by phone or email) will be skipped</li>
                        </ul>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-raised btn-primary btn-round waves-effect">
                            <i class="zmdi zmdi-upload"></i> Import Leads
                        </button>
                        <a href="<?php echo route_url('/leads'); ?>" class="btn btn-default btn-round waves-effect">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Sample</strong> CSV</h2>
            </div>
            <div class="body">
                <p class="small text-muted">Download a sample CSV file to see the correct format:</p>
                <a href="#" class="btn btn-outline-primary btn-sm" onclick="downloadSampleCSV(); return false;">
                    <i class="zmdi zmdi-download"></i> Download Sample
                </a>
                
                <hr>
                
                <h6>Example CSV:</h6>
                <pre class="bg-light p-2 rounded small">full_name,phone,email,interest,source
John Doe,+2348012345678,john@example.com,3-bedroom apartment,website
Jane Smith,+2348098765432,jane@example.com,Land in Lekki,referral</pre>
            </div>
        </div>
    </div>
</div>

<script>
function downloadSampleCSV() {
    const csv = 'full_name,phone,email,interest,source,status\n' +
                'John Doe,+2348012345678,john@example.com,3-bedroom apartment,website,new\n' +
                'Jane Smith,+2348098765432,jane@example.com,Land in Lekki,referral,new';
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'leads_sample.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>

