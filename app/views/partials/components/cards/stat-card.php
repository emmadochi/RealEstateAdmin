<?php
/**
 * Stat Card Component (Template Style)
 * 
 * Displays a statistic card with progress bar (matches template design)
 * 
 * Usage:
 * partial('components/cards/stat-card', [
 *     'title' => 'Total Properties',
 *     'value' => 150,
 *     'subtitle' => 'of 200',
 *     'progress' => 75,
 *     'color' => 'amber' // amber, blue, parpl, turquoise
 * ]);
 */

$title = $title ?? 'Metric';
$value = $value ?? 0;
$subtitle = $subtitle ?? null;
$progress = $progress ?? 0;
$color = $color ?? 'amber'; // amber, blue, parpl, turquoise

$colorClasses = [
    'amber' => 'l-amber',
    'blue' => 'l-blue',
    'parpl' => 'l-parpl',
    'turquoise' => 'l-turquoise',
    'green' => 'l-green',
    'red' => 'l-red',
    'orange' => 'l-orange'
];

$progressClass = $colorClasses[$color] ?? 'l-amber';
?>

<li class="col-lg-3 col-md-6 col-sm-12">
    <div class="body">
        <div class="row">
            <div class="col-7">
                <h5 class="m-t-0"><?php echo htmlspecialchars($title); ?></h5>
                <?php if ($subtitle): ?>
                    <p class="text-small"><?php echo htmlspecialchars($subtitle); ?></p>
                <?php endif; ?>
            </div>
            <div class="col-5 text-right">
                <h2 class=""><?php echo is_numeric($value) ? number_format($value) : htmlspecialchars($value); ?></h2>
                <?php if ($subtitle): ?>
                    <small class="info"><?php echo htmlspecialchars($subtitle); ?></small>
                <?php endif; ?>
            </div>
            <?php if ($progress !== null): ?>
            <div class="col-12">
                <div class="progress m-t-20">
                    <div class="progress-bar <?php echo $progressClass; ?>" 
                         role="progressbar" 
                         aria-valuenow="<?php echo $progress; ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="100" 
                         style="width: <?php echo $progress; ?>%;">
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</li>

