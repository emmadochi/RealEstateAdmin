<?php
/**
 * LeadScore Model
 * 
 * Handles lead scoring data operations
 */

namespace App\Models;

use App\Core\BaseModel;
use App\Core\Database;

class LeadScore extends BaseModel
{
    protected $table = 'lead_scores';
    protected $primaryKey = 'id';

    /**
     * Get score for a lead
     * 
     * @param int $leadId
     * @return array|null
     */
    public function getScore(int $leadId): ?array
    {
        $score = $this->findBy('lead_id', $leadId);
        
        if ($score && !empty($score['factors_json'])) {
            $score['factors'] = json_decode($score['factors_json'], true);
        }
        
        return $score;
    }

    /**
     * Update or create lead score
     * 
     * @param int $leadId
     * @param int $score
     * @param string $grade
     * @param array $factors
     * @return int Score record ID
     */
    public function updateScore(int $leadId, int $score, string $grade, array $factors): int
    {
        $existing = $this->findBy('lead_id', $leadId);
        
        $data = [
            'lead_id' => $leadId,
            'score' => $score,
            'grade' => $grade,
            'factors_json' => json_encode($factors),
        ];
        
        if ($existing) {
            $this->update($existing['id'], $data);
            return $existing['id'];
        } else {
            return $this->create($data);
        }
    }

    /**
     * Get top scoring leads
     * 
     * @param int $limit
     * @return array
     */
    public function getTopLeads(int $limit = 10): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT ls.*, 
                       l.full_name,
                       l.email,
                       l.phone,
                       l.status,
                       u.full_name as marketer_name
                FROM lead_scores ls
                LEFT JOIN leads l ON ls.lead_id = l.id
                LEFT JOIN users u ON l.marketer_id = u.id
                ORDER BY ls.score DESC, ls.updated_at DESC
                LIMIT ?";
        
        return $db->fetchAll($sql, [$limit]);
    }

    /**
     * Get score breakdown for a lead
     * 
     * @param int $leadId
     * @return array|null
     */
    public function getScoreBreakdown(int $leadId): ?array
    {
        $score = $this->getScore($leadId);
        
        if (!$score) {
            return null;
        }
        
        return [
            'overall_score' => $score['score'],
            'grade' => $score['grade'],
            'factors' => $score['factors'] ?? [],
            'calculated_at' => $score['calculated_at'],
            'updated_at' => $score['updated_at']
        ];
    }

    /**
     * Get leads by score range
     * 
     * @param int $minScore
     * @param int $maxScore
     * @return array
     */
    public function getLeadsByScoreRange(int $minScore, int $maxScore): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT ls.*, 
                       l.full_name,
                       l.email,
                       l.phone,
                       l.status
                FROM lead_scores ls
                LEFT JOIN leads l ON ls.lead_id = l.id
                WHERE ls.score >= ? AND ls.score <= ?
                ORDER BY ls.score DESC";
        
        return $db->fetchAll($sql, [$minScore, $maxScore]);
    }

    /**
     * Get average score
     * 
     * @return float
     */
    public function getAverageScore(): float
    {
        $db = Database::getInstance();
        
        $result = $db->fetchOne("SELECT AVG(score) as avg_score FROM lead_scores");
        
        return $result ? round($result['avg_score'], 2) : 0;
    }

    /**
     * Get score distribution
     * 
     * @return array
     */
    public function getScoreDistribution(): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT 
                    COUNT(CASE WHEN score >= 80 THEN 1 END) as hot,
                    COUNT(CASE WHEN score >= 60 AND score < 80 THEN 1 END) as warm,
                    COUNT(CASE WHEN score >= 40 AND score < 60 THEN 1 END) as cool,
                    COUNT(CASE WHEN score < 40 THEN 1 END) as cold
                FROM lead_scores";
        
        return $db->fetchOne($sql) ?: [];
    }
}

