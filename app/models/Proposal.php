<?php
/**
 * Proposal Model
 * 
 * Handles proposal submission and approval operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class Proposal extends BaseModel
{
    protected $table = 'proposals';
    protected $primaryKey = 'id';

    /**
     * Find proposals by status
     * 
     * @param string $status
     * @return array
     */
    public function findByStatus(string $status): array
    {
        return $this->findAll(['status' => $status], 'created_at DESC');
    }

    /**
     * Find proposals by submitter
     * 
     * @param int $userId
     * @return array
     */
    public function findBySubmitter(int $userId): array
    {
        return $this->findAll(['submitted_by' => $userId], 'created_at DESC');
    }

    /**
     * Get pending proposals
     * 
     * @return array
     */
    public function getPending(): array
    {
        return $this->findByStatus('pending');
    }

    /**
     * Approve proposal
     * 
     * @param int $proposalId
     * @param int $reviewedBy
     * @param string|null $reviewNotes
     * @return int Number of affected rows
     */
    public function approve(int $proposalId, int $reviewedBy, ?string $reviewNotes = null): int
    {
        return $this->update($proposalId, [
            'status' => 'approved',
            'reviewed_by' => $reviewedBy,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'review_notes' => $reviewNotes
        ]);
    }

    /**
     * Reject proposal
     * 
     * @param int $proposalId
     * @param int $reviewedBy
     * @param string|null $reviewNotes
     * @return int Number of affected rows
     */
    public function reject(int $proposalId, int $reviewedBy, ?string $reviewNotes = null): int
    {
        return $this->update($proposalId, [
            'status' => 'rejected',
            'reviewed_by' => $reviewedBy,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'review_notes' => $reviewNotes
        ]);
    }

    /**
     * Get proposal with submitter info
     * 
     * @param int $proposalId
     * @return array|null
     */
    public function getWithSubmitter(int $proposalId): ?array
    {
        $proposal = $this->find($proposalId);
        
        if (!$proposal) {
            return null;
        }

        $userModel = new \App\Models\User();
        $submitter = $userModel->find($proposal['submitted_by']);
        $proposal['submitter_name'] = $submitter['full_name'] ?? 'Unknown';
        $proposal['submitter_email'] = $submitter['email'] ?? '';

        if ($proposal['reviewed_by']) {
            $reviewer = $userModel->find($proposal['reviewed_by']);
            $proposal['reviewer_name'] = $reviewer['full_name'] ?? 'Unknown';
        }

        return $proposal;
    }
}

