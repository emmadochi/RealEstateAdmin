<?php
/**
 * Office Document Controller
 *
 * Allows admin (and optionally other roles later) to upload,
 * list, preview, and download office documents.
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\OfficeDocument;
use App\Models\User;
use App\Utilities\FileUpload;
use App\Utilities\Validator;
use App\Utilities\Security;
use Exception;

class OfficeDocumentController extends BaseController
{
    private OfficeDocument $documentModel;
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->documentModel = new OfficeDocument();
        $this->userModel = new User();
    }

    /**
     * List all office documents (admin sees all, others see their own).
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';
        $search = trim((string) $this->input('search'));

        if ($userRole === ROLE_ADMIN) {
            $documents = $search !== ''
                ? $this->documentModel->search($search)
                : $this->documentModel->getLatest(100);
        } else {
            $userId = (int) $user['id'];
            $documents = $search !== ''
                ? $this->documentModel->search($search, $userId)
                : $this->documentModel->findByUploader($userId, 100);
        }

        // Attach uploader names
        foreach ($documents as &$doc) {
            $uploader = $this->userModel->find($doc['uploaded_by']);
            $doc['uploader_name'] = $uploader['full_name'] ?? 'Unknown';
        }

        $this->render('documents/index', [
            'pageTitle' => 'Office Documents',
            'documents' => $documents,
            'search' => $search,
        ]);
    }

    /**
     * Show upload form.
     */
    public function create(): void
    {
        $this->render('documents/create', [
            'pageTitle' => 'Upload Office Document',
        ]);
    }

    /**
     * Store uploaded document.
     */
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/office-documents/create');
            return;
        }

        $validator = new Validator();
        $data = [
            'title' => $this->input('title'),
            'description' => $this->input('description'),
        ];

        $rules = [
            'title' => 'required|min:3|max:255',
        ];

        if (!$validator->validate($data, $rules)) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/office-documents/create');
            return;
        }

        if (!isset($_FILES['document'])) {
            $this->setFlash('error', 'Please select a document to upload.');
            $this->redirect('/office-documents/create');
            return;
        }

        try {
            $upload = new FileUpload('document');
            $file = $_FILES['document'];
            $filename = $upload->upload($file, 'office_doc_' . time());

            $safeData = Security::sanitize($data);

            $this->documentModel->create([
                'title' => $safeData['title'],
                'description' => $safeData['description'] ?? null,
                'file_path' => $filename,
                'file_name' => $file['name'],
                'file_type' => $file['type'] ?? '',
                'file_size' => $file['size'] ?? null,
                'uploaded_by' => $this->getUserId(),
            ]);

            $this->setFlash('success', 'Document uploaded successfully.');
            $this->redirect('/office-documents');
        } catch (Exception $e) {
            $this->setFlash('error', 'Upload failed: ' . $e->getMessage());
            $this->redirect('/office-documents/create');
        }
    }

    /**
     * Preview a document (where possible).
     */
    public function preview(int $id): void
    {
        $document = $this->documentModel->find($id);

        if (!$document) {
            $this->setFlash('error', 'Document not found.');
            $this->redirect('/office-documents');
            return;
        }

        $this->render('documents/preview', [
            'pageTitle' => 'Preview Document',
            'document' => $document,
        ]);
    }

    /**
     * Download a document.
     */
    public function download(int $id): void
    {
        $document = $this->documentModel->find($id);

        if (!$document) {
            $this->setFlash('error', 'Document not found.');
            $this->redirect('/office-documents');
            return;
        }

        $config = require __DIR__ . '/../../config/config.php';
        // FileUpload stores documents under public/uploads/documents
        $filePath = __DIR__ . '/../../public/uploads/documents/' . $document['file_path'];

        if (!file_exists($filePath)) {
            $this->setFlash('error', 'File is missing on the server.');
            $this->redirect('/office-documents');
            return;
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($document['file_name']) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));

        readfile($filePath);
        exit;
    }
}


