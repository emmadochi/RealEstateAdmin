<?php
$pageTitle = 'Email Templates';
$pageSubtitle = 'Manage email templates for lead communications';
$headerActions = [
    ['url' => '/leads/email/templates/create', 'icon' => 'plus', 'type' => 'primary', 'title' => 'Create Template'],
];
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Email</strong> Templates</h2>
                <ul class="header-dropdown">
                    <li><a href="<?php echo route_url('/leads'); ?>" class="btn btn-default"><i class="zmdi zmdi-arrow-left"></i> Back to Leads</a></li>
                </ul>
            </div>
            <div class="body">
                <!-- Category Filter -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <form method="GET" action="<?php echo route_url('/leads/email/templates'); ?>">
                            <select name="category" class="form-control" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <option value="welcome" <?php echo ($currentCategory ?? '') === 'welcome' ? 'selected' : ''; ?>>Welcome</option>
                                <option value="follow-up" <?php echo ($currentCategory ?? '') === 'follow-up' ? 'selected' : ''; ?>>Follow-up</option>
                                <option value="property-inquiry" <?php echo ($currentCategory ?? '') === 'property-inquiry' ? 'selected' : ''; ?>>Property Inquiry</option>
                                <option value="thank-you" <?php echo ($currentCategory ?? '') === 'thank-you' ? 'selected' : ''; ?>>Thank You</option>
                                <option value="general" <?php echo ($currentCategory ?? '') === 'general' ? 'selected' : ''; ?>>General</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Templates List -->
                <?php if (empty($templates)): ?>
                    <div class="alert alert-info">
                        <i class="zmdi zmdi-info"></i> No templates found. 
                        <a href="<?php echo route_url('/leads/email/templates/create'); ?>">Create your first template</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($templates as $template): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($template['name']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                <?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $template['category']))); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars(substr($template['subject'], 0, 50)); ?><?php echo strlen($template['subject']) > 50 ? '...' : ''; ?></small>
                                        </td>
                                        <td>
                                            <?php if ($template['is_active']): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small><?php echo date('M d, Y', strtotime($template['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-info preview-template"
                                                        data-name="<?php echo htmlspecialchars($template['name']); ?>"
                                                        data-subject="<?php echo htmlspecialchars($template['subject']); ?>"
                                                        data-body="<?php echo htmlspecialchars($template['body']); ?>">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </button>
                                                <a href="<?php echo route_url('/leads/email/templates/' . $template['id'] . '/edit'); ?>" 
                                                   class="btn btn-sm btn-info" 
                                                   title="Edit">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger delete-template" 
                                                        data-id="<?php echo $template['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($template['name']); ?>"
                                                        title="Delete">
                                                    <i class="zmdi zmdi-delete"></i>
                                                </button>
                                            </div>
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

<!-- Preview Modal -->
<div class="modal fade" id="templatePreviewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Template Preview</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <strong>Name:</strong> <span id="previewTemplateName"></span><br>
                    <strong>Subject:</strong> <span id="previewTemplateSubject"></span>
                </div>
                <hr>
                <div class="border p-3" id="previewTemplateBody" style="min-height: 200px;"></div>
                <div class="mt-3 text-muted">
                    <small>Sample tokens: {{lead_name}}, {{lead_email}}, {{marketer_name}}, {{company_name}}, {{current_date}}</small>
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
    // Delete template handler
    const deleteButtons = document.querySelectorAll('.delete-template');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const templateId = this.getAttribute('data-id');
            const templateName = this.getAttribute('data-name');
            
            if (confirm('Are you sure you want to delete the template "' + templateName + '"? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?php echo route_url("/leads/email/templates/"); ?>' + templateId;
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = '<?php echo \App\Utilities\Security::generateCsrfToken(); ?>';
                form.appendChild(tokenInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    });

    // Preview handler
    const previewButtons = document.querySelectorAll('.preview-template');
    const modal = document.getElementById('templatePreviewModal');
    const nameEl = document.getElementById('previewTemplateName');
    const subjectEl = document.getElementById('previewTemplateSubject');
    const bodyEl = document.getElementById('previewTemplateBody');

    previewButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            nameEl.textContent = btn.getAttribute('data-name') || '';
            subjectEl.textContent = btn.getAttribute('data-subject') || '';
            bodyEl.innerHTML = (btn.getAttribute('data-body') || '').replace(/\\n/g, '<br>');
            $('#templatePreviewModal').modal('show');
        });
    });
});
</script>

