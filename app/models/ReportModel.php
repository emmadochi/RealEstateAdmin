<?php
/**
 * Report Model
 *
 * Handles report-specific database queries and data aggregation.
 * Extends BaseModel for common operations.
 */

namespace App\Models;

use App\Core\BaseModel;
use App\Core\Database;

class ReportModel extends BaseModel
{
    protected $table = ''; // Not a table model, but extends for database access
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    /**
     * Get financial analysis report data.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $filters Additional filters
     * @return array
     */
    public function getFinancialAnalysis(string $startDate, string $endDate, array $filters = []): array
    {
        $conditions = [];
        $params = [$startDate, $endDate];

        // Get revenue
        $revenue = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total 
             FROM payments 
             WHERE payment_date BETWEEN ? AND ?",
            $params
        )['total'] ?? 0;

        // Get invoiced amount
        $invoiced = $this->db->fetch(
            "SELECT COALESCE(SUM(amount + tax), 0) as total 
             FROM invoices 
             WHERE created_at BETWEEN ? AND ?",
            $params
        )['total'] ?? 0;

        // Get outstanding balance
        $outstanding = $this->db->fetch(
            "SELECT COALESCE(SUM(i.amount + i.tax - COALESCE(p.paid, 0)), 0) as total 
             FROM invoices i 
             LEFT JOIN (
                 SELECT invoice_id, SUM(amount) as paid 
                 FROM payments 
                 GROUP BY invoice_id
             ) p ON i.invoice_id = p.invoice_id
             WHERE i.status IN ('pending', 'overdue') 
             AND i.created_at BETWEEN ? AND ?",
            $params
        )['total'] ?? 0;

        // Get payment method breakdown
        $paymentMethods = $this->db->fetchAll(
            "SELECT payment_method, COUNT(*) as count, SUM(amount) as total
             FROM payments 
             WHERE payment_date BETWEEN ? AND ?
             GROUP BY payment_method
             ORDER BY total DESC",
            $params
        );

        // Get revenue by month (for trend analysis)
        $revenueByMonth = $this->db->fetchAll(
            "SELECT DATE_FORMAT(payment_date, '%Y-%m') as month, 
                    SUM(amount) as total
             FROM payments 
             WHERE payment_date BETWEEN ? AND ?
             GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
             ORDER BY month ASC",
            $params
        );

        // Get invoice status breakdown
        $invoiceStatus = $this->db->fetchAll(
            "SELECT status, COUNT(*) as count, 
                    SUM(amount + tax) as total
             FROM invoices 
             WHERE created_at BETWEEN ? AND ?
             GROUP BY status
             ORDER BY total DESC",
            $params
        );

        // Calculate profit margin (if expenses are tracked)
        $profitMargin = $invoiced > 0 ? (($revenue / $invoiced) * 100) : 0;

        // Calculate average invoice value
        $avgInvoice = $this->db->fetch(
            "SELECT COALESCE(AVG(amount + tax), 0) as avg 
             FROM invoices 
             WHERE created_at BETWEEN ? AND ?",
            $params
        )['avg'] ?? 0;

        // Calculate average payment value
        $avgPayment = $this->db->fetch(
            "SELECT COALESCE(AVG(amount), 0) as avg 
             FROM payments 
             WHERE payment_date BETWEEN ? AND ?",
            $params
        )['avg'] ?? 0;

        return [
            'revenue' => (float) $revenue,
            'invoiced' => (float) $invoiced,
            'outstanding' => (float) $outstanding,
            'profit_margin' => round($profitMargin, 2),
            'average_invoice' => (float) $avgInvoice,
            'average_payment' => (float) $avgPayment,
            'payment_methods' => $paymentMethods,
            'revenue_by_month' => $revenueByMonth,
            'invoice_status' => $invoiceStatus,
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    /**
     * Get lead conversion analysis report.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $filters Additional filters (user_id, source, etc.)
     * @return array
     */
    public function getLeadConversionAnalysis(string $startDate, string $endDate, array $filters = []): array
    {
        $conditions = [];
        $params = [$startDate, $endDate];

        // Build additional filters
        if (isset($filters['user_id'])) {
            $conditions[] = "marketer_id = ?";
            $params[] = $filters['user_id'];
        }

        if (isset($filters['source'])) {
            $conditions[] = "source = ?";
            $params[] = $filters['source'];
        }

        $whereClause = !empty($conditions) ? "AND " . implode(" AND ", $conditions) : "";

        // Get total leads
        $totalLeads = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM leads 
             WHERE created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['total'] ?? 0;

        // Get leads by status
        $leadsByStatus = $this->db->fetchAll(
            "SELECT status, COUNT(*) as count
             FROM leads 
             WHERE created_at BETWEEN ? AND ? {$whereClause}
             GROUP BY status
             ORDER BY count DESC",
            $params
        );

        // Get converted leads
        $convertedLeads = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM leads 
             WHERE status = 'converted' 
             AND created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['total'] ?? 0;

        // Calculate conversion rate
        $conversionRate = $totalLeads > 0 ? (($convertedLeads / $totalLeads) * 100) : 0;

        // Get leads by source
        $leadsBySource = $this->db->fetchAll(
            "SELECT source, COUNT(*) as count,
                    SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted
             FROM leads 
             WHERE created_at BETWEEN ? AND ? {$whereClause}
             GROUP BY source
             ORDER BY count DESC",
            $params
        );

        // Get leads by marketer
        $leadsByMarketer = $this->db->fetchAll(
            "SELECT u.full_name, u.id,
                    COUNT(l.id) as total_leads,
                    SUM(CASE WHEN l.status = 'converted' THEN 1 ELSE 0 END) as converted
             FROM leads l
             LEFT JOIN users u ON l.marketer_id = u.id
             WHERE l.created_at BETWEEN ? AND ? {$whereClause}
             GROUP BY u.id, u.full_name
             ORDER BY total_leads DESC
             LIMIT 10",
            $params
        );

        // Get conversion funnel
        $conversionFunnel = [
            'new' => (int) $this->db->fetch("SELECT COUNT(*) as total FROM leads WHERE status = 'new' AND created_at BETWEEN ? AND ? {$whereClause}", $params)['total'] ?? 0,
            'contacted' => (int) $this->db->fetch("SELECT COUNT(*) as total FROM leads WHERE status = 'contacted' AND created_at BETWEEN ? AND ? {$whereClause}", $params)['total'] ?? 0,
            'qualified' => (int) $this->db->fetch("SELECT COUNT(*) as total FROM leads WHERE status = 'qualified' AND created_at BETWEEN ? AND ? {$whereClause}", $params)['total'] ?? 0,
            'converted' => (int) $convertedLeads,
        ];

        // Get average time to convert
        $avgConversionTime = $this->db->fetch(
            "SELECT AVG(DATEDIFF(updated_at, created_at)) as avg_days
             FROM leads 
             WHERE status = 'converted' 
             AND created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['avg_days'] ?? 0;

        return [
            'total_leads' => (int) $totalLeads,
            'converted_leads' => (int) $convertedLeads,
            'conversion_rate' => round($conversionRate, 2),
            'average_conversion_time' => round((float) $avgConversionTime, 1),
            'leads_by_status' => $leadsByStatus,
            'leads_by_source' => $leadsBySource,
            'leads_by_marketer' => $leadsByMarketer,
            'conversion_funnel' => $conversionFunnel,
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    /**
     * Get project performance analysis report.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $filters Additional filters
     * @return array
     */
    public function getProjectPerformanceAnalysis(string $startDate, string $endDate, array $filters = []): array
    {
        $conditions = [];
        $params = [$startDate, $endDate];

        // Build additional filters
        if (isset($filters['user_id'])) {
            $conditions[] = "assigned_to = ?";
            $params[] = $filters['user_id'];
        }

        if (isset($filters['stage'])) {
            $conditions[] = "stage = ?";
            $params[] = $filters['stage'];
        }

        $whereClause = !empty($conditions) ? "AND " . implode(" AND ", $conditions) : "";

        // Get total projects
        $totalProjects = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM projects 
             WHERE created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['total'] ?? 0;

        // Get projects by stage
        $projectsByStage = $this->db->fetchAll(
            "SELECT stage, COUNT(*) as count,
                    AVG(progress) as avg_progress
             FROM projects 
             WHERE created_at BETWEEN ? AND ? {$whereClause}
             GROUP BY stage
             ORDER BY count DESC",
            $params
        );

        // Get completed projects
        $completedProjects = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM projects 
             WHERE stage = 'completed' 
             AND created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['total'] ?? 0;

        // Calculate completion rate
        $completionRate = $totalProjects > 0 ? (($completedProjects / $totalProjects) * 100) : 0;

        // Get average progress
        $avgProgress = $this->db->fetch(
            "SELECT AVG(progress) as avg 
             FROM projects 
             WHERE created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['avg'] ?? 0;

        // Get projects on time vs overdue
        $onTimeProjects = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM projects 
             WHERE end_date >= CURDATE() 
             AND created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['total'] ?? 0;

        $overdueProjects = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM projects 
             WHERE end_date < CURDATE() 
             AND stage != 'completed'
             AND created_at BETWEEN ? AND ? {$whereClause}",
            $params
        )['total'] ?? 0;

        // Get site reports count
        $siteReports = $this->db->fetch(
            "SELECT COUNT(*) as total 
             FROM site_reports 
             WHERE report_date BETWEEN ? AND ?",
            $params
        )['total'] ?? 0;

        // Get average budget vs actual (if expense tracking exists)
        $budgetAnalysis = $this->db->fetch(
            "SELECT AVG(budget) as avg_budget,
                    COUNT(*) as projects_with_budget
             FROM projects 
             WHERE budget IS NOT NULL 
             AND budget > 0
             AND created_at BETWEEN ? AND ? {$whereClause}",
            $params
        );

        return [
            'total_projects' => (int) $totalProjects,
            'completed_projects' => (int) $completedProjects,
            'completion_rate' => round($completionRate, 2),
            'average_progress' => round((float) $avgProgress, 1),
            'on_time_projects' => (int) $onTimeProjects,
            'overdue_projects' => (int) $overdueProjects,
            'site_reports' => (int) $siteReports,
            'projects_by_stage' => $projectsByStage,
            'budget_analysis' => $budgetAnalysis,
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    /**
     * Get unit productivity comparison report.
     *
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getUnitProductivityComparison(string $startDate, string $endDate): array
    {
        $params = [$startDate, $endDate];

        // Get marketing unit stats
        $marketingStats = [
            'unit' => 'Marketing',
            'leads' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM leads 
                 WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing')
                 AND created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'converted' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM leads 
                 WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing')
                 AND status = 'converted'
                 AND created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'staff_count' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM users 
                 WHERE unit = 'marketing' AND status = 'active'",
                []
            )['total'] ?? 0,
        ];
        $marketingStats['conversion_rate'] = $marketingStats['leads'] > 0 
            ? round(($marketingStats['converted'] / $marketingStats['leads']) * 100, 2) 
            : 0;

        // Get media unit stats
        $mediaStats = [
            'unit' => 'Media',
            'requests' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM media_requests 
                 WHERE created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'completed' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM media_requests 
                 WHERE status = 'completed'
                 AND completed_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'assets' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM media_assets 
                 WHERE created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'staff_count' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM users 
                 WHERE unit = 'media' AND status = 'active'",
                []
            )['total'] ?? 0,
        ];
        $mediaStats['completion_rate'] = $mediaStats['requests'] > 0 
            ? round(($mediaStats['completed'] / $mediaStats['requests']) * 100, 2) 
            : 0;

        // Get accounting unit stats
        $accountingStats = [
            'unit' => 'Accounting',
            'invoices' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM invoices 
                 WHERE created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'payments' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM payments 
                 WHERE payment_date BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'revenue' => (float) $this->db->fetch(
                "SELECT COALESCE(SUM(amount), 0) as total 
                 FROM payments 
                 WHERE payment_date BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'staff_count' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM users 
                 WHERE unit = 'accounting' AND status = 'active'",
                []
            )['total'] ?? 0,
        ];

        // Get field unit stats
        $fieldStats = [
            'unit' => 'Field',
            'projects' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM projects 
                 WHERE created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'completed' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM projects 
                 WHERE stage = 'completed'
                 AND created_at BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'site_reports' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM site_reports 
                 WHERE report_date BETWEEN ? AND ?",
                $params
            )['total'] ?? 0,
            'staff_count' => (int) $this->db->fetch(
                "SELECT COUNT(*) as total 
                 FROM users 
                 WHERE unit = 'field' AND status = 'active'",
                []
            )['total'] ?? 0,
        ];
        $fieldStats['completion_rate'] = $fieldStats['projects'] > 0 
            ? round(($fieldStats['completed'] / $fieldStats['projects']) * 100, 2) 
            : 0;

        return [
            'marketing' => $marketingStats,
            'media' => $mediaStats,
            'accounting' => $accountingStats,
            'field' => $fieldStats,
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }

    /**
     * Get revenue trend data by month.
     *
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getRevenueTrend(string $startDate, string $endDate): array
    {
        $data = $this->db->fetchAll(
            "SELECT DATE_FORMAT(payment_date, '%Y-%m') as month,
                    DATE_FORMAT(payment_date, '%b %Y') as month_label,
                    SUM(amount) as total
             FROM payments 
             WHERE payment_date BETWEEN ? AND ?
             GROUP BY DATE_FORMAT(payment_date, '%Y-%m'), DATE_FORMAT(payment_date, '%b %Y')
             ORDER BY month ASC",
            [$startDate, $endDate]
        );

        return $data;
    }

    /**
     * Get lead trend data by month.
     *
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getLeadTrend(string $startDate, string $endDate): array
    {
        $data = $this->db->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
                    DATE_FORMAT(created_at, '%b %Y') as month_label,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted
             FROM leads 
             WHERE created_at BETWEEN ? AND ?
             GROUP BY DATE_FORMAT(created_at, '%Y-%m'), DATE_FORMAT(created_at, '%b %Y')
             ORDER BY month ASC",
            [$startDate, $endDate]
        );

        return $data;
    }
}



