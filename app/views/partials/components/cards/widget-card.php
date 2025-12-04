<?php
/**
 * Widget Card Component (Template Style)
 * 
 * Dashboard widget card matching template design
 * Can be used as alternative to dashboard-widget.php
 * 
 * Usage:
 * partial('components/cards/widget-card', [
 *     'title' => 'Total Properties',
 *     'value' => 150,
 *     'icon' => 'zmdi-city-alt',
 *     'color' => 'blue', // blue, green, orange, red
 *     'link' => '/properties',
 *     'subtitle' => 'Active listings'
 * ]);
 */

$title = $title ?? 'Metric';
$value = $value ?? 0;
$icon = $icon ?? 'zmdi-info';
$color = $color ?? 'blue';
$link = $link ?? null;
$subtitle = $subtitle ?? null;

$colorClasses = [
    'blue' => 'col-blue',
    'green' => 'col-green',
    'orange' => 'col-orange',
    'red' => 'col-red',
    'amber' => 'col-amber',
    'purple' => 'col-purple',
    'cyan' => 'col-cyan'
];

$iconClass = $colorClasses[$color] ?? 'col-blue';
?>

<div class="col-lg-3 col-md-6 col-sm-12">
    <div class="card info-box-2">
        <div class="body">
            <div class="icon col-12">
                <i class="zmdi <?php echo htmlspecialchars($icon); ?> <?php echo $iconClass; ?>" style="font-size: 48px;"></i>
            </div>
            <div class="content col-12">
                <div class="text"><?php echo htmlspecialchars($title); ?></div>
                <div class="number"><?php echo is_numeric($value) ? number_format($value) : htmlspecialchars($value); ?></div>
                <?php if ($subtitle): ?>
                    <small class="text-muted"><?php echo htmlspecialchars($subtitle); ?></small>
                <?php endif; ?>
            </div>
            <?php if ($link): ?>
                <div class="footer">
                    <a href="<?php echo route_url($link); ?>" class="text-decoration-none">
                        View details <i class="zmdi zmdi-arrow-right"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

