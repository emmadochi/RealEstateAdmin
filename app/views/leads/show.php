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
                        <td><strong>Score:</strong></td>
                        <td>
                            <span class="badge badge-warning"><?php echo $lead['score'] ?? 0; ?></span>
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
    </div>
</div>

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

