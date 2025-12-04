<nav class="topnav">
    <div class="d-flex align-items-center">
        <button class="btn btn-link text-dark" id="sidebarToggleBtn">
            <i class="bi bi-list fs-4"></i>
        </button>
        <div class="ms-3">
            <h4 class="mb-0"><?php echo $pageTitle ?? 'Dashboard'; ?></h4>
            <small class="text-muted"><?php echo $pageSubtitle ?? ''; ?></small>
        </div>
    </div>

    <div class="d-flex align-items-center">
        <!-- Notifications -->
        <div class="dropdown me-3">
            <button class="btn btn-link text-dark position-relative" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                    3
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header">Notifications</h6></li>
                <li><a class="dropdown-item" href="#">New lead assigned</a></li>
                <li><a class="dropdown-item" href="#">Property approved</a></li>
                <li><a class="dropdown-item" href="#">Payment received</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center" href="#">View all</a></li>
            </ul>
        </div>

        <!-- User Menu -->
        <div class="dropdown">
            <button class="btn btn-link text-dark d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <span><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></span>
                <i class="bi bi-chevron-down ms-2"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?php echo route_url('/profile'); ?>">
                    <i class="bi bi-person"></i> Profile
                </a></li>
                <li><a class="dropdown-item" href="<?php echo route_url('/settings'); ?>">
                    <i class="bi bi-gear"></i> Settings
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?php echo route_url('/logout'); ?>">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a></li>
            </ul>
        </div>
    </div>
</nav>

