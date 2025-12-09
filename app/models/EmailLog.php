<?php
/**
 * EmailLog Model
 * 
 * Handles email log data operations
 */

namespace App\Models;

use App\Core\BaseModel;
use App\Core\Database;

class EmailLog extends BaseModel
{
    protected $table = 'email_logs';
    protected $primaryKey = 'id';

    /**
     * Get email history for a lead
     * 
     * @param int $leadId
     * @return array
     */
    public function getLeadEmailHistory(int $leadId): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT el.*, 
                       u.full_name as sender_name,
                       u.email as sender_email,
                       et.name as template_name
                FROM email_logs el
                LEFT JOIN users u ON el.user_id = u.id
                LEFT JOIN email_templates et ON el.template_id = et.id
                WHERE el.lead_id = ?
                ORDER BY el.created_at DESC";
        
        return $db->fetchAll($sql, [$leadId]);
    }

    /**
     * Get email statistics for a user
     * 
     * @param int $userId
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getUserEmailStats(int $userId, ?string $startDate = null, ?string $endDate = null): array
    {
        $db = Database::getInstance();
        
        $conditions = ['user_id = ?'];
        $params = [$userId];
        
        if ($startDate) {
            $conditions[] = 'created_at >= ?';
            $params[] = $startDate;
        }
        
        if ($endDate) {
            $conditions[] = 'created_at <= ?';
            $params[] = $endDate;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        $sql = "SELECT 
                    COUNT(*) as total_sent,
                    SUM(CASE WHEN opened_at IS NOT NULL THEN 1 ELSE 0 END) as total_opened,
                    SUM(CASE WHEN clicked_at IS NOT NULL THEN 1 ELSE 0 END) as total_clicked,
                    SUM(CASE WHEN status = 'bounced' THEN 1 ELSE 0 END) as total_bounced,
                    ROUND(SUM(CASE WHEN opened_at IS NOT NULL THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) as open_rate,
                    ROUND(SUM(CASE WHEN clicked_at IS NOT NULL THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) as click_rate
                FROM email_logs
                WHERE {$whereClause}";
        
        return $db->fetchOne($sql, $params) ?: [];
    }

    /**
     * Mark email as opened
     * 
     * @param string $trackingId
     * @return bool
     */
    public function markOpened(string $trackingId): bool
    {
        $db = Database::getInstance();
        
        $result = $db->execute(
            "UPDATE email_logs SET opened_at = NOW() WHERE tracking_id = ? AND opened_at IS NULL",
            [$trackingId]
        );
        
        return $result > 0;
    }

    /**
     * Mark email as clicked
     * 
     * @param string $trackingId
     * @return bool
     */
    public function markClicked(string $trackingId): bool
    {
        $db = Database::getInstance();
        
        $result = $db->execute(
            "UPDATE email_logs SET clicked_at = NOW() WHERE tracking_id = ? AND clicked_at IS NULL",
            [$trackingId]
        );
        
        return $result > 0;
    }

    /**
     * Mark email as bounced
     * 
     * @param int $emailLogId
     * @param string $reason
     * @return bool
     */
    public function markBounced(int $emailLogId, string $reason): bool
    {
        return $this->update($emailLogId, [
            'status' => 'bounced',
            'bounce_reason' => $reason
        ]) > 0;
    }

    /**
     * Get email log with related data
     * 
     * @param int $emailLogId
     * @return array|null
     */
    public function getWithDetails(int $emailLogId): ?array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT el.*, 
                       l.full_name as lead_name,
                       l.email as lead_email,
                       l.phone as lead_phone,
                       u.full_name as sender_name,
                       u.email as sender_email,
                       et.name as template_name
                FROM email_logs el
                LEFT JOIN leads l ON el.lead_id = l.id
                LEFT JOIN users u ON el.user_id = u.id
                LEFT JOIN email_templates et ON el.template_id = et.id
                WHERE el.id = ?";
        
        return $db->fetchOne($sql, [$emailLogId]);
    }

    /**
     * Get recent emails
     * 
     * @param int $limit
     * @return array
     */
    public function getRecent(int $limit = 50): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT el.*, 
                       l.full_name as lead_name,
                       l.email as lead_email,
                       u.full_name as sender_name
                FROM email_logs el
                LEFT JOIN leads l ON el.lead_id = l.id
                LEFT JOIN users u ON el.user_id = u.id
                ORDER BY el.created_at DESC
                LIMIT ?";
        
        return $db->fetchAll($sql, [$limit]);
    }
}

