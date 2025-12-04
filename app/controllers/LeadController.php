<?php
/**
 * Lead Controller
 * 
 * Handles lead CRUD operations, CSV import, and assignment
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\User;
use App\Models\ActivityLog;
use App\Utilities\Validator;
use App\Utilities\FileUpload;
use App\Utilities\CSVProcessor;
use App\Utilities\Security;

class LeadController extends BaseController
{
    private $leadModel;
    private $noteModel;
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->leadModel = new Lead();
        $this->noteModel = new LeadNote();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }

    /**
     * List all leads
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get filters
        $status = $this->input('status');
        $search = $this->input('search');
        $marketerId = $this->input('marketer_id');
        $followupDue = $this->input('followup_due');

        // Build query conditions
        $conditions = [];
        if ($status) {
            $conditions['status'] = $status;
        }
        if ($marketerId) {
            $conditions['marketer_id'] = $marketerId;
        }

        // Get leads based on role
        if ($userRole === ROLE_MARKETER) {
            // Marketers see only their leads
            $leads = $this->leadModel->findByMarketer($user['id']);
        } elseif ($followupDue) {
            // Get follow-ups due
            $leads = $this->leadModel->getFollowupsDue($userRole === ROLE_HEAD_MARKETER ? null : $user['id']);
        } else {
            // Head and admin see all
            $leads = $this->leadModel->findAll($conditions, 'created_at DESC');
        }

        // Apply search if provided
        if ($search) {
            $leads = array_filter($leads, function($lead) use ($search) {
                return stripos($lead['full_name'], $search) !== false 
                    || stripos($lead['email'] ?? '', $search) !== false
                    || stripos($lead['phone'], $search) !== false;
            });
        }

        // Get marketers for filter dropdown
        $marketers = $this->userModel->getByRole(ROLE_MARKETER);

        // Format data for display
        $tableData = [];
        foreach ($leads as $lead) {
            $tableData[] = [
                'id' => $lead['id'],
                'full_name' => $lead['full_name'],
                'phone' => $lead['phone'],
                'email' => $lead['email'] ?? '-',
                'interest' => $lead['interest'] ?? '-',
                'source' => $lead['source'] ?? '-',
                'status' => ucfirst(str_replace('_', ' ', $lead['status'])),
                'score' => $lead['score'] ?? 0,
                'next_followup' => $lead['next_followup'] ? date('M d, Y', strtotime($lead['next_followup'])) : '-',
                'created_at' => date('M d, Y', strtotime($lead['created_at']))
            ];
        }

        $this->render('leads/index', [
            'pageTitle' => 'Leads',
            'leads' => $tableData,
            'marketers' => $marketers,
            'currentFilters' => [
                'status' => $status,
                'search' => $search,
                'marketer_id' => $marketerId,
                'followup_due' => $followupDue
            ]
        ]);
    }

    /**
     * Show create lead form
     */
    public function create(): void
    {
        $marketers = $this->userModel->getByRole(ROLE_MARKETER);

        $this->render('leads/create', [
            'pageTitle' => 'Add New Lead',
            'marketers' => $marketers
        ]);
    }

    /**
     * Store new lead
     */
    public function store(): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/leads/create');
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'phone' => $this->input('phone'),
            'email' => $this->input('email'),
            'interest' => $this->input('interest'),
            'source' => $this->input('source'),
            'status' => $this->input('status', LEAD_NEW),
            'marketer_id' => $this->input('marketer_id') ?: null,
            'next_followup' => $this->input('next_followup') ?: null
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'phone' => 'required|phone',
            'email' => 'email',
            'status' => 'required'
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/leads/create');
            return;
        }

        // Sanitize data
        $data = Security::sanitize($data);

        // Create lead
        $leadId = $this->leadModel->create($data);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'leads',
            $leadId,
            "Created lead: {$data['full_name']}"
        );

        $this->setFlash('success', 'Lead created successfully!');
        $this->redirect('/leads');
    }

    /**
     * Show lead details
     */
    public function show(int $id): void
    {
        $lead = $this->leadModel->getWithNotes($id);

        if (!$lead) {
            $this->setFlash('error', 'Lead not found.');
            $this->redirect('/leads');
            return;
        }

        // Get marketer info
        if ($lead['marketer_id']) {
            $marketer = $this->userModel->find($lead['marketer_id']);
            $lead['marketer_name'] = $marketer['full_name'] ?? 'Unknown';
        }

        // Get marketers for assignment
        $marketers = $this->userModel->getByRole(ROLE_MARKETER);

        $this->render('leads/show', [
            'pageTitle' => $lead['full_name'],
            'lead' => $lead,
            'marketers' => $marketers
        ]);
    }

    /**
     * Show edit lead form
     */
    public function edit(int $id): void
    {
        $lead = $this->leadModel->find($id);

        if (!$lead) {
            $this->setFlash('error', 'Lead not found.');
            $this->redirect('/leads');
            return;
        }

        $marketers = $this->userModel->getByRole(ROLE_MARKETER);

        $this->render('leads/edit', [
            'pageTitle' => 'Edit Lead',
            'lead' => $lead,
            'marketers' => $marketers
        ]);
    }

    /**
     * Update lead
     */
    public function update(int $id): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/leads/{$id}/edit");
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'phone' => $this->input('phone'),
            'email' => $this->input('email'),
            'interest' => $this->input('interest'),
            'source' => $this->input('source'),
            'status' => $this->input('status'),
            'marketer_id' => $this->input('marketer_id') ?: null,
            'next_followup' => $this->input('next_followup') ?: null,
            'score' => $this->input('score', 0)
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'phone' => 'required|phone',
            'email' => 'email',
            'status' => 'required'
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect("/leads/{$id}/edit");
            return;
        }

        // Sanitize data
        $data = Security::sanitize($data);

        // Update lead
        $this->leadModel->update($id, $data);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_UPDATE,
            'leads',
            $id,
            "Updated lead: {$data['full_name']}"
        );

        $this->setFlash('success', 'Lead updated successfully!');
        $this->redirect('/leads');
    }

    /**
     * Delete lead
     */
    public function delete(int $id): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/leads');
            return;
        }

        $lead = $this->leadModel->find($id);
        
        if (!$lead) {
            $this->setFlash('error', 'Lead not found.');
            $this->redirect('/leads');
            return;
        }

        // Delete notes first
        $notes = $this->noteModel->findByLead($id);
        foreach ($notes as $note) {
            $this->noteModel->delete($note['id']);
        }

        // Delete lead
        $this->leadModel->delete($id);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'leads',
            $id,
            "Deleted lead: {$lead['full_name']}"
        );

        $this->setFlash('success', 'Lead deleted successfully!');
        $this->redirect('/leads');
    }

    /**
     * Assign lead to marketer
     */
    public function assign(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
            return;
        }

        $marketerId = $this->input('marketer_id');
        
        if (!$marketerId) {
            $this->json(['success' => false, 'message' => 'Marketer ID required'], 400);
            return;
        }

        $this->leadModel->assignToMarketer($id, $marketerId);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            'assign',
            'leads',
            $id,
            "Assigned lead to marketer"
        );

        $this->json(['success' => true, 'message' => 'Lead assigned successfully']);
    }

    /**
     * Add note to lead
     */
    public function addNote(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
            return;
        }

        $note = $this->input('note');
        
        if (empty($note)) {
            $this->json(['success' => false, 'message' => 'Note is required'], 400);
            return;
        }

        $this->noteModel->addNote($id, Security::sanitize($note), $this->getUserId());

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            'add_note',
            'leads',
            $id,
            "Added note to lead"
        );

        $this->json(['success' => true, 'message' => 'Note added successfully']);
    }

    /**
     * Show CSV import form
     */
    public function showImport(): void
    {
        $this->render('leads/import', [
            'pageTitle' => 'Import Leads from CSV'
        ]);
    }

    /**
     * Process CSV import
     */
    public function importCSV(): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/leads/import');
            return;
        }

        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'Please select a valid CSV file.');
            $this->redirect('/leads/import');
            return;
        }

        try {
            // Upload CSV file
            $upload = new FileUpload('document');
            $filename = $upload->upload($_FILES['csv_file'], 'leads_import_' . time());
            $filePath = __DIR__ . '/../../uploads/documents/' . $filename;

            // Process CSV
            $csvProcessor = new CSVProcessor();
            $rows = $csvProcessor->parse($filePath, true);
            $rows = $csvProcessor->clean($rows);

            // Validate structure
            $requiredColumns = ['full_name', 'phone'];
            $structureErrors = $csvProcessor->validateStructure($rows, $requiredColumns);
            
            if (!empty($structureErrors)) {
                unlink($filePath);
                $this->setFlash('error', 'CSV structure error: ' . implode(', ', $structureErrors));
                $this->redirect('/leads/import');
                return;
            }

            // Validate data
            $rules = [
                'full_name' => 'required|min:2',
                'phone' => 'required|phone',
                'email' => 'email'
            ];
            $dataErrors = $csvProcessor->validateData($rows, $rules);
            
            if (!empty($dataErrors)) {
                unlink($filePath);
                $this->setFlash('error', 'CSV validation errors: ' . implode('; ', array_slice($dataErrors, 0, 5)));
                $this->redirect('/leads/import');
                return;
            }

            // Import leads
            $imported = 0;
            $skipped = 0;
            
            foreach ($rows as $row) {
                // Check if lead already exists (by phone or email)
                $existing = null;
                if (!empty($row['phone'])) {
                    $existing = $this->leadModel->findOne(['phone' => $row['phone']]);
                }
                if (!$existing && !empty($row['email'])) {
                    $existing = $this->leadModel->findOne(['email' => $row['email']]);
                }

                if ($existing) {
                    $skipped++;
                    continue;
                }

                // Create lead
                $leadData = [
                    'full_name' => $row['full_name'],
                    'phone' => $row['phone'],
                    'email' => $row['email'] ?? null,
                    'interest' => $row['interest'] ?? null,
                    'source' => $row['source'] ?? 'csv_import',
                    'status' => $row['status'] ?? LEAD_NEW,
                    'marketer_id' => !empty($row['marketer_id']) ? (int)$row['marketer_id'] : null,
                    'next_followup' => !empty($row['next_followup']) ? $row['next_followup'] : null
                ];

                $leadData = Security::sanitize($leadData);
                $this->leadModel->create($leadData);
                $imported++;
            }

            // Delete uploaded file
            unlink($filePath);

            // Log activity
            $this->activityLog->logAction(
                $this->getUserId(),
                ACTION_UPLOAD,
                'leads',
                null,
                "Imported {$imported} leads from CSV (skipped {$skipped} duplicates)"
            );

            $this->setFlash('success', "Successfully imported {$imported} leads. {$skipped} duplicates skipped.");
            $this->redirect('/leads');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'Import failed: ' . $e->getMessage());
            $this->redirect('/leads/import');
        }
    }

    /**
     * Export leads to CSV
     */
    public function export(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get leads based on role
        if ($userRole === ROLE_MARKETER) {
            $leads = $this->leadModel->findByMarketer($user['id']);
        } else {
            $leads = $this->leadModel->findAll([], 'created_at DESC');
        }

        // Format for export
        $exportData = [];
        foreach ($leads as $lead) {
            $exportData[] = [
                'full_name' => $lead['full_name'],
                'phone' => $lead['phone'],
                'email' => $lead['email'] ?? '',
                'interest' => $lead['interest'] ?? '',
                'source' => $lead['source'] ?? '',
                'status' => $lead['status'],
                'score' => $lead['score'] ?? 0,
                'next_followup' => $lead['next_followup'] ?? '',
                'created_at' => $lead['created_at']
            ];
        }

        $headers = ['full_name', 'phone', 'email', 'interest', 'source', 'status', 'score', 'next_followup', 'created_at'];
        $csvProcessor = new CSVProcessor();
        $csvProcessor->export($exportData, $headers, 'leads_export_' . date('Y-m-d') . '.csv');
    }
}

