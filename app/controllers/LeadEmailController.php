<?php
/**
 * LeadEmail Controller
 * 
 * Handles email sending to leads, template management, and email tracking
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Lead;
use App\Models\EmailTemplate;
use App\Models\EmailLog;
use App\Models\ActivityLog;
use App\Utilities\Mailer;
use App\Utilities\Validator;
use App\Utilities\Security;
use App\Utilities\AIService;
use App\Models\LeadScore;
use Exception;

class LeadEmailController extends BaseController
{
    private $leadModel;
    private $templateModel;
    private $emailLogModel;
    private $mailer;
    private $activityLog;
    private $aiService;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        // Allow Admin, Head of Marketing, and Marketers
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_MARKETER, ROLE_MARKETER]);
        
        $this->leadModel = new Lead();
        $this->templateModel = new EmailTemplate();
        $this->emailLogModel = new EmailLog();
        $this->mailer = new Mailer();
        $this->activityLog = new ActivityLog();
        $this->aiService = new AIService();
    }

    /**
     * Show email compose form
     * 
     * @param int|null $id Lead ID route parameter (optional)
     */
    public function compose(?int $id = null): void
    {
        // Ensure standard layout is used (not ajax/partial)
        $this->view->setLayout('main');

        $leadId = $id ?? $this->input('lead_id');
        $lead = null;
        $bestContactTime = null;
        
        if ($leadId) {
            $lead = $this->leadModel->find($leadId);
            if (!$lead) {
                $this->redirect('/leads')->with('error', 'Lead not found');
                return;
            }

            // Attempt to fetch best contact time via AI (non-blocking)
            try {
                $bestContactTime = $this->aiService->getBestContactTime($lead);
                if ($bestContactTime) {
                    $lead['best_contact_time'] = $bestContactTime;
                }
            } catch (Exception $e) {
                // Do not block compose if AI is unavailable
            }
        }

        $templates = $this->templateModel->getActiveTemplates();
        $availableTokens = $this->templateModel->getAvailableTokens();
        
        $this->view('lead-emails/compose', [
            'lead' => $lead,
            'templates' => $templates,
            'availableTokens' => $availableTokens,
        ]);
    }

    /**
     * Send email to lead(s)
     */
    public function send(): void
    {
        // Validate CSRF token
        if (!Security::validateCsrfToken($this->input('_token'))) {
            $this->jsonResponse(['success' => false, 'error' => 'Invalid security token'], 403);
            return;
        }

        $user = $this->getUser();
        $leadId = $this->input('lead_id');
        $subject = $this->input('subject');
        $body = $this->input('body');
        $templateId = $this->input('template_id') ?: null;

        // Validation
        $validator = new Validator();
        $validator->required($leadId, 'Lead is required');
        $validator->required($subject, 'Subject is required');
        $validator->required($body, 'Email body is required');

        if (!$validator->isValid()) {
            $this->jsonResponse(['success' => false, 'errors' => $validator->getErrors()], 400);
            return;
        }

        // Get lead
        $lead = $this->leadModel->find($leadId);
        if (!$lead || empty($lead['email'])) {
            $this->jsonResponse(['success' => false, 'error' => 'Lead not found or has no email address'], 404);
            return;
        }

        // Replace tokens if template is used
        if ($templateId) {
            $template = $this->templateModel->find($templateId);
            if ($template) {
                $subject = $this->templateModel->replaceTokens($subject, $lead, $user);
                $body = $this->templateModel->replaceTokens($body, $lead, $user);
            }
        } else {
            // Replace tokens in custom email
            $subject = $this->mailer->replaceTokens($subject, $lead, $user);
            $body = $this->mailer->replaceTokens($body, $lead, $user);
        }

        // Send email
        $result = $this->mailer->sendToLead($leadId, $subject, $body, $user['id'], $templateId);

        if ($result['success']) {
            // Re-score lead after email interaction
            $this->recalculateLeadScore($leadId);

            // Log activity
            $this->activityLog->log(
                $user['id'],
                'email_sent',
                "Sent email to lead: {$lead['full_name']}",
                ['lead_id' => $leadId, 'email_log_id' => $result['email_log_id']]
            );

            $this->jsonResponse([
                'success' => true,
                'message' => 'Email sent successfully',
                'email_log_id' => $result['email_log_id']
            ]);
        } else {
            $this->jsonResponse(['success' => false, 'error' => $result['error'] ?? 'Failed to send email'], 500);
        }
    }

    /**
     * Alias for json() method
     */
    protected function jsonResponse($data, int $statusCode = 200): void
    {
        $this->json($data, $statusCode);
    }

    /**
     * Alias for render() method
     */
    protected function view(string $viewName, array $data = []): void
    {
        $this->render($viewName, $data);
    }

    /**
     * Send bulk emails
     */
    public function sendBulk(): void
    {
        // Validate CSRF token
        if (!Security::validateCsrfToken($this->input('_token'))) {
            $this->jsonResponse(['success' => false, 'error' => 'Invalid security token'], 403);
            return;
        }

        $user = $this->getUser();
        $leadIds = $this->input('lead_ids', []);
        $subject = $this->input('subject');
        $body = $this->input('body');
        $templateId = $this->input('template_id') ?: null;

        // Validation
        $validator = new Validator();
        $validator->required($leadIds, 'At least one lead must be selected');
        $validator->required($subject, 'Subject is required');
        $validator->required($body, 'Email body is required');

        if (!$validator->isValid()) {
            $this->jsonResponse(['success' => false, 'errors' => $validator->getErrors()], 400);
            return;
        }

        if (!is_array($leadIds)) {
            $leadIds = explode(',', $leadIds);
        }
        // Remove empties and dedupe
        $leadIds = array_values(array_unique(array_filter($leadIds, fn($id) => !empty($id))));

        if (empty($leadIds)) {
            $this->jsonResponse(['success' => false, 'error' => 'No leads selected'], 400);
            return;
        }

        $results = [];
        $successCount = 0;
        $failCount = 0;

        foreach ($leadIds as $leadId) {
            $lead = $this->leadModel->find($leadId);
            if (!$lead || empty($lead['email'])) {
                $results[$leadId] = ['success' => false, 'error' => 'Lead not found or has no email'];
                $failCount++;
                continue;
            }

            // Replace tokens
            $finalSubject = $subject;
            $finalBody = $body;
            
            if ($templateId) {
                $template = $this->templateModel->find($templateId);
                if ($template) {
                    $finalSubject = $this->templateModel->replaceTokens($subject, $lead, $user);
                    $finalBody = $this->templateModel->replaceTokens($body, $lead, $user);
                }
            } else {
                $finalSubject = $this->mailer->replaceTokens($subject, $lead, $user);
                $finalBody = $this->mailer->replaceTokens($body, $lead, $user);
            }

            $result = $this->mailer->sendToLead($leadId, $finalSubject, $finalBody, $user['id'], $templateId);
            $results[$leadId] = $result;

            if ($result['success']) {
                $successCount++;
            } else {
                $failCount++;
            }
        }

        // Log activity
        $this->activityLog->log(
            $user['id'],
            'bulk_email_sent',
            "Sent bulk email to {$successCount} lead(s)",
            ['total' => count($leadIds), 'success' => $successCount, 'failed' => $failCount]
        );

        $this->jsonResponse([
            'success' => true,
            'message' => "Emails sent: {$successCount} successful, {$failCount} failed",
            'results' => $results,
            'success_count' => $successCount,
            'fail_count' => $failCount
        ]);
    }

    /**
     * List email templates
     */
    public function templates(): void
    {
        $category = $this->input('category');
        
        if ($category) {
            $templates = $this->templateModel->findByCategory($category);
        } else {
            $templates = $this->templateModel->getActiveTemplates();
        }

        $availableTokens = $this->templateModel->getAvailableTokens();
        
        $this->view('lead-emails/templates', [
            'templates' => $templates,
            'availableTokens' => $availableTokens,
            'currentCategory' => $category,
        ]);
    }

    /**
     * Show create template form
     */
    public function templateCreate(): void
    {
        $availableTokens = $this->templateModel->getAvailableTokens();
        
        $this->view('lead-emails/template-form', [
            'template' => null,
            'availableTokens' => $availableTokens,
        ]);
    }

    /**
     * Show edit template form
     * 
     * @param int $id Route parameter
     */
    public function templateEdit(int $id): void
    {
        $template = $this->templateModel->find($id);
        
        if (!$template) {
            $this->redirect('/leads/email/templates')->with('error', 'Template not found');
            return;
        }

        $availableTokens = $this->templateModel->getAvailableTokens();
        
        $this->view('lead-emails/template-form', [
            'template' => $template,
            'availableTokens' => $availableTokens,
        ]);
    }

    /**
     * Store new template
     */
    public function templateStore(): void
    {
        // Validate CSRF token
        if (!Security::validateCsrfToken($this->input('_token'))) {
            $this->redirect('/leads/email/templates')->with('error', 'Invalid security token');
            return;
        }

        $user = $this->getUser();
        $name = $this->input('name');
        $subject = $this->input('subject');
        $body = $this->input('body');
        $category = $this->input('category', 'general');

        // Validation
        $validator = new Validator();
        $validator->required($name, 'Template name is required');
        $validator->required($subject, 'Subject is required');
        $validator->required($body, 'Body is required');

        if (!$validator->isValid()) {
            $this->redirect('/leads/email/templates/create')
                ->with('errors', $validator->getErrors())
                ->withInput();
            return;
        }

        $templateId = $this->templateModel->create([
            'name' => $name,
            'subject' => $subject,
            'body' => $body,
            'category' => $category,
            'created_by' => $user['id'],
            'is_active' => true,
        ]);

        // Log activity
        $this->activityLog->log(
            $user['id'],
            'email_template_created',
            "Created email template: {$name}",
            ['template_id' => $templateId]
        );

        $this->redirect('/leads/email/templates')->with('success', 'Template created successfully');
    }

    /**
     * Update template
     */
    public function templateUpdate(): void
    {
        // Validate CSRF token
        if (!Security::validateCsrfToken($this->input('_token'))) {
            $this->redirect('/leads/email/templates')->with('error', 'Invalid security token');
            return;
        }

        $id = $this->input('id');
        $template = $this->templateModel->find($id);
        
        if (!$template) {
            $this->redirect('/leads/email/templates')->with('error', 'Template not found');
            return;
        }

        $user = $this->getUser();
        $name = $this->input('name');
        $subject = $this->input('subject');
        $body = $this->input('body');
        $category = $this->input('category', 'general');
        $isActive = $this->input('is_active', false) ? true : false;

        // Validation
        $validator = new Validator();
        $validator->required($name, 'Template name is required');
        $validator->required($subject, 'Subject is required');
        $validator->required($body, 'Body is required');

        if (!$validator->isValid()) {
            $this->redirect("/leads/email/templates/{$id}/edit")
                ->with('errors', $validator->getErrors())
                ->withInput();
            return;
        }

        $this->templateModel->update($id, [
            'name' => $name,
            'subject' => $subject,
            'body' => $body,
            'category' => $category,
            'is_active' => $isActive,
        ]);

        // Log activity
        $this->activityLog->log(
            $user['id'],
            'email_template_updated',
            "Updated email template: {$name}",
            ['template_id' => $id]
        );

        $this->redirect('/leads/email/templates')->with('success', 'Template updated successfully');
    }

    /**
     * Delete template
     * 
     * @param int $id Route parameter
     */
    public function templateDelete(int $id): void
    {
        // Validate CSRF token
        if (!Security::validateCsrfToken($this->input('_token'))) {
            $this->jsonResponse(['success' => false, 'error' => 'Invalid security token'], 403);
            return;
        }
        $template = $this->templateModel->find($id);
        
        if (!$template) {
            $this->jsonResponse(['success' => false, 'error' => 'Template not found'], 404);
            return;
        }

        $user = $this->getUser();
        $this->templateModel->delete($id);

        // Log activity
        $this->activityLog->log(
            $user['id'],
            'email_template_deleted',
            "Deleted email template: {$template['name']}",
            ['template_id' => $id]
        );

        $this->jsonResponse(['success' => true, 'message' => 'Template deleted successfully']);
    }

    /**
     * View email history
     * 
     * @param int|null $id Lead ID route parameter (optional)
     */
    public function history(?int $id = null): void
    {
        $leadId = $id ?? $this->input('lead_id');
        $user = $this->getUser();
        
        if ($leadId) {
            $emails = $this->emailLogModel->getLeadEmailHistory($leadId);
            $lead = $this->leadModel->find($leadId);
        } else {
            $emails = $this->emailLogModel->getRecent(100);
            $lead = null;
        }

        $this->view('lead-emails/history', [
            'emails' => $emails,
            'lead' => $lead,
        ]);
    }

    /**
     * Track email open (pixel)
     * 
     * @param string $trackingId Route parameter
     */
    public function trackOpen(string $trackingId): void
    {
        if ($trackingId) {
            $this->mailer->trackOpen($trackingId);
        }

        // Return 1x1 transparent pixel
        header('Content-Type: image/gif');
        echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        exit;
    }

    /**
     * Track email click (redirect)
     * 
     * @param string $trackingId Route parameter
     */
    public function trackClick(string $trackingId): void
    {
        $url = $this->mailer->trackClick($trackingId);
        
        if ($url) {
            header("Location: {$url}");
            exit;
        }

        // If no URL, redirect to home
        $this->redirect('/');
    }

    /**
     * Get template preview (AJAX)
     */
    public function templatePreview(): void
    {
        $templateId = $this->input('template_id');
        $leadId = $this->input('lead_id');
        
        $template = $this->templateModel->find($templateId);
        if (!$template) {
            $this->jsonResponse(['success' => false, 'error' => 'Template not found'], 404);
            return;
        }

        $lead = null;
        if ($leadId) {
            $lead = $this->leadModel->find($leadId);
        }

        $user = $this->getUser();
        $preview = $this->templateModel->getPreview($templateId, $lead ?: [], $user);

        $this->jsonResponse([
            'success' => true,
            'preview' => $preview
        ]);
    }

    /**
     * Generate email using AI (AJAX)
     */
    public function generateAIEmail(): void
    {
        // Validate CSRF token
        if (!Security::validateCsrfToken($this->input('_token'))) {
            $this->jsonResponse(['success' => false, 'error' => 'Invalid security token'], 403);
            return;
        }

        $leadId = $this->input('lead_id');
        $template = $this->input('template');
        $context = $this->input('context');

        if (!$leadId) {
            $this->jsonResponse(['success' => false, 'error' => 'Lead ID is required'], 400);
            return;
        }

        $lead = $this->leadModel->find($leadId);
        if (!$lead) {
            $this->jsonResponse(['success' => false, 'error' => 'Lead not found'], 404);
            return;
        }

        $user = $this->getUser();

        try {
            $result = $this->aiService->generateEmail($lead, $user, $template, $context);
            
            $this->jsonResponse([
                'success' => true,
                'subject' => $result['subject'],
                'body' => $result['body']
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Recalculate lead score after email interaction
     * 
     * @param int $leadId
     * @return void
     */
    private function recalculateLeadScore(int $leadId): void
    {
        try {
            $lead = $this->leadModel->find($leadId);
            if (!$lead) {
                return;
            }

            // Get email interactions
            $emailHistory = $this->emailLogModel->getLeadEmailHistory($leadId);
            
            $interactions = [
                'email_opens' => 0,
                'email_clicks' => 0,
                'has_responded' => false,
                'website_visits' => 0,
                'property_views' => 0,
                'avg_email_length' => 0
            ];

            $totalLength = 0;
            foreach ($emailHistory as $email) {
                if ($email['opened_at']) {
                    $interactions['email_opens']++;
                }
                if ($email['clicked_at']) {
                    $interactions['email_clicks']++;
                }
                $totalLength += strlen($email['body'] ?? '');
            }

            if (count($emailHistory) > 0) {
                $interactions['avg_email_length'] = $totalLength / count($emailHistory);
            }

            // Calculate score
            $scoreResult = $this->aiService->scoreLead($lead, $interactions);

            // Save score
            $leadScoreModel = new LeadScore();
            $leadScoreModel->updateScore(
                $leadId,
                $scoreResult['score'],
                $scoreResult['grade'],
                $scoreResult['factors']
            );

            // Update lead's score field (for backward compatibility)
            $this->leadModel->update($leadId, ['score' => $scoreResult['score']]);
        } catch (Exception $e) {
            // Log error but don't break the flow
            error_log("Error recalculating lead score {$leadId}: " . $e->getMessage());
        }
    }
}

