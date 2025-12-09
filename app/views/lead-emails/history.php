<?php
$pageTitle = isset($lead) ? 'Email History - ' . htmlspecialchars($lead['full_name']) : 'Email History';
$pageSubtitle = isset($lead) ? 'All emails sent to this lead' : 'View all sent emails';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Email</strong> History</h2>
                <ul class="header-dropdown">
                    <li>
                        <a href="<?php echo isset($lead) ? route_url('/leads/' . $lead['id']) : route_url('/leads'); ?>" 
                           class="btn btn-default">
                            <i class="zmdi zmdi-arrow-left"></i> Back
                        </a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <?php if (isset($lead)): ?>
                    <div class="alert alert-info mb-3">
                        <strong>Lead:</strong> <?php echo htmlspecialchars($lead['full_name']); ?> 
                        (<?php echo htmlspecialchars($lead['email'] ?? 'No email'); ?>)
                    </div>
                <?php endif; ?>

                <?php if (empty($emails)): ?>
                    <div class="alert alert-info">
                        <i class="zmdi zmdi-info"></i> No emails found.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <?php if (!isset($lead)): ?>
                                        <th>Lead</th>
                                    <?php endif; ?>
                                    <th>Subject</th>
                                    <th>Template</th>
                                    <th>Status</th>
                                    <th>Tracking</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($emails as $email): ?>
                                    <tr>
                                        <td>
                                            <small>
                                                <?php echo date('M d, Y g:i A', strtotime($email['created_at'])); ?>
                                            </small>
                                        </td>
                                        <?php if (!isset($lead)): ?>
                                            <td>
                                                <?php if (isset($email['lead_name'])): ?>
                                                    <a href="<?php echo route_url('/leads/' . $email['lead_id']); ?>">
                                                        <?php echo htmlspecialchars($email['lead_name']); ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                        <td>
                                            <strong><?php echo htmlspecialchars($email['subject']); ?></strong>
                                        </td>
                                        <td>
                                            <?php if (isset($email['template_name'])): ?>
                                                <span class="badge badge-info">
                                                    <?php echo htmlspecialchars($email['template_name']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">Custom</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = 'secondary';
                                            $statusText = ucfirst($email['status']);
                                            
                                            switch ($email['status']) {
                                                case 'sent':
                                                case 'delivered':
                                                    $statusClass = 'success';
                                                    break;
                                                case 'bounced':
                                                case 'failed':
                                                    $statusClass = 'danger';
                                                    break;
                                                case 'pending':
                                                    $statusClass = 'warning';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge badge-<?php echo $statusClass; ?>">
                                                <?php echo $statusText; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical btn-group-sm">
                                                <?php if ($email['opened_at']): ?>
                                                    <span class="badge badge-success" title="Opened: <?php echo date('M d, Y g:i A', strtotime($email['opened_at'])); ?>">
                                                        <i class="zmdi zmdi-eye"></i> Opened
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">
                                                        <i class="zmdi zmdi-eye-off"></i> Not Opened
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <?php if ($email['clicked_at']): ?>
                                                    <span class="badge badge-primary mt-1" title="Clicked: <?php echo date('M d, Y g:i A', strtotime($email['clicked_at'])); ?>">
                                                        <i class="zmdi zmdi-link"></i> Clicked
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary mt-1">
                                                        <i class="zmdi zmdi-link"></i> No Clicks
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" 
                                                    class="btn btn-sm btn-info view-email" 
                                                    data-id="<?php echo $email['id']; ?>"
                                                    title="View Email">
                                                <i class="zmdi zmdi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Email View Modal -->
<div class="modal fade" id="emailViewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Email Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="emailViewContent">
                <div class="text-center">
                    <i class="zmdi zmdi-spin zmdi-refresh"></i> Loading...
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-email');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const emailId = this.getAttribute('data-id');
            const modal = document.getElementById('emailViewModal');
            const content = document.getElementById('emailViewContent');
            
            // Show modal
            $(modal).modal('show');
            
            // Load email details (simplified - in production, use AJAX endpoint)
            content.innerHTML = '<div class="text-center"><i class="zmdi zmdi-spin zmdi-refresh"></i> Loading...</div>';
            
            // For now, we'll show a message. In production, fetch from API
            setTimeout(() => {
                content.innerHTML = `
                    <div class="alert alert-info">
                        <p>Email details will be loaded here. This requires an API endpoint to fetch full email content.</p>
                        <p><strong>Email ID:</strong> ${emailId}</p>
                    </div>
                `;
            }, 500);
        });
    });
});
</script>

