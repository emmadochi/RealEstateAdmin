<?php
/**
 * Proposal Controller
 * 
 * Handles proposal submission, listing, and approval workflow
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Proposal;
use App\Models\User;
use App\Models\ActivityLog;
use App\Utilities\Validator;
use App\Utilities\FileUpload;
use App\Utilities\Security;
use Exception;

class ProposalController extends BaseController
{
    private $proposalModel;
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->proposalModel = new Proposal();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }

    /**
     * List all proposals
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get filters
        $status = $this->input('status');
        $myProposals = $this->input('my');

        // Get proposals based on role
        if ($userRole === ROLE_ADMIN) {
            // Admin sees all proposals
            $proposals = $status 
                ? $this->proposalModel->findByStatus($status) 
                : $this->proposalModel->findAll([], 'created_at DESC');
        } elseif ($myProposals) {
            // User's own proposals
            $proposals = $this->proposalModel->findBySubmitter($user['id']);
        } else {
            // Heads see their own proposals
            $proposals = $this->proposalModel->findBySubmitter($user['id']);
        }

        // Get submitter names
        foreach ($proposals as &$proposal) {
            $submitter = $this->userModel->find($proposal['submitted_by']);
            $proposal['submitter_name'] = $submitter['full_name'] ?? 'Unknown';
            
            if ($proposal['reviewed_by']) {
                $reviewer = $this->userModel->find($proposal['reviewed_by']);
                $proposal['reviewer_name'] = $reviewer['full_name'] ?? 'Unknown';
            }
        }

        $this->render('proposals/index', [
            'pageTitle' => 'Proposals',
            'proposals' => $proposals,
            'currentFilters' => [
                'status' => $status,
                'my' => $myProposals
            ]
        ]);
    }

    /**
     * Show proposal submission form
     */
    public function create(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only heads of departments can submit proposals
        $allowedRoles = [
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ];

        if (!in_array($userRole, $allowedRoles) && $userRole !== ROLE_ADMIN) {
            $this->setFlash('error', 'Only heads of departments can submit proposals.');
            $this->redirect('/proposals');
            return;
        }

        $this->render('proposals/create', [
            'pageTitle' => 'Submit Proposal'
        ]);
    }

    /**
     * Store new proposal
     */
    public function store(): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/proposals/create');
            return;
        }

        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only heads of departments can submit proposals
        $allowedRoles = [
            ROLE_HEAD_MARKETER,
            ROLE_HEAD_MEDIA,
            ROLE_HEAD_ACCOUNTING,
            ROLE_HEAD_FIELD
        ];

        if (!in_array($userRole, $allowedRoles) && $userRole !== ROLE_ADMIN) {
            $this->setFlash('error', 'Only heads of departments can submit proposals.');
            $this->redirect('/proposals');
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'title' => $this->input('title'),
            'description' => $this->input('description')
        ];

        if (!$validator->validate($data, [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10'
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/proposals/create');
            return;
        }

        // Validate file upload
        if (!isset($_FILES['proposal_file']) || $_FILES['proposal_file']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'Please select a valid file to upload.');
            $this->redirect('/proposals/create');
            return;
        }

        try {
            // Determine file type and upload
            $file = $_FILES['proposal_file'];
            $mimeType = $file['type'];
            
            // Determine upload type based on file
            $uploadType = 'document'; // Default for PDFs and DOCs
            if (strpos($mimeType, 'image/') === 0) {
                $uploadType = 'image';
            }

            // Upload file
            $upload = new FileUpload($uploadType);
            $filename = $upload->upload($file, 'proposal_' . time());

            // Get file extension for file_type
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $fileType = 'document';
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $fileType = 'image';
            } elseif ($extension === 'pdf') {
                $fileType = 'pdf';
            } elseif (in_array($extension, ['doc', 'docx'])) {
                $fileType = 'document';
            }

            // Sanitize data
            $data = Security::sanitize($data);

            // Create proposal record
            $proposalId = $this->proposalModel->create([
                'title' => $data['title'],
                'description' => $data['description'],
                'file_path' => $filename,
                'file_type' => $fileType,
                'file_name' => $file['name'],
                'file_size' => $file['size'],
                'submitted_by' => $this->getUserId(),
                'status' => 'pending'
            ]);

            // Log activity
            $this->activityLog->logAction(
                $this->getUserId(),
                ACTION_CREATE,
                'proposals',
                $proposalId,
                "Submitted proposal: {$data['title']}"
            );

            $this->setFlash('success', 'Proposal submitted successfully! It will be reviewed by admin.');
            $this->redirect('/proposals');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'Upload failed: ' . $e->getMessage());
            $this->redirect('/proposals/create');
        }
    }

    /**
     * Show proposal details
     */
    public function show(int $id): void
    {
        $proposal = $this->proposalModel->getWithSubmitter($id);

        if (!$proposal) {
            $this->setFlash('error', 'Proposal not found.');
            $this->redirect('/proposals');
            return;
        }

        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin and the submitter can view
        if ($userRole !== ROLE_ADMIN && $proposal['submitted_by'] !== $user['id']) {
            $this->setFlash('error', 'You do not have permission to view this proposal.');
            $this->redirect('/proposals');
            return;
        }

        $this->render('proposals/show', [
            'pageTitle' => $proposal['title'],
            'proposal' => $proposal,
            'isAdmin' => $userRole === ROLE_ADMIN
        ]);
    }

    /**
     * Approve proposal (Admin only)
     */
    public function approve(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/proposals');
            return;
        }

        $user = $this->getUser();
        if ($user['role'] !== ROLE_ADMIN) {
            $this->setFlash('error', 'Only admin can approve proposals.');
            $this->redirect('/proposals');
            return;
        }

        $proposal = $this->proposalModel->find($id);
        
        if (!$proposal) {
            $this->setFlash('error', 'Proposal not found.');
            $this->redirect('/proposals');
            return;
        }

        $reviewNotes = Security::sanitize($this->input('review_notes'));

        $this->proposalModel->approve($id, $this->getUserId(), $reviewNotes);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_APPROVE,
            'proposals',
            $id,
            "Approved proposal: {$proposal['title']}"
        );

        $this->setFlash('success', 'Proposal approved successfully!');
        $this->redirect('/proposals/' . $id);
    }

    /**
     * Reject proposal (Admin only)
     */
    public function reject(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/proposals');
            return;
        }

        $user = $this->getUser();
        if ($user['role'] !== ROLE_ADMIN) {
            $this->setFlash('error', 'Only admin can reject proposals.');
            $this->redirect('/proposals');
            return;
        }

        $proposal = $this->proposalModel->find($id);
        
        if (!$proposal) {
            $this->setFlash('error', 'Proposal not found.');
            $this->redirect('/proposals');
            return;
        }

        $reviewNotes = Security::sanitize($this->input('review_notes'));

        if (empty($reviewNotes)) {
            $this->setFlash('error', 'Please provide a reason for rejection.');
            $this->redirect('/proposals/' . $id);
            return;
        }

        $this->proposalModel->reject($id, $this->getUserId(), $reviewNotes);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_REJECT,
            'proposals',
            $id,
            "Rejected proposal: {$proposal['title']}"
        );

        $this->setFlash('success', 'Proposal rejected.');
        $this->redirect('/proposals/' . $id);
    }

    /**
     * Delete proposal
     */
    public function delete(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/proposals');
            return;
        }

        $proposal = $this->proposalModel->find($id);
        
        if (!$proposal) {
            $this->setFlash('error', 'Proposal not found.');
            $this->redirect('/proposals');
            return;
        }

        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Only admin or submitter can delete
        if ($userRole !== ROLE_ADMIN && $proposal['submitted_by'] !== $user['id']) {
            $this->setFlash('error', 'You do not have permission to delete this proposal.');
            $this->redirect('/proposals');
            return;
        }

        // Delete file
        $uploadType = $proposal['file_type'] === 'image' ? 'image' : 'document';
        $upload = new FileUpload($uploadType);
        $upload->delete($proposal['file_path']);

        // Delete record
        $this->proposalModel->delete($id);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'proposals',
            $id,
            "Deleted proposal: {$proposal['title']}"
        );

        $this->setFlash('success', 'Proposal deleted successfully!');
        $this->redirect('/proposals');
    }
}

