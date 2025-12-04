<?php
/**
 * Modal Component
 * 
 * Reusable modal component
 * 
 * Usage:
 * $this->partial('modal', [
 *     'id' => 'delete-modal',
 *     'title' => 'Confirm Delete',
 *     'body' => 'Are you sure you want to delete this item?',
 *     'footer' => '<button>Delete</button>'
 * ]);
 */

$modalId = $id ?? 'modal';
$title = $title ?? 'Modal Title';
$body = $body ?? '';
$footer = $footer ?? '';
$size = $size ?? ''; // 'modal-sm', 'modal-lg', 'modal-xl'
?>

<div class="modal fade" id="<?php echo htmlspecialchars($modalId); ?>" tabindex="-1">
    <div class="modal-dialog <?php echo $size; ?>">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo htmlspecialchars($title); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php echo $body; ?>
            </div>
            <?php if (!empty($footer)): ?>
                <div class="modal-footer">
                    <?php echo $footer; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

