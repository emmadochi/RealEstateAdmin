<?php
/**
 * Dashboard Controller
 * 
 * Handles dashboard display for all roles
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Dashboard;
use App\Models\ActivityLog;

class DashboardController extends BaseController
{
    private $dashboardModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->dashboardModel = new Dashboard();
        $this->activityLog = new ActivityLog();
    }

    /**
     * Display dashboard based on user role
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? 'staff';
        $userUnit = $user['unit'] ?? null;

        // Get role-specific statistics
        $stats = $this->dashboardModel->getStatsForRole($userRole);

        // Get recent activities
        $recentActivities = $this->dashboardModel->getRecentActivities(10);

        // Get performance metrics if unit head
        $performanceMetrics = null;
        if (in_array($userRole, [ROLE_HEAD_MARKETER, ROLE_HEAD_MEDIA, ROLE_HEAD_ACCOUNTING, ROLE_HEAD_FIELD])) {
            $performanceMetrics = $this->dashboardModel->getPerformanceMetrics($userUnit);
        }

        // Get chart data for admin dashboard
        $chartData = null;
        if ($userRole === ROLE_ADMIN) {
            $chartData = $this->dashboardModel->getChartData();
        }

        // Determine which dashboard view to show
        $dashboardView = $this->getDashboardView($userRole);

        $this->render($dashboardView, [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'performanceMetrics' => $performanceMetrics,
            'chartData' => $chartData,
            'userRole' => $userRole,
            'userUnit' => $userUnit
        ]);
    }

    /**
     * Get dashboard view name based on role
     * 
     * @param string $role
     * @return string
     */
    private function getDashboardView(string $role): string
    {
        return match($role) {
            ROLE_ADMIN => 'dashboard/admin',
            ROLE_HEAD_MARKETER, ROLE_MARKETER => 'dashboard/marketer',
            ROLE_HEAD_MEDIA, ROLE_MEDIA => 'dashboard/media',
            ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING => 'dashboard/accounting',
            ROLE_HEAD_FIELD, ROLE_FIELD => 'dashboard/field',
            ROLE_CLIENT => 'dashboard/client',
            default => 'dashboard/default'
        };
    }
}

