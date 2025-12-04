<?php
/**
 * Project Model
 * 
 * Handles project data operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class Project extends BaseModel
{
    protected $table = 'projects';
    protected $primaryKey = 'id';

    /**
     * Find projects by stage
     * 
     * @param string $stage
     * @return array
     */
    public function findByStage(string $stage): array
    {
        return $this->findAll(['stage' => $stage], 'start_date DESC');
    }

    /**
     * Find projects assigned to a user
     * 
     * @param int $userId
     * @return array
     */
    public function findByAssignee(int $userId): array
    {
        return $this->findAll(['assigned_to' => $userId], 'start_date DESC');
    }

    /**
     * Find projects by property
     * 
     * @param int $propertyId
     * @return array
     */
    public function findByProperty(int $propertyId): array
    {
        return $this->findAll(['property_id' => $propertyId], 'start_date DESC');
    }

    /**
     * Update project progress
     * 
     * @param int $projectId
     * @param int $progress (0-100)
     * @return int Number of affected rows
     */
    public function updateProgress(int $projectId, int $progress): int
    {
        $progress = max(0, min(100, $progress)); // Clamp between 0-100
        
        // Auto-update stage based on progress
        $stage = $this->getStageFromProgress($progress);
        
        return $this->update($projectId, [
            'progress' => $progress,
            'stage' => $stage
        ]);
    }

    /**
     * Get stage based on progress percentage
     * 
     * @param int $progress
     * @return string
     */
    private function getStageFromProgress(int $progress): string
    {
        if ($progress >= 100) {
            return PROJECT_COMPLETED;
        } elseif ($progress >= 75) {
            return PROJECT_FINISHING;
        } elseif ($progress >= 25) {
            return PROJECT_CONSTRUCTION;
        } elseif ($progress > 0) {
            return PROJECT_FOUNDATION;
        } else {
            return PROJECT_PLANNING;
        }
    }

    /**
     * Get projects in progress (0 < progress < 100)
     * 
     * @return array
     */
    public function getInProgress(): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE progress > 0 AND progress < 100
                ORDER BY start_date DESC";
        return $this->getDb()->fetchAll($sql);
    }

    /**
     * Get completed projects
     * 
     * @return array
     */
    public function getCompleted(): array
    {
        return $this->findAll(['stage' => PROJECT_COMPLETED], 'end_date DESC');
    }

    /**
     * Get project with related data
     * 
     * @param int $projectId
     * @return array|null
     */
    public function getWithRelations(int $projectId): ?array
    {
        $sql = "SELECT p.*, 
                       pr.title AS property_title,
                       pr.location AS property_location,
                       u.full_name AS assigned_to_name,
                       uc.full_name AS created_by_name
                FROM {$this->table} p
                LEFT JOIN properties pr ON p.property_id = pr.property_id
                LEFT JOIN users u ON p.assigned_to = u.id
                LEFT JOIN users uc ON p.created_by = uc.id
                WHERE p.id = ?
                LIMIT 1";
        
        $project = $this->getDb()->fetch($sql, [$projectId]);
        
        if (!$project) {
            return null;
        }

        // Get site reports count
        $reportModel = new \App\Models\SiteReport();
        $project['reports_count'] = count($reportModel->findByProject($projectId));

        return $project;
    }

    /**
     * Search projects
     * 
     * @param string $searchTerm
     * @return array
     */
    public function search(string $searchTerm): array
    {
        $sql = "SELECT p.*, pr.title AS property_title
                FROM {$this->table} p
                LEFT JOIN properties pr ON p.property_id = pr.property_id
                WHERE p.title LIKE ? 
                   OR pr.title LIKE ?
                ORDER BY p.created_at DESC";
        $search = "%{$searchTerm}%";
        return $this->getDb()->fetchAll($sql, [$search, $search]);
    }

    /**
     * Get projects due soon (within 7 days)
     * 
     * @return array
     */
    public function getDueSoon(): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE end_date IS NOT NULL 
                  AND end_date >= CURDATE() 
                  AND end_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                  AND progress < 100
                ORDER BY end_date ASC";
        return $this->getDb()->fetchAll($sql);
    }
}

