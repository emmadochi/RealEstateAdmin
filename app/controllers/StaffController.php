<?php
/**
 * Staff Controller
 * 
 * Handles staff management operations
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\User;
use App\Models\StaffTask;
use App\Models\ActivityLog;
use App\Utilities\Validator;
use App\Utilities\Security;
use App\Utilities\Mailer;

class StaffController extends BaseController
{
    /**
     * @var StaffTask
     */
    private $taskModel;

    /**
     * @var ActivityLog
     */
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        // Allow Admin and all Heads to manage/view staff
        $this->requireRole([
            ROLE_ADMIN,
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ]);

        $this->taskModel = new StaffTask();
        $this->activityLog = new ActivityLog();
    }

    /**
     * Display staff listing
     */
    public function index()
    {
        $userModel = new User();
        
        // Get filters
        $role = $this->input('role');
        $unit = $this->input('unit');
        $status = $this->input('status', 'active');
        $search = $this->input('search');
        
        // Build query conditions
        $conditions = [];
        $params = [];

        $currentUser = $this->getUser();
        $currentRole = $currentUser['role'] ?? '';
        $currentUnit = $currentUser['unit'] ?? null;
        
        if ($role) {
            $conditions[] = "role = ?";
            $params[] = $role;
        }
        
        if ($unit) {
            $conditions[] = "unit = ?";
            $params[] = $unit;
        }
        
        if ($status) {
            $conditions[] = "status = ?";
            $params[] = $status;
        }
        
        if ($search) {
            $conditions[] = "(full_name LIKE ? OR email LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        // Heads can only see their unit; admin sees all
        if ($currentRole !== ROLE_ADMIN && $currentUnit) {
            $conditions[] = "unit = ?";
            $params[] = $currentUnit;
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
        
        // Get all staff
        $db = \App\Core\Database::getInstance();
        $sql = "SELECT * FROM users {$whereClause} ORDER BY created_at DESC";
        $staff = $db->fetchAll($sql, $params);
        
        // Get roles and units for filters
        $roles = $db->fetchAll("SELECT DISTINCT role_name FROM roles");
        if ($currentRole === ROLE_ADMIN) {
            $units = $db->fetchAll("SELECT DISTINCT unit_name FROM units");
        } else {
            $units = $currentUnit ? [['unit_name' => $currentUnit]] : [];
        }
        
        // Get stats
        $totalStaff = count($staff);
        $activeStaff = count(array_filter($staff, function($s) { return $s['status'] === 'active'; }));
        
        $this->render('staff/index', [
            'pageTitle' => 'Staff Management',
            'staff' => $staff,
            'roles' => $roles,
            'units' => $units,
            'filters' => [
                'role' => $role,
                'unit' => $unit,
                'status' => $status,
                'search' => $search,
            ],
            'stats' => [
                'total' => $totalStaff,
                'active' => $activeStaff,
            ],
        ]);
    }
    
    /**
     * Show staff member details
     */
    public function show($id)
    {
        $userModel = new User();
        $staff = $userModel->find($id);
        
        if (!$staff) {
            $this->setFlash('error', 'Staff member not found');
            $this->redirect('/staff');
            return;
        }
        
        // Get recent activity logs for this user
        $db = \App\Core\Database::getInstance();
        $activities = $db->fetchAll(
            "SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 20",
            [$id]
        );

        // Get tasks for this staff member
        $tasks = $this->taskModel->getByStaff((int)$id);
        
        $this->render('staff/show', [
            'pageTitle' => 'Staff Details',
            'staff' => $staff,
            'activities' => $activities,
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show create staff form
     */
    public function create(): void
    {
        // Only admin can create staff
        $this->requireRole([ROLE_ADMIN]);

        $db = \App\Core\Database::getInstance();
        $roles = $db->fetchAll("SELECT DISTINCT role_name FROM roles ORDER BY role_name ASC");
        $units = $db->fetchAll("SELECT DISTINCT unit_name FROM units ORDER BY unit_name ASC");

        $this->render('staff/create', [
            'pageTitle' => 'Add Staff Member',
            'roles' => $roles,
            'units' => $units,
        ]);
    }

    /**
     * Store new staff member
     */
    public function store(): void
    {
        // Only admin can create staff
        $this->requireRole([ROLE_ADMIN]);

        // CSRF protection
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/staff/create');
            return;
        }

        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'role' => $this->input('role'),
            'unit' => $this->input('unit'),
            'status' => $this->input('status', 'active'),
            'password' => $this->input('password'),
            'password_confirmation' => $this->input('password_confirmation'),
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'email' => 'required|email',
            'phone' => 'phone',
            'role' => 'required',
            'status' => 'required|in:active,inactive,suspended',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect('/staff/create');
            return;
        }

        // Ensure email is unique
        $userModel = new User();
        if ($userModel->findByEmail($data['email'])) {
            $this->setFlash('error', 'A staff member with that email already exists.');
            $this->redirect('/staff/create');
            return;
        }

        // Sanitize and prepare payload
        $sanitized = Security::sanitize($data);

        $payload = [
            'full_name' => $sanitized['full_name'],
            'email' => $sanitized['email'],
            'phone' => $sanitized['phone'] ?? null,
            'role' => $sanitized['role'],
            'unit' => $sanitized['unit'] ?? null,
            'status' => $sanitized['status'] ?? 'active',
            'password' => Security::hashPassword($sanitized['password']),
        ];

        $userId = $userModel->create($payload);

        if (!$userId) {
            $this->setFlash('error', 'Failed to create staff member. Please try again.');
            $this->redirect('/staff/create');
            return;
        }

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'users',
            (int)$userId,
            "Created staff member: {$payload['full_name']}"
        );

        // Send welcome email
        try {
            $mailer = new Mailer();
            $mailer->sendWelcome(
                $payload['email'],
                $payload['full_name'],
                $payload['email'],
                null // No temporary password, they set their own
            );
        } catch (\Exception $e) {
            // Log error but don't fail the operation
            error_log("Failed to send welcome email: " . $e->getMessage());
        }

        $this->setFlash('success', 'Staff member added successfully.');
        $this->redirect('/staff');
    }

    /**
     * Assign a new task/target to a staff member
     *
     * @param int $id Staff ID
     */
    public function assignTask(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/staff/{$id}");
            return;
        }

        $validator = new Validator();

        $data = [
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'target_type' => $this->input('target_type', 'custom'),
            'target_value' => $this->input('target_value'),
            'due_date' => $this->input('due_date'),
            'priority' => $this->input('priority', 'medium'),
        ];

        if (!$validator->validate($data, [
            'title' => 'required|min:3|max:255',
            'target_type' => 'in:leads,properties,revenue,custom',
            'priority' => 'in:low,medium,high',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect("/staff/{$id}");
            return;
        }

        $data = Security::sanitize($data);

        $payload = [
            'staff_id' => (int)$id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'target_type' => $data['target_type'] ?? 'custom',
            'target_value' => $data['target_value'] !== '' ? (float)$data['target_value'] : null,
            'due_date' => $data['due_date'] ?: null,
            'priority' => $data['priority'] ?? 'medium',
            'created_by' => $this->getUserId(),
        ];

        $taskId = $this->taskModel->create($payload);

        if (!$taskId) {
            $this->setFlash('error', 'Failed to assign task. Please try again.');
            $this->redirect("/staff/{$id}");
            return;
        }

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            'assign_task',
            'staff_tasks',
            (int)$taskId,
            "Assigned task to staff ID {$id}: {$payload['title']}"
        );

        $this->setFlash('success', 'Task assigned successfully.');
        $this->redirect("/staff/{$id}");
    }

    /**
     * Update task progress/status for a staff task
     *
     * @param int $staffId
     * @param int $taskId
     */
    public function updateTask(int $staffId, int $taskId): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/staff/{$staffId}");
            return;
        }

        $currentProgressInput = $this->input('current_progress');
        $progressPercentInput = $this->input('progress_percent');
        $status = $this->input('status');

        $currentProgress = $currentProgressInput !== '' ? (float)$currentProgressInput : null;
        $progressPercent = $progressPercentInput !== '' ? (int)$progressPercentInput : null;

        $allowedStatuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        if ($status !== null && !in_array($status, $allowedStatuses, true)) {
            $status = null;
        }

        $updated = $this->taskModel->updateProgress(
            (int)$taskId,
            $currentProgress,
            $progressPercent,
            $status
        );

        if ($updated) {
            $this->activityLog->logAction(
                $this->getUserId(),
                'update_task',
                'staff_tasks',
                (int)$taskId,
                "Updated task for staff ID {$staffId}"
            );

            $this->setFlash('success', 'Task updated successfully.');
        } else {
            $this->setFlash('info', 'No changes were made to the task.');
        }

        $this->redirect("/staff/{$staffId}");
    }
}

