<?php
/**
 * Dashboard Model
 * 
 * Handles dashboard data aggregation for all roles
 */

namespace App\Models;

use App\Core\BaseModel;
use App\Core\Database;

class Dashboard extends BaseModel
{
    protected $table = 'users'; // Dummy table, we'll use custom queries

    /**
     * Get statistics for a specific role
     * 
     * @param string $role
     * @return array
     */
    public function getStatsForRole(string $role): array
    {
        $db = Database::getInstance();
        $stats = [];

        switch ($role) {
            case ROLE_ADMIN:
                $stats = $this->getAdminStats();
                break;
            case ROLE_HEAD_MARKETER:
            case ROLE_MARKETER:
                $stats = $this->getMarketerStats($role);
                break;
            case ROLE_HEAD_MEDIA:
            case ROLE_MEDIA:
                $stats = $this->getMediaStats($role);
                break;
            case ROLE_HEAD_ACCOUNTING:
            case ROLE_ACCOUNTING:
                $stats = $this->getAccountingStats($role);
                break;
            case ROLE_HEAD_FIELD:
            case ROLE_FIELD:
                $stats = $this->getFieldStats($role);
                break;
            case ROLE_CLIENT:
                $stats = $this->getClientStats();
                break;
            default:
                $stats = $this->getDefaultStats();
        }

        return $stats;
    }

    /**
     * Get admin dashboard statistics
     * 
     * @return array
     */
    private function getAdminStats(): array
    {
        $db = Database::getInstance();

        return [
            'total_properties' => $db->fetch("SELECT COUNT(*) as total FROM properties")['total'] ?? 0,
            'total_leads' => $db->fetch("SELECT COUNT(*) as total FROM leads")['total'] ?? 0,
            'total_invoices' => $db->fetch("SELECT COUNT(*) as total FROM invoices")['total'] ?? 0,
            'total_projects' => $db->fetch("SELECT COUNT(*) as total FROM projects")['total'] ?? 0,
            'active_staff' => $db->fetch("SELECT COUNT(*) as total FROM users WHERE status = 'active'")['total'] ?? 0,
            'pending_approvals' => $db->fetch("SELECT COUNT(*) as total FROM properties WHERE approved_by IS NULL")['total'] ?? 0,
            'total_revenue' => $db->fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments")['total'] ?? 0,
            'pending_payments' => $db->fetch("SELECT COUNT(*) as total FROM invoices WHERE status = 'pending'")['total'] ?? 0,
        ];
    }

    /**
     * Get marketer dashboard statistics
     * 
     * @param string $role
     * @return array
     */
    private function getMarketerStats(string $role): array
    {
        $db = Database::getInstance();
        $session = \App\Core\SessionManager::getInstance();
        $user = $session->get('user');
        $userId = $user['id'] ?? null;

        if ($role === ROLE_HEAD_MARKETER) {
            // Head sees team stats
            return [
                'my_leads' => $db->fetch("SELECT COUNT(*) as total FROM leads WHERE marketer_id = ?", [$userId])['total'] ?? 0,
                'team_leads' => $db->fetch("SELECT COUNT(*) as total FROM leads WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing')")['total'] ?? 0,
                'assigned_properties' => $db->fetch("SELECT COUNT(*) as total FROM properties WHERE assigned_to = ?", [$userId])['total'] ?? 0,
                'converted_leads' => $db->fetch("SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND status = 'converted'", [$userId])['total'] ?? 0,
            ];
        } else {
            // Regular marketer sees own stats
            return [
                'my_leads' => $db->fetch("SELECT COUNT(*) as total FROM leads WHERE marketer_id = ?", [$userId])['total'] ?? 0,
                'assigned_properties' => $db->fetch("SELECT COUNT(*) as total FROM properties WHERE assigned_to = ?", [$userId])['total'] ?? 0,
                'followups_due' => $db->fetch("SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND next_followup <= CURDATE()", [$userId])['total'] ?? 0,
                'converted_leads' => $db->fetch("SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND status = 'converted'", [$userId])['total'] ?? 0,
            ];
        }
    }

    /**
     * Get media dashboard statistics
     * 
     * @param string $role
     * @return array
     */
    private function getMediaStats(string $role): array
    {
        $db = Database::getInstance();
        $session = \App\Core\SessionManager::getInstance();
        $user = $session->get('user');
        $userId = $user['id'] ?? null;

        if ($role === ROLE_HEAD_MEDIA) {
            return [
                'pending_requests' => $db->fetch("SELECT COUNT(*) as total FROM media_requests WHERE status = 'pending'")['total'] ?? 0,
                'total_assets' => $db->fetch("SELECT COUNT(*) as total FROM media_assets")['total'] ?? 0,
                'awaiting_approval' => $db->fetch("SELECT COUNT(*) as total FROM media_requests WHERE status = 'pending' AND assigned_to = ?", [$userId])['total'] ?? 0,
                'completed_this_month' => $db->fetch("SELECT COUNT(*) as total FROM media_requests WHERE status = 'completed' AND MONTH(completed_at) = MONTH(CURDATE())")['total'] ?? 0,
            ];
        } else {
            return [
                'my_requests' => $db->fetch("SELECT COUNT(*) as total FROM media_requests WHERE requested_by = ?", [$userId])['total'] ?? 0,
                'assigned_to_me' => $db->fetch("SELECT COUNT(*) as total FROM media_requests WHERE assigned_to = ?", [$userId])['total'] ?? 0,
                'total_assets' => $db->fetch("SELECT COUNT(*) as total FROM media_assets WHERE uploaded_by = ?", [$userId])['total'] ?? 0,
                'pending_approval' => $db->fetch("SELECT COUNT(*) as total FROM media_requests WHERE requested_by = ? AND status = 'pending'", [$userId])['total'] ?? 0,
            ];
        }
    }

    /**
     * Get accounting dashboard statistics
     * 
     * @param string $role
     * @return array
     */
    private function getAccountingStats(string $role): array
    {
        $db = Database::getInstance();

        return [
            'total_invoices' => $db->fetch("SELECT COUNT(*) as total FROM invoices")['total'] ?? 0,
            'pending_payments' => $db->fetch("SELECT COUNT(*) as total FROM invoices WHERE status = 'pending'")['total'] ?? 0,
            'total_revenue' => $db->fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments")['total'] ?? 0,
            'overdue_invoices' => $db->fetch("SELECT COUNT(*) as total FROM invoices WHERE status = 'overdue'")['total'] ?? 0,
        ];
    }

    /**
     * Get field/project dashboard statistics
     * 
     * @param string $role
     * @return array
     */
    private function getFieldStats(string $role): array
    {
        $db = Database::getInstance();
        $session = \App\Core\SessionManager::getInstance();
        $user = $session->get('user');
        $userId = $user['id'] ?? null;

        if ($role === ROLE_HEAD_FIELD) {
            return [
                'active_projects' => $db->fetch("SELECT COUNT(*) as total FROM projects")['total'] ?? 0,
                'site_reports' => $db->fetch("SELECT COUNT(*) as total FROM site_reports WHERE DATE(created_at) = CURDATE()")['total'] ?? 0,
                'projects_in_progress' => $db->fetch("SELECT COUNT(*) as total FROM projects WHERE progress > 0 AND progress < 100")['total'] ?? 0,
                'completed_projects' => $db->fetch("SELECT COUNT(*) as total FROM projects WHERE progress = 100")['total'] ?? 0,
            ];
        } else {
            return [
                'my_projects' => $db->fetch("SELECT COUNT(*) as total FROM projects WHERE assigned_to = ?", [$userId])['total'] ?? 0,
                'my_reports' => $db->fetch("SELECT COUNT(*) as total FROM site_reports WHERE created_by = ?", [$userId])['total'] ?? 0,
                'tasks_due' => $db->fetch("SELECT COUNT(*) as total FROM projects WHERE assigned_to = ? AND end_date >= CURDATE()", [$userId])['total'] ?? 0,
                'completed_projects' => $db->fetch("SELECT COUNT(*) as total FROM projects WHERE assigned_to = ? AND progress = 100", [$userId])['total'] ?? 0,
            ];
        }
    }

    /**
     * Get client statistics
     * 
     * @param string $role
     * @return array
     */
    private function getClientStats(): array
    {
        $db = Database::getInstance();
        $session = \App\Core\SessionManager::getInstance();
        $user = $session->get('user');
        $userId = $user['id'] ?? null;

        if (!$userId) {
            return [];
        }

        return [
            'total_invoices' => $db->fetch("SELECT COUNT(*) as total FROM invoices WHERE client_id = ?", [$userId])['total'] ?? 0,
            'pending_invoices' => $db->fetch("SELECT COUNT(*) as total FROM invoices WHERE client_id = ? AND status = 'pending'", [$userId])['total'] ?? 0,
            'overdue_invoices' => $db->fetch("SELECT COUNT(*) as total FROM invoices WHERE client_id = ? AND status = 'overdue'", [$userId])['total'] ?? 0,
            'total_paid' => $db->fetch(
                "SELECT COALESCE(SUM(p.amount), 0) as total FROM payments p 
                 INNER JOIN invoices i ON p.invoice_id = i.invoice_id 
                 WHERE i.client_id = ?",
                [$userId]
            )['total'] ?? 0,
            'outstanding_balance' => $db->fetch(
                "SELECT COALESCE(SUM(i.amount + i.tax - COALESCE(p.paid, 0)), 0) as total 
                 FROM invoices i 
                 LEFT JOIN (SELECT invoice_id, SUM(amount) as paid FROM payments GROUP BY invoice_id) p ON i.invoice_id = p.invoice_id
                 WHERE i.client_id = ? AND i.status IN ('pending', 'overdue')",
                [$userId]
            )['total'] ?? 0,
            'assigned_properties' => $db->fetch(
                "SELECT COUNT(DISTINCT p.property_id) as total 
                 FROM properties p
                 INNER JOIN invoices i ON p.property_id = i.property_id
                 WHERE i.client_id = ?",
                [$userId]
            )['total'] ?? 0,
        ];
    }

    /**
     * Get default statistics
     * 
     * @return array
     */
    private function getDefaultStats(): array
    {
        return [
            'welcome' => true,
        ];
    }

    /**
     * Get recent activities
     * 
     * @param int $limit
     * @return array
     */
    public function getRecentActivities(int $limit = 10): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT al.*, u.full_name, u.email 
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.id
                ORDER BY al.created_at DESC 
                LIMIT ?";
        
        return $db->fetchAll($sql, [$limit]);
    }

    /**
     * Get performance metrics for a unit
     * 
     * @param string $unit
     * @return array
     */
    public function getPerformanceMetrics(string $unit): array
    {
        $db = Database::getInstance();
        
        // This can be expanded based on specific unit requirements
        return [
            'unit' => $unit,
            'total_staff' => $db->fetch("SELECT COUNT(*) as total FROM users WHERE unit = ?", [$unit])['total'] ?? 0,
            'active_staff' => $db->fetch("SELECT COUNT(*) as total FROM users WHERE unit = ? AND status = 'active'", [$unit])['total'] ?? 0,
        ];
    }

    /**
     * Get chart data for revenue, leads, and payments (last 12 months)
     * 
     * @return array
     */
    public function getChartData(): array
    {
        $db = Database::getInstance();
        
        // Get last 12 months data
        $months = [];
        $revenueData = [];
        $leadsData = [];
        $paymentsData = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $monthName = date('M Y', strtotime("-$i months"));
            $months[] = $monthName;
            
            // Revenue (from payments)
            $revenue = $db->fetch(
                "SELECT COALESCE(SUM(amount), 0) as total 
                 FROM payments 
                 WHERE DATE_FORMAT(created_at, '%Y-%m') = ?",
                [$date]
            );
            $revenueData[] = (float)($revenue['total'] ?? 0);
            
            // Leads count
            $leads = $db->fetch(
                "SELECT COUNT(*) as total 
                 FROM leads 
                 WHERE DATE_FORMAT(created_at, '%Y-%m') = ?",
                [$date]
            );
            $leadsData[] = (int)($leads['total'] ?? 0);
            
            // Payments count
            $payments = $db->fetch(
                "SELECT COUNT(*) as total 
                 FROM payments 
                 WHERE DATE_FORMAT(created_at, '%Y-%m') = ?",
                [$date]
            );
            $paymentsData[] = (int)($payments['total'] ?? 0);
        }
        
        return [
            'months' => $months,
            'revenue' => $revenueData,
            'leads' => $leadsData,
            'payments' => $paymentsData
        ];
    }
}

