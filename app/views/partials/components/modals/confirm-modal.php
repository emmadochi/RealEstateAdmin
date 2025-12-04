<?php
/**
 * Confirm Modal Component
 * 
 * Modal for confirmation dialogs (delete, approve, etc.)
 * 
 * Usage:
 * partial('components/modals/confirm-modal', [
 *     'id' => 'deleteModal',
 *     'title' => 'Confirm Delete',
 *     'message' => 'Are you sure you want to delete this item?',
 *     'confirmText' => 'Delete',
 *     'cancelText' => 'Cancel',
 *     'confirmClass' => 'btn-danger',
 *     'action' => '/delete',
 *     'method' => 'POST'
 * ]);
 */

$id = $id ?? 'confirmModal';
$title = $title ?? 'Confirm Action';
$message = $message ?? 'Are you sure you want to proceed?';
$confirmText = $confirmText ?? 'Confirm';
$cancelText = $cancelText ?? 'Cancel';
$confirmClass = $confirmClass ?? 'btn-primary';
$action = $action ?? '#';
$method = $method ?? 'POST';
$size = $size ?? ''; // '', 'modal-lg', 'modal-sm'
?>

<div class="modal fade" id="<?php echo htmlspecialchars($id); ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog <?php echo htmlspecialchars($size); ?>" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="<?php echo htmlspecialchars($id); ?>Label"><?php echo htmlspecialchars($title); ?></h4>
            </div>
            <div class="modal-body">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <div class="modal-footer">
                <?php if ($action !== '#'): ?>
                    <form method="<?php echo htmlspecialchars($method); ?>" action="<?php echo route_url($action); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <?php if ($method !== 'GET' && $method !== 'POST'): ?>
                            <input type="hidden" name="_method" value="<?php echo htmlspecialchars($method); ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn <?php echo htmlspecialchars($confirmClass); ?> btn-round waves-effect">
                            <?php echo htmlspecialchars($confirmText); ?>
                        </button>
                    </form>
                <?php else: ?>
                    <button type="button" class="btn <?php echo htmlspecialchars($confirmClass); ?> btn-round waves-effect" id="<?php echo htmlspecialchars($id); ?>Confirm">
                        <?php echo htmlspecialchars($confirmText); ?>
                    </button>
                <?php endif; ?>
                <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">
                    <?php echo htmlspecialchars($cancelText); ?>
                </button>
            </div>
        </div>
    </div>
</div>

