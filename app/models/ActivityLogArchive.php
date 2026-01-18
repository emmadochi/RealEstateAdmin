<?php
/**
 * Activity Log Archive Model
 *
 * Handles archiving of old activity logs for performance and compliance.
 */

namespace App\Models;

use App\Core\BaseModel;

class ActivityLogArchive extends BaseModel
{
    protected $table = 'activity_logs_archive';

    /**
     * Archive logs older than specified days
     *
     * @param int $daysOld Number of days old to archive
     * @param string $reason Archive reason
     * @return array Results of archiving operation
     */
    public function archiveOldLogs(int $daysOld = 365, string $reason = 'auto_cleanup'): array
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysOld} days"));
        $db = $this->db;

        // Get count of logs to archive
        $countToArchive = $db->fetch(
            "SELECT COUNT(*) as total FROM activity_logs WHERE created_at < ?",
            [$cutoffDate]
        )['total'] ?? 0;

        if ($countToArchive === 0) {
            return [
                'success' => true,
                'archived_count' => 0,
                'message' => 'No logs to archive'
            ];
        }

        try {
            // Start transaction
            $db->query("START TRANSACTION");

            // Insert logs into archive table
            $insertSql = "
                INSERT INTO activity_logs_archive
                (id, user_id, action, description, model_type, model_id, ip_address, user_agent, created_at, archived_at, archive_reason)
                SELECT id, user_id, action, description, model_type, model_id, ip_address, user_agent, created_at, NOW(), ?
                FROM activity_logs
                WHERE created_at < ?
            ";

            $db->query($insertSql, [$reason, $cutoffDate]);

            // Get count of actually archived logs
            $archivedCount = $db->fetch("SELECT ROW_COUNT() as count")['count'] ?? 0;

            // Delete archived logs from main table
            $deleteSql = "DELETE FROM activity_logs WHERE created_at < ?";
            $db->query($deleteSql, [$cutoffDate]);

            // Commit transaction
            $db->query("COMMIT");

            return [
                'success' => true,
                'archived_count' => $archivedCount,
                'message' => "Successfully archived {$archivedCount} activity logs older than {$daysOld} days"
            ];

        } catch (\Exception $e) {
            // Rollback on error
            $db->query("ROLLBACK");

            return [
                'success' => false,
                'archived_count' => 0,
                'message' => 'Archive operation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Clean up very old archived logs
     *
     * @param int $daysOld Number of days old to delete (from archive)
     * @return array Results of cleanup operation
     */
    public function cleanupOldArchives(int $daysOld = 2555): array // ~7 years
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysOld} days"));

        try {
            // Get count before deletion
            $countBefore = $this->db->fetch(
                "SELECT COUNT(*) as total FROM activity_logs_archive WHERE archived_at < ?",
                [$cutoffDate]
            )['total'] ?? 0;

            if ($countBefore === 0) {
                return [
                    'success' => true,
                    'deleted_count' => 0,
                    'message' => 'No old archives to clean up'
                ];
            }

            // Delete old archives
            $this->db->query(
                "DELETE FROM activity_logs_archive WHERE archived_at < ?",
                [$cutoffDate]
            );

            return [
                'success' => true,
                'deleted_count' => $countBefore,
                'message' => "Successfully deleted {$countBefore} archived logs older than {$daysOld} days"
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'deleted_count' => 0,
                'message' => 'Cleanup operation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get archive statistics
     *
     * @return array Archive statistics
     */
    public function getArchiveStats(): array
    {
        $stats = [];

        // Total archived logs
        $stats['total_archived'] = $this->db->fetch(
            "SELECT COUNT(*) as total FROM activity_logs_archive"
        )['total'] ?? 0;

        // Archive by reason
        $stats['by_reason'] = $this->db->fetchAll(
            "SELECT archive_reason, COUNT(*) as count
             FROM activity_logs_archive
             GROUP BY archive_reason
             ORDER BY count DESC"
        );

        // Archive by year
        $stats['by_year'] = $this->db->fetchAll(
            "SELECT YEAR(created_at) as year, COUNT(*) as count
             FROM activity_logs_archive
             GROUP BY YEAR(created_at)
             ORDER BY year DESC"
        );

        // Archive size by month (last 12 months)
        $stats['by_month'] = $this->db->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count
             FROM activity_logs_archive
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY month DESC"
        );

        // Oldest and newest archive dates
        $dateStats = $this->db->fetch(
            "SELECT
                MIN(created_at) as oldest_log,
                MAX(created_at) as newest_log,
                MIN(archived_at) as oldest_archive,
                MAX(archived_at) as newest_archive
             FROM activity_logs_archive"
        );

        $stats['date_range'] = $dateStats;

        return $stats;
    }

    /**
     * Search archived logs
     *
     * @param array $filters Search filters
     * @param int $page Page number
     * @param int $perPage Records per page
     * @return array Search results
     */
    public function searchArchives(array $filters = [], int $page = 1, int $perPage = 50): array
    {
        $conditions = [];
        $params = [];
        $offset = ($page - 1) * $perPage;

        // Build search conditions
        if (!empty($filters['user_id'])) {
            $conditions[] = "user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['action'])) {
            $conditions[] = "action = ?";
            $params[] = $filters['action'];
        }

        if (!empty($filters['model_type'])) {
            $conditions[] = "model_type = ?";
            $params[] = $filters['model_type'];
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = "DATE(created_at) >= ?";
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = "DATE(created_at) <= ?";
            $params[] = $filters['date_to'];
        }

        if (!empty($filters['search'])) {
            $conditions[] = "(description LIKE ? OR user_agent LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM activity_logs_archive {$whereClause}";
        $totalRecords = $this->db->fetch($countSql, $params)['total'] ?? 0;

        // Get paginated results
        $sql = "SELECT ala.*, u.full_name, u.email, u.role
                FROM activity_logs_archive ala
                LEFT JOIN users u ON ala.user_id = u.id
                {$whereClause}
                ORDER BY ala.created_at DESC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;

        $logs = $this->db->fetchAll($sql, $params);

        return [
            'logs' => $logs,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => max(1, ceil($totalRecords / $perPage)),
                'total_records' => $totalRecords,
                'per_page' => $perPage,
                'has_prev' => $page > 1,
                'has_next' => $page < ceil($totalRecords / $perPage),
            ]
        ];
    }

    /**
     * Restore archived log (for compliance/legal reasons)
     *
     * @param int $archiveId Archive record ID
     * @return bool Success status
     */
    public function restoreLog(int $archiveId): bool
    {
        try {
            // Get archived log
            $archivedLog = $this->find($archiveId);
            if (!$archivedLog) {
                return false;
            }

            // Insert back into main table
            $this->db->query(
                "INSERT INTO activity_logs
                 (id, user_id, action, description, model_type, model_id, ip_address, user_agent, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $archivedLog['id'],
                    $archivedLog['user_id'],
                    $archivedLog['action'],
                    $archivedLog['description'],
                    $archivedLog['model_type'],
                    $archivedLog['model_id'],
                    $archivedLog['ip_address'],
                    $archivedLog['user_agent'],
                    $archivedLog['created_at']
                ]
            );

            // Remove from archive
            $this->delete($archiveId);

            return true;

        } catch (\Exception $e) {
            return false;
        }
    }
}



