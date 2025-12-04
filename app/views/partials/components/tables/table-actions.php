<?php
/**
 * Table Actions Component
 *
 * Reusable component for action buttons in table rows.
 *
 * Usage:
 * partial('components/tables/table-actions', [
 *     'viewUrl' => '/properties/' . $property['id'],
 *     'editUrl' => '/properties/' . $property['id'] . '/edit',
 *     'deleteUrl' => '/properties/' . $property['id'],
 *     'deleteConfirm' => 'Are you sure you want to delete this property?',
 *     'showView' => true,
 *     'showEdit' => true,
 *     'showDelete' => true,
 *     'customActions' => [
 *         ['url' => '/properties/' . $property['id'] . '/duplicate', 'icon' => 'copy', 'title' => 'Duplicate']
 *     ]
 * ]);
 */

$viewUrl = $viewUrl ?? null;
$editUrl = $editUrl ?? null;
$deleteUrl = $deleteUrl ?? null;
$deleteConfirm = $deleteConfirm ?? 'Are you sure you want to delete this item?';
$showView = $showView ?? true;
$showEdit = $showEdit ?? true;
$showDelete = $showDelete ?? true;
$customActions = $customActions ?? [];
$size = $size ?? 'sm'; // 'sm', 'md', 'lg'
$class = $class ?? '';
?>

<div class="table-actions <?php echo htmlspecialchars($class); ?>">
    <?php if ($viewUrl && $showView): ?>
        <a href="<?php echo route_url($viewUrl); ?>" class="btn btn-info btn-<?php echo htmlspecialchars($size); ?>" title="View" data-toggle="tooltip">
            <i class="zmdi zmdi-eye"></i>
        </a>
    <?php endif; ?>
    
    <?php if ($editUrl && $showEdit): ?>
        <a href="<?php echo route_url($editUrl); ?>" class="btn btn-primary btn-<?php echo htmlspecialchars($size); ?>" title="Edit" data-toggle="tooltip">
            <i class="zmdi zmdi-edit"></i>
        </a>
    <?php endif; ?>
    
    <?php foreach ($customActions as $action): ?>
        <a href="<?php echo route_url($action['url']); ?>" 
           class="btn btn-<?php echo htmlspecialchars($action['type'] ?? 'default'); ?> btn-<?php echo htmlspecialchars($size); ?>" 
           title="<?php echo htmlspecialchars($action['title'] ?? ''); ?>" 
           data-toggle="tooltip"
           <?php if (isset($action['confirm'])): ?>
           onclick="return confirm('<?php echo htmlspecialchars($action['confirm']); ?>');"
           <?php endif; ?>
        >
            <i class="zmdi zmdi-<?php echo htmlspecialchars($action['icon'] ?? 'more'); ?>"></i>
        </a>
    <?php endforeach; ?>
    
    <?php if ($deleteUrl && $showDelete): ?>
        <form method="POST" action="<?php echo route_url($deleteUrl); ?>" style="display: inline-block;" onsubmit="return confirm('<?php echo htmlspecialchars($deleteConfirm); ?>');">
            <input type="hidden" name="_method" value="DELETE">
            <?php // Use global csrf_field() helper to generate token input ?>
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-danger btn-<?php echo htmlspecialchars($size); ?>" title="Delete" data-toggle="tooltip">
                <i class="zmdi zmdi-delete"></i>
            </button>
        </form>
    <?php endif; ?>
</div>

