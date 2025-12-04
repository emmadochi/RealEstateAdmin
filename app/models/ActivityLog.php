<?php
/**
 * Activity Log Model
 * 
 * Handles activity logging operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class ActivityLog extends BaseModel
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';

    /**
     * Log an activity
     * 
     * @param int $userId
     * @param string $action
     * @param string|null $modelType
     * @param int|null $modelId
     * @param string|null $description
     * @return int|string Last insert ID
     */
    public function logAction(
        int $userId,
        string $action,
        ?string $modelType = null,
        ?int $modelId = null,
        ?string $description = null
    ): int|string {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        return $this->create([
            'user_id' => $userId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent
        ]);
    }

    /**
     * Get activities by user
     * 
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public function getByUser(int $userId, int $limit = 50): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        return $this->getDb()->fetchAll($sql, [$userId, $limit]);
    }

    /**
     * Get recent activities
     * 
     * @param int $limit
     * @return array
     */
    public function getRecent(int $limit = 20): array
    {
        $sql = "SELECT al.*, u.full_name, u.email 
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                ORDER BY al.created_at DESC 
                LIMIT ?";
        return $this->getDb()->fetchAll($sql, [$limit]);
    }

    /**
     * Get activities by date range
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

