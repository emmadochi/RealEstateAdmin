<?php
/**
 * Dashboard Widget Component
 * 
 * Reusable widget for displaying metrics on dashboards
 * 
 * Usage:
 * $this->partial('dashboard-widget', [
 *     'title' => 'Total Properties',
 *     'value' => 150,
 *     'icon' => 'building',
 *     'color' => 'primary',
 *     'link' => '/properties'
 * ]);
 */

$title = $title ?? 'Metric';
$value = $value ?? 0;
$icon = $icon ?? 'circle';
$color = $color ?? 'primary';
$link = $link ?? null;
$subtitle = $subtitle ?? null;
$trend = $trend ?? null; // 'up', 'down', or null
$trendValue = $trendValue ?? null;

$colorClasses = [
    'primary' => 'bg-primary',
    'success' => 'bg-success',
    'info' => 'bg-info',
    'warning' => 'bg-warning',
    'danger' => 'bg-danger',
    'secondary' => 'bg-secondary'
];

$bgClass = $colorClasses[$color] ?? 'bg-primary';
?>

<div class="col-md-6 col-lg-3 mb-4">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h6 class="text-muted text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <?php echo htmlspecialchars($title); ?>
                    </h6>
                    <h3 class="mb-0 fw-bold">
                        <?php echo is_numeric($value) ? number_format($value) : htmlspecialchars($value); ?>
                    </h3>
                    <?php if ($subtitle): ?>
                        <small class="text-muted"><?php echo htmlspecialchars($subtitle); ?></small>
                    <?php endif; ?>
                    <?php if ($trend && $trendValue): ?>
                        <div class="mt-2">
                            <small class="text-<?php echo $trend === 'up' ? 'success' : 'danger'; ?>">
                                <i class="bi bi-arrow-<?php echo $trend === 'up' ? 'up' : 'down'; ?>"></i>
                                <?php echo htmlspecialchars($trendValue); ?>%
                            </small>
                            <small class="text-muted ms-1">vs last month</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="<?php echo $bgClass; ?> text-white rounded-circle d-flex align-items-center justify-content-center" 
                     style="width: 60px; height: 60px;">
                    <i class="bi bi-<?php echo htmlspecialchars($icon); ?> fs-4"></i>
                </div>
            </div>
        </div>
        <?php if ($link): ?>
            <div class="card-footer bg-transparent border-top-0">
                <a href="<?php echo route_url($link); ?>" class="text-decoration-none small">
                    View details <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

