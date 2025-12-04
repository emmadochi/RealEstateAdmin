<?php
/**
 * Input Group Component
 *
 * Reusable input group with icon addon support.
 *
 * Usage:
 * partial('components/forms/input-group', [
 *     'name' => 'username',
 *     'type' => 'text',
 *     'placeholder' => 'Username',
 *     'value' => $value ?? '',
 *     'icon' => 'account', // Material Design Icon (zmdi-account)
 *     'iconPosition' => 'left', // 'left' or 'right'
 *     'required' => true,
 *     'disabled' => false,
 *     'class' => 'form-control',
 *     'attributes' => ['data-toggle' => 'tooltip']
 * ]);
 */

$name = $name ?? 'input';
$type = $type ?? 'text';
$placeholder = $placeholder ?? '';
$value = $value ?? '';
$icon = $icon ?? null;
$iconPosition = $iconPosition ?? 'left';
$required = $required ?? false;
$disabled = $disabled ?? false;
$class = $class ?? 'form-control';
$attributes = $attributes ?? [];
$id = $id ?? $name;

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

<div class="input-group">
    <?php if ($icon && $iconPosition === 'left'): ?>
        <span class="input-group-addon">
            <i class="zmdi zmdi-<?php echo htmlspecialchars($icon); ?>"></i>
        </span>
    <?php endif; ?>
    <input 
        type="<?php echo htmlspecialchars($type); ?>" 
        class="<?php echo htmlspecialchars($class); ?>" 
        id="<?php echo htmlspecialchars($id); ?>"
        name="<?php echo htmlspecialchars($name); ?>" 
        placeholder="<?php echo htmlspecialchars($placeholder); ?>" 
        value="<?php echo htmlspecialchars($value); ?>"
        <?php echo $attrString; ?>
    >
    <?php if ($icon && $iconPosition === 'right'): ?>
        <span class="input-group-addon">
            <i class="zmdi zmdi-<?php echo htmlspecialchars($icon); ?>"></i>
        </span>
    <?php endif; ?>
</div>

