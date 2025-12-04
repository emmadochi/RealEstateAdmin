<?php
/**
 * Media Controller
 * 
 * Handles media asset management and request system
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\MediaAsset;
use App\Models\MediaRequest;
use App\Models\User;
use App\Models\ActivityLog;
use App\Utilities\Validator;
use App\Utilities\FileUpload;
use App\Utilities\Security;

class MediaController extends BaseController
{
    private $assetModel;
    private $requestModel;
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->assetModel = new MediaAsset();
        $this->requestModel = new MediaRequest();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }

    /**
     * List all media assets
     */
    public function assets(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get filters
        $fileType = $this->input('file_type');
        $search = $this->input('search');
        $dateFrom = $this->input('date_from');
        $dateTo = $this->input('date_to');

        // Get assets based on role
        if ($userRole === ROLE_MEDIA) {
            // Media staff see only their uploads
            $assets = $this->assetModel->findByUploader($user['id']);
        } else {
            // Head and admin see all
            $assets = $this->assetModel->findAll([], 'created_at DESC');
        }

        // Apply filters
        if ($fileType) {
            $assets = array_filter($assets, function($asset) use ($fileType) {
                return strpos($asset['file_type'], $fileType) !== false;
            });
        }

        if ($search) {
            $assets = array_filter($assets, function($asset) use ($search) {
                return stripos($asset['title'], $search) !== false;
            });
        }

        if ($dateFrom && $dateTo) {
            $assets = array_filter($assets, function($asset) use ($dateFrom, $dateTo) {
                $assetDate = date('Y-m-d', strtotime($asset['created_at']));
                return $assetDate >= $dateFrom && $assetDate <= $dateTo;
            });
        }

        // Get uploader names
        foreach ($assets as &$asset) {
            $uploader = $this->userModel->find($asset['uploaded_by']);
            $asset['uploader_name'] = $uploader['full_name'] ?? 'Unknown';
        }

        $this->render('media/assets', [
            'pageTitle' => 'Media Assets',
            'assets' => $assets,
            'currentFilters' => [
                'file_type' => $fileType,
                'search' => $search,
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ]
        ]);
    }

    /**
     * Show upload form
     */
    public function showUpload(): void
    {
        $this->render('media/upload', [
            'pageTitle' => 'Upload Media Asset'
        ]);
    }

    /**
     * Handle asset upload
     */
    public function upload(): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/media/upload');
            return;
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'Please select a valid file.');
            $this->redirect('/media/upload');
            return;
        }

        try {
            // Determine file type
            $fileType = $this->getFileType($_FILES['file']['type']);
            $uploadType = $fileType === 'video' ? 'media' : 'image';

            // Upload file
            $upload = new FileUpload($uploadType);
            $filename = $upload->upload($_FILES['file'], $this->input('title') ?: null);

            // Create asset record
            $assetId = $this->assetModel->create([
                'title' => $this->input('title') ?: pathinfo($_FILES['file']['name'], PATHINFO_FILENAME),
                'file_path' => $filename,
                'file_type' => $_FILES['file']['type'],
                'file_size' => $_FILES['file']['size'],
                'request_id' => $this->input('request_id') ?: null,
                'uploaded_by' => $this->getUserId()
            ]);

            // Log activity
            $this->activityLog->logAction(
                $this->getUserId(),
                ACTION_UPLOAD,
                'media_assets',
                $assetId,
                "Uploaded media asset: {$filename}"
            );

            $this->setFlash('success', 'Media asset uploaded successfully!');
            $this->redirect('/media/assets');
            
        } catch (Exception $e) {
            $this->setFlash('error', 'Upload failed: ' . $e->getMessage());
            $this->redirect('/media/upload');
        }
    }

    /**
     * Delete asset
     */
    public function deleteAsset(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
            return;
        }

        $asset = $this->assetModel->find($id);
        
        if (!$asset) {
            $this->json(['success' => false, 'message' => 'Asset not found'], 404);
            return;
        }

        // Delete file
        $filePath = __DIR__ . '/../../uploads/media/' . $asset['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete record
        $this->assetModel->delete($id);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'media_assets',
            $id,
            "Deleted media asset: {$asset['title']}"
        );

        $this->json(['success' => true, 'message' => 'Asset deleted successfully']);
    }

    /**
     * List media requests
     */
    public function requests(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get filters
        $status = $this->input('status');
        $myRequests = $this->input('my');

        // Get requests based on role
        if ($userRole === ROLE_HEAD_MEDIA) {
            // Head sees all requests
            $requests = $status ? $this->requestModel->findByStatus($status) : $this->requestModel->findAll([], 'created_at DESC');
        } elseif ($myRequests) {
            // User's own requests
            $requests = $this->requestModel->findByRequester($user['id']);
        } else {
            // Media staff see assigned requests
            $requests = $this->requestModel->findByAssignee($user['id']);
        }

        // Get requester and assignee names
        foreach ($requests as &$request) {
            $requester = $this->userModel->find($request['requested_by']);
            $request['requester_name'] = $requester['full_name'] ?? 'Unknown';
            
            if ($request['assigned_to']) {
                $assignee = $this->userModel->find($request['assigned_to']);
                $request['assignee_name'] = $assignee['full_name'] ?? 'Unknown';
            }
        }

        $this->render('media/requests', [
            'pageTitle' => 'Media Requests',
            'requests' => $requests,
            'currentFilters' => [
                'status' => $status,
                'my' => $myRequests
            ]
        ]);
    }

    /**
     * Show request form
     */
    public function showRequestForm(): void
    {
        $mediaStaff = $this->userModel->getByRole(ROLE_MEDIA);

        $this->render('media/request-form', [
            'pageTitle' => 'Request Media Asset',
            'mediaStaff' => $mediaStaff
        ]);
    }

    /**
     * Create media request
     */
    public function createRequest(): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/media/requests/create');
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'type' => $this->input('type'),
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'assigned_to' => $this->input('assigned_to') ?: null
        ];

        if (!$validator->validate($data, [
            'type' => 'required',
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10'
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/media/requests/create');
            return;
        }

        // Sanitize data
        $data = Security::sanitize($data);
        $data['requested_by'] = $this->getUserId();
        $data['status'] = MEDIA_REQUEST_PENDING;

        // Create request
        $requestId = $this->requestModel->create($data);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'media_requests',
            $requestId,
            "Created media request: {$data['title']}"
        );

        $this->setFlash('success', 'Media request created successfully!');
        $this->redirect('/media/requests');
    }

    /**
     * Show request details
     */
    public function showRequest(int $id): void
    {
        $request = $this->requestModel->getWithAssets($id);

        if (!$request) {
            $this->setFlash('error', 'Request not found.');
            $this->redirect('/media/requests');
            return;
        }

        // Get requester and assignee info
        $requester = $this->userModel->find($request['requested_by']);
        $request['requester_name'] = $requester['full_name'] ?? 'Unknown';

        if ($request['assigned_to']) {
            $assignee = $this->userModel->find($request['assigned_to']);
            $request['assignee_name'] = $assignee['full_name'] ?? 'Unknown';
        }

        if ($request['approved_by']) {
            $approver = $this->userModel->find($request['approved_by']);
            $request['approver_name'] = $approver['full_name'] ?? 'Unknown';
        }

        $this->render('media/request-detail', [
            'pageTitle' => $request['title'],
            'request' => $request
        ]);
    }

    /**
     * Approve request
     */
    public function approveRequest(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/media/requests');
            return;
        }

        $request = $this->requestModel->find($id);
        
        if (!$request) {
            $this->setFlash('error', 'Request not found.');
            $this->redirect('/media/requests');
            return;
        }

        $this->requestModel->approveRequest($id, $this->getUserId());

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_APPROVE,
            'media_requests',
            $id,
            "Approved media request: {$request['title']}"
        );

        $this->setFlash('success', 'Request approved successfully!');
        $this->redirect('/media/requests');
    }

    /**
     * Reject request
     */
    public function rejectRequest(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/media/requests');
            return;
        }

        $request = $this->requestModel->find($id);
        
        if (!$request) {
            $this->setFlash('error', 'Request not found.');
            $this->redirect('/media/requests');
            return;
        }

        $this->requestModel->rejectRequest($id, $this->getUserId());

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_REJECT,
            'media_requests',
            $id,
            "Rejected media request: {$request['title']}"
        );

        $this->setFlash('success', 'Request rejected.');
        $this->redirect('/media/requests');
    }

    /**
     * Complete request
     */
    public function completeRequest(int $id): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
            return;
        }

        $this->requestModel->completeRequest($id);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            'complete',
            'media_requests',
            $id,
            "Completed media request"
        );

        $this->json(['success' => true, 'message' => 'Request marked as completed']);
    }

    /**
     * Get file type from MIME type
     * 
     * @param string $mimeType
     * @return string
     */
    private function getFileType(string $mimeType): string
    {
        if (strpos($mimeType, 'image/') === 0) {
            return 'image';
        } elseif (strpos($mimeType, 'video/') === 0) {
            return 'video';
        } else {
            return 'document';
        }
    }
}

