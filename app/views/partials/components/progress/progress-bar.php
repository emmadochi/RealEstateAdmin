<?php
/**
 * Progress Bar Component
 * 
 * Progress bar with optional label and value
 * 
 * Usage:
 * partial('components/progress/progress-bar', [
 *     'value' => 75,
 *     'label' => 'Progress',
 *     'color' => 'primary', // primary, success, warning, danger, info
 *     'showValue' => true,
 *     'height' => null // optional custom height
 * ]);
 */

$value = $value ?? 0;
$label = $label ?? null;
$color = $color ?? 'primary'; // primary, success, warning, danger, info, amber, blue, parpl, turquoise
$showValue = $showValue ?? true;
$height = $height ?? null;
$class = $class ?? '';

$colorClasses = [
    'primary' => 'progress-primary',
    'success' => 'progress-success',
    'warning' => 'progress-warning',
    'danger' => 'progress-danger',
    'info' => 'progress-info',
    'amber' => 'l-amber',
    'blue' => 'l-blue',
    'parpl' => 'l-parpl',
    'turquoise' => 'l-turquoise',
];

$progressClass = $colorClasses[$color] ?? 'progress-primary';
$value = max(0, min(100, (int) $value)); // Clamp between 0-100
?>

<?php if ($label): ?>
<div class="progress-container <?php echo $progressClass; ?> <?php echo htmlspecialchars($class); ?>">
    <span class="progress-badge"><?php echo htmlspecialchars($label); ?></span>
<?php endif; ?>
    <div class="progress" <?php echo $height ? 'style="height: ' . htmlspecialchars($height) . ';"' : ''; ?>>
        <div class="progress-bar progress-bar-warning <?php echo $progressClass; ?>" 
             role="progressbar" 
             aria-valuenow="<?php echo $value; ?>" 
             aria-valuemin="0" 
             aria-valuemax="100" 
             style="width: <?php echo $value; ?>%;">
            <?php if ($showValue): ?>
                <span class="progress-value"><?php echo $value; ?>%</span>
            <?php endif; ?>
        </div>
    </div>
<?php if ($label): ?>
</div>
<?php endif; ?>

