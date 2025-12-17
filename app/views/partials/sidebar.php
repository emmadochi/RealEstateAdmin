<?php
$session = \App\Core\SessionManager::getInstance();
$user = $session->get('user');
$userRole = $session->get('user_role');

// Normalize role string to avoid case/space mismatches (e.g. "Admin", "company admin")
$normalizedRole = '';
if (!empty($userRole)) {
    $normalizedRole = strtolower(trim($userRole));
    // Map common human-readable variants back to internal role keys
    $aliases = [
        'admin' => ROLE_ADMIN,
        'administrator' => ROLE_ADMIN,
        'company admin' => ROLE_ADMIN,
        'company_admin' => ROLE_ADMIN,
        'head marketer' => ROLE_HEAD_MARKETER,
        'head_marketer' => ROLE_HEAD_MARKETER,
        'head of marketing' => ROLE_HEAD_MARKETER,
        'head media' => ROLE_HEAD_MEDIA,
        'head_media' => ROLE_HEAD_MEDIA,
        'head of media' => ROLE_HEAD_MEDIA,
        'head accounting' => ROLE_HEAD_ACCOUNTING,
        'head_accounting' => ROLE_HEAD_ACCOUNTING,
        'head of accounting' => ROLE_HEAD_ACCOUNTING,
        'head field' => ROLE_HEAD_FIELD,
        'head_field' => ROLE_HEAD_FIELD,
        'head of field' => ROLE_HEAD_FIELD,
    ];
    if (isset($aliases[$normalizedRole])) {
        $userRole = $aliases[$normalizedRole];
    } else {
        $userRole = $normalizedRole;
    }
}
$userUnit = $session->get('user_unit');

// Icon mapping: Bootstrap Icons -> Material Design Icons
$iconMap = [
    'speedometer2' => 'zmdi-home',
    'building' => 'zmdi-city-alt',
    'people' => 'zmdi-accounts',
    'envelope' => 'zmdi-email',
    'images' => 'zmdi-image',
    'receipt' => 'zmdi-receipt',
    'cash-coin' => 'zmdi-money',
    'file-earmark-text' => 'zmdi-file-text',
    'folder' => 'zmdi-folder',
    'person-badge' => 'zmdi-account-box',
    'graph-up' => 'zmdi-chart',
    'clock-history' => 'zmdi-time',
    'inbox' => 'zmdi-inbox',
    'file-text' => 'zmdi-file-text',
    'people-fill' => 'zmdi-accounts-list',
];

// Define menu items based on role
$menuItems = [];

// Admin - Full access
if ($userRole === ROLE_ADMIN) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard', 'active' => true],
        ['title' => 'Properties', 'icon' => 'building', 'url' => '/properties'],
        ['title' => 'Leads', 'icon' => 'people', 'url' => '/leads'],
        ['title' => 'Emails', 'icon' => 'envelope', 'url' => '/leads/email/templates'],
        ['title' => 'Media Assets', 'icon' => 'images', 'url' => '/media/assets'],
        ['title' => 'Office Documents', 'icon' => 'file-earmark-text', 'url' => '/office-documents'],
        ['title' => 'Invoices', 'icon' => 'receipt', 'url' => '/accounting/invoices'],
        ['title' => 'Payments', 'icon' => 'cash-coin', 'url' => '/accounting/payments'],
        ['title' => 'Receipts', 'icon' => 'file-earmark-text', 'url' => '/accounting/receipts'],
        ['title' => 'Projects', 'icon' => 'folder', 'url' => '/projects'],
        ['title' => 'Staff', 'icon' => 'person-badge', 'url' => '/staff'],
        ['title' => 'Proposals', 'icon' => 'file-text', 'url' => '/proposals'],
        ['title' => 'Reports', 'icon' => 'graph-up', 'url' => '/reports'],
        ['title' => 'Activity Logs', 'icon' => 'clock-history', 'url' => '/activity-logs'],
        ['title' => 'Settings', 'icon' => 'person-badge', 'url' => '/settings'],
    ];
}
// Head of Marketing
elseif ($userRole === ROLE_HEAD_MARKETER) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'Properties', 'icon' => 'building', 'url' => '/properties'],
        ['title' => 'Leads', 'icon' => 'people', 'url' => '/leads'],
        ['title' => 'Emails', 'icon' => 'envelope', 'url' => '/leads/email/templates'],
        ['title' => 'My Team', 'icon' => 'people-fill', 'url' => '/staff'],
        ['title' => 'Office Documents', 'icon' => 'file-earmark-text', 'url' => '/office-documents'],
        ['title' => 'Proposals', 'icon' => 'file-text', 'url' => '/proposals'],
        ['title' => 'Reports', 'icon' => 'graph-up', 'url' => '/reports'],
        ['title' => 'Activity Logs', 'icon' => 'clock-history', 'url' => '/activity-logs'],
    ];
}
// Marketer
elseif ($userRole === ROLE_MARKETER) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'My Properties', 'icon' => 'building', 'url' => '/properties'],
        ['title' => 'My Leads', 'icon' => 'people', 'url' => '/leads'],
        ['title' => 'Emails', 'icon' => 'envelope', 'url' => '/leads/email/templates'],
    ];
}
// Head of Media
elseif ($userRole === ROLE_HEAD_MEDIA) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'Media Assets', 'icon' => 'images', 'url' => '/media/assets'],
        ['title' => 'Requests', 'icon' => 'inbox', 'url' => '/media/requests'],
        ['title' => 'Office Documents', 'icon' => 'file-earmark-text', 'url' => '/office-documents'],
        ['title' => 'Proposals', 'icon' => 'file-text', 'url' => '/proposals'],
        ['title' => 'Activity Logs', 'icon' => 'clock-history', 'url' => '/activity-logs'],
    ];
}
// Media Staff
elseif ($userRole === ROLE_MEDIA) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'Media Assets', 'icon' => 'images', 'url' => '/media/assets'],
    ];
}
// Head of Accounting
elseif ($userRole === ROLE_HEAD_ACCOUNTING) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'Invoices', 'icon' => 'receipt', 'url' => '/accounting/invoices'],
        ['title' => 'Payments', 'icon' => 'cash-coin', 'url' => '/accounting/payments'],
        ['title' => 'Receipts', 'icon' => 'file-earmark-text', 'url' => '/accounting/receipts'],
        ['title' => 'My Team', 'icon' => 'people-fill', 'url' => '/staff'],
        ['title' => 'Office Documents', 'icon' => 'file-earmark-text', 'url' => '/office-documents'],
        ['title' => 'Proposals', 'icon' => 'file-text', 'url' => '/proposals'],
        ['title' => 'Reports', 'icon' => 'graph-up', 'url' => '/reports'],
        ['title' => 'Activity Logs', 'icon' => 'clock-history', 'url' => '/activity-logs'],
    ];
}
// Accounting Staff
elseif ($userRole === ROLE_ACCOUNTING) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'Invoices', 'icon' => 'receipt', 'url' => '/accounting/invoices'],
        ['title' => 'Payments', 'icon' => 'cash-coin', 'url' => '/accounting/payments'],
        ['title' => 'Receipts', 'icon' => 'file-earmark-text', 'url' => '/accounting/receipts'],
    ];
}
// Head of Field
elseif ($userRole === ROLE_HEAD_FIELD) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'Projects', 'icon' => 'folder', 'url' => '/projects'],
        ['title' => 'Site Reports', 'icon' => 'file-text', 'url' => '/projects/reports'],
        ['title' => 'My Team', 'icon' => 'people-fill', 'url' => '/staff'],
        ['title' => 'Office Documents', 'icon' => 'file-earmark-text', 'url' => '/office-documents'],
        ['title' => 'Proposals', 'icon' => 'file-text', 'url' => '/proposals'],
        ['title' => 'Activity Logs', 'icon' => 'clock-history', 'url' => '/activity-logs'],
    ];
}
// Field Staff
elseif ($userRole === ROLE_FIELD) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'My Projects', 'icon' => 'folder', 'url' => '/projects'],
    ];
}
// Client
elseif ($userRole === ROLE_CLIENT) {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
        ['title' => 'My Invoices', 'icon' => 'receipt', 'url' => '/clients/invoices'],
        ['title' => 'Payment History', 'icon' => 'cash-coin', 'url' => '/clients/payments'],
        ['title' => 'My Properties', 'icon' => 'building', 'url' => '/clients/properties'],
        ['title' => 'My Profile', 'icon' => 'person-badge', 'url' => '/clients/profile'],
    ];
}
// Default/Staff
else {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => 'speedometer2', 'url' => '/dashboard'],
    ];
}

// Get current URL for active state
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$currentPath = parse_url($currentUrl, PHP_URL_PATH);
?>

<!-- Left Sidebar -->
<aside id="leftsidebar" class="sidebar">
    <div class="menu">
        <ul class="list">
            <li>
                <div class="user-info">
                    <div class="image">
                        <a href="<?php echo route_url('/profile'); ?>">
                            <?php if (!empty($user['profile_image'])): ?>
                                <img src="<?php echo upload_url('uploads/images/' . $user['profile_image']); ?>" alt="<?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?>">
                            <?php else: ?>
                                <img src="<?php echo asset_url('images/profile_av.jpg'); ?>" alt="<?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?>">
                            <?php endif; ?>
                        </a>
            </div>
                    <div class="detail">
                        <h4><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></h4>
                        <small><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $userRole ?? 'Staff'))); ?></small>                        
        </div>
                    <a href="<?php echo route_url('/profile'); ?>" title="Profile"><i class="zmdi zmdi-account"></i></a>
                    <a href="<?php echo route_url('/notifications'); ?>" title="Notifications"><i class="zmdi zmdi-notifications"></i></a>
                    <a href="<?php echo route_url('/settings'); ?>" title="Settings"><i class="zmdi zmdi-settings"></i></a>
                    <a href="<?php echo route_url('/logout'); ?>" title="Sign out"><i class="zmdi zmdi-power"></i></a>
    </div>
            </li>
            <li class="header">MAIN</li>

        <?php foreach ($menuItems as $item): ?>
            <?php
                $isActive = strpos($currentPath, $item['url']) !== false;
                $iconClass = $iconMap[$item['icon']] ?? 'zmdi-home';
                ?>
                <li class="<?php echo $isActive ? 'active' : ''; ?>">
                    <a href="<?php echo route_url($item['url']); ?>">
                        <i class="zmdi <?php echo $iconClass; ?>"></i>
                    <span><?php echo htmlspecialchars($item['title']); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    </div>
</aside>
