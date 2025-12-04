<?php
/**
 * Info Card Component
 * 
 * Standard card component with header, body, and optional footer
 * 
 * Usage:
 * partial('components/cards/info-card', [
 *     'title' => 'Card Title',
 *     'content' => 'Card content here',
 *     'footer' => 'Footer content',
 *     'headerActions' => '<button>Action</button>'
 * ]);
 */

$title = $title ?? null;
$content = $content ?? '';
$footer = $footer ?? null;
$headerActions = $headerActions ?? null;
$class = $class ?? '';
?>

<div class="card <?php echo htmlspecialchars($class); ?>">
    <?php if ($title || $headerActions): ?>
    <div class="header">
        <?php if ($title): ?>
            <h2><strong><?php echo htmlspecialchars($title); ?></strong></h2>
        <?php endif; ?>
        <?php if ($headerActions): ?>
            <ul class="header-dropdown">
                <?php echo $headerActions; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="body">
        <?php echo $content; ?>
    </div>
    <?php if ($footer): ?>
    <div class="footer">
        <?php echo $footer; ?>
    </div>
    <?php endif; ?>
</div>

