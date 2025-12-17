<?php
$pageTitle = isset($lead) ? 'Send Email to ' . htmlspecialchars($lead['full_name']) : 'Compose Email';
$pageSubtitle = isset($lead) ? 'Send an email to this lead' : 'Compose and send email to lead(s)';
?>

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header d-flex flex-wrap justify-content-between align-items-center">
                <h2 class="mb-0"><strong>Compose</strong> Email</h2>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-info btn-sm" id="previewBtn">
                        <i class="zmdi zmdi-eye"></i> Preview
                    </button>
                    <a href="<?php echo isset($lead) ? route_url('/leads/' . $lead['id']) : route_url('/leads'); ?>" class="btn btn-default btn-sm"><i class="zmdi zmdi-arrow-left"></i> Back</a>
                </div>
            </div>
            <div class="body">
                <form id="emailComposeForm" method="POST" action="<?php echo route_url('/leads/email/send'); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <input type="hidden" name="lead_id" id="lead_id" value="<?php echo isset($lead) ? $lead['id'] : ''; ?>">
                    <input type="hidden" name="template_id" id="template_id" value="">

                <div class="row g-3">
                    <!-- Lead Selection (if not pre-selected) -->
                    <div class="col-lg-6 col-md-12">
                        <?php if (!isset($lead)): ?>
                        <div class="form-group">
                            <label for="lead_search">Select Lead <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="lead_search" 
                                   placeholder="Search for a lead by name, email, or phone..."
                                   autocomplete="off">
                            <input type="hidden" name="lead_id" id="selected_lead_id">
                            <div id="lead_search_results" class="mt-2" style="display: none;"></div>
                            <small class="form-text text-muted">Start typing to search for a lead</small>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <strong>Recipient:</strong> <?php echo htmlspecialchars($lead['full_name']); ?> 
                            (<?php echo htmlspecialchars($lead['email'] ?? 'No email'); ?>)
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Template Selection -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label for="template_select">Email Template (Optional)</label>
                            <select class="form-control" id="template_select">
                                <option value="">-- Select a template --</option>
                                <?php foreach ($templates ?? [] as $template): ?>
                                    <option value="<?php echo $template['id']; ?>" 
                                            data-subject="<?php echo htmlspecialchars($template['subject']); ?>"
                                            data-body="<?php echo htmlspecialchars($template['body']); ?>">
                                        <?php echo htmlspecialchars($template['name']); ?> 
                                        (<?php echo htmlspecialchars($template['category']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-muted">Select a template to pre-fill the email</small>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- Subject -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label for="subject">Subject <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="subject" 
                                   name="subject" 
                                   placeholder="Email subject line"
                                   required>
                        </div>
                    </div>

                    <!-- Best contact time suggestion (when available) -->
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                            <label>Suggested Send Time</label>
                            <div class="d-flex align-items-center">
                                <span class="badge badge-info me-2" id="suggestedSendTime" data-default-label="Auto" <?php if (isset($lead['best_contact_time'])): ?>data-best-time="<?php echo htmlspecialchars($lead['best_contact_time']); ?>"<?php endif; ?>><?php echo isset($lead['best_contact_time']) ? htmlspecialchars($lead['best_contact_time']) : 'Auto'; ?></span>
                                <small class="text-muted">Uses AI best contact time when available.</small>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Email Body -->
                    <div class="form-group">
                        <label for="body">Email Body <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  id="body" 
                                  name="body" 
                                  rows="15" 
                                  placeholder="Compose your email message here..."
                                  required></textarea>
                        <small class="form-text text-muted">
                            Use tokens like 
                            <span class="badge badge-info">{{lead_name}}</span>
                            <span class="badge badge-info">{{lead_email}}</span>
                            <span class="badge badge-info">{{marketer_name}}</span>
                            <span class="badge badge-info">{{company_name}}</span>
                            <span class="badge badge-info">{{current_date}}</span>
                        </small>
                        <div class="mt-2 d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="generateAIBtn">
                                <i class="zmdi zmdi-spark"></i> Generate with AI
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm" id="previewBtnInline">
                                <i class="zmdi zmdi-eye"></i> Preview
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-toggle="collapse" data-target="#tokenHelper">
                                <i class="zmdi zmdi-info"></i> Tokens
                            </button>
                        </div>
                    </div>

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

                    <!-- AI Generation and Preview Buttons -->
                    <div class="form-group">
                        <button type="button" class="btn btn-outline-primary" id="generateAIBtn">
                            <i class="zmdi zmdi-spark"></i> Generate with AI
                        </button>
                        <button type="button" class="btn btn-outline-info" id="previewBtn">
                            <i class="zmdi zmdi-eye"></i> Preview Email
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="form-group d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary" id="sendBtn">
                            <i class="zmdi zmdi-mail-send"></i> Send Email
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="window.history.back();">
                            <i class="zmdi zmdi-close"></i> Cancel
                        </button>
                        <div class="d-flex align-items-center text-muted">
                            <small class="ms-2" id="sendStatus"></small>
                        </div>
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
                <h5 class="modal-title">Email Preview</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="email-preview">
                    <div class="mb-3">
                        <strong>To:</strong> <span id="preview_to"><?php echo isset($lead) ? htmlspecialchars($lead['email']) : ''; ?></span><br>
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
    const form = document.getElementById('emailComposeForm');
    const templateSelect = document.getElementById('template_select');
    const subjectInput = document.getElementById('subject');
    const bodyInput = document.getElementById('body');
    const previewBtn = document.getElementById('previewBtn');
    const previewBtnInline = document.getElementById('previewBtnInline');
    const sendBtn = document.getElementById('sendBtn');
    const sendStatus = document.getElementById('sendStatus');
    const suggestedSendTime = document.getElementById('suggestedSendTime');
    const leadId = document.getElementById('lead_id');

    // Template selection handler
    if (templateSelect) {
        templateSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const subject = selectedOption.getAttribute('data-subject');
                const body = selectedOption.getAttribute('data-body');
                
                if (subject) subjectInput.value = subject;
                if (body) bodyInput.value = body;
                
                // Set template_id hidden field
                document.getElementById('template_id').value = selectedOption.value;
            } else {
                document.getElementById('template_id').value = '';
            }
        });
    }

    // AI Generation handler (shared)
    const generateAIBtn = document.getElementById('generateAIBtn');
    if (generateAIBtn) {
        generateAIBtn.addEventListener('click', function() {
            const selectedLeadId = leadId ? leadId.value : document.getElementById('selected_lead_id')?.value;
            if (!selectedLeadId) {
                alert('Please select a lead first');
                return;
            }

            const context = prompt('Enter any additional context for the AI (optional):', '');
            
            // Show loading state
            generateAIBtn.disabled = true;
            generateAIBtn.innerHTML = '<i class="zmdi zmdi-spin zmdi-refresh"></i> Generating...';
            if (sendStatus) sendStatus.textContent = 'Generating with AI...';

            // Call AI generation endpoint
            const formData = new FormData();
            formData.append('lead_id', selectedLeadId);
            formData.append('context', context || '');
            formData.append('_token', '<?php echo \App\Utilities\Security::generateCsrfToken(); ?>');

            fetch('<?php echo route_url("/leads/email/generate-ai"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    subjectInput.value = data.subject || '';
                    bodyInput.value = data.body || '';
                    showToast('AI generated content added', 'success');
                } else {
                    alert('Error: ' + (data.error || 'Failed to generate email'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while generating the email');
            })
            .finally(() => {
                generateAIBtn.disabled = false;
                generateAIBtn.innerHTML = '<i class="zmdi zmdi-spark"></i> Generate with AI';
                if (sendStatus) sendStatus.textContent = '';
            });
        });
    }

    // Preview handler
    function handlePreview() {
        const subject = subjectInput.value;
        const body = bodyInput.value;
        
        document.getElementById('preview_subject').textContent = subject || '(No subject)';
        document.getElementById('preview_body').innerHTML = body || '<em>No content</em>';
        
        $('#previewModal').modal('show');
    }
    if (previewBtn) previewBtn.addEventListener('click', handlePreview);
    if (previewBtnInline) previewBtnInline.addEventListener('click', handlePreview);

    // Form submission handler
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate lead selection if not pre-selected
            const selectedLeadId = leadId ? leadId.value : document.getElementById('selected_lead_id')?.value;
            if (!selectedLeadId) {
                alert('Please select a lead');
                return;
            }

            // Show loading state
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="zmdi zmdi-spin zmdi-refresh"></i> Sending...';
            if (sendStatus) sendStatus.textContent = 'Sending...';

            // Submit via AJAX
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Email sent successfully!', 'success');
                    window.location.href = leadId && leadId.value 
                        ? '<?php echo route_url("/leads/"); ?>' + leadId.value
                        : '<?php echo route_url("/leads"); ?>';
                } else {
                    alert('Error: ' + (data.error || 'Failed to send email'));
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = '<i class="zmdi zmdi-mail-send"></i> Send Email';
                    if (sendStatus) sendStatus.textContent = '';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sending the email');
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="zmdi zmdi-mail-send"></i> Send Email';
                if (sendStatus) sendStatus.textContent = '';
            });
        });
    }

    // Lead search (if not pre-selected)
    <?php if (!isset($lead)): ?>
    const leadSearch = document.getElementById('lead_search');
    const leadSearchResults = document.getElementById('lead_search_results');
    const selectedLeadId = document.getElementById('selected_lead_id');
    let searchTimeout;

    if (leadSearch) {
        leadSearch.addEventListener('input', function() {
            const query = this.value.trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                leadSearchResults.style.display = 'none';
                leadSearchResults.innerHTML = '';
                return;
            }

            searchTimeout = setTimeout(() => {
                fetch('<?php echo route_url("/api/leads/search"); ?>?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.results.length > 0) {
                            leadSearchResults.innerHTML = '';
                            data.results.forEach(lead => {
                                const item = document.createElement('div');
                                item.className = 'list-group-item';
                                item.style.cursor = 'pointer';
                                item.innerHTML = `
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>${lead.full_name}</strong><br>
                                            <small>${lead.email || ''} ${lead.phone || ''}</small>
                                        </div>
                                        <span class="badge badge-info">${lead.status || ''}</span>
                                    </div>
                                `;
                                item.addEventListener('click', () => {
                                    leadSearch.value = lead.full_name + (lead.email ? ' (' + lead.email + ')' : '');
                                    selectedLeadId.value = lead.id;
                                    leadSearchResults.style.display = 'none';
                                    leadSearchResults.innerHTML = '';
                                });
                                leadSearchResults.appendChild(item);
                            });
                            leadSearchResults.style.display = 'block';
                        } else {
                            leadSearchResults.innerHTML = '<div class="text-muted p-2">No leads found</div>';
                            leadSearchResults.style.display = 'block';
                        }
                    })
                    .catch(() => {
                        leadSearchResults.innerHTML = '<div class="text-danger p-2">Error searching leads</div>';
                        leadSearchResults.style.display = 'block';
                    });
            }, 300);
        });
    }
    <?php endif; ?>
})();

// Insert token into body
function insertToken(token) {
    const bodyInput = document.getElementById('body');
    if (bodyInput) {
        const start = bodyInput.selectionStart;
        const end = bodyInput.selectionEnd;
        const text = bodyInput.value;
        const before = text.substring(0, start);
        const after = text.substring(end);
        
        bodyInput.value = before + token + after;
        bodyInput.focus();
        bodyInput.setSelectionRange(start + token.length, start + token.length);
    }
}
</script>

