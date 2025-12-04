<?php
/**
 * Timeline Component
 * 
 * Timeline for displaying activities, notes, or events
 * 
 * Usage:
 * partial('components/timeline', [
 *     'items' => [
 *         ['icon' => 'zmdi-account', 'iconBg' => 'bg-blue', 'title' => 'Event 1', 'description' => 'Description', 'time' => '2 hours ago'],
 *         ['icon' => 'zmdi-file-text', 'iconBg' => 'bg-red', 'title' => 'Event 2', 'description' => 'Description', 'time' => '1 day ago'],
 *     ]
 * ]);
 */

$items = $items ?? [];
$class = $class ?? '';
?>

<ul class="list-unstyled activity <?php echo htmlspecialchars($class); ?>">
    <?php foreach ($items as $item): ?>
        <li>
            <a href="<?php echo $item['link'] ?? 'javascript:void(0);'; ?>">
                <i class="zmdi <?php echo htmlspecialchars($item['icon'] ?? 'zmdi-info'); ?> <?php echo htmlspecialchars($item['iconBg'] ?? 'bg-blue'); ?>"></i>                    
                <div class="info">
                    <h4><?php echo htmlspecialchars($item['title'] ?? 'Event'); ?></h4>
                    <?php if (isset($item['description'])): ?>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <?php endif; ?>
                    <?php if (isset($item['time'])): ?>
                        <small><?php echo htmlspecialchars($item['time']); ?></small>
                    <?php endif; ?>
                </div>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

