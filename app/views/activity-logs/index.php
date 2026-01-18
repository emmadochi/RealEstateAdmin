<?php
$pageTitle = 'Activity Logs';
$pageSubtitle = 'System activity and audit trail';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Activity Logs</h2>
            <p class="text-muted">System activity and audit trail</p>
        </div>
        <div>
            <div class="btn-group me-2" role="group">
                <a href="<?php echo route_url('/activity-logs/analytics'); ?>" class="btn btn-outline-success">
                    <i class="zmdi zmdi-chart"></i> Analytics
                </a>
                <a href="<?php echo route_url('/activity-logs/archives'); ?>" class="btn btn-outline-info">
                    <i class="zmdi zmdi-archive"></i> Archives
                </a>
            </div>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="zmdi zmdi-download"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/activity-logs/export/pdf?' . http_build_query($currentFilters)); ?>">
                            <i class="zmdi zmdi-file-pdf"></i> Export as PDF
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo route_url('/activity-logs/export/csv?' . http_build_query($currentFilters)); ?>">
                            <i class="zmdi zmdi-file-text"></i> Export as CSV
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Advanced filtering functions
function toggleAdvancedFilters() {
    const advancedFilters = document.getElementById('advancedFilters');
    const isVisible = advancedFilters.style.display !== 'none';

    if (isVisible) {
        advancedFilters.style.display = 'none';
    } else {
        advancedFilters.style.display = 'block';
        updateActiveFilters();
    }
}

function toggleRegex() {
    const regexInput = document.getElementById('useRegexInput');
    const regexBtn = document.getElementById('regexBtn');
    const isRegex = regexInput.value === '1';

    regexInput.value = isRegex ? '0' : '1';
    regexBtn.innerHTML = isRegex ?
        '<i class="zmdi zmdi-edit"></i> Regex' :
        '<i class="zmdi zmdi-code"></i> Text';
    regexBtn.classList.toggle('btn-outline-success', !isRegex);
    regexBtn.classList.toggle('btn-outline-secondary', isRegex);
}

function setDateRange(range) {
    const today = new Date();
    const dateFromInput = document.querySelector('input[name="date_from"]');
    const dateToInput = document.querySelector('input[name="date_to"]');

    switch(range) {
        case 'today':
            dateFromInput.value = today.toISOString().split('T')[0];
            dateToInput.value = today.toISOString().split('T')[0];
            break;
        case 'week':
            const weekStart = new Date(today);
            weekStart.setDate(today.getDate() - today.getDay());
            dateFromInput.value = weekStart.toISOString().split('T')[0];
            dateToInput.value = today.toISOString().split('T')[0];
            break;
        case 'month':
            dateFromInput.value = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-01';
            dateToInput.value = today.toISOString().split('T')[0];
            break;
        case 'last30':
            const thirtyDaysAgo = new Date(today);
            thirtyDaysAgo.setDate(today.getDate() - 30);
            dateFromInput.value = thirtyDaysAgo.toISOString().split('T')[0];
            dateToInput.value = today.toISOString().split('T')[0];
            break;
    }
}

function resetFilters() {
    document.getElementById('filterForm').reset();
    document.getElementById('useRegexInput').value = '0';
    document.getElementById('regexBtn').innerHTML = '<i class="zmdi zmdi-edit"></i> Regex';
    document.getElementById('regexBtn').classList.remove('btn-outline-success');
    document.getElementById('regexBtn').classList.add('btn-outline-secondary');
    document.getElementById('advancedFilters').style.display = 'none';
    document.getElementById('activeFilters').style.display = 'none';
    document.getElementById('filterForm').submit();
}

function updateActiveFilters() {
    const filterTags = document.getElementById('filterTags');
    const activeFilters = document.getElementById('activeFilters');

    // Get current filter values
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const filters = {};

    for (let [key, value] of formData.entries()) {
        if (value && value !== '') {
            if (key.endsWith('[]')) {
                key = key.slice(0, -2);
                if (!filters[key]) filters[key] = [];
                filters[key].push(value);
            } else {
                filters[key] = value;
            }
        }
    }

    // Clear existing tags
    filterTags.innerHTML = '';

    // Create filter tags
    let hasFilters = false;

    Object.entries(filters).forEach(([key, value]) => {
        if (value && (Array.isArray(value) ? value.length > 0 : true)) {
            hasFilters = true;
            const tag = document.createElement('span');
            tag.className = 'badge bg-primary me-1 mb-1';

            let label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            let displayValue = Array.isArray(value) ? value.join(', ') : value;

            if (key === 'date_from' || key === 'date_to') {
                displayValue = new Date(displayValue).toLocaleDateString();
            } else if (key === 'per_page') {
                label = 'Per Page';
            } else if (key === 'sort_by') {
                label = 'Sort';
                displayValue = displayValue.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            }

            tag.innerHTML = `${label}: ${displayValue} <button type="button" class="btn-close btn-close-white ms-1" onclick="removeFilter('${key}')" style="font-size: 10px;"></button>`;
            filterTags.appendChild(tag);
        }
    });

    activeFilters.style.display = hasFilters ? 'block' : 'none';
}

function removeFilter(key) {
    const form = document.getElementById('filterForm');

    if (key.endsWith('[]')) {
        // Handle array inputs
        const inputs = form.querySelectorAll(`input[name="${key}"]`);
        inputs.forEach(input => input.checked = false);
    } else {
        // Handle regular inputs
        const input = form.querySelector(`[name="${key}"]`);
        if (input) {
            if (input.type === 'checkbox' || input.type === 'radio') {
                input.checked = false;
            } else {
                input.value = '';
            }
        }
    }

    updateActiveFilters();
    form.submit();
}

function saveFilterAsPreset() {
    const presetName = prompt('Enter a name for this filter preset:');
    if (presetName) {
        // This would save the current filters as a preset
        alert('Filter preset functionality will be implemented in the next phase.');
    }
}

function loadFilterPreset() {
    // This would show a modal with saved presets
    alert('Load preset functionality will be implemented in the next phase.');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Make multi-select dropdowns more user-friendly
    const multiSelects = document.querySelectorAll('select[multiple]');
    multiSelects.forEach(select => {
        select.addEventListener('change', updateActiveFilters);
    });

    // Update active filters display
    updateActiveFilters();

    // Initialize regex button state
    const regexInput = document.getElementById('useRegexInput');
    if (regexInput.value === '1') {
        toggleRegex();
    }
});
</script>

<!-- Advanced Filters -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="zmdi zmdi-filter-list"></i> Advanced Filters
            </h5>
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-primary" onclick="toggleAdvancedFilters()">
                    <i class="zmdi zmdi-tune"></i> Advanced
                </button>
                <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                    <i class="zmdi zmdi-refresh"></i> Reset
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="<?php echo route_url('/activity-logs'); ?>" id="filterForm" class="row g-3">
            <!-- Basic Filters Row -->
            <div class="col-md-3">
                <label class="form-label">
                    <i class="zmdi zmdi-account"></i> Users
                </label>
                <select name="user_id" class="form-control" multiple size="1">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>"
                                <?php echo in_array($user['id'], (array)($currentFilters['user_id'] ?? [])) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($user['full_name'] . ' (' . ucfirst(str_replace('_', ' ', $user['role'])) . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple</small>
            </div>

            <div class="col-md-3">
                <label class="form-label">
                    <i class="zmdi zmdi-flash"></i> Actions
                </label>
                <select name="action[]" class="form-control" multiple size="1">
                    <option value="">All Actions</option>
                    <?php foreach ($actions as $act): ?>
                        <option value="<?php echo htmlspecialchars($act['action']); ?>"
                                <?php echo in_array($act['action'], (array)($currentFilters['action'] ?? [])) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(ucfirst($act['action'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Select multiple actions</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="zmdi zmdi-calendar"></i> Date Range
                </label>
                <div class="row g-2">
                    <div class="col-5">
                        <input type="date" name="date_from" class="form-control" placeholder="From"
                               value="<?php echo htmlspecialchars($currentFilters['date_from'] ?? ''); ?>">
                    </div>
                    <div class="col-1 text-center pt-2">to</div>
                    <div class="col-5">
                        <input type="date" name="date_to" class="form-control" placeholder="To"
                               value="<?php echo htmlspecialchars($currentFilters['date_to'] ?? ''); ?>">
                    </div>
                    <div class="col-12 mt-1">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDateRange('today')">Today</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDateRange('week')">This Week</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDateRange('month')">This Month</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setDateRange('last30')">Last 30 Days</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Row -->
            <div class="col-md-8">
                <label class="form-label">
                    <i class="zmdi zmdi-search"></i> Search
                </label>
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search in descriptions, users, or IP addresses..."
                           value="<?php echo htmlspecialchars($currentFilters['search'] ?? ''); ?>">
                    <button type="button" class="btn btn-outline-secondary" onclick="toggleRegex()" id="regexBtn">
                        <i class="zmdi zmdi-edit"></i> Regex
                    </button>
            </div>
                <input type="hidden" name="use_regex" id="useRegexInput" value="<?php echo ($currentFilters['use_regex'] ?? '') === '1' ? '1' : '0'; ?>">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="zmdi zmdi-search"></i> Apply Filters
                </button>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="zmdi zmdi-save"></i> Save Filter
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="saveFilterAsPreset()">Save as New Preset</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="loadFilterPreset()">Load Preset</a></li>
                    </ul>
                </div>
            </div>

            <!-- Advanced Filters (Hidden by default) -->
            <div id="advancedFilters" class="col-12" style="display: none;">
                <hr class="my-3">
                <h6 class="text-primary mb-3">
                    <i class="zmdi zmdi-settings"></i> Advanced Options
                </h6>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Model Type</label>
                        <select name="model_type[]" class="form-control" multiple size="3">
                            <option value="">All Types</option>
                            <option value="user" <?php echo in_array('user', (array)($currentFilters['model_type'] ?? [])) ? 'selected' : ''; ?>>Users</option>
                            <option value="property" <?php echo in_array('property', (array)($currentFilters['model_type'] ?? [])) ? 'selected' : ''; ?>>Properties</option>
                            <option value="lead" <?php echo in_array('lead', (array)($currentFilters['model_type'] ?? [])) ? 'selected' : ''; ?>>Leads</option>
                            <option value="invoice" <?php echo in_array('invoice', (array)($currentFilters['model_type'] ?? [])) ? 'selected' : ''; ?>>Invoices</option>
                            <option value="project" <?php echo in_array('project', (array)($currentFilters['model_type'] ?? [])) ? 'selected' : ''; ?>>Projects</option>
                            <option value="media_request" <?php echo in_array('media_request', (array)($currentFilters['media_request'] ?? [])) ? 'selected' : ''; ?>>Media Requests</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">IP Address</label>
                        <input type="text" name="ip_address" class="form-control"
                               placeholder="192.168.1.1 or 192.168.*"
                               value="<?php echo htmlspecialchars($currentFilters['ip_address'] ?? ''); ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Records Per Page</label>
                        <select name="per_page" class="form-control">
                            <option value="25" <?php echo ($currentFilters['per_page'] ?? 50) == 25 ? 'selected' : ''; ?>>25</option>
                            <option value="50" <?php echo ($currentFilters['per_page'] ?? 50) == 50 ? 'selected' : ''; ?>>50</option>
                            <option value="100" <?php echo ($currentFilters['per_page'] ?? 50) == 100 ? 'selected' : ''; ?>>100</option>
                            <option value="200" <?php echo ($currentFilters['per_page'] ?? 50) == 200 ? 'selected' : ''; ?>>200</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-control">
                            <option value="created_at DESC" <?php echo ($currentFilters['sort_by'] ?? 'created_at DESC') === 'created_at DESC' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="created_at ASC" <?php echo ($currentFilters['sort_by'] ?? 'created_at DESC') === 'created_at ASC' ? 'selected' : ''; ?>>Oldest First</option>
                            <option value="action ASC" <?php echo ($currentFilters['sort_by'] ?? 'created_at DESC') === 'action ASC' ? 'selected' : ''; ?>>Action A-Z</option>
                            <option value="full_name ASC" <?php echo ($currentFilters['sort_by'] ?? 'created_at DESC') === 'full_name ASC' ? 'selected' : ''; ?>>User A-Z</option>
                        </select>
                    </div>
                </div>

                <!-- Active Filters Display -->
                <div id="activeFilters" class="mt-3" style="display: none;">
                    <h6>Active Filters:</h6>
                    <div id="filterTags" class="d-flex flex-wrap gap-1"></div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Activity Logs Table -->
<div class="card">
    <div class="card-body">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5">
                <i class="zmdi zmdi-time" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No activity logs found</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <?php
                            $actionClass = 'badge-info';
                            switch ($log['action']) {
                                case 'create':
                                    $actionClass = 'badge-success';
                                    break;
                                case 'update':
                                    $actionClass = 'badge-primary';
                                    break;
                                case 'delete':
                                    $actionClass = 'badge-danger';
                                    break;
                                case 'login':
                                    $actionClass = 'badge-info';
                                    break;
                                case 'approve':
                                    $actionClass = 'badge-success';
                                    break;
                                case 'reject':
                                    $actionClass = 'badge-danger';
                                    break;
                            }
                            ?>
                            <tr>
                                <td>
                                    <?php echo date('M d, Y', strtotime($log['created_at'])); ?><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($log['created_at'])); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($log['full_name'] ?? 'Unknown'); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($log['email'] ?? ''); ?><br>
                                        <?php if ($log['role']): ?>
                                            <span class="badge badge-secondary"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['role']))); ?></span>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge <?php echo $actionClass; ?>">
                                        <?php echo htmlspecialchars(ucfirst($log['action'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($log['description'] ?? '-'); ?>
                                    <?php if ($log['model_type']): ?>
                                        <br><small class="text-muted">
                                            Type: <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['model_type']))); ?>
                                            <?php if ($log['model_id']): ?>
                                                (ID: <?php echo $log['model_id']; ?>)
                                            <?php endif; ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?php echo htmlspecialchars($log['ip_address'] ?? '-'); ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                <nav aria-label="Activity logs pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <!-- Previous Button -->
                        <li class="page-item <?php echo !$pagination['has_prev'] ? 'disabled' : ''; ?>">
                            <?php if ($pagination['has_prev']): ?>
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $pagination['current_page'] - 1]))); ?>">
                                    <i class="zmdi zmdi-chevron-left"></i> Previous
                                </a>
                            <?php else: ?>
                                <span class="page-link"><i class="zmdi zmdi-chevron-left"></i> Previous</span>
                            <?php endif; ?>
                        </li>
                        
                        <!-- Page Numbers -->
                        <?php
                        $currentPage = $pagination['current_page'];
                        $totalPages = $pagination['total_pages'];
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                        
                        if ($startPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => 1]))); ?>">1</a>
                            </li>
                            <?php if ($startPage > 2): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?php echo $i === $currentPage ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $i]))); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $totalPages]))); ?>">
                                    <?php echo $totalPages; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Next Button -->
                        <li class="page-item <?php echo !$pagination['has_next'] ? 'disabled' : ''; ?>">
                            <?php if ($pagination['has_next']): ?>
                                <a class="page-link" href="<?php echo route_url('/activity-logs?' . http_build_query(array_merge($currentFilters, ['page' => $pagination['current_page'] + 1]))); ?>">
                                    Next <i class="zmdi zmdi-chevron-right"></i>
                                </a>
                            <?php else: ?>
                                <span class="page-link">Next <i class="zmdi zmdi-chevron-right"></i></span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
                
                <!-- Pagination Info -->
                <div class="text-center text-muted mt-2">
                    Showing <?php echo (($pagination['current_page'] - 1) * $pagination['per_page']) + 1; ?> 
                    to <?php echo min($pagination['current_page'] * $pagination['per_page'], $pagination['total_records']); ?> 
                    of <?php echo number_format($pagination['total_records']); ?> records
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

