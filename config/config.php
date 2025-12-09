<?php
/**
 * Application Configuration
 * 
 * Main application settings
 */

return [
    'app_name' => 'Real Estate Admin Portal',
    'app_version' => '1.0.0',
    'base_url' => 'http://localhost/5million/realEstate%20adimin%20portal/public',
    'timezone' => 'Africa/Lagos',
    'environment' => 'development', // development, staging, production
    'debug' => true,
    'session_lifetime' => 7200, // 2 hours in seconds
    'csrf_token_name' => '_token',
    'upload_max_size' => 5242880, // 5MB in bytes
    // Include common browser MIME variants to avoid random upload failures (e.g. image/jpg)
    'allowed_image_types' => ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'],
    'allowed_document_types' => [
        'application/pdf',
        // Word
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-word.document.macroEnabled.12',
        'application/vnd.ms-word.template.macroEnabled.12',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
        // Excel
        'application/vnd.ms-excel',
        'application/vnd.ms-excel.sheet.macroEnabled.12',
        'application/vnd.ms-excel.template.macroEnabled.12',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
        // PowerPoint
        'application/vnd.ms-powerpoint',
        'application/vnd.ms-powerpoint.presentation.macroEnabled.12',
        'application/vnd.ms-powerpoint.template.macroEnabled.12',
        'application/vnd.ms-powerpoint.slide.macroEnabled.12',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.openxmlformats-officedocument.presentationml.template',
        'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
        // Images
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'image/webp',
        // Text/CSV
        'text/csv',
        'application/csv',
        'text/plain'
    ],
    'mail' => [
        'from_email' => 'noreply@realestate.com',
        'from_name' => 'Real Estate Admin Portal',
        'log_emails' => true, // Set to false in production to actually send emails
    ],
    // Email service configuration (SendGrid/Mailgun)
    'email_service' => [
        'provider' => 'sendgrid', // 'sendgrid' or 'mailgun'
        'api_key' => '', // Add your API key here
        'from_email' => 'noreply@realestate.com',
        'from_name' => 'Real Estate Admin Portal',
        'track_opens' => true,
        'track_clicks' => true,
    ],
    // AI service configuration (OpenAI/Anthropic)
    'ai_service' => [
        'provider' => 'openai', // 'openai' or 'anthropic'
        'api_key' => '', // Add your API key here
        'model' => 'gpt-3.5-turbo', // 'gpt-4', 'gpt-3.5-turbo', 'claude-3', etc.
        'max_tokens' => 1000,
        'temperature' => 0.7,
    ],
];

