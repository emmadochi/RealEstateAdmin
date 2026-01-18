<?php
/**
 * Activity Log Controller
 * 
 * Handles viewing of system activity logs
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\ActivityLogArchive;

class ActivityLogController extends BaseController
{
    private $activityLog;
    private $userModel;
    private $archiveModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->activityLog = new ActivityLog();
        $this->userModel = new User();
        $this->archiveModel = new ActivityLogArchive();
    }

    /**
     * Display activity logs with advanced filtering
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin and heads can view activity logs
        $allowedRoles = [
            ROLE_ADMIN,
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ];

        if (!in_array($userRole, $allowedRoles)) {
            $this->setFlash('error', 'You do not have permission to view activity logs.');
            $this->redirect('/dashboard');
            return;
        }

        // Get advanced filters
        $userIds = $this->input('user_id', []); // Array of user IDs
        $actions = $this->input('action', []); // Array of actions
        $modelTypes = $this->input('model_type', []); // Array of model types
        $dateFrom = $this->input('date_from');
        $dateTo = $this->input('date_to');
        $search = $this->input('search');
        $useRegex = $this->input('use_regex') === '1';
        $ipAddress = $this->input('ip_address');
        $sortBy = $this->input('sort_by', 'created_at DESC');

        // Pagination
        $page = max(1, (int) $this->input('page', 1));
        $perPage = (int) $this->input('per_page', 50);
        $offset = ($page - 1) * $perPage;

        // Build query
        $db = \App\Core\Database::getInstance();
        $conditions = [];
        $params = [];

        // If head of unit, filter by their unit's users
        if ($userRole !== ROLE_ADMIN) {
            $unit = $user['unit'] ?? '';
            if ($unit) {
                $conditions[] = "u.unit = ?";
                $params[] = $unit;
            }
        }

        // Handle multiple user IDs
        if (!empty($userIds)) {
            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';
            $conditions[] = "al.user_id IN ({$placeholders})";
            $params = array_merge($params, $userIds);
        }

        // Handle multiple actions
        if (!empty($actions)) {
            $placeholders = str_repeat('?,', count($actions) - 1) . '?';
            $conditions[] = "al.action IN ({$placeholders})";
            $params = array_merge($params, $actions);
        }

        // Handle multiple model types
        if (!empty($modelTypes)) {
            $placeholders = str_repeat('?,', count($modelTypes) - 1) . '?';
            $conditions[] = "al.model_type IN ({$placeholders})";
            $params = array_merge($params, $modelTypes);
        }

        // Date range filtering
        if ($dateFrom) {
            $conditions[] = "DATE(al.created_at) >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo) {
            $conditions[] = "DATE(al.created_at) <= ?";
            $params[] = $dateTo;
        }

        // IP address filtering (supports wildcards)
        if ($ipAddress) {
            $conditions[] = "al.ip_address LIKE ?";
            $params[] = str_replace('*', '%', $ipAddress);
        }

        // Search filtering
        if ($search) {
            if ($useRegex) {
                // Use MySQL REGEXP for regex search
                $conditions[] = "(al.description REGEXP ? OR u.full_name REGEXP ? OR al.ip_address REGEXP ?)";
                $params[] = $search;
                $params[] = $search;
                $params[] = $search;
            } else {
                $conditions[] = "(al.description LIKE ? OR u.full_name LIKE ? OR al.ip_address LIKE ?)";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
            }
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        // Get total count for pagination
        $countSql = "SELECT COUNT(*) as total
                     FROM activity_logs al
                     LEFT JOIN users u ON al.user_id = u.id
                     {$whereClause}";
        $totalResult = $db->fetch($countSql, $params);
        $totalRecords = (int) ($totalResult['total'] ?? 0);
        $totalPages = max(1, ceil($totalRecords / $perPage));

        // Get paginated logs
        $sql = "SELECT al.*, u.full_name, u.email, u.role, u.unit
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.id
                {$whereClause}
                ORDER BY {$sortBy}
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;
        $logs = $db->fetchAll($sql, $params);

        // Get users for filter dropdown (only unit users for heads)
        if ($userRole === ROLE_ADMIN) {
            $users = $this->userModel->findAll([], 'full_name ASC');
        } else {
            $unit = $user['unit'] ?? '';
            $users = $this->userModel->findAll(['unit' => $unit], 'full_name ASC');
        }

        // Get unique actions for filter
        $actionsList = $db->fetchAll("SELECT DISTINCT action FROM activity_logs ORDER BY action ASC");

        // Get unique model types
        $modelTypesList = $db->fetchAll("SELECT DISTINCT model_type FROM activity_logs WHERE model_type IS NOT NULL AND model_type != '' ORDER BY model_type ASC");

        $this->render('activity-logs/index', [
            'pageTitle' => 'Activity Logs',
            'logs' => $logs,
            'users' => $users,
            'actions' => $actionsList,
            'modelTypes' => $modelTypesList,
            'currentFilters' => [
                'user_id' => $userIds,
                'action' => $actions,
                'model_type' => $modelTypes,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search,
                'use_regex' => $useRegex,
                'ip_address' => $ipAddress,
                'per_page' => $perPage,
                'sort_by' => $sortBy
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $totalRecords,
                'per_page' => $perPage,
                'has_prev' => $page > 1,
                'has_next' => $page < $totalPages,
            ]
        ]);
    }

    /**
     * Export activity logs as PDF.
     */
    public function exportPDF(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin and heads can export activity logs
        $allowedRoles = [
            ROLE_ADMIN,
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ];

        if (!in_array($userRole, $allowedRoles)) {
            $this->setFlash('error', 'You do not have permission to export activity logs.');
            $this->redirect('/activity-logs');
            return;
        }

        // Get filters (same as index method)
        $userId = $this->input('user_id');
        $action = $this->input('action');
        $dateFrom = $this->input('date_from');
        $dateTo = $this->input('date_to');
        $search = $this->input('search');

        // Build query (same logic as index)
        $db = \App\Core\Database::getInstance();
        $conditions = [];
        $params = [];

        // If head of unit, filter by their unit's users
        if ($userRole !== ROLE_ADMIN) {
            $unit = $user['unit'] ?? '';
            if ($unit) {
                $conditions[] = "u.unit = ?";
                $params[] = $unit;
            }
        }

        if ($userId) {
            $conditions[] = "al.user_id = ?";
            $params[] = $userId;
        }

        if ($action) {
            $conditions[] = "al.action = ?";
            $params[] = $action;
        }

        if ($dateFrom) {
            $conditions[] = "DATE(al.created_at) >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo) {
            $conditions[] = "DATE(al.created_at) <= ?";
            $params[] = $dateTo;
        }

        if ($search) {
            $conditions[] = "(al.description LIKE ? OR u.full_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        // Get all logs (no pagination for export)
        $sql = "SELECT al.*, u.full_name, u.email, u.role, u.unit 
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.id
                {$whereClause}
                ORDER BY al.created_at DESC
                LIMIT 1000"; // Limit to 1000 records for PDF
        
        $logs = $db->fetchAll($sql, $params);

        $filename = 'activity_logs_' . date('Y-m-d') . '.pdf';

        $pdfGenerator = new \App\Utilities\PDFGenerator();
        $pdfGenerator->renderView('activity-logs/pdf', [
            'logs' => $logs,
            'filters' => [
                'user_id' => $userId,
                'action' => $action,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search
            ],
            'generatedAt' => date('Y-m-d H:i:s'),
            'generatedBy' => $user['full_name'] ?? 'Unknown',
        ], $filename, true);
    }

    /**
     * Export activity logs as CSV.
     */
    public function exportCSV(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin and heads can export activity logs
        $allowedRoles = [
            ROLE_ADMIN,
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ];

        if (!in_array($userRole, $allowedRoles)) {
            $this->setFlash('error', 'You do not have permission to export activity logs.');
            $this->redirect('/activity-logs');
            return;
        }

        // Get filters (same as index method)
        $userId = $this->input('user_id');
        $action = $this->input('action');
        $dateFrom = $this->input('date_from');
        $dateTo = $this->input('date_to');
        $search = $this->input('search');

        // Build query (same logic as index)
        $db = \App\Core\Database::getInstance();
        $conditions = [];
        $params = [];

        // If head of unit, filter by their unit's users
        if ($userRole !== ROLE_ADMIN) {
            $unit = $user['unit'] ?? '';
            if ($unit) {
                $conditions[] = "u.unit = ?";
                $params[] = $unit;
            }
        }

        if ($userId) {
            $conditions[] = "al.user_id = ?";
            $params[] = $userId;
        }

        if ($action) {
            $conditions[] = "al.action = ?";
            $params[] = $action;
        }

        if ($dateFrom) {
            $conditions[] = "DATE(al.created_at) >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo) {
            $conditions[] = "DATE(al.created_at) <= ?";
            $params[] = $dateTo;
        }

        if ($search) {
            $conditions[] = "(al.description LIKE ? OR u.full_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        // Get all logs (no pagination for export)
        $sql = "SELECT al.*, u.full_name, u.email, u.role, u.unit 
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.id
                {$whereClause}
                ORDER BY al.created_at DESC";
        
        $logs = $db->fetchAll($sql, $params);

        $filename = 'activity_logs_' . date('Y-m-d') . '.csv';

        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        
        // Write CSV headers
        fputcsv($output, [
            'Date & Time',
            'User',
            'Email',
            'Role',
            'Action',
            'Description',
            'Model Type',
            'Model ID',
            'IP Address'
        ]);

        // Write data rows
        foreach ($logs as $log) {
            fputcsv($output, [
                $log['created_at'] ?? '',
                $log['full_name'] ?? 'Unknown',
                $log['email'] ?? '',
                ucfirst(str_replace('_', ' ', $log['role'] ?? '')),
                ucfirst($log['action'] ?? ''),
                $log['description'] ?? '',
                ucfirst(str_replace('_', ' ', $log['model_type'] ?? '')),
                $log['model_id'] ?? '',
                $log['ip_address'] ?? ''
            ]);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Archive Management Page
     */
    public function archives(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin can manage archives
        if ($userRole !== ROLE_ADMIN) {
            $this->setFlash('error', 'You do not have permission to access archive management.');
            $this->redirect('/activity-logs');
            return;
        }

        // Get archive statistics
        $stats = $this->archiveModel->getArchiveStats();

        // Get archive filters for search
        $filters = [
            'user_id' => $this->input('user_id'),
            'action' => $this->input('action'),
            'model_type' => $this->input('model_type'),
            'date_from' => $this->input('date_from'),
            'date_to' => $this->input('date_to'),
            'search' => $this->input('search')
        ];

        $page = max(1, (int) $this->input('page', 1));
        $perPage = (int) $this->input('per_page', 50);

        // Search archives if filters provided
        $archiveResults = [];
        if (!empty(array_filter($filters))) {
            $archiveResults = $this->archiveModel->searchArchives($filters, $page, $perPage);
        }

        // Get data for filter dropdowns
        $users = $this->userModel->findAll([], 'full_name ASC');
        $actions = $this->db->fetchAll("SELECT DISTINCT action FROM activity_logs_archive ORDER BY action ASC");
        $modelTypes = $this->db->fetchAll("SELECT DISTINCT model_type FROM activity_logs_archive WHERE model_type IS NOT NULL AND model_type != '' ORDER BY model_type ASC");

        $this->render('activity-logs/archives', [
            'pageTitle' => 'Activity Log Archives',
            'stats' => $stats,
            'archiveResults' => $archiveResults,
            'filters' => $filters,
            'users' => $users,
            'actions' => $actions,
            'modelTypes' => $modelTypes,
            'currentPage' => $page,
            'perPage' => $perPage
        ]);
    }

    /**
     * Perform Archive Operation
     */
    public function archive(): void
    {
        $user = $this->getUser();

        // Only admin can perform archiving
        if ($user['role'] !== ROLE_ADMIN) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 403);
            return;
        }

        $daysOld = (int) $this->input('days_old', 365);
        $reason = $this->input('reason', 'manual_archive');

        $result = $this->archiveModel->archiveOldLogs($daysOld, $reason);

        if ($result['success']) {
            // Log the archive operation
            $this->activityLog->log(
                $user['id'],
                'archive',
                "Archived {$result['archived_count']} activity logs older than {$daysOld} days",
                'activity_logs',
                null,
                $this->getClientIP()
            );
        }

        $this->json($result);
    }

    /**
     * Perform Cleanup Operation
     */
    public function cleanup(): void
    {
        $user = $this->getUser();

        // Only admin can perform cleanup
        if ($user['role'] !== ROLE_ADMIN) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 403);
            return;
        }

        $daysOld = (int) $this->input('days_old', 2555); // 7 years

        $result = $this->archiveModel->cleanupOldArchives($daysOld);

        if ($result['success']) {
            // Log the cleanup operation
            $this->activityLog->log(
                $user['id'],
                'cleanup',
                "Cleaned up {$result['deleted_count']} archived activity logs older than {$daysOld} days",
                'activity_logs_archive',
                null,
                $this->getClientIP()
            );
        }

        $this->json($result);
    }

    /**
     * Restore Archived Log
     */
    public function restore(int $archiveId): void
    {
        $user = $this->getUser();

        // Only admin can restore archives
        if ($user['role'] !== ROLE_ADMIN) {
            $this->setFlash('error', 'You do not have permission to restore archived logs.');
            $this->redirect('/activity-logs/archives');
            return;
        }

        $success = $this->archiveModel->restoreLog($archiveId);

        if ($success) {
            // Log the restore operation
            $this->activityLog->log(
                $user['id'],
                'restore',
                "Restored archived activity log ID: {$archiveId}",
                'activity_logs_archive',
                $archiveId,
                $this->getClientIP()
            );

            $this->setFlash('success', 'Archived log restored successfully.');
        } else {
            $this->setFlash('error', 'Failed to restore archived log.');
        }

        $this->redirect('/activity-logs/archives');
    }

    /**
     * Get Archive Statistics (AJAX)
     */
    public function archiveStats(): void
    {
        $user = $this->getUser();

        // Only admin can view archive stats
        if ($user['role'] !== ROLE_ADMIN) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 403);
            return;
        }

        $stats = $this->archiveModel->getArchiveStats();
        $this->json(['success' => true, 'stats' => $stats]);
    }

    /**
     * Activity Log Analytics Dashboard
     */
    public function analytics(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin and heads can view analytics
        $allowedRoles = [
            ROLE_ADMIN,
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ];

        if (!in_array($userRole, $allowedRoles)) {
            $this->setFlash('error', 'You do not have permission to view activity analytics.');
            $this->redirect('/activity-logs');
            return;
        }

        // Get date range for analytics (last 30 days by default)
        $endDate = $this->input('end_date') ?: date('Y-m-d');
        $startDate = $this->input('start_date') ?: date('Y-m-d', strtotime('-30 days', strtotime($endDate)));

        // Get analytics data
        $analytics = $this->getAnalyticsData($startDate, $endDate, $userRole, $user['unit'] ?? null);

        $this->render('activity-logs/analytics', [
            'pageTitle' => 'Activity Log Analytics',
            'analytics' => $analytics,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]
        ]);
    }

    /**
     * Get analytics data for the dashboard
     */
    private function getAnalyticsData(string $startDate, string $endDate, string $userRole, ?string $userUnit): array
    {
        $conditions = ["al.created_at BETWEEN ? AND ?"];
        $params = [$startDate, $endDate];

        // If head of unit, filter by their unit's users
        if ($userRole !== ROLE_ADMIN && $userUnit) {
            $conditions[] = "u.unit = ?";
            $params[] = $userUnit;
        }

        $whereClause = "WHERE " . implode(" AND ", $conditions);

        // Activity by hour (last 24 hours)
        $hourlyActivity = $this->db->fetchAll(
            "SELECT HOUR(al.created_at) as hour, COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause} AND al.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
             GROUP BY HOUR(al.created_at)
             ORDER BY hour ASC",
            $params
        );

        // Activity by day (last 30 days)
        $dailyActivity = $this->db->fetchAll(
            "SELECT DATE(al.created_at) as date, COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause}
             GROUP BY DATE(al.created_at)
             ORDER BY date ASC",
            $params
        );

        // Top active users
        $topUsers = $this->db->fetchAll(
            "SELECT u.full_name, u.email, u.role, COUNT(*) as activity_count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause}
             GROUP BY u.id, u.full_name, u.email, u.role
             ORDER BY activity_count DESC
             LIMIT 10",
            $params
        );

        // Action distribution
        $actionDistribution = $this->db->fetchAll(
            "SELECT al.action, COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause}
             GROUP BY al.action
             ORDER BY count DESC",
            $params
        );

        // Model type distribution
        $modelDistribution = $this->db->fetchAll(
            "SELECT al.model_type, COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause} AND al.model_type IS NOT NULL AND al.model_type != ''
             GROUP BY al.model_type
             ORDER BY count DESC
             LIMIT 10",
            $params
        );

        // Activity by role
        $activityByRole = $this->db->fetchAll(
            "SELECT u.role, COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause}
             GROUP BY u.role
             ORDER BY count DESC",
            $params
        );

        // Peak activity times
        $peakTimes = $this->db->fetchAll(
            "SELECT
                CASE
                    WHEN HOUR(al.created_at) BETWEEN 6 AND 11 THEN 'Morning (6-11)'
                    WHEN HOUR(al.created_at) BETWEEN 12 AND 17 THEN 'Afternoon (12-17)'
                    WHEN HOUR(al.created_at) BETWEEN 18 AND 21 THEN 'Evening (18-21)'
                    ELSE 'Night (22-5)'
                END as time_period,
                COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause}
             GROUP BY time_period
             ORDER BY count DESC",
            $params
        );

        // Recent activity trends (by week)
        $weeklyTrends = $this->db->fetchAll(
            "SELECT YEARWEEK(al.created_at) as week, COUNT(*) as count
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             {$whereClause} AND al.created_at >= DATE_SUB(NOW(), INTERVAL 12 WEEK)
             GROUP BY YEARWEEK(al.created_at)
             ORDER BY week ASC",
            $params
        );

        // Summary statistics
        $totalActivity = $this->db->fetch(
            "SELECT COUNT(*) as total FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id {$whereClause}",
            $params
        )['total'] ?? 0;

        $uniqueUsers = $this->db->fetch(
            "SELECT COUNT(DISTINCT al.user_id) as total FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id {$whereClause}",
            $params
        )['total'] ?? 0;

        $avgActivityPerDay = $this->calculateAverageActivityPerDay($dailyActivity);

        return [
            'summary' => [
                'total_activity' => (int) $totalActivity,
                'unique_users' => (int) $uniqueUsers,
                'avg_activity_per_day' => round($avgActivityPerDay, 1),
                'date_range' => [
                    'start' => $startDate,
                    'end' => $endDate,
                ]
            ],
            'hourly_activity' => $this->formatChartData($hourlyActivity, 'hour', 'count'),
            'daily_activity' => $this->formatChartData($dailyActivity, 'date', 'count'),
            'top_users' => $topUsers,
            'action_distribution' => $this->formatChartData($actionDistribution, 'action', 'count'),
            'model_distribution' => $this->formatChartData($modelDistribution, 'model_type', 'count'),
            'activity_by_role' => $this->formatChartData($activityByRole, 'role', 'count'),
            'peak_times' => $peakTimes,
            'weekly_trends' => $weeklyTrends,
        ];
    }

    /**
     * Format data for chart display
     */
    private function formatChartData(array $data, string $labelKey, string $valueKey): array
    {
        return [
            'labels' => array_column($data, $labelKey),
            'data' => array_column($data, $valueKey),
        ];
    }

    /**
     * Calculate average activity per day
     */
    private function calculateAverageActivityPerDay(array $dailyActivity): float
    {
        if (empty($dailyActivity)) {
            return 0;
        }

        $totalActivity = array_sum(array_column($dailyActivity, 'count'));
        $daysCount = count($dailyActivity);

        return $daysCount > 0 ? $totalActivity / $daysCount : 0;
    }
}

