<?php
/**
 * Form Modal Component
 * 
 * Modal for displaying forms
 * 
 * Usage:
 * partial('components/modals/form-modal', [
 *     'id' => 'createModal',
 *     'title' => 'Create Item',
 *     'formContent' => '<input type="text" name="name">',
 *     'submitText' => 'Create',
 *     'action' => '/create',
 *     'method' => 'POST'
 * ]);
 */

$id = $id ?? 'formModal';
$title = $title ?? 'Form';
$formContent = $formContent ?? '';
$submitText = $submitText ?? 'Submit';
$cancelText = $cancelText ?? 'Cancel';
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
            <form method="<?php echo htmlspecialchars($method); ?>" action="<?php echo route_url($action); ?>">
                <?php echo csrf_field(); ?>
                <?php if ($method !== 'GET' && $method !== 'POST'): ?>
                    <input type="hidden" name="_method" value="<?php echo htmlspecialchars($method); ?>">
                <?php endif; ?>
                <div class="modal-body">
                    <?php echo $formContent; ?>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-round waves-effect">
                        <?php echo htmlspecialchars($submitText); ?>
                    </button>
                    <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">
                        <?php echo htmlspecialchars($cancelText); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

