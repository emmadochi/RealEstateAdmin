<?php
/**
 * Media Asset Model
 * 
 * Handles media asset operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class MediaAsset extends BaseModel
{
    protected $table = 'media_assets';
    protected $primaryKey = 'id';

    /**
     * Find assets by type
     * 
     * @param string $fileType
     * @return array
     */
    public function findByType(string $fileType): array
    {
        return $this->findAll(['file_type' => $fileType], 'created_at DESC');
    }

    /**
     * Find assets by request
     * 
     * @param int $requestId
     * @return array
     */
    public function findByRequest(int $requestId): array
    {
        return $this->findAll(['request_id' => $requestId], 'created_at DESC');
    }

    /**
     * Find assets by uploader
     * 
     * @param int $userId
     * @return array
     */
    public function findByUploader(int $userId): array
    {
        return $this->findAll(['uploaded_by' => $userId], 'created_at DESC');
    }

    /**
     * Search assets
     * 
     * @param string $searchTerm
     * @return array
     */
    public function search(string $searchTerm): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE title LIKE ? 
                   OR file_type LIKE ?
                ORDER BY created_at DESC";
        $search = "%{$searchTerm}%";
        return $this->getDb()->fetchAll($sql, [$search, $search]);
    }

    /**
     * Get assets by date range
     * 
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getByDateRange(string $startDate, string $endDate): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE DATE(created_at) BETWEEN ? AND ?
                ORDER BY created_at DESC";
        return $this->getDb()->fetchAll($sql, [$startDate, $endDate]);
    }
}

