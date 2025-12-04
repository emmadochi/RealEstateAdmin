<?php
/**
 * Site Report Model
 * 
 * Handles site report data operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class SiteReport extends BaseModel
{
    protected $table = 'site_reports';
    protected $primaryKey = 'id';

    /**
     * Find reports by project
     * 
     * @param int $projectId
     * @return array
     */
    public function findByProject(int $projectId): array
    {
        return $this->findAll(['project_id' => $projectId], 'report_date DESC');
    }

    /**
     * Find reports by date range
     * 
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function findByDateRange(string $startDate, string $endDate): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE report_date BETWEEN ? AND ?
                ORDER BY report_date DESC";
        return $this->getDb()->fetchAll($sql, [$startDate, $endDate]);
    }

    /**
     * Find reports by creator
     * 
     * @param int $userId
     * @return array
     */
    public function findByCreator(int $userId): array
    {
        return $this->findAll(['created_by' => $userId], 'report_date DESC');
    }

    /**
     * Get reports for today
     * 
     * @return array
     */
    public function getTodayReports(): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE DATE(report_date) = CURDATE()
                ORDER BY created_at DESC";
        return $this->getDb()->fetchAll($sql);
    }

    /**
     * Get report with related data
     * 
     * @param int $reportId
     * @return array|null
     */
    public function getWithRelations(int $reportId): ?array
    {
        $sql = "SELECT sr.*, 
                       p.title AS project_title,
                       p.stage AS project_stage,
                       p.progress AS project_progress,
                       u.full_name AS created_by_name
                FROM {$this->table} sr
                LEFT JOIN projects p ON sr.project_id = p.id
                LEFT JOIN users u ON sr.created_by = u.id
                WHERE sr.id = ?
                LIMIT 1";
        
        return $this->getDb()->fetch($sql, [$reportId]);
    }

    /**
     * Get recent reports
     * 
     * @param int $limit
     * @return array
     */
    public function getRecent(int $limit = 10): array
    {
        $sql = "SELECT sr.*, 
                       p.title AS project_title,
                       u.full_name AS created_by_name
                FROM {$this->table} sr
                LEFT JOIN projects p ON sr.project_id = p.id
                LEFT JOIN users u ON sr.created_by = u.id
                ORDER BY sr.created_at DESC
                LIMIT ?";
        
        return $this->getDb()->fetchAll($sql, [$limit]);
    }
}

