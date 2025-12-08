<?php
/**
 * Reusable Filter Panel Component
 * 
 * Usage:
 *   include this partial with:
 *   $filterConfig = [
 *     'module' => 'properties', // Module name for presets
 *     'fields' => [
 *       'search' => ['type' => 'text', 'placeholder' => 'Search...', 'label' => 'Search'],
 *       'status' => ['type' => 'select', 'options' => [...], 'label' => 'Status'],
 *       'date_from' => ['type' => 'date', 'label' => 'Date From'],
 *       'date_to' => ['type' => 'date', 'label' => 'Date To'],
 *     ],
 *     'currentFilters' => [...], // Current filter values
 *     'presets' => [...], // Saved presets
 *   ];
 */

$module = $filterConfig['module'] ?? '';
$fields = $filterConfig['fields'] ?? [];
$currentFilters = $filterConfig['currentFilters'] ?? [];
$presets = $filterConfig['presets'] ?? [];
$showAdvanced = $filterConfig['showAdvanced'] ?? false;
$filterId = 'filter-panel-' . ($module ?: 'default');
?>

<div class="card mb-3" id="<?php echo htmlspecialchars($filterId); ?>">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-funnel"></i> Filters
        </h5>
        <div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#<?php echo $filterId; ?>-body">
                <i class="bi bi-chevron-down"></i> Toggle
            </button>
        </div>
    </div>
    <div class="collapse <?php echo $showAdvanced ? 'show' : ''; ?>" id="<?php echo $filterId; ?>-body">
        <div class="card-body">
            <form method="GET" action="" class="filter-form" data-module="<?php echo htmlspecialchars($module); ?>">
                <div class="row g-3">
                    <?php foreach ($fields as $fieldName => $fieldConfig): ?>
                        <?php
                        $fieldType = $fieldConfig['type'] ?? 'text';
                        $fieldLabel = $fieldConfig['label'] ?? ucfirst(str_replace('_', ' ', $fieldName));
                        $fieldPlaceholder = $fieldConfig['placeholder'] ?? '';
                        $fieldOptions = $fieldConfig['options'] ?? [];
                        $fieldValue = $currentFilters[$fieldName] ?? '';
                        $colClass = $fieldConfig['col'] ?? 'col-md-3';
                        $required = $fieldConfig['required'] ?? false;
                        ?>
                        
                        <div class="<?php echo $colClass; ?>">
                            <label for="filter_<?php echo htmlspecialchars($fieldName); ?>" class="form-label">
                                <?php echo htmlspecialchars($fieldLabel); ?>
                                <?php if ($required): ?>
                                    <span class="text-danger">*</span>
                                <?php endif; ?>
                            </label>
                            
                            <?php if ($fieldType === 'text' || $fieldType === 'email' || $fieldType === 'number'): ?>
                                <input 
                                    type="<?php echo $fieldType; ?>" 
                                    class="form-control" 
                                    id="filter_<?php echo htmlspecialchars($fieldName); ?>"
                                    name="<?php echo htmlspecialchars($fieldName); ?>"
                                    value="<?php echo htmlspecialchars($fieldValue); ?>"
                                    placeholder="<?php echo htmlspecialchars($fieldPlaceholder); ?>"
                                    <?php echo $required ? 'required' : ''; ?>
                                >
                            
                            <?php elseif ($fieldType === 'date'): ?>
                                <input 
                                    type="date" 
                                    class="form-control" 
                                    id="filter_<?php echo htmlspecialchars($fieldName); ?>"
                                    name="<?php echo htmlspecialchars($fieldName); ?>"
                                    value="<?php echo htmlspecialchars($fieldValue); ?>"
                                    <?php echo $required ? 'required' : ''; ?>
                                >
                            
                            <?php elseif ($fieldType === 'select'): ?>
                                <select 
                                    class="form-select" 
                                    id="filter_<?php echo htmlspecialchars($fieldName); ?>"
                                    name="<?php echo htmlspecialchars($fieldName); ?>"
                                    <?php echo $required ? 'required' : ''; ?>
                                >
                                    <option value="">All</option>
                                    <?php foreach ($fieldOptions as $optValue => $optLabel): ?>
                                        <option value="<?php echo htmlspecialchars($optValue); ?>" 
                                                <?php echo $fieldValue == $optValue ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($optLabel); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            
                            <?php elseif ($fieldType === 'multiselect'): ?>
                                <select 
                                    class="form-select" 
                                    id="filter_<?php echo htmlspecialchars($fieldName); ?>"
                                    name="<?php echo htmlspecialchars($fieldName); ?>[]"
                                    multiple
                                    <?php echo $required ? 'required' : ''; ?>
                                >
                                    <?php foreach ($fieldOptions as $optValue => $optLabel): ?>
                                        <option value="<?php echo htmlspecialchars($optValue); ?>" 
                                                <?php echo in_array($optValue, (array)$fieldValue) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($optLabel); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            
                            <?php elseif ($fieldType === 'range'): ?>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input 
                                            type="number" 
                                            class="form-control" 
                                            id="filter_<?php echo htmlspecialchars($fieldName); ?>_min"
                                            name="<?php echo htmlspecialchars($fieldName); ?>_min"
                                            value="<?php echo htmlspecialchars($currentFilters[$fieldName . '_min'] ?? ''); ?>"
                                            placeholder="Min"
                                        >
                                    </div>
                                    <div class="col-6">
                                        <input 
                                            type="number" 
                                            class="form-control" 
                                            id="filter_<?php echo htmlspecialchars($fieldName); ?>_max"
                                            name="<?php echo htmlspecialchars($fieldName); ?>_max"
                                            value="<?php echo htmlspecialchars($currentFilters[$fieldName . '_max'] ?? ''); ?>"
                                            placeholder="Max"
                                        >
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Apply Filters
                                </button>
                                <a href="<?php echo $_SERVER['PHP_SELF'] ?? ''; ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Clear
                                </a>
                            </div>
                            
                            <?php if (!empty($module) && !empty($presets)): ?>
                                <div class="d-flex align-items-center gap-2">
                                    <label class="mb-0">Presets:</label>
                                    <select class="form-select form-select-sm" style="width: auto;" id="preset-select-<?php echo $filterId; ?>">
                                        <option value="">Select preset...</option>
                                        <?php foreach ($presets as $preset): ?>
                                            <option value="<?php echo $preset['id']; ?>" data-filters='<?php echo htmlspecialchars(json_encode(json_decode($preset['filters'], true))); ?>'>
                                                <?php echo htmlspecialchars($preset['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#save-preset-modal-<?php echo $filterId; ?>">
                                        <i class="bi bi-bookmark"></i> Save
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (!empty($module)): ?>
<!-- Save Preset Modal -->
<div class="modal fade" id="save-preset-modal-<?php echo $filterId; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Save Filter Preset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="save-preset-form-<?php echo $filterId; ?>">
                    <input type="hidden" name="module" value="<?php echo htmlspecialchars($module); ?>">
                    <div class="mb-3">
                        <label for="preset-name-<?php echo $filterId; ?>" class="form-label">Preset Name</label>
                        <input type="text" class="form-control" id="preset-name-<?php echo $filterId; ?>" name="name" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveFilterPreset('<?php echo $filterId; ?>')">Save Preset</button>
            </div>
        </div>
    </div>
</div>

<?php
// Get base URL for API calls
$config = require __DIR__ . '/../../config/config.php';
$baseUrl = rtrim($config['base_url'] ?? '', '/');
?>
<script>
(function() {
    const filterId = '<?php echo $filterId; ?>';
    const module = '<?php echo htmlspecialchars($module); ?>';
    const baseUrl = '<?php echo htmlspecialchars($baseUrl); ?>';
    
    // Load preset
    const presetSelect = document.getElementById('preset-select-' + filterId);
    if (presetSelect) {
        presetSelect.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            if (option.value) {
                const filters = JSON.parse(option.dataset.filters || '{}');
                const form = document.querySelector('#' + filterId + ' .filter-form');
                
                // Populate form fields
                Object.keys(filters).forEach(key => {
                    const input = form.querySelector('[name="' + key + '"]');
                    if (input) {
                        if (input.type === 'checkbox') {
                            input.checked = filters[key];
                        } else {
                            input.value = filters[key];
                        }
                    }
                });
                
                // Submit form
                form.submit();
            }
        });
    }
    
    // Save preset handler (will be called by global function)
    window.saveFilterPreset = function(id) {
        if (id !== filterId) return;
        
        const form = document.querySelector('#' + filterId + ' .filter-form');
        const presetForm = document.getElementById('save-preset-form-' + filterId);
        const nameInput = document.getElementById('preset-name-' + filterId);
        
        if (!nameInput || !nameInput.value.trim()) {
            alert('Please enter a preset name');
            return;
        }
        
        // Collect current filter values
        const filters = {};
        const formData = new FormData(form);
        for (const [key, value] of formData.entries()) {
            if (value) {
                filters[key] = value;
            }
        }
        
        // Submit to save preset
        fetch(baseUrl + '/api/filter-presets/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                module: module,
                name: nameInput.value.trim(),
                filters: filters
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Preset saved successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to save preset'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error saving preset');
        });
    };
})();
</script>
<?php endif; ?>

