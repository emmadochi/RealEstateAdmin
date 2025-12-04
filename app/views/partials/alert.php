<?php
/**
 * Alert Component
 * 
 * Reusable alert component
 * 
 * Usage:
 * $this->partial('alert', [
 *     'type' => 'success',
 *     'message' => 'Operation completed successfully!',
 *     'dismissible' => true
 * ]);
 */

$type = $type ?? 'info';
$message = $message ?? '';
$dismissible = $dismissible ?? true;
$icon = $icon ?? null;

$alertClasses = [
    'success' => 'alert-success',
    'error' => 'alert-danger',
    'danger' => 'alert-danger',
    'warning' => 'alert-warning',
    'info' => 'alert-info'
];

$alertIcons = [
    'success' => 'check-circle',
    'error' => 'exclamation-circle',
    'danger' => 'exclamation-circle',
    'warning' => 'exclamation-triangle',
    'info' => 'info-circle'
];

$alertClass = $alertClasses[$type] ?? 'alert-info';
$alertIcon = $icon ?? $alertIcons[$type] ?? 'info-circle';
?>

<div class="alert <?php echo $alertClass; ?> <?php echo $dismissible ? 'alert-dismissible fade show' : ''; ?>" role="alert">
    <i class="bi bi-<?php echo $alertIcon; ?>"></i>
    <?php echo htmlspecialchars($message); ?>
    <?php if ($dismissible): ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    <?php endif; ?>
</div>

