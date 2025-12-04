<?php
/**
 * Lead Model
 * 
 * Handles lead data operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class Lead extends BaseModel
{
    protected $table = 'leads';
    protected $primaryKey = 'id';

    /**
     * Find leads by marketer
     * 
     * @param int $marketerId
     * @return array
     */
    public function findByMarketer(int $marketerId): array
    {
        return $this->findAll(['marketer_id' => $marketerId], 'created_at DESC');
    }

    /**
     * Find leads by status
     * 
     * @param string $status
     * @return array
     */
    public function findByStatus(string $status): array
    {
        return $this->findAll(['status' => $status], 'created_at DESC');
    }

    /**
     * Get lead with notes
     * 
     * @param int $leadId
     * @return array|null
     */
    public function getWithNotes(int $leadId): ?array
    {
        $lead = $this->find($leadId);
        
        if (!$lead) {
            return null;
        }

        // Get notes
        $noteModel = new LeadNote();
        $lead['notes'] = $noteModel->findByLead($leadId);

        return $lead;
    }

    /**
     * Update lead status
     * 
     * @param int $leadId
     * @param string $status
     * @return int Number of affected rows
     */
    public function updateStatus(int $leadId, string $status): int
    {
        return $this->update($leadId, ['status' => $status]);
    }

    /**
     * Assign lead to marketer
     * 
     * @param int $leadId
     * @param int $marketerId
     * @return int Number of affected rows
     */
    public function assignToMarketer(int $leadId, int $marketerId): int
    {
        return $this->update($leadId, ['marketer_id' => $marketerId]);
    }

    /**
     * Get leads due for follow-up
     * 
     * @param int|null $marketerId
     * @return array
     */
    public function getFollowupsDue(?int $marketerId = null): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE next_followup <= CURDATE() 
                AND status NOT IN ('converted', 'lost')";
        
        $params = [];
        if ($marketerId) {
            $sql .= " AND marketer_id = ?";
            $params[] = $marketerId;
        }
        
        $sql .= " ORDER BY next_followup ASC";
        
        return $this->getDb()->fetchAll($sql, $params);
    }

    /**
     * Update lead score
     * 
     * @param int $leadId
     * @param int $score
     * @return int Number of affected rows
     */
    public function updateScore(int $leadId, int $score): int
    {
        return $this->update($leadId, ['score' => $score]);
    }

    /**
     * Search leads
     * 
     * @param string $searchTerm
     * @return array
     */
    public function search(string $searchTerm): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE full_name LIKE ? 
                   OR email LIKE ? 
                   OR phone LIKE ?
                ORDER BY created_at DESC";
        $search = "%{$searchTerm}%";
        return $this->getDb()->fetchAll($sql, [$search, $search, $search]);
    }
}

