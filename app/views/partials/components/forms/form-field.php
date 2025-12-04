<?php
/**
 * Form Field Component
 *
 * Reusable form field with label, input, help text, and validation states.
 *
 * Usage:
 * partial('components/forms/form-field', [
 *     'label' => 'Email Address',
 *     'name' => 'email',
 *     'type' => 'email',
 *     'value' => $email ?? '',
 *     'placeholder' => 'Enter your email',
 *     'helpText' => 'We\'ll never share your email',
 *     'required' => true,
 *     'error' => $errors['email'] ?? null,
 *     'success' => false,
 *     'icon' => 'email',
 *     'class' => 'form-float' // or empty for normal
 * ]);
 */

$label = $label ?? '';
$name = $name ?? 'field';
$type = $type ?? 'text';
$value = $value ?? '';
$placeholder = $placeholder ?? '';
$helpText = $helpText ?? null;
$required = $required ?? false;
$error = $error ?? null;
$success = $success ?? false;
$icon = $icon ?? null;
$class = $class ?? '';
$id = $id ?? $name;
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

// Build input classes
$inputClass = 'form-control';
if ($error) {
    $inputClass .= ' form-control-danger';
} elseif ($success) {
    $inputClass .= ' form-control-success';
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
    
    <?php if ($icon): ?>
        <div class="input-group">
            <span class="input-group-addon">
                <i class="zmdi zmdi-<?php echo htmlspecialchars($icon); ?>"></i>
            </span>
            <input 
                type="<?php echo htmlspecialchars($type); ?>" 
                class="<?php echo htmlspecialchars($inputClass); ?>" 
                id="<?php echo htmlspecialchars($id); ?>"
                name="<?php echo htmlspecialchars($name); ?>" 
                placeholder="<?php echo htmlspecialchars($placeholder ?: $label); ?>" 
                value="<?php echo htmlspecialchars($value); ?>"
                <?php echo $attrString; ?>
            >
        </div>
    <?php else: ?>
        <input 
            type="<?php echo htmlspecialchars($type); ?>" 
            class="<?php echo htmlspecialchars($inputClass); ?>" 
            id="<?php echo htmlspecialchars($id); ?>"
            name="<?php echo htmlspecialchars($name); ?>" 
            placeholder="<?php echo htmlspecialchars($placeholder ?: $label); ?>" 
            value="<?php echo htmlspecialchars($value); ?>"
            <?php echo $attrString; ?>
        >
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

