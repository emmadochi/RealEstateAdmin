<?php
/**
 * Mailer Utility Class
 * 
 * Handles email sending functionality for the application
 */

namespace App\Utilities;

use Exception;
use App\Core\Database;
use App\Core\Database;

class Mailer
{
    private array $config;
    private string $fromEmail;
    private string $fromName;

    public function __construct(?array $config = null)
    {
        $appConfig = require BASE_PATH . '/config/config.php';
        $this->config = $config ?? ($appConfig['mail'] ?? []);
        
        $this->fromEmail = $this->config['from_email'] ?? 'noreply@realestate.com';
        $this->fromName = $this->config['from_name'] ?? 'Real Estate Admin Portal';
    }

    /**
     * Send an email
     * 
     * @param string $to Recipient email address
     * @param string $subject Email subject
     * @param string $body Email body (HTML or plain text)
     * @param bool $isHtml Whether the body is HTML
     * @param array $cc Carbon copy recipients
     * @param array $bcc Blind carbon copy recipients
     * @return bool Success status
     * @throws Exception
     */
    public function send(
        string $to,
        string $subject,
        string $body,
        bool $isHtml = true,
        array $cc = [],
        array $bcc = []
    ): bool {
        if (empty($to)) {
            throw new Exception('Recipient email address is required');
        }

        // Validate email
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address: {$to}");
        }

        // Prepare headers
        $headers = [];
        $headers[] = "From: {$this->fromName} <{$this->fromEmail}>";
        $headers[] = "Reply-To: {$this->fromEmail}";
        $headers[] = "X-Mailer: PHP/" . phpversion();
        
        if ($isHtml) {
            $headers[] = "MIME-Version: 1.0";
            $headers[] = "Content-Type: text/html; charset=UTF-8";
        } else {
            $headers[] = "Content-Type: text/plain; charset=UTF-8";
        }

        if (!empty($cc)) {
            $headers[] = "Cc: " . implode(', ', $cc);
        }

        if (!empty($bcc)) {
            $headers[] = "Bcc: " . implode(', ', $bcc);
        }

        // Send email
        $headersString = implode("\r\n", $headers);
        
        // In development, log instead of sending (optional)
        if (defined('APP_ENV') && APP_ENV === 'development' && !empty($this->config['log_emails'])) {
            error_log("Email would be sent to: {$to}");
            error_log("Subject: {$subject}");
            error_log("Body: {$body}");
            return true; // Simulate success
        }

        $result = @mail($to, $subject, $body, $headersString);
        
        if (!$result) {
            error_log("Failed to send email to: {$to}");
            return false;
        }

        return true;
    }

    /**
     * Send password reset email
     * 
     * @param string $to Recipient email
     * @param string $userName User's full name
     * @param string $resetLink Password reset link
     * @return bool
     */
    public function sendPasswordReset(string $to, string $userName, string $resetLink): bool
    {
        $subject = 'Password Reset Request - Real Estate Admin Portal';
        
        $body = $this->getPasswordResetTemplate($userName, $resetLink);
        
        return $this->send($to, $subject, $body, true);
    }

    /**
     * Send welcome email
     * 
     * @param string $to Recipient email
     * @param string $userName User's full name
     * @param string $email User's email
     * @param string $temporaryPassword Temporary password (if applicable)
     * @return bool
     */
    public function sendWelcome(string $to, string $userName, string $email, ?string $temporaryPassword = null): bool
    {
        $subject = 'Welcome to Real Estate Admin Portal';
        
        $body = $this->getWelcomeTemplate($userName, $email, $temporaryPassword);
        
        return $this->send($to, $subject, $body, true);
    }

    /**
     * Send notification email
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $message Notification message
     * @param string $actionLink Optional action link
     * @return bool
     */
    public function sendNotification(string $to, string $subject, string $message, ?string $actionLink = null): bool
    {
        $body = $this->getNotificationTemplate($message, $actionLink);
        
        return $this->send($to, $subject, $body, true);
    }

    /**
     * Get password reset email template
     */
    private function getPasswordResetTemplate(string $userName, string $resetLink): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 12px 24px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .warning { color: #d32f2f; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Password Reset Request</h1>
                </div>
                <div class='content'>
                    <p>Hello {$userName},</p>
                    <p>We received a request to reset your password for your Real Estate Admin Portal account.</p>
                    <p>Click the button below to reset your password:</p>
                    <p style='text-align: center;'>
                        <a href='{$resetLink}' class='button'>Reset Password</a>
                    </p>
                    <p>Or copy and paste this link into your browser:</p>
                    <p style='word-break: break-all; color: #666;'>{$resetLink}</p>
                    <p class='warning'>This link will expire in 1 hour for security reasons.</p>
                    <p>If you did not request a password reset, please ignore this email or contact support if you have concerns.</p>
                </div>
                <div class='footer'>
                    <p>This is an automated message. Please do not reply to this email.</p>
                    <p>&copy; " . date('Y') . " Real Estate Admin Portal. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Get welcome email template
     */
    private function getWelcomeTemplate(string $userName, string $email, ?string $temporaryPassword = null): string
    {
        $passwordSection = '';
        if ($temporaryPassword) {
            $passwordSection = "
                <p><strong>Your temporary password is: {$temporaryPassword}</strong></p>
                <p class='warning'>Please change your password after your first login for security.</p>
            ";
        }

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 12px 24px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .warning { color: #d32f2f; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Welcome to Real Estate Admin Portal</h1>
                </div>
                <div class='content'>
                    <p>Hello {$userName},</p>
                    <p>Your account has been created successfully!</p>
                    <p><strong>Email:</strong> {$email}</p>
                    {$passwordSection}
                    <p>You can now log in to the portal and start using the system.</p>
                    <p>If you have any questions or need assistance, please contact your administrator.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Real Estate Admin Portal. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Get notification email template
     */
    private function getNotificationTemplate(string $message, ?string $actionLink = null): string
    {
        $actionButton = '';
        if ($actionLink) {
            $actionButton = "
                <p style='text-align: center;'>
                    <a href='{$actionLink}' class='button'>View Details</a>
                </p>
            ";
        }

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #2196F3; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 12px 24px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Notification</h1>
                </div>
                <div class='content'>
                    {$message}
                    {$actionButton}
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Real Estate Admin Portal. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Send email to a lead
     * 
     * @param int $leadId Lead ID
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param int|null $templateId Template ID if using template
     * @param int $userId User ID sending the email
     * @return array Returns ['success' => bool, 'email_log_id' => int|null, 'tracking_id' => string|null]
     */
    public function sendToLead(int $leadId, string $subject, string $body, ?int $templateId = null, int $userId): array
    {
        $db = Database::getInstance();
        
        // Get lead information
        $lead = $db->fetchOne("SELECT * FROM leads WHERE id = ?", [$leadId]);
        
        if (!$lead || empty($lead['email'])) {
            return ['success' => false, 'error' => 'Lead not found or has no email address'];
        }

        // Generate tracking ID
        $trackingId = bin2hex(random_bytes(16));

        // Create email log entry
        $emailLogId = $db->insert(
            "INSERT INTO email_logs (lead_id, user_id, template_id, subject, body, status, tracking_id, created_at) 
             VALUES (?, ?, ?, ?, ?, 'pending', ?, NOW())",
            [$leadId, $userId, $templateId, $subject, $body, $trackingId]
        );

        // Add tracking pixel to body
        $trackedBody = $this->addTrackingPixel($body, $trackingId);
        
        // Replace links with tracked links
        $trackedBody = $this->addClickTracking($trackedBody, $trackingId);

        // Send email
        $sent = $this->send($lead['email'], $subject, $trackedBody, true);

        if ($sent) {
            // Update log status
            $db->execute(
                "UPDATE email_logs SET status = 'sent', sent_at = NOW() WHERE id = ?",
                [$emailLogId]
            );
            
            return ['success' => true, 'email_log_id' => $emailLogId, 'tracking_id' => $trackingId];
        } else {
            // Update log status to failed
            $db->execute(
                "UPDATE email_logs SET status = 'failed' WHERE id = ?",
                [$emailLogId]
            );
            
            return ['success' => false, 'error' => 'Failed to send email', 'email_log_id' => $emailLogId];
        }
    }

    /**
     * Send bulk emails to multiple leads
     * 
     * @param array $leadIds Array of lead IDs
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param int|null $templateId Template ID if using template
     * @param int $userId User ID sending the email
     * @return array Returns results for each lead
     */
    public function sendBulkToLeads(array $leadIds, string $subject, string $body, ?int $templateId = null, int $userId): array
    {
        $results = [];
        
        foreach ($leadIds as $leadId) {
            $results[$leadId] = $this->sendToLead($leadId, $subject, $body, $templateId, $userId);
        }
        
        return $results;
    }

    /**
     * Replace tokens in email content
     * 
     * @param string $content Email content with tokens
     * @param array $lead Lead data
     * @param array $user User data (sender)
     * @param array|null $property Property data (optional)
     * @return string Content with tokens replaced
     */
    public function replaceTokens(string $content, array $lead, array $user, ?array $property = null): string
    {
        $replacements = [
            '{{lead_name}}' => $lead['full_name'] ?? '',
            '{{lead_email}}' => $lead['email'] ?? '',
            '{{lead_phone}}' => $lead['phone'] ?? '',
            '{{marketer_name}}' => $user['full_name'] ?? '',
            '{{marketer_email}}' => $user['email'] ?? '',
            '{{marketer_phone}}' => $user['phone'] ?? '',
            '{{company_name}}' => 'Real Estate Admin Portal',
            '{{current_date}}' => date('F j, Y'),
            '{{current_time}}' => date('g:i A'),
        ];

        // Add property tokens if property is provided
        if ($property) {
            $replacements['{{property_title}}'] = $property['title'] ?? '';
            $replacements['{{property_price}}'] = isset($property['price']) ? number_format($property['price'], 2) : '';
            $replacements['{{property_location}}'] = $property['location'] ?? '';
        }

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    /**
     * Add tracking pixel to email body
     * 
     * @param string $body Email body
     * @param string $trackingId Tracking ID
     * @return string Body with tracking pixel
     */
    private function addTrackingPixel(string $body, string $trackingId): string
    {
        $config = require BASE_PATH . '/config/config.php';
        $baseUrl = rtrim($config['base_url'] ?? '', '/');
        $trackingUrl = $baseUrl . '/email/track/open/' . $trackingId;
        
        $pixel = '<img src="' . htmlspecialchars($trackingUrl) . '" width="1" height="1" style="display:none;" alt="" />';
        
        // Add before closing body tag, or at the end if no body tag
        if (stripos($body, '</body>') !== false) {
            return str_ireplace('</body>', $pixel . '</body>', $body);
        }
        
        return $body . $pixel;
    }

    /**
     * Add click tracking to all links in email body
     * 
     * @param string $body Email body
     * @param string $trackingId Tracking ID
     * @return string Body with tracked links
     */
    private function addClickTracking(string $body, string $trackingId): string
    {
        $config = require BASE_PATH . '/config/config.php';
        $baseUrl = rtrim($config['base_url'] ?? '', '/');
        
        // Pattern to match href attributes
        $pattern = '/href=["\']([^"\']+)["\']/i';
        
        return preg_replace_callback($pattern, function($matches) use ($baseUrl, $trackingId) {
            $url = $matches[1];
            
            // Skip mailto: and tracking URLs
            if (strpos($url, 'mailto:') === 0 || strpos($url, $baseUrl . '/email/track/') === 0) {
                return $matches[0];
            }
            
            // Create tracked URL
            $trackedUrl = $baseUrl . '/email/track/click/' . $trackingId . '?url=' . urlencode($url);
            
            return 'href="' . htmlspecialchars($trackedUrl) . '"';
        }, $body);
    }

    /**
     * Track email open
     * 
     * @param string $trackingId Tracking ID
     * @return bool Success status
     */
    public function trackOpen(string $trackingId): bool
    {
        $db = Database::getInstance();
        
        $result = $db->execute(
            "UPDATE email_logs SET opened_at = NOW() WHERE tracking_id = ? AND opened_at IS NULL",
            [$trackingId]
        );
        
        return $result > 0;
    }

    /**
     * Track email click
     * 
     * @param string $trackingId Tracking ID
     * @return string|null Original URL or null if not found
     */
    public function trackClick(string $trackingId): ?string
    {
        $db = Database::getInstance();
        
        // Update clicked_at
        $db->execute(
            "UPDATE email_logs SET clicked_at = NOW() WHERE tracking_id = ? AND clicked_at IS NULL",
            [$trackingId]
        );
        
        // Get the original URL from query parameter
        $url = $_GET['url'] ?? null;
        
        return $url ? urldecode($url) : null;
    }

    /**
     * Mark email as bounced
     * 
     * @param int $emailLogId Email log ID
     * @param string $reason Bounce reason
     * @return bool Success status
     */
    public function markBounced(int $emailLogId, string $reason): bool
    {
        $db = Database::getInstance();
        
        $result = $db->execute(
            "UPDATE email_logs SET status = 'bounced', bounce_reason = ? WHERE id = ?",
            [$reason, $emailLogId]
        );
        
        return $result > 0;
    }

    /**
     * Get tracking pixel HTML
     * 
     * @param string $trackingId Tracking ID
     * @return string HTML for 1x1 tracking pixel
     */
    public function getTrackingPixel(string $trackingId): string
    {
        $config = require BASE_PATH . '/config/config.php';
        $baseUrl = rtrim($config['base_url'] ?? '', '/');
        $trackingUrl = $baseUrl . '/email/track/open/' . $trackingId;
        
        return '<img src="' . htmlspecialchars($trackingUrl) . '" width="1" height="1" style="display:none;" alt="" />';
    }

    /**
     * Get click tracking URL
     * 
     * @param string $url Original URL
     * @param string $trackingId Tracking ID
     * @return string Tracked URL
     */
    public function getClickTrackingUrl(string $url, string $trackingId): string
    {
        $config = require BASE_PATH . '/config/config.php';
        $baseUrl = rtrim($config['base_url'] ?? '', '/');
        
        return $baseUrl . '/email/track/click/' . $trackingId . '?url=' . urlencode($url);
    }
}

