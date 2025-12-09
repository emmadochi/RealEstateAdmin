<?php
$isEdit = isset($template) && $template !== null;
$pageTitle = $isEdit ? 'Edit Email Template' : 'Create Email Template';
$pageSubtitle = $isEdit ? 'Update email template' : 'Create a new email template';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong><?php echo $isEdit ? 'Edit' : 'Create'; ?></strong> Email Template</h2>
                <ul class="header-dropdown">
                    <li><a href="<?php echo route_url('/leads/email/templates'); ?>" class="btn btn-default"><i class="zmdi zmdi-arrow-left"></i> Back</a></li>
                </ul>
            </div>
            <div class="body">
                <form method="POST" action="<?php echo $isEdit ? route_url('/leads/email/templates/' . $template['id']) : route_url('/leads/email/templates'); ?>">
                    <?php echo csrf_field(); ?>
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="_method" value="PUT">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="name">Template Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               value="<?php echo htmlspecialchars($template['name'] ?? ''); ?>"
                               placeholder="e.g., Welcome Email"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select class="form-control" id="category" name="category">
                            <option value="general" <?php echo ($template['category'] ?? 'general') === 'general' ? 'selected' : ''; ?>>General</option>
                            <option value="welcome" <?php echo ($template['category'] ?? '') === 'welcome' ? 'selected' : ''; ?>>Welcome</option>
                            <option value="follow-up" <?php echo ($template['category'] ?? '') === 'follow-up' ? 'selected' : ''; ?>>Follow-up</option>
                            <option value="property-inquiry" <?php echo ($template['category'] ?? '') === 'property-inquiry' ? 'selected' : ''; ?>>Property Inquiry</option>
                            <option value="thank-you" <?php echo ($template['category'] ?? '') === 'thank-you' ? 'selected' : ''; ?>>Thank You</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subject">Email Subject <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="subject" 
                               name="subject" 
                               value="<?php echo htmlspecialchars($template['subject'] ?? ''); ?>"
                               placeholder="e.g., Welcome to Real Estate Portal"
                               required>
                        <small class="form-text text-muted">You can use tokens like {{lead_name}}, {{marketer_name}}, etc.</small>
                    </div>

                    <div class="form-group">
                        <label for="body">Email Body <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  id="body" 
                                  name="body" 
                                  rows="15" 
                                  placeholder="Enter email body content. HTML is supported."
                                  required><?php echo htmlspecialchars($template['body'] ?? ''); ?></textarea>
                        <small class="form-text text-muted">
                            HTML is supported. Available tokens will be replaced automatically when sending.
                        </small>
                    </div>

                    <?php if ($isEdit): ?>
                    <div class="form-group">
                        <div class="checkbox">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   <?php echo ($template['is_active'] ?? true) ? 'checked' : ''; ?>>
                            <label for="is_active">Active (templates must be active to be used)</label>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Token Helper -->
                    <div class="form-group">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="collapse" data-target="#tokenHelper">
                            <i class="zmdi zmdi-info"></i> View Available Tokens
                        </button>
                        <div id="tokenHelper" class="collapse mt-2">
                            <div class="card card-body bg-light">
                                <h6>Available Tokens:</h6>
                                <?php if (isset($availableTokens)): ?>
                                    <?php foreach ($availableTokens as $category => $tokens): ?>
                                        <div class="mb-2">
                                            <strong><?php echo ucfirst($category); ?>:</strong>
                                            <?php foreach ($tokens as $token => $description): ?>
                                                <span class="badge badge-secondary mr-1" style="cursor: pointer;" onclick="insertToken('<?php echo $token; ?>')" title="<?php echo htmlspecialchars($description); ?>">
                                                    <?php echo $token; ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Button -->
                    <div class="form-group">
                        <button type="button" class="btn btn-outline-info" id="previewBtn">
                            <i class="zmdi zmdi-eye"></i> Preview Template
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="zmdi zmdi-check"></i> <?php echo $isEdit ? 'Update' : 'Create'; ?> Template
                        </button>
                        <a href="<?php echo route_url('/leads/email/templates'); ?>" class="btn btn-secondary">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Template Preview</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="email-preview">
                    <div class="mb-3">
                        <strong>Subject:</strong> <span id="preview_subject"></span>
                    </div>
                    <hr>
                    <div id="preview_body" class="border p-3" style="min-height: 200px;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const subjectInput = document.getElementById('subject');
    const bodyInput = document.getElementById('body');
    const previewBtn = document.getElementById('previewBtn');

    // Preview handler
    if (previewBtn) {
        previewBtn.addEventListener('click', function() {
            const subject = subjectInput.value;
            const body = bodyInput.value;
            
            document.getElementById('preview_subject').textContent = subject || '(No subject)';
            document.getElementById('preview_body').innerHTML = body || '<em>No content</em>';
            
            $('#previewModal').modal('show');
        });
    }
})();

// Insert token into body or subject
function insertToken(token) {
    const activeElement = document.activeElement;
    if (activeElement && (activeElement.id === 'subject' || activeElement.id === 'body')) {
        const start = activeElement.selectionStart;
        const end = activeElement.selectionEnd;
        const text = activeElement.value;
        const before = text.substring(0, start);
        const after = text.substring(end);
        
        activeElement.value = before + token + after;
        activeElement.focus();
        activeElement.setSelectionRange(start + token.length, start + token.length);
    } else {
        // Default to body
        const bodyInput = document.getElementById('body');
        if (bodyInput) {
            bodyInput.focus();
            const start = bodyInput.selectionStart;
            const end = bodyInput.selectionEnd;
            const text = bodyInput.value;
            const before = text.substring(0, start);
            const after = text.substring(end);
            
            bodyInput.value = before + token + after;
            bodyInput.setSelectionRange(start + token.length, start + token.length);
        }
    }
}
</script>

