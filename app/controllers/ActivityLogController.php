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

class ActivityLogController extends BaseController
{
    private $activityLog;
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->activityLog = new ActivityLog();
        $this->userModel = new User();
    }

    /**
     * Display activity logs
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

        // Get filters
        $userId = $this->input('user_id');
        $action = $this->input('action');
        $dateFrom = $this->input('date_from');
        $dateTo = $this->input('date_to');
        $search = $this->input('search');
        
        // Pagination
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 50; // Records per page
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
                ORDER BY al.created_at DESC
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
        $actions = $db->fetchAll("SELECT DISTINCT action FROM activity_logs ORDER BY action ASC");

        $this->render('activity-logs/index', [
            'pageTitle' => 'Activity Logs',
            'logs' => $logs,
            'users' => $users,
            'actions' => $actions,
            'currentFilters' => [
                'user_id' => $userId,
                'action' => $action,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search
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
}

