<?php
/**
 * Project Controller
 * 
 * Handles project CRUD operations and site report management
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;
use App\Models\Project;
use App\Models\SiteReport;
use App\Models\Property;
use App\Models\User;
use App\Models\ActivityLog;
use App\Utilities\Validator;
use App\Utilities\FileUpload;
use App\Utilities\Security;

class ProjectController extends BaseController
{
    private $projectModel;
    private $reportModel;
    private $propertyModel;
    private $userModel;
    private $activityLog;
    private $db;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_FIELD, ROLE_FIELD]);
        
        $this->projectModel = new Project();
        $this->reportModel = new SiteReport();
        $this->propertyModel = new Property();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
        $this->db = Database::getInstance();
    }

    /**
     * List all projects
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get filters
        $stage = $this->input('stage');
        $search = $this->input('search');
        $my = $this->input('my');
        $status = $this->input('status');

        // Build query
        $sql = "SELECT p.*, 
                       pr.title AS property_title,
                       u.full_name AS assigned_to_name
                FROM projects p
                LEFT JOIN properties pr ON p.property_id = pr.property_id
                LEFT JOIN users u ON p.assigned_to = u.id
                WHERE 1 = 1";
        $params = [];

        // Role-based filtering
        if ($userRole === ROLE_FIELD && $my) {
            $sql .= " AND p.assigned_to = ?";
            $params[] = $user['id'];
        } elseif ($userRole === ROLE_FIELD) {
            // Field staff see only assigned projects
            $sql .= " AND p.assigned_to = ?";
            $params[] = $user['id'];
        }

        if ($stage) {
            $sql .= " AND p.stage = ?";
            $params[] = $stage;
        }

        if ($status === 'in_progress') {
            $sql .= " AND p.progress > 0 AND p.progress < 100";
        } elseif ($status === 'completed') {
            $sql .= " AND p.stage = ?";
            $params[] = PROJECT_COMPLETED;
        } elseif ($status === 'due') {
            $sql .= " AND p.end_date IS NOT NULL 
                      AND p.end_date >= CURDATE() 
                      AND p.end_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                      AND p.progress < 100";
        }

        if ($search) {
            $sql .= " AND (p.title LIKE ? OR pr.title LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY p.created_at DESC";
        $projects = $this->db->fetchAll($sql, $params);

        // Get field staff for filter
        $fieldStaff = $this->userModel->getByRole(ROLE_FIELD);

        $this->render('projects/index', [
            'pageTitle' => 'Projects',
            'projects' => $projects,
            'fieldStaff' => $fieldStaff,
            'filters' => [
                'stage' => $stage,
                'search' => $search,
                'my' => $my,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show create project form
     */
    public function create(): void
    {
        $properties = $this->propertyModel->findAll([], 'created_at DESC');
        $fieldStaff = $this->userModel->getByRole(ROLE_FIELD);

        $this->render('projects/create', [
            'pageTitle' => 'Create Project',
            'properties' => $properties,
            'fieldStaff' => $fieldStaff,
            'project' => null,
        ]);
    }

    /**
     * Store new project
     */
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/projects/create');
            return;
        }

        $data = [
            'property_id' => $this->input('property_id') ?: null,
            'title' => $this->input('title'),
            'stage' => $this->input('stage', PROJECT_PLANNING),
            'start_date' => $this->input('start_date'),
            'end_date' => $this->input('end_date'),
            'budget' => $this->input('budget') ?: null,
            'assigned_to' => $this->input('assigned_to') ?: null,
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'title' => 'required|min:3|max:255',
            'stage' => 'required|in:planning,foundation,construction,finishing,completed,on_hold',
            'start_date' => 'date',
            'end_date' => 'date',
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/projects/create');
            return;
        }

        // Validate date range
        if ($data['start_date'] && $data['end_date'] && 
            strtotime($data['start_date']) > strtotime($data['end_date'])) {
            $this->setFlash('error', 'End date must be after start date.');
            $this->redirect('/projects/create');
            return;
        }

        $payload = Security::sanitize([
            'property_id' => $data['property_id'],
            'title' => $data['title'],
            'stage' => $data['stage'],
            'start_date' => $data['start_date'] ?: null,
            'end_date' => $data['end_date'] ?: null,
            'progress' => 0,
            'budget' => $data['budget'] ? (float) $data['budget'] : null,
            'assigned_to' => $data['assigned_to'],
            'created_by' => $this->getUserId(),
        ]);

        $projectId = $this->projectModel->create($payload);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'projects',
            (int) $projectId,
            "Created project: {$payload['title']}"
        );

        $this->setFlash('success', 'Project created successfully.');
        $this->redirect('/projects');
    }

    /**
     * Show project details
     */
    public function show(int $projectId): void
    {
        $project = $this->projectModel->getWithRelations($projectId);
        
        if (!$project) {
            $this->setFlash('error', 'Project not found.');
            $this->redirect('/projects');
            return;
        }

        // Get site reports for this project with creator names
        $db = Database::getInstance();
        $reports = $db->fetchAll(
            "SELECT sr.*, u.full_name AS created_by_name 
             FROM site_reports sr 
             LEFT JOIN users u ON sr.created_by = u.id 
             WHERE sr.project_id = ? 
             ORDER BY sr.report_date DESC, sr.created_at DESC",
            [$projectId]
        );

        $this->render('projects/show', [
            'pageTitle' => $project['title'],
            'project' => $project,
            'reports' => $reports,
        ]);
    }

    /**
     * Show edit project form
     */
    public function edit(int $projectId): void
    {
        $project = $this->projectModel->find($projectId);
        
        if (!$project) {
            $this->setFlash('error', 'Project not found.');
            $this->redirect('/projects');
            return;
        }

        $properties = $this->propertyModel->findAll([], 'created_at DESC');
        $fieldStaff = $this->userModel->getByRole(ROLE_FIELD);

        $this->render('projects/create', [
            'pageTitle' => 'Edit Project',
            'properties' => $properties,
            'fieldStaff' => $fieldStaff,
            'project' => $project,
            'isEdit' => true,
        ]);
    }

    /**
     * Update project
     */
    public function update(int $projectId): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/projects/{$projectId}/edit");
            return;
        }

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            $this->setFlash('error', 'Project not found.');
            $this->redirect('/projects');
            return;
        }

        $data = [
            'property_id' => $this->input('property_id') ?: null,
            'title' => $this->input('title'),
            'stage' => $this->input('stage'),
            'start_date' => $this->input('start_date'),
            'end_date' => $this->input('end_date'),
            'progress' => (int) $this->input('progress', 0),
            'budget' => $this->input('budget') ?: null,
            'assigned_to' => $this->input('assigned_to') ?: null,
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'title' => 'required|min:3|max:255',
            'stage' => 'required|in:planning,foundation,construction,finishing,completed,on_hold',
            'progress' => 'numeric|min:0|max:100',
            'start_date' => 'date',
            'end_date' => 'date',
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect("/projects/{$projectId}/edit");
            return;
        }

        // Validate date range
        if ($data['start_date'] && $data['end_date'] && 
            strtotime($data['start_date']) > strtotime($data['end_date'])) {
            $this->setFlash('error', 'End date must be after start date.');
            $this->redirect("/projects/{$projectId}/edit");
            return;
        }

        $payload = Security::sanitize([
            'property_id' => $data['property_id'],
            'title' => $data['title'],
            'stage' => $data['stage'],
            'start_date' => $data['start_date'] ?: null,
            'end_date' => $data['end_date'] ?: null,
            'progress' => $data['progress'],
            'budget' => $data['budget'] ? (float) $data['budget'] : null,
            'assigned_to' => $data['assigned_to'],
        ]);

        $this->projectModel->update($projectId, $payload);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_UPDATE,
            'projects',
            $projectId,
            "Updated project: {$payload['title']}"
        );

        $this->setFlash('success', 'Project updated successfully.');
        $this->redirect('/projects');
    }

    /**
     * Delete project
     */
    public function delete(int $projectId): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/projects');
            return;
        }

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            $this->setFlash('error', 'Project not found.');
            $this->redirect('/projects');
            return;
        }

        $this->projectModel->delete($projectId);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'projects',
            $projectId,
            "Deleted project: {$project['title']}"
        );

        $this->setFlash('success', 'Project deleted successfully.');
        $this->redirect('/projects');
    }

    /**
     * Update project progress (AJAX)
     */
    public function updateProgress(int $projectId): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'message' => 'Invalid security token.']);
            return;
        }

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            $this->json(['success' => false, 'message' => 'Project not found.']);
            return;
        }

        $progress = (int) $this->input('progress', 0);
        $progress = max(0, min(100, $progress));

        $this->projectModel->updateProgress($projectId, $progress);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_UPDATE,
            'projects',
            $projectId,
            "Updated project progress to {$progress}%"
        );

        $this->json(['success' => true, 'message' => 'Progress updated successfully.', 'progress' => $progress]);
    }

    /**
     * List site reports
     */
    public function reports(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        $my = $this->input('my');
        $projectId = $this->input('project_id');
        $startDate = $this->input('start_date');
        $endDate = $this->input('end_date');

        $sql = "SELECT sr.*, 
                       p.title AS project_title,
                       p.stage AS project_stage,
                       u.full_name AS created_by_name
                FROM site_reports sr
                LEFT JOIN projects p ON sr.project_id = p.id
                LEFT JOIN users u ON sr.created_by = u.id
                WHERE 1 = 1";
        $params = [];

        if ($userRole === ROLE_FIELD && $my) {
            $sql .= " AND sr.created_by = ?";
            $params[] = $user['id'];
        } elseif ($userRole === ROLE_FIELD) {
            // Field staff see only their reports
            $sql .= " AND sr.created_by = ?";
            $params[] = $user['id'];
        }

        if ($projectId) {
            $sql .= " AND sr.project_id = ?";
            $params[] = $projectId;
        }

        if ($startDate && $endDate) {
            $sql .= " AND sr.report_date BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        $sql .= " ORDER BY sr.report_date DESC, sr.created_at DESC";
        $reports = $this->db->fetchAll($sql, $params);

        // Get projects for filter
        $projects = $this->projectModel->findAll([], 'title ASC');

        $this->render('projects/reports', [
            'pageTitle' => 'Site Reports',
            'reports' => $reports,
            'projects' => $projects,
            'filters' => [
                'my' => $my,
                'project_id' => $projectId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Show create site report form
     */
    public function createReport(): void
    {
        $projectId = $this->input('project_id');
        $projects = $this->projectModel->findAll([], 'title ASC');

        $this->render('projects/create-report', [
            'pageTitle' => 'Create Site Report',
            'projects' => $projects,
            'selectedProjectId' => $projectId,
        ]);
    }

    /**
     * Store site report
     */
    public function storeReport(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/projects/reports/create');
            return;
        }

        $data = [
            'project_id' => (int) $this->input('project_id'),
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'report_date' => $this->input('report_date'),
        ];

        $validator = new Validator();
        if (!$validator->validate($data, [
            'project_id' => 'required',
            'title' => 'required|min:3|max:255',
            'report_date' => 'required|date',
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/projects/reports/create');
            return;
        }

        // Verify project exists
        $project = $this->projectModel->find($data['project_id']);
        if (!$project) {
            $this->setFlash('error', 'Project not found.');
            $this->redirect('/projects/reports/create');
            return;
        }

        $filePath = null;
        if (!empty($_FILES['file']['name'])) {
            $upload = new FileUpload('document');
            try {
                $filename = $upload->upload($_FILES['file']);
                if ($filename) {
                    // Store relative path for web access
                    $filePath = 'uploads/documents/' . $filename;
                }
            } catch (\Exception $e) {
                $this->setFlash('error', 'File upload failed: ' . $e->getMessage());
                $this->redirect('/projects/reports/create');
                return;
            }
        }

        $payload = Security::sanitize([
            'project_id' => $data['project_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?: null,
            'report_date' => $data['report_date'],
            'file_path' => $filePath,
            'created_by' => $this->getUserId(),
        ]);

        $reportId = $this->reportModel->create($payload);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'site_reports',
            (int) $reportId,
            "Created site report: {$payload['title']}"
        );

        $this->setFlash('success', 'Site report created successfully.');
        $this->redirect('/projects/reports');
    }

    /**
     * Show site report details
     */
    public function showReport(int $reportId): void
    {
        $report = $this->reportModel->getWithRelations($reportId);
        
        if (!$report) {
            $this->setFlash('error', 'Site report not found.');
            $this->redirect('/projects/reports');
            return;
        }

        // Get project details
        $project = $this->projectModel->find($report['project_id']);

        $this->render('projects/show-report', [
            'pageTitle' => $report['title'],
            'report' => $report,
            'project' => $project,
        ]);
    }

    /**
     * Delete site report
     */
    public function deleteReport(int $reportId): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/projects/reports');
            return;
        }

        $report = $this->reportModel->find($reportId);
        if (!$report) {
            $this->setFlash('error', 'Report not found.');
            $this->redirect('/projects/reports');
            return;
        }

        // Delete file if exists
        if (!empty($report['file_path'])) {
            $fullPath = __DIR__ . '/../../public/' . ltrim($report['file_path'], '/');
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        $this->reportModel->delete($reportId);

        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'site_reports',
            $reportId,
            "Deleted site report: {$report['title']}"
        );

        $this->setFlash('success', 'Site report deleted successfully.');
        $this->redirect('/projects/reports');
    }
}

