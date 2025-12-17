<?php
/**
 * AI Service Utility
 * 
 * Handles AI-powered features: email generation, lead scoring, property matching
 */

namespace App\Utilities;

use Exception;

class AIService
{
    private array $config;
    private string $provider;
    private string $apiKey;
    private string $model;

    public function __construct(?array $config = null)
    {
        $appConfig = require BASE_PATH . '/config/config.php';
        $this->config = $config ?? ($appConfig['ai_service'] ?? []);
        
        $this->provider = $this->config['provider'] ?? 'openai';
        $this->apiKey = $this->config['api_key'] ?? '';
        $this->model = $this->config['model'] ?? 'gpt-3.5-turbo';
    }

    /**
     * Generate email content using AI
     * 
     * @param array $lead Lead data
     * @param array $user User/sender data
     * @param string|null $template Template context (optional)
     * @param string|null $context Additional context
     * @return array ['subject' => string, 'body' => string]
     */
    public function generateEmail(array $lead, array $user, ?string $template = null, ?string $context = null): array
    {
        if (empty($this->apiKey)) {
            throw new Exception('AI API key not configured');
        }

        $prompt = $this->buildEmailPrompt($lead, $user, $template, $context);
        
        $response = $this->callAI($prompt);
        
        // Parse response to extract subject and body
        return $this->parseEmailResponse($response);
    }

    /**
     * Calculate lead score based on various factors
     * 
     * @param array $lead Lead data
     * @param array $interactions Email interactions and engagement data
     * @return array ['score' => int, 'factors' => array]
     */
    public function scoreLead(array $lead, array $interactions = []): array
    {
        $score = 0;
        $factors = [];

        // 1. Engagement Score (0-30 points)
        $engagementScore = $this->calculateEngagementScore($interactions);
        $score += $engagementScore;
        $factors['engagement'] = [
            'score' => $engagementScore,
            'max' => 30,
            'details' => $this->getEngagementDetails($interactions)
        ];

        // 2. Budget Match (0-25 points) - if budget/preferences available
        $budgetScore = $this->calculateBudgetScore($lead);
        $score += $budgetScore;
        $factors['budget'] = [
            'score' => $budgetScore,
            'max' => 25,
            'details' => 'Budget match analysis'
        ];

        // 3. Timeline Urgency (0-20 points)
        $timelineScore = $this->calculateTimelineScore($lead);
        $score += $timelineScore;
        $factors['timeline'] = [
            'score' => $timelineScore,
            'max' => 20,
            'details' => $this->getTimelineDetails($lead)
        ];

        // 4. Communication Quality (0-15 points)
        $communicationScore = $this->calculateCommunicationScore($interactions);
        $score += $communicationScore;
        $factors['communication'] = [
            'score' => $communicationScore,
            'max' => 15,
            'details' => $this->getCommunicationDetails($interactions)
        ];

        // 5. Property Interest (0-10 points)
        $interestScore = $this->calculateInterestScore($lead, $interactions);
        $score += $interestScore;
        $factors['interest'] = [
            'score' => $interestScore,
            'max' => 10,
            'details' => $this->getInterestDetails($lead, $interactions)
        ];

        // Ensure score is between 0-100
        $score = min(100, max(0, $score));

        return [
            'score' => $score,
            'factors' => $factors,
            'grade' => $this->getScoreGrade($score)
        ];
    }

    /**
     * Match properties to a lead using AI analysis
     * 
     * @param array $lead Lead data
     * @param array $properties Available properties
     * @return array Matched properties with scores
     */
    public function matchProperties(array $lead, array $properties): array
    {
        if (empty($properties)) {
            return [];
        }

        $matches = [];

        foreach ($properties as $property) {
            $matchScore = $this->calculatePropertyMatch($lead, $property);
            
            if ($matchScore > 0) {
                $matches[] = [
                    'property' => $property,
                    'score' => $matchScore,
                    'reasons' => $this->getMatchReasons($lead, $property, $matchScore)
                ];
            }
        }

        // Sort by match score (highest first)
        usort($matches, function($a, $b) {
            return $b['score'] - $a['score'];
        });

        return $matches;
    }

    /**
     * Analyze sentiment of communication
     * 
     * @param string $text Text to analyze
     * @return array Sentiment analysis result
     */
    public function analyzeSentiment(string $text): array
    {
        // Simple sentiment analysis (can be enhanced with AI API)
        $positiveWords = ['interested', 'excited', 'great', 'excellent', 'love', 'perfect', 'yes', 'definitely'];
        $negativeWords = ['not interested', 'no', 'cancel', 'refund', 'problem', 'issue', 'bad'];
        
        $textLower = strtolower($text);
        $positiveCount = 0;
        $negativeCount = 0;
        
        foreach ($positiveWords as $word) {
            if (strpos($textLower, $word) !== false) {
                $positiveCount++;
            }
        }
        
        foreach ($negativeWords as $word) {
            if (strpos($textLower, $word) !== false) {
                $negativeCount++;
            }
        }
        
        if ($positiveCount > $negativeCount) {
            $sentiment = 'positive';
        } elseif ($negativeCount > $positiveCount) {
            $sentiment = 'negative';
        } else {
            $sentiment = 'neutral';
        }
        
        return [
            'sentiment' => $sentiment,
            'confidence' => abs($positiveCount - $negativeCount) / max(1, $positiveCount + $negativeCount),
            'positive_indicators' => $positiveCount,
            'negative_indicators' => $negativeCount
        ];
    }

    /**
     * Suggest follow-up actions
     * 
     * @param array $lead Lead data
     * @param array $emailHistory Email history
     * @return array Suggestions
     */
    public function suggestFollowUp(array $lead, array $emailHistory = []): array
    {
        $suggestions = [];
        
        // Check last email sent
        $lastEmail = !empty($emailHistory) ? $emailHistory[0] : null;
        
        if ($lastEmail) {
            $daysSinceLastEmail = (time() - strtotime($lastEmail['created_at'])) / (60 * 60 * 24);
            
            if ($daysSinceLastEmail > 7) {
                $suggestions[] = [
                    'action' => 'Follow up email',
                    'priority' => 'high',
                    'reason' => 'No contact in ' . round($daysSinceLastEmail) . ' days',
                    'suggested_date' => date('Y-m-d')
                ];
            }
        } else {
            $suggestions[] = [
                'action' => 'Send welcome email',
                'priority' => 'high',
                'reason' => 'No emails sent yet',
                'suggested_date' => date('Y-m-d')
            ];
        }
        
        // Check if lead opened/clicked last email
        if ($lastEmail && $lastEmail['opened_at']) {
            $suggestions[] = [
                'action' => 'Send property recommendations',
                'priority' => 'medium',
                'reason' => 'Lead engaged with last email',
                'suggested_date' => date('Y-m-d', strtotime('+1 day'))
            ];
        }
        
        return $suggestions;
    }

    /**
     * Suggest best contact time based on engagement signals
     *
     * @param array $lead
     * @param array $emailHistory
     * @return array ['time' => '10:00 AM', 'reason' => 'Based on recent opens']
     */
    public function getBestContactTime(array $lead, array $emailHistory = []): array
    {
        // Default recommendation
        $recommendedTime = '10:00 AM';
        $reason = 'Default optimal business hour';

        // If we have open times, pick the most frequent hour
        $hours = [];
        foreach ($emailHistory as $email) {
            if (!empty($email['opened_at'])) {
                $hour = (int) date('G', strtotime($email['opened_at']));
                $hours[$hour] = ($hours[$hour] ?? 0) + 1;
            }
        }

        if (!empty($hours)) {
            arsort($hours);
            $bestHour = (int) array_key_first($hours);
            $recommendedTime = date('g:00 A', mktime($bestHour, 0));
            $reason = 'Based on past email opens';
        } elseif (!empty($lead['next_followup'])) {
            $recommendedTime = '09:30 AM';
            $reason = 'Aligning with scheduled follow-up';
        }

        return [
            'time' => $recommendedTime,
            'reason' => $reason
        ];
    }

    /**
     * Call AI API
     */
    private function callAI(string $prompt): string
    {
        if ($this->provider === 'openai') {
            return $this->callOpenAI($prompt);
        } elseif ($this->provider === 'anthropic') {
            return $this->callAnthropic($prompt);
        }
        
        throw new Exception("Unsupported AI provider: {$this->provider}");
    }

    /**
     * Call OpenAI API
     */
    private function callOpenAI(string $prompt): string
    {
        $url = 'https://api.openai.com/v1/chat/completions';
        
        $data = [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant for a real estate company.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'max_tokens' => $this->config['max_tokens'] ?? 1000,
            'temperature' => $this->config['temperature'] ?? 0.7
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            error_log("OpenAI API error: HTTP {$httpCode} - {$response}");
            throw new Exception("AI API request failed");
        }
        
        $result = json_decode($response, true);
        
        if (!isset($result['choices'][0]['message']['content'])) {
            throw new Exception("Invalid AI API response");
        }
        
        return $result['choices'][0]['message']['content'];
    }

    /**
     * Call Anthropic API (Claude)
     */
    private function callAnthropic(string $prompt): string
    {
        // Similar implementation for Anthropic
        // For now, return placeholder
        throw new Exception("Anthropic API not yet implemented");
    }

    /**
     * Build email generation prompt
     */
    private function buildEmailPrompt(array $lead, array $user, ?string $template, ?string $context): string
    {
        $prompt = "Generate a professional email to a real estate lead.\n\n";
        $prompt .= "Lead Information:\n";
        $prompt .= "- Name: {$lead['full_name']}\n";
        if (!empty($lead['email'])) {
            $prompt .= "- Email: {$lead['email']}\n";
        }
        if (!empty($lead['phone'])) {
            $prompt .= "- Phone: {$lead['phone']}\n";
        }
        if (!empty($lead['interest'])) {
            $prompt .= "- Interest: {$lead['interest']}\n";
        }
        
        $prompt .= "\nSender Information:\n";
        $prompt .= "- Name: {$user['full_name']}\n";
        $prompt .= "- Email: {$user['email']}\n";
        
        if ($template) {
            $prompt .= "\nTemplate Context:\n{$template}\n";
        }
        
        if ($context) {
            $prompt .= "\nAdditional Context:\n{$context}\n";
        }
        
        $prompt .= "\nGenerate a professional, friendly email. Format the response as:\n";
        $prompt .= "SUBJECT: [email subject]\n";
        $prompt .= "BODY:\n[email body in HTML format]";
        
        return $prompt;
    }

    /**
     * Parse AI email response
     */
    private function parseEmailResponse(string $response): array
    {
        $subject = '';
        $body = '';
        
        // Try to extract subject and body
        if (preg_match('/SUBJECT:\s*(.+?)(?:\n|$)/i', $response, $matches)) {
            $subject = trim($matches[1]);
        }
        
        if (preg_match('/BODY:\s*(.+)$/is', $response, $matches)) {
            $body = trim($matches[1]);
        } else {
            // If no BODY tag, use everything after SUBJECT
            $body = preg_replace('/SUBJECT:.*?\n/i', '', $response);
            $body = trim($body);
        }
        
        // If no subject found, generate a default
        if (empty($subject)) {
            $subject = "Thank you for your interest";
        }
        
        // If no body, use the entire response
        if (empty($body)) {
            $body = $response;
        }
        
        return [
            'subject' => $subject,
            'body' => $body
        ];
    }

    /**
     * Calculate engagement score
     */
    private function calculateEngagementScore(array $interactions): int
    {
        $score = 0;
        
        // Email opens: +2 per open
        $opens = $interactions['email_opens'] ?? 0;
        $score += min(10, $opens * 2);
        
        // Email clicks: +5 per click
        $clicks = $interactions['email_clicks'] ?? 0;
        $score += min(15, $clicks * 5);
        
        // Response rate: +10 if responded
        if (!empty($interactions['has_responded'])) {
            $score += 10;
        }
        
        // Website visits: +3 per visit
        $visits = $interactions['website_visits'] ?? 0;
        $score += min(5, $visits * 3);
        
        return min(30, $score);
    }

    /**
     * Calculate budget score
     */
    private function calculateBudgetScore(array $lead): int
    {
        // This would need budget information from lead
        // For now, return a default score
        return 15; // Medium score
    }

    /**
     * Calculate timeline score
     */
    private function calculateTimelineScore(array $lead): int
    {
        // Check next_followup date
        if (!empty($lead['next_followup'])) {
            $followupDate = strtotime($lead['next_followup']);
            $daysUntilFollowup = ($followupDate - time()) / (60 * 60 * 24);
            
            if ($daysUntilFollowup <= 0) {
                return 20; // Immediate need
            } elseif ($daysUntilFollowup <= 7) {
                return 15; // Within a week
            } elseif ($daysUntilFollowup <= 30) {
                return 10; // Within a month
            } elseif ($daysUntilFollowup <= 90) {
                return 5; // Within 3 months
            }
        }
        
        return 5; // Default
    }

    /**
     * Calculate communication score
     */
    private function calculateCommunicationScore(array $interactions): int
    {
        // Check for detailed inquiries vs quick questions
        $avgEmailLength = $interactions['avg_email_length'] ?? 0;
        
        if ($avgEmailLength > 200) {
            return 15; // Detailed inquiries
        } elseif ($avgEmailLength > 100) {
            return 8; // Medium inquiries
        } else {
            return 3; // Quick questions
        }
    }

    /**
     * Calculate interest score
     */
    private function calculateInterestScore(array $lead, array $interactions): int
    {
        $score = 0;
        
        // Property views
        $propertyViews = $interactions['property_views'] ?? 0;
        if ($propertyViews > 3) {
            $score = 10;
        } elseif ($propertyViews > 1) {
            $score = 5;
        } elseif ($propertyViews > 0) {
            $score = 2;
        }
        
        return $score;
    }

    /**
     * Calculate property match score
     */
    private function calculatePropertyMatch(array $lead, array $property): int
    {
        $score = 0;
        
        // Location match (if lead has location preference)
        if (!empty($lead['location_preference']) && !empty($property['location'])) {
            if (stripos($property['location'], $lead['location_preference']) !== false) {
                $score += 30;
            }
        }
        
        // Budget match (if available)
        if (!empty($lead['budget']) && !empty($property['price'])) {
            $budget = floatval($lead['budget']);
            $price = floatval($property['price']);
            
            if ($price <= $budget * 1.1) { // Within 10% of budget
                $score += 40;
            } elseif ($price <= $budget * 1.3) { // Within 30% of budget
                $score += 20;
            }
        }
        
        // Type match (if lead has type preference)
        if (!empty($lead['property_type_preference']) && !empty($property['type'])) {
            if (strtolower($property['type']) === strtolower($lead['property_type_preference'])) {
                $score += 20;
            }
        }
        
        // Interest match
        if (!empty($lead['interest']) && !empty($property['title'])) {
            $interestLower = strtolower($lead['interest']);
            $titleLower = strtolower($property['title']);
            
            if (stripos($titleLower, $interestLower) !== false || stripos($interestLower, $titleLower) !== false) {
                $score += 10;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Get engagement details
     */
    private function getEngagementDetails(array $interactions): array
    {
        return [
            'email_opens' => $interactions['email_opens'] ?? 0,
            'email_clicks' => $interactions['email_clicks'] ?? 0,
            'has_responded' => !empty($interactions['has_responded']),
            'website_visits' => $interactions['website_visits'] ?? 0
        ];
    }

    /**
     * Get timeline details
     */
    private function getTimelineDetails(array $lead): string
    {
        if (!empty($lead['next_followup'])) {
            $days = round((strtotime($lead['next_followup']) - time()) / (60 * 60 * 24));
            return "Follow-up in {$days} days";
        }
        return "No follow-up scheduled";
    }

    /**
     * Get communication details
     */
    private function getCommunicationDetails(array $interactions): string
    {
        $avgLength = $interactions['avg_email_length'] ?? 0;
        if ($avgLength > 200) {
            return "Detailed inquiries";
        } elseif ($avgLength > 100) {
            return "Medium inquiries";
        }
        return "Quick questions";
    }

    /**
     * Get interest details
     */
    private function getInterestDetails(array $lead, array $interactions): string
    {
        $views = $interactions['property_views'] ?? 0;
        return "Viewed {$views} property(ies)";
    }

    /**
     * Get match reasons
     */
    private function getMatchReasons(array $lead, array $property, int $score): array
    {
        $reasons = [];
        
        if ($score >= 70) {
            $reasons[] = "Excellent match based on preferences";
        } elseif ($score >= 50) {
            $reasons[] = "Good match with some preferences";
        } else {
            $reasons[] = "Partial match";
        }
        
        if (!empty($lead['location_preference']) && !empty($property['location'])) {
            $reasons[] = "Location preference match";
        }
        
        if (!empty($lead['budget']) && !empty($property['price'])) {
            $reasons[] = "Budget range compatible";
        }
        
        return $reasons;
    }

    /**
     * Get score grade
     */
    private function getScoreGrade(int $score): string
    {
        if ($score >= 80) {
            return 'A'; // Hot lead
        } elseif ($score >= 60) {
            return 'B'; // Warm lead
        } elseif ($score >= 40) {
            return 'C'; // Cool lead
        } else {
            return 'D'; // Cold lead
        }
    }
}

