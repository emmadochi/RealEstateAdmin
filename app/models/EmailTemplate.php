<?php
/**
 * EmailTemplate Model
 * 
 * Handles email template data operations
 */

namespace App\Models;

use App\Core\BaseModel;

class EmailTemplate extends BaseModel
{
    protected $table = 'email_templates';
    protected $primaryKey = 'id';

    /**
     * Get templates by category
     * 
     * @param string $category
     * @return array
     */
    public function findByCategory(string $category): array
    {
        return $this->findAll(['category' => $category, 'is_active' => true], 'name ASC');
    }

    /**
     * Get all active templates
     * 
     * @return array
     */
    public function getActiveTemplates(): array
    {
        return $this->findAll(['is_active' => true], 'name ASC');
    }

    /**
     * Get available tokens
     * 
     * @return array
     */
    public function getAvailableTokens(): array
    {
        return [
            'lead' => [
                '{{lead_name}}' => 'Lead full name',
                '{{lead_email}}' => 'Lead email address',
                '{{lead_phone}}' => 'Lead phone number',
            ],
            'marketer' => [
                '{{marketer_name}}' => 'Marketer full name',
                '{{marketer_email}}' => 'Marketer email address',
                '{{marketer_phone}}' => 'Marketer phone number',
            ],
            'property' => [
                '{{property_title}}' => 'Property title',
                '{{property_price}}' => 'Property price',
                '{{property_location}}' => 'Property location',
            ],
            'system' => [
                '{{company_name}}' => 'Company name',
                '{{current_date}}' => 'Current date',
                '{{current_time}}' => 'Current time',
            ],
        ];
    }

    /**
     * Replace tokens in template content
     * 
     * @param string $content Template content
     * @param array $lead Lead data
     * @param array $user User data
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
     * Get template with tokens replaced (preview)
     * 
     * @param int $templateId Template ID
     * @param array $lead Sample lead data
     * @param array $user Sample user data
     * @param array|null $property Sample property data
     * @return array|null Template with replaced content
     */
    public function getPreview(int $templateId, array $lead = [], array $user = [], ?array $property = null): ?array
    {
        $template = $this->find($templateId);
        
        if (!$template) {
            return null;
        }

        // Use sample data if not provided
        if (empty($lead)) {
            $lead = [
                'full_name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1234567890',
            ];
        }

        if (empty($user)) {
            $user = [
                'full_name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+1234567891',
            ];
        }

        $template['subject_preview'] = $this->replaceTokens($template['subject'], $lead, $user, $property);
        $template['body_preview'] = $this->replaceTokens($template['body'], $lead, $user, $property);

        return $template;
    }
}

