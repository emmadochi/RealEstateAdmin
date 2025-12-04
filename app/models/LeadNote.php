<?php
/**
 * Lead Note Model
 * 
 * Handles lead notes operations
 */

namespace App\Models;

use App\Core\BaseModel;

class LeadNote extends BaseModel
{
    protected $table = 'lead_notes';
    protected $primaryKey = 'id';

    /**
     * Find notes by lead ID
     * 
     * @param int $leadId
     * @return array
     */
    public function findByLead(int $leadId): array
    {
        return $this->findAll(['lead_id' => $leadId], 'created_at DESC');
    }

    /**
     * Add note to lead
     * 
     * @param int $leadId
     * @param string $note
     * @param int $createdBy
     * @return int|string Last insert ID
     */
    public function addNote(int $leadId, string $note, int $createdBy): int|string
    {
        return $this->create([
            'lead_id' => $leadId,
            'note' => $note,
            'created_by' => $createdBy
        ]);
    }
}

