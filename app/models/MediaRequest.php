<?php
/**
 * Media Request Model
 * 
 * Handles media request operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class MediaRequest extends BaseModel
{
    protected $table = 'media_requests';
    protected $primaryKey = 'id';

    /**
     * Find requests by status
     * 
     * @param string $status
     * @return array
     */
    public function findByStatus(string $status): array
    {
        return $this->findAll(['status' => $status], 'created_at DESC');
    }

    /**
     * Find requests by requester
     * 
     * @param int $userId
     * @return array
     */
    public function findByRequester(int $userId): array
    {
        return $this->findAll(['requested_by' => $userId], 'created_at DESC');
    }

    /**
     * Find requests assigned to user
     * 
     * @param int $userId
     * @return array
     */
    public function findByAssignee(int $userId): array
    {
        return $this->findAll(['assigned_to' => $userId], 'created_at DESC');
    }

    /**
     * Get request with assets
     * 
     * @param int $requestId
     * @return array|null
     */
    public function getWithAssets(int $requestId): ?array
    {
        $request = $this->find($requestId);
        
        if (!$request) {
            return null;
        }

        // Get assets
        $assetModel = new MediaAsset();
        $request['assets'] = $assetModel->findByRequest($requestId);

        return $request;
    }

    /**
     * Approve request
     * 
     * @param int $requestId
     * @param int $approvedBy
     * @return int Number of affected rows
     */
    public function approveRequest(int $requestId, int $approvedBy): int
    {
        return $this->update($requestId, [
            'status' => MEDIA_REQUEST_APPROVED,
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Reject request
     * 
     * @param int $requestId
     * @param int $rejectedBy
     * @return int Number of affected rows
     */
    public function rejectRequest(int $requestId, int $rejectedBy): int
    {
        return $this->update($requestId, [
            'status' => MEDIA_REQUEST_REJECTED,
            'approved_by' => $rejectedBy,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Complete request
     * 
     * @param int $requestId
     * @return int Number of affected rows
     */
    public function completeRequest(int $requestId): int
    {
        return $this->update($requestId, [
            'status' => MEDIA_REQUEST_COMPLETED,
            'completed_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get pending approvals
     * 
     * @return array
     */
    public function getPendingApprovals(): array
    {
        return $this->findByStatus(MEDIA_REQUEST_PENDING);
    }
}

