<?php
/**
 * Tabs Component
 * 
 * Tabbed interface component
 * 
 * Usage:
 * partial('components/tabs', [
 *     'id' => 'myTabs',
 *     'tabs' => [
 *         ['id' => 'tab1', 'title' => 'Tab 1', 'icon' => 'zmdi-home', 'content' => 'Content 1', 'active' => true],
 *         ['id' => 'tab2', 'title' => 'Tab 2', 'icon' => 'zmdi-account', 'content' => 'Content 2'],
 *     ]
 * ]);
 */

$id = $id ?? 'tabs';
$tabs = $tabs ?? [];
$iconOnly = $iconOnly ?? false;
?>

<!-- Nav tabs -->
<ul class="nav nav-tabs">
    <?php foreach ($tabs as $index => $tab): ?>
        <?php
        $tabId = $tab['id'] ?? 'tab' . ($index + 1);
        $title = $tab['title'] ?? 'Tab ' . ($index + 1);
        $icon = $tab['icon'] ?? null;
        $active = $tab['active'] ?? ($index === 0);
        ?>
        <li class="nav-item">
            <a class="nav-link <?php echo $active ? 'active' : ''; ?>" 
               data-toggle="tab" 
               href="#<?php echo htmlspecialchars($tabId); ?>">
                <?php if ($icon): ?>
                    <i class="zmdi <?php echo htmlspecialchars($icon); ?>"></i>
                <?php endif; ?>
                <?php if (!$iconOnly): ?>
                    <?php echo htmlspecialchars($title); ?>
                <?php endif; ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<!-- Tab panes -->
<div class="tab-content">
    <?php foreach ($tabs as $index => $tab): ?>
        <?php
        $tabId = $tab['id'] ?? 'tab' . ($index + 1);
        $content = $tab['content'] ?? '';
        $active = $tab['active'] ?? ($index === 0);
        ?>
        <div role="tabpanel" 
             class="tab-pane <?php echo $active ? 'in active' : ''; ?>" 
             id="<?php echo htmlspecialchars($tabId); ?>">
            <?php echo $content; ?>
        </div>
    <?php endforeach; ?>
</div>

