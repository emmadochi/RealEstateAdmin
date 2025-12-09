<?php
$pageTitle = $lead['full_name'];
$pageSubtitle = 'Lead Details';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Lead</strong> Details - <?php echo htmlspecialchars($lead['full_name']); ?></h2>
                <ul class="header-dropdown">
                    <?php if (!empty($lead['email'])): ?>
                    <li><a href="<?php echo route_url("/leads/{$lead['id']}/email/compose"); ?>" class="btn btn-success"><i class="zmdi zmdi-email"></i> Send Email</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo route_url("/leads/{$lead['id']}/edit"); ?>" class="btn btn-primary"><i class="zmdi zmdi-edit"></i> Edit</a></li>
                    <li class="remove">
                        <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-md-8">
        <!-- Email History -->
        <?php
        $emailLogModel = new \App\Models\EmailLog();
        $emailHistory = $emailLogModel->getLeadEmailHistory($lead['id']);
        ?>
        <div class="card">
            <div class="header">
                <h2><strong>Email</strong> History</h2>
                <ul class="header-dropdown">
                    <li>
                        <a href="<?php echo route_url("/leads/{$lead['id']}/email/history"); ?>" class="btn btn-sm btn-info">
                            <i class="zmdi zmdi-eye"></i> View All
                        </a>
                    </li>
                    <?php if (!empty($lead['email'])): ?>
                    <li>
                        <a href="<?php echo route_url("/leads/{$lead['id']}/email/compose"); ?>" class="btn btn-sm btn-success">
                            <i class="zmdi zmdi-email"></i> Send Email
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="body">
                <?php if (empty($emailHistory)): ?>
                    <p class="text-muted text-center p-4">
                        No emails sent yet.
                        <?php if (!empty($lead['email'])): ?>
                            <a href="<?php echo route_url("/leads/{$lead['id']}/email/compose"); ?>">Send your first email</a>
                        <?php else: ?>
                            <small>(Lead has no email address)</small>
                        <?php endif; ?>
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Tracking</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($emailHistory, 0, 5) as $email): ?>
                                    <tr>
                                        <td>
                                            <small><?php echo date('M d, Y g:i A', strtotime($email['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($email['subject']); ?></strong>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = 'secondary';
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
                                                <?php echo ucfirst($email['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($email['opened_at']): ?>
                                                <span class="badge badge-success" title="Opened">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($email['clicked_at']): ?>
                                                <span class="badge badge-primary ml-1" title="Clicked">
                                                    <i class="zmdi zmdi-link"></i>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php if (count($emailHistory) > 5): ?>
                            <div class="text-center mt-2">
                                <a href="<?php echo route_url("/leads/{$lead['id']}/email/history"); ?>" class="btn btn-sm btn-outline-info">
                                    View All <?php echo count($emailHistory); ?> Emails
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lead Notes -->
        <div class="card">
            <div class="header">
                <h2><strong>Notes</strong> & Activity</h2>
                <ul class="header-dropdown">
                    <li>
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addNoteModal">
                            <i class="zmdi zmdi-plus"></i> Add Note
                        </button>
                    </li>
                </ul>
            </div>
            <div class="body">
                <?php if (empty($lead['notes'])): ?>
                    <p class="text-muted text-center p-4">No notes yet. Add your first note above.</p>
                <?php else: ?>
                    <ul class="list-unstyled">
                        <?php foreach ($lead['notes'] as $note): ?>
                            <li class="m-b-15">
                                <div class="d-flex justify-content-between">
                                    <p class="m-b-0"><?php echo nl2br(htmlspecialchars($note['note'])); ?></p>
                                    <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($note['created_at'])); ?></small>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Lead Information -->
        <div class="card">
            <div class="header">
                <h2><strong>Lead</strong> Information</h2>
            </div>
            <div class="body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td><?php echo htmlspecialchars($lead['phone']); ?></td>
                    </tr>
                    <?php if (!empty($lead['email'])): ?>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?php echo htmlspecialchars($lead['email']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <?php
                            $statusClass = match($lead['status']) {
                                'new' => 'secondary',
                                'contacted' => 'info',
                                'qualified' => 'primary',
                                'converted' => 'success',
                                'lost' => 'danger',
                                default => 'secondary'
                            };
                            ?>
                            <span class="badge badge-<?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $lead['status']))); ?>
                            </span>
                        </td>
                    </tr>
                    <?php if (!empty($lead['interest'])): ?>
                    <tr>
                        <td><strong>Interest:</strong></td>
                        <td><?php echo htmlspecialchars($lead['interest']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($lead['source'])): ?>
                    <tr>
                        <td><strong>Source:</strong></td>
                        <td><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $lead['source']))); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>AI Score:</strong></td>
                        <td>
                            <?php
                            $score = $scoreBreakdown['overall_score'] ?? $lead['score'] ?? 0;
                            $grade = $scoreBreakdown['grade'] ?? ($score >= 80 ? 'A' : ($score >= 60 ? 'B' : ($score >= 40 ? 'C' : 'D')));
                            $scoreClass = 'secondary';
                            if ($score >= 80) {
                                $scoreClass = 'danger'; // Hot
                            } elseif ($score >= 60) {
                                $scoreClass = 'warning'; // Warm
                            } elseif ($score >= 40) {
                                $scoreClass = 'info'; // Cool
                            }
                            ?>
                            <span class="badge badge-<?php echo $scoreClass; ?> badge-lg">
                                <?php echo $score; ?> (<?php echo $grade; ?>)
                            </span>
                            <?php if ($scoreBreakdown): ?>
                                <button type="button" class="btn btn-sm btn-link" data-toggle="modal" data-target="#scoreBreakdownModal">
                                    <i class="zmdi zmdi-info"></i> View Details
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if (!empty($lead['next_followup'])): ?>
                    <tr>
                        <td><strong>Next Follow-up:</strong></td>
                        <td>
                            <span class="text-warning">
                                <i class="zmdi zmdi-calendar-check"></i> 
                                <?php echo date('M d, Y', strtotime($lead['next_followup'])); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Assignment -->
        <div class="card">
            <div class="header">
                <h2><strong>Assignment</strong></h2>
            </div>
            <div class="body">
                <?php if (!empty($lead['marketer_id'])): ?>
                    <p><strong>Assigned to:</strong><br>
                       <?php echo htmlspecialchars($lead['marketer_name'] ?? 'Unknown'); ?></p>
                    <form method="POST" action="<?php echo route_url("/leads/{$lead['id']}/assign"); ?>" id="assignForm">
                        <?php echo csrf_field(); ?>
                        <label class="form-label">Reassign to:</label>
                        <select name="marketer_id" class="form-control m-b-10" onchange="document.getElementById('assignForm').submit();">
                            <option value="">Select Marketer</option>
                            <?php foreach ($marketers as $marketer): ?>
                                <option value="<?php echo $marketer['id']; ?>"
                                        <?php echo $lead['marketer_id'] == $marketer['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($marketer['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                <?php else: ?>
                    <p class="text-muted mb-2">Not assigned to any marketer</p>
                    <form method="POST" action="<?php echo route_url("/leads/{$lead['id']}/assign"); ?>">
                        <?php echo csrf_field(); ?>
                        <select name="marketer_id" class="form-control m-b-10" required>
                            <option value="">Select Marketer</option>
                            <?php foreach ($marketers as $marketer): ?>
                                <option value="<?php echo $marketer['id']; ?>">
                                    <?php echo htmlspecialchars($marketer['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm btn-block">
                            <i class="zmdi zmdi-account-add"></i> Assign
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- AI Score Breakdown -->
        <?php if (isset($scoreBreakdown) && $scoreBreakdown): ?>
        <div class="card">
            <div class="header">
                <h2><strong>AI Score</strong> Breakdown</h2>
            </div>
            <div class="body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Overall Score: <span class="badge badge-<?php 
                            $score = $scoreBreakdown['overall_score'];
                            echo $score >= 80 ? 'danger' : ($score >= 60 ? 'warning' : ($score >= 40 ? 'info' : 'secondary'));
                        ?>"><?php echo $scoreBreakdown['overall_score']; ?> (<?php echo $scoreBreakdown['grade']; ?>)</span></h4>
                        <p class="text-muted">Last calculated: <?php echo date('M d, Y g:i A', strtotime($scoreBreakdown['updated_at'])); ?></p>
                    </div>
                </div>
                <hr>
                <?php if (!empty($scoreBreakdown['factors'])): ?>
                    <div class="row">
                        <?php foreach ($scoreBreakdown['factors'] as $factorName => $factorData): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="body">
                                        <h6><?php echo ucfirst(str_replace('_', ' ', $factorName)); ?></h6>
                                        <div class="progress mb-2">
                                            <?php
                                            $percentage = ($factorData['score'] / $factorData['max']) * 100;
                                            ?>
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: <?php echo $percentage; ?>%" 
                                                 aria-valuenow="<?php echo $factorData['score']; ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="<?php echo $factorData['max']; ?>">
                                                <?php echo $factorData['score']; ?>/<?php echo $factorData['max']; ?>
                                            </div>
                                        </div>
                                        <small class="text-muted"><?php echo is_string($factorData['details']) ? htmlspecialchars($factorData['details']) : ''; ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Score factors not available. Score will be calculated on next update.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- AI Follow-up Suggestions -->
        <?php if (isset($followUpSuggestions) && !empty($followUpSuggestions)): ?>
        <div class="card">
            <div class="header">
                <h2><strong>AI</strong> Recommendations</h2>
            </div>
            <div class="body">
                <ul class="list-unstyled">
                    <?php foreach ($followUpSuggestions as $suggestion): ?>
                        <li class="mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo htmlspecialchars($suggestion['action']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars($suggestion['reason']); ?></small>
                                </div>
                                <div>
                                    <span class="badge badge-<?php echo $suggestion['priority'] === 'high' ? 'danger' : 'warning'; ?>">
                                        <?php echo ucfirst($suggestion['priority']); ?>
                                    </span>
                                    <br>
                                    <small class="text-muted"><?php echo date('M d', strtotime($suggestion['suggested_date'])); ?></small>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Score Breakdown Modal -->
<?php if (isset($scoreBreakdown) && $scoreBreakdown): ?>
<div class="modal fade" id="scoreBreakdownModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">AI Score Breakdown</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h2>
                        <span class="badge badge-<?php 
                            $score = $scoreBreakdown['overall_score'];
                            echo $score >= 80 ? 'danger' : ($score >= 60 ? 'warning' : ($score >= 40 ? 'info' : 'secondary'));
                        ?> badge-lg"><?php echo $scoreBreakdown['overall_score']; ?></span>
                        <span class="badge badge-secondary badge-lg">Grade: <?php echo $scoreBreakdown['grade']; ?></span>
                    </h2>
                </div>
                <?php if (!empty($scoreBreakdown['factors'])): ?>
                    <?php foreach ($scoreBreakdown['factors'] as $factorName => $factorData): ?>
                        <div class="mb-4">
                            <h6><?php echo ucfirst(str_replace('_', ' ', $factorName)); ?></h6>
                            <div class="progress mb-2" style="height: 25px;">
                                <?php
                                $percentage = ($factorData['score'] / $factorData['max']) * 100;
                                $barClass = $percentage >= 70 ? 'success' : ($percentage >= 40 ? 'warning' : 'danger');
                                ?>
                                <div class="progress-bar bg-<?php echo $barClass; ?>" role="progressbar" 
                                     style="width: <?php echo $percentage; ?>%" 
                                     aria-valuenow="<?php echo $factorData['score']; ?>" 
                                     aria-valuemin="0" 
                                     aria-valuemax="<?php echo $factorData['max']; ?>">
                                    <?php echo $factorData['score']; ?> / <?php echo $factorData['max']; ?> points
                                </div>
                            </div>
                            <small class="text-muted"><?php echo is_string($factorData['details']) ? htmlspecialchars($factorData['details']) : ''; ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <hr>
                <small class="text-muted">
                    Last calculated: <?php echo date('M d, Y g:i A', strtotime($scoreBreakdown['updated_at'])); ?>
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Add Note Modal -->
<div class="modal fade" id="addNoteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="defaultModalLabel">Add Note</h4>
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal"><i class="zmdi zmdi-close"></i></button>
            </div>
            <form method="POST" action="<?php echo route_url("/leads/{$lead['id']}/notes"); ?>" id="noteForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php
                    partial('components/forms/textarea-field', [
                        'label' => 'Note',
                        'name' => 'note',
                        'rows' => 4,
                        'required' => true,
                        'placeholder' => 'Enter your note...'
                    ]);
                    ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-round waves-effect" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round waves-effect">Add Note</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle note form submission via AJAX
document.getElementById('noteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Adding...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error adding note');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        alert('Error: ' + error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>

