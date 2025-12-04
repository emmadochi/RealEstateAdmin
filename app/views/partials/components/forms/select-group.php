<?php
/**
 * Select Group Component
 *
 * Reusable select dropdown with icon addon support.
 *
 * Usage:
 * partial('components/forms/select-group', [
 *     'name' => 'status',
 *     'label' => 'Status',
 *     'options' => [
 *         '' => '-- Please select --',
 *         'active' => 'Active',
 *         'inactive' => 'Inactive'
 *     ],
 *     'value' => $status ?? '',
 *     'icon' => 'flag',
 *     'required' => true,
 *     'showTick' => true, // Use bootstrap-select
 *     'class' => 'form-control show-tick'
 * ]);
 */

$name = $name ?? 'select';
$label = $label ?? '';
$options = $options ?? [];
$value = $value ?? '';
$icon = $icon ?? null;
$required = $required ?? false;
$disabled = $disabled ?? false;
$showTick = $showTick ?? false;
$class = $class ?? 'form-control';
$id = $id ?? $name;
$helpText = $helpText ?? null;
$error = $error ?? null;
$attributes = $attributes ?? [];

// Build select class
$selectClass = $class;
if ($showTick) {
    $selectClass .= ' show-tick';
}

// Build form group classes
$formGroupClass = 'form-group';
if ($error) {
    $formGroupClass .= ' has-danger';
}

// Build attributes string
$attrString = '';
foreach ($attributes as $key => $val) {
    $attrString .= ' ' . htmlspecialchars($key) . '="' . htmlspecialchars($val) . '"';
}
if ($required) {
    $attrString .= ' required';
}
if ($disabled) {
    $attrString .= ' disabled';
}
?>

<div class="<?php echo htmlspecialchars($formGroupClass); ?>">
    <?php if ($label): ?>
        <label for="<?php echo htmlspecialchars($id); ?>"><?php echo htmlspecialchars($label); ?><?php if ($required): ?><span class="text-danger">*</span><?php endif; ?></label>
    <?php endif; ?>
    
    <?php if ($icon): ?>
        <div class="input-group">
            <span class="input-group-addon">
                <i class="zmdi zmdi-<?php echo htmlspecialchars($icon); ?>"></i>
            </span>
            <select 
                class="<?php echo htmlspecialchars($selectClass); ?>" 
                id="<?php echo htmlspecialchars($id); ?>"
                name="<?php echo htmlspecialchars($name); ?>"
                style="position: relative; z-index: 1;"
                <?php echo $attrString; ?>
            >
                <?php foreach ($options as $optValue => $optLabel): ?>
                    <option value="<?php echo htmlspecialchars($optValue); ?>" 
                        <?php echo ($value == $optValue) ? 'selected' : ''; ?>
                        <?php echo ($required && $optValue === '' && $value !== '') ? 'disabled' : ''; ?>>
                        <?php echo htmlspecialchars($optLabel); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php else: ?>
        <select 
            class="<?php echo htmlspecialchars($selectClass); ?>" 
            id="<?php echo htmlspecialchars($id); ?>"
            name="<?php echo htmlspecialchars($name); ?>"
            <?php echo $attrString; ?>
        >
            <?php foreach ($options as $optValue => $optLabel): ?>
                <option value="<?php echo htmlspecialchars($optValue); ?>" 
                    <?php echo ($value == $optValue) ? 'selected' : ''; ?>
                    <?php echo ($required && $optValue === '' && $value !== '') ? 'disabled' : ''; ?>>
                    <?php echo htmlspecialchars($optLabel); ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="form-control-feedback text-danger">
            <i class="zmdi zmdi-alert-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($helpText && !$error): ?>
        <div class="help-info"><?php echo htmlspecialchars($helpText); ?></div>
    <?php endif; ?>
</div>

