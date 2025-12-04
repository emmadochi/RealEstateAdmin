<?php
/**
 * Textarea Field Component
 *
 * Reusable textarea field with label, help text, and validation states.
 *
 * Usage:
 * partial('components/forms/textarea-field', [
 *     'label' => 'Description',
 *     'name' => 'description',
 *     'value' => $description ?? '',
 *     'placeholder' => 'Enter description',
 *     'rows' => 5,
 *     'required' => true,
 *     'error' => $errors['description'] ?? null,
 *     'helpText' => 'Max 500 characters',
 *     'resize' => false // no-resize class
 * ]);
 */

$label = $label ?? '';
$name = $name ?? 'textarea';
$value = $value ?? '';
$placeholder = $placeholder ?? '';
$rows = $rows ?? 4;
$required = $required ?? false;
$error = $error ?? null;
$success = $success ?? false;
$helpText = $helpText ?? null;
$resize = $resize ?? false;
$id = $id ?? $name;
$class = $class ?? '';
$attributes = $attributes ?? [];

// Build form group classes
$formGroupClass = 'form-group';
if ($class) {
    $formGroupClass .= ' ' . $class;
}
if ($error) {
    $formGroupClass .= ' has-danger';
} elseif ($success) {
    $formGroupClass .= ' has-success';
}

// Build textarea classes
$textareaClass = 'form-control';
if (!$resize) {
    $textareaClass .= ' no-resize';
}
if ($error) {
    $textareaClass .= ' form-control-danger';
} elseif ($success) {
    $textareaClass .= ' form-control-success';
}

// Build attributes string
$attrString = '';
foreach ($attributes as $key => $val) {
    $attrString .= ' ' . htmlspecialchars($key) . '="' . htmlspecialchars($val) . '"';
}
if ($required) {
    $attrString .= ' required';
}
?>

<div class="<?php echo htmlspecialchars($formGroupClass); ?>">
    <?php if ($label && $class !== 'form-float'): ?>
        <label for="<?php echo htmlspecialchars($id); ?>"><?php echo htmlspecialchars($label); ?><?php if ($required): ?><span class="text-danger">*</span><?php endif; ?></label>
    <?php endif; ?>
    
    <div class="form-line">
        <textarea 
            class="<?php echo htmlspecialchars($textareaClass); ?>" 
            id="<?php echo htmlspecialchars($id); ?>"
            name="<?php echo htmlspecialchars($name); ?>" 
            rows="<?php echo (int)$rows; ?>"
            placeholder="<?php echo htmlspecialchars($placeholder ?: $label); ?>"
            <?php echo $attrString; ?>
        ><?php echo htmlspecialchars($value); ?></textarea>
    </div>
    
    <?php if ($error): ?>
        <div class="form-control-feedback text-danger">
            <i class="zmdi zmdi-alert-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($helpText && !$error): ?>
        <div class="help-info"><?php echo htmlspecialchars($helpText); ?></div>
    <?php endif; ?>
</div>

