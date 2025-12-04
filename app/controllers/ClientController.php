<?php
/**
 * Client Controller
 *
 * Manages simple client records for invoicing (stored in users table with role=client).
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\User;
use App\Utilities\Validator;
use App\Utilities\Security;

class ClientController extends BaseController
{
    /**
     * Show create client form.
     */
    public function create(): void
    {
        $this->requireAuth();
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $this->render('clients/create', [
            'pageTitle' => 'Add Client',
        ]);
    }

    /**
     * Store new client.
     */
    public function store(): void
    {
        $this->requireAuth();
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/clients/create');
            return;
        }

        $validator = new Validator();
        $data = [
            'full_name' => $this->input('full_name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
        ];

        if (!$validator->validate($data, [
            'full_name' => 'required|min:2|max:255',
            'email' => 'required|email',
        ])) {
            $this->setFlash('error', 'Please correct the highlighted errors.');
            $this->redirect('/clients/create');
            return;
        }

        $userModel = new User();

        // Ensure email is unique
        if ($userModel->findByEmail($data['email'])) {
            $this->setFlash('error', 'A client with that email already exists.');
            $this->redirect('/clients/create');
            return;
        }

        $sanitized = Security::sanitize($data);

        $payload = [
            'full_name' => $sanitized['full_name'],
            'email' => $sanitized['email'],
            'phone' => $sanitized['phone'] ?? null,
            'role' => ROLE_CLIENT,
            'unit' => null,
            'status' => USER_ACTIVE,
            // Generate a random password; client login can be added later if needed
            'password' => Security::hashPassword(Security::generateToken(8)),
        ];

        $userId = $userModel->create($payload);

        if (!$userId) {
            $this->setFlash('error', 'Failed to create client. Please try again.');
            $this->redirect('/clients/create');
            return;
        }

        $this->setFlash('success', 'Client added successfully. You can now select them when creating invoices.');
        $this->redirect('/accounting/invoices/create');
    }
}


