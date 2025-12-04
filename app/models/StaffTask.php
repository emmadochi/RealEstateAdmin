<?php
/**
 * StaffTask Model
 *
 * Handles staff task/target records.
 */

namespace App\Models;

use App\Core\BaseModel;

class StaffTask extends BaseModel
{
    protected $table = 'staff_tasks';
    protected $primaryKey = 'id';

    /**
     * Get tasks for a specific staff member.
     *
     * @param int $staffId
     * @return array
     */
    public function getByStaff(int $staffId): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE staff_id = ? 
                ORDER BY 
                    CASE status 
                        WHEN 'pending' THEN 1
                        WHEN 'in_progress' THEN 2
                        WHEN 'completed' THEN 3
                        WHEN 'cancelled' THEN 4
                    END,
                    due_date IS NULL, 
                    due_date ASC, 
                    created_at DESC";

        return $this->getDb()->fetchAll($sql, [$staffId]);
    }

    /**
     * Update progress and status for a task.
     *
     * @param int $taskId
     * @param float|null $currentProgress
     * @param int|null $progressPercent
     * @param string|null $status
     * @return int
     */
    public function updateProgress(
        int $taskId,
        ?float $currentProgress,
        ?int $progressPercent,
        ?string $status
    ): int {
        $data = [];

        if ($currentProgress !== null) {
            $data['current_progress'] = $currentProgress;
        }
        if ($progressPercent !== null) {
            $data['progress_percent'] = max(0, min(100, $progressPercent));
        }
        if ($status !== null) {
            $data['status'] = $status;
            if ($status === 'completed') {
                $data['completed_at'] = date('Y-m-d H:i:s');
                if (!isset($data['progress_percent'])) {
                    $data['progress_percent'] = 100;
                }
            }
        }

        if (empty($data)) {
            return 0;
        }

        return $this->update($taskId, $data);
    }
}


