<?php
$pageTitle = 'Notifications';
$pageSubtitle = 'View all your activity notifications';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Notifications</h2>
        <p class="text-muted">View all your activity notifications</p>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">All Notifications</h5>
            </div>
            <div class="card-body">
                <?php if (empty($notifications)): ?>
                    <div class="text-center p-5">
                        <i class="zmdi zmdi-notifications-off zmdi-hc-5x col-blue m-b-20"></i>
                        <p class="text-muted">No notifications found.</p>
                        <p class="text-muted">Your activity notifications will appear here.</p>
                    </div>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($notifications as $notification): ?>
                            <?php
                            // Determine icon and color based on action type
                            $iconClass = 'zmdi-info';
                            $bgClass = 'bg-info';
                            
                            switch ($notification['action']) {
                                case 'create':
                                    $iconClass = 'zmdi-plus-circle';
                                    $bgClass = 'bg-success';
                                    break;
                                case 'update':
                                    $iconClass = 'zmdi-edit';
                                    $bgClass = 'bg-primary';
                                    break;
                                case 'delete':
                                    $iconClass = 'zmdi-delete';
                                    $bgClass = 'bg-danger';
                                    break;
                                case 'login':
                                    $iconClass = 'zmdi-sign-in';
                                    $bgClass = 'bg-info';
                                    break;
                                case 'logout':
                                    $iconClass = 'zmdi-sign-out';
                                    $bgClass = 'bg-secondary';
                                    break;
                                case 'approve':
                                    $iconClass = 'zmdi-check-circle';
                                    $bgClass = 'bg-success';
                                    break;
                                case 'reject':
                                    $iconClass = 'zmdi-close-circle';
                                    $bgClass = 'bg-danger';
                                    break;
                                case 'upload':
                                    $iconClass = 'zmdi-cloud-upload';
                                    $bgClass = 'bg-info';
                                    break;
                                default:
                                    $iconClass = 'zmdi-info';
                                    $bgClass = 'bg-info';
                            }
                            ?>
                            <li class="mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-start">
                                    <div class="icon-circle <?php echo $bgClass; ?> me-3" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="zmdi <?php echo $iconClass; ?> text-white"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <?php if (!empty($notification['description'])): ?>
                                                        <?php echo htmlspecialchars($notification['description']); ?>
                                                    <?php else: ?>
                                                        <?php echo htmlspecialchars(ucfirst($notification['action'])); ?> 
                                                        <?php if ($notification['model_type']): ?>
                                                            <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $notification['model_type']))); ?>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="zmdi zmdi-time"></i> 
                                                    <?php echo htmlspecialchars($notification['time_ago']); ?>
                                                    <?php if ($notification['created_at']): ?>
                                                        <span class="ms-2">• <?php echo date('M d, Y h:i A', strtotime($notification['created_at'])); ?></span>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <span class="badge badge-<?php echo str_replace('bg-', '', $bgClass); ?>">
                                                <?php echo htmlspecialchars(ucfirst($notification['action'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.icon-circle {
    min-width: 40px;
    min-height: 40px;
}
</style>

