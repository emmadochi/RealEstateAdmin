<?php
/**
 * Reports Controller
 *
 * Provides role-specific reports overview with real data.
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Project;
use App\Models\MediaRequest;
use App\Models\SiteReport;
use App\Models\ReportModel;
use App\Utilities\PDFGenerator;
use App\Utilities\CSVProcessor;
use App\Utilities\ReportBuilder;

class ReportsController extends BaseController
{
    private Database $db;
    private Invoice $invoiceModel;
    private Payment $paymentModel;
    private Lead $leadModel;
    private Property $propertyModel;
    private Project $projectModel;
    private ReportModel $reportModel;
    private ReportBuilder $reportBuilder;
    private ScheduledReport $scheduledReportModel;
    private ReportTemplate $reportTemplateModel;
    private ReportScheduler $reportScheduler;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        
        $this->db = Database::getInstance();
        $this->invoiceModel = new Invoice();
        $this->paymentModel = new Payment();
        $this->leadModel = new Lead();
        $this->propertyModel = new Property();
        $this->projectModel = new Project();
        $this->reportModel = new ReportModel();
        $this->reportBuilder = new ReportBuilder();
    }

    /**
     * Reports index with role-specific view data.
     */
    public function index(): void
    {
        $user = $this->getUser();
        $role = $user['role'] ?? 'staff';
        $userId = $user['id'] ?? null;
        $userUnit = $user['unit'] ?? null;

        // Get optional date range filters
        $startDate = $this->input('start_date') ?: date('Y-m-01'); // First day of current month
        $endDate = $this->input('end_date') ?: date('Y-m-t'); // Last day of current month

        // Get role-specific statistics
        $stats = $this->getRoleStats($role, $userId, $userUnit, $startDate, $endDate);
        
        // Get trend data (last 6 months)
        $trends = $this->getTrendData($role, $userId, $userUnit);

        $roleLabel = ucfirst(str_replace('_', ' ', $role));

        $this->render('reports/index', [
            'pageTitle' => 'Reports',
            'role' => $role,
            'roleLabel' => $roleLabel,
            'stats' => $stats,
            'trends' => $trends,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Get role-specific statistics.
     */
    private function getRoleStats(string $role, ?int $userId, ?string $userUnit, string $startDate, string $endDate): array
    {
        $stats = [];

        switch ($role) {
            case ROLE_ADMIN:
                $stats = $this->getAdminStats($startDate, $endDate);
                break;
            case ROLE_HEAD_MARKETER:
            case ROLE_MARKETER:
                $stats = $this->getMarketerStats($role, $userId, $userUnit, $startDate, $endDate);
                break;
            case ROLE_HEAD_MEDIA:
            case ROLE_MEDIA:
                $stats = $this->getMediaStats($role, $userId, $startDate, $endDate);
                break;
            case ROLE_HEAD_ACCOUNTING:
            case ROLE_ACCOUNTING:
                $stats = $this->getAccountingStats($startDate, $endDate);
                break;
            case ROLE_HEAD_FIELD:
            case ROLE_FIELD:
                $stats = $this->getFieldStats($role, $userId, $startDate, $endDate);
                break;
            case ROLE_CLIENT:
                $stats = $this->getClientStats($userId, $startDate, $endDate);
                break;
            default:
                $stats = $this->getDefaultStats();
        }

        return $stats;
    }

    /**
     * Get admin statistics.
     */
    private function getAdminStats(string $startDate, string $endDate): array
    {
        return [
            'totals' => [
                'invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'payments' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM payments WHERE payment_date BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'leads' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM leads WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'properties' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM properties WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'projects' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM projects WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
            ],
            'financial' => [
                'total_revenue' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE payment_date BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'total_invoiced' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(amount + tax), 0) as total FROM invoices WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'outstanding' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(i.amount + i.tax - COALESCE(p.paid, 0)), 0) as total 
                     FROM invoices i 
                     LEFT JOIN (SELECT invoice_id, SUM(amount) as paid FROM payments GROUP BY invoice_id) p ON i.invoice_id = p.invoice_id
                     WHERE i.status IN ('pending', 'overdue') AND i.created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
            ],
            'status_breakdown' => [
                'pending_invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE status = 'pending' AND created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'overdue_invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE status = 'overdue' AND created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'converted_leads' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM leads WHERE status = 'converted' AND created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'active_projects' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM projects WHERE progress > 0 AND progress < 100 AND created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
            ],
        ];
    }

    /**
     * Get marketer statistics.
     */
    private function getMarketerStats(string $role, ?int $userId, ?string $userUnit, string $startDate, string $endDate): array
    {
        if ($role === ROLE_HEAD_MARKETER) {
            // Head sees team stats
            return [
                'totals' => [
                    'leads' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing') AND created_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'properties' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM properties WHERE assigned_to IN (SELECT id FROM users WHERE unit = 'marketing') AND created_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'converted_leads' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing') AND status = 'converted' AND created_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'followups_due' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing') AND next_followup <= CURDATE()",
                        []
                    )['total'] ?? 0,
                ],
                'my_stats' => [
                    'my_leads' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'my_converted' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND status = 'converted' AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                ],
            ];
        } else {
            // Regular marketer sees own stats
            return [
                'totals' => [
                    'leads' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'properties' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM properties WHERE assigned_to = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'converted_leads' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND status = 'converted' AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'followups_due' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND next_followup <= CURDATE()",
                        [$userId]
                    )['total'] ?? 0,
                ],
            ];
        }
    }

    /**
     * Get media statistics.
     */
    private function getMediaStats(string $role, ?int $userId, string $startDate, string $endDate): array
    {
        if ($role === ROLE_HEAD_MEDIA) {
            return [
                'totals' => [
                    'requests' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_requests WHERE created_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'assets' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_assets WHERE created_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'pending' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_requests WHERE status = 'pending'",
                        []
                    )['total'] ?? 0,
                    'completed' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_requests WHERE status = 'completed' AND completed_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                ],
            ];
        } else {
            return [
                'totals' => [
                    'my_requests' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_requests WHERE requested_by = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'assigned_to_me' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_requests WHERE assigned_to = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'my_assets' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_assets WHERE uploaded_by = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'pending' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM media_requests WHERE assigned_to = ? AND status = 'pending'",
                        [$userId]
                    )['total'] ?? 0,
                ],
            ];
        }
    }

    /**
     * Get accounting statistics.
     */
    private function getAccountingStats(string $startDate, string $endDate): array
    {
        return [
            'totals' => [
                'invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'payments' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM payments WHERE payment_date BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
            ],
            'financial' => [
                'total_revenue' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE payment_date BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'total_invoiced' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(amount + tax), 0) as total FROM invoices WHERE created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'pending_payments' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE status = 'pending' AND created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
                'overdue_invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE status = 'overdue' AND created_at BETWEEN ? AND ?",
                    [$startDate, $endDate]
                )['total'] ?? 0,
            ],
        ];
    }

    /**
     * Get field/project statistics.
     */
    private function getFieldStats(string $role, ?int $userId, string $startDate, string $endDate): array
    {
        if ($role === ROLE_HEAD_FIELD) {
            return [
                'totals' => [
                    'projects' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM projects WHERE created_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'site_reports' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM site_reports WHERE report_date BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                    'in_progress' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM projects WHERE progress > 0 AND progress < 100",
                        []
                    )['total'] ?? 0,
                    'completed' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM projects WHERE progress = 100 AND updated_at BETWEEN ? AND ?",
                        [$startDate, $endDate]
                    )['total'] ?? 0,
                ],
            ];
        } else {
            return [
                'totals' => [
                    'projects' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM projects WHERE assigned_to = ? AND created_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'site_reports' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM site_reports WHERE created_by = ? AND report_date BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                    'in_progress' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM projects WHERE assigned_to = ? AND progress > 0 AND progress < 100",
                        [$userId]
                    )['total'] ?? 0,
                    'completed' => (int) $this->db->fetch(
                        "SELECT COUNT(*) as total FROM projects WHERE assigned_to = ? AND progress = 100 AND updated_at BETWEEN ? AND ?",
                        [$userId, $startDate, $endDate]
                    )['total'] ?? 0,
                ],
            ];
        }
    }

    /**
     * Get client statistics.
     */
    private function getClientStats(?int $userId, string $startDate, string $endDate): array
    {
        return [
            'totals' => [
                'invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE client_id = ? AND created_at BETWEEN ? AND ?",
                    [$userId, $startDate, $endDate]
                )['total'] ?? 0,
                'payments' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM payments p 
                     INNER JOIN invoices i ON p.invoice_id = i.invoice_id 
                     WHERE i.client_id = ? AND p.payment_date BETWEEN ? AND ?",
                    [$userId, $startDate, $endDate]
                )['total'] ?? 0,
            ],
            'financial' => [
                'total_paid' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(p.amount), 0) as total FROM payments p 
                     INNER JOIN invoices i ON p.invoice_id = i.invoice_id 
                     WHERE i.client_id = ? AND p.payment_date BETWEEN ? AND ?",
                    [$userId, $startDate, $endDate]
                )['total'] ?? 0,
                'outstanding' => (float) $this->db->fetch(
                    "SELECT COALESCE(SUM(i.amount + i.tax - COALESCE(p.paid, 0)), 0) as total 
                     FROM invoices i 
                     LEFT JOIN (SELECT invoice_id, SUM(amount) as paid FROM payments GROUP BY invoice_id) p ON i.invoice_id = p.invoice_id
                     WHERE i.client_id = ? AND i.status IN ('pending', 'overdue')",
                    [$userId]
                )['total'] ?? 0,
                'pending_invoices' => (int) $this->db->fetch(
                    "SELECT COUNT(*) as total FROM invoices WHERE client_id = ? AND status = 'pending'",
                    [$userId]
                )['total'] ?? 0,
            ],
        ];
    }

    /**
     * Get default statistics.
     */
    private function getDefaultStats(): array
    {
        return [
            'totals' => [],
        ];
    }

    /**
     * Get trend data for the last 6 months.
     */
    private function getTrendData(string $role, ?int $userId, ?string $userUnit): array
    {
        $months = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $monthName = date('M Y', strtotime("-$i months"));
            $months[] = $monthName;
            
            $startOfMonth = date('Y-m-01', strtotime("-$i months"));
            $endOfMonth = date('Y-m-t', strtotime("-$i months"));

            switch ($role) {
                case ROLE_ADMIN:
                    $data[] = [
                        'leads' => (int) $this->db->fetch(
                            "SELECT COUNT(*) as total FROM leads WHERE DATE_FORMAT(created_at, '%Y-%m') = ?",
                            [$date]
                        )['total'] ?? 0,
                        'revenue' => (float) $this->db->fetch(
                            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE_FORMAT(payment_date, '%Y-%m') = ?",
                            [$date]
                        )['total'] ?? 0,
                        'invoices' => (int) $this->db->fetch(
                            "SELECT COUNT(*) as total FROM invoices WHERE DATE_FORMAT(created_at, '%Y-%m') = ?",
                            [$date]
                        )['total'] ?? 0,
                    ];
                    break;
                case ROLE_HEAD_MARKETER:
                case ROLE_MARKETER:
                    if ($role === ROLE_HEAD_MARKETER) {
                        $data[] = [
                            'leads' => (int) $this->db->fetch(
                                "SELECT COUNT(*) as total FROM leads WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing') AND DATE_FORMAT(created_at, '%Y-%m') = ?",
                                [$date]
                            )['total'] ?? 0,
                            'converted' => (int) $this->db->fetch(
                                "SELECT COUNT(*) as total FROM leads WHERE marketer_id IN (SELECT id FROM users WHERE unit = 'marketing') AND status = 'converted' AND DATE_FORMAT(created_at, '%Y-%m') = ?",
                                [$date]
                            )['total'] ?? 0,
                        ];
                    } else {
                        $data[] = [
                            'leads' => (int) $this->db->fetch(
                                "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND DATE_FORMAT(created_at, '%Y-%m') = ?",
                                [$userId, $date]
                            )['total'] ?? 0,
                            'converted' => (int) $this->db->fetch(
                                "SELECT COUNT(*) as total FROM leads WHERE marketer_id = ? AND status = 'converted' AND DATE_FORMAT(created_at, '%Y-%m') = ?",
                                [$userId, $date]
                            )['total'] ?? 0,
                        ];
                    }
                    break;
                case ROLE_HEAD_ACCOUNTING:
                case ROLE_ACCOUNTING:
                    $data[] = [
                        'revenue' => (float) $this->db->fetch(
                            "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE_FORMAT(payment_date, '%Y-%m') = ?",
                            [$date]
                        )['total'] ?? 0,
                        'invoices' => (int) $this->db->fetch(
                            "SELECT COUNT(*) as total FROM invoices WHERE DATE_FORMAT(created_at, '%Y-%m') = ?",
                            [$date]
                        )['total'] ?? 0,
                    ];
                    break;
                case ROLE_CLIENT:
                    $data[] = [
                        'payments' => (float) $this->db->fetch(
                            "SELECT COALESCE(SUM(p.amount), 0) as total FROM payments p 
                             INNER JOIN invoices i ON p.invoice_id = i.invoice_id 
                             WHERE i.client_id = ? AND DATE_FORMAT(p.payment_date, '%Y-%m') = ?",
                            [$userId, $date]
                        )['total'] ?? 0,
                        'invoices' => (int) $this->db->fetch(
                            "SELECT COUNT(*) as total FROM invoices WHERE client_id = ? AND DATE_FORMAT(created_at, '%Y-%m') = ?",
                            [$userId, $date]
                        )['total'] ?? 0,
                    ];
                    break;
                default:
                    $data[] = [];
            }
        }

        return [
            'months' => $months,
            'data' => $data,
        ];
    }

    /**
     * Export reports as PDF.
     */
    public function exportPDF(): void
    {
        $user = $this->getUser();
        $role = $user['role'] ?? 'staff';
        $userId = $user['id'] ?? null;
        $userUnit = $user['unit'] ?? null;

        // Get date range filters
        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        // Get role-specific statistics
        $stats = $this->getRoleStats($role, $userId, $userUnit, $startDate, $endDate);
        $trends = $this->getTrendData($role, $userId, $userUnit);

        $roleLabel = ucfirst(str_replace('_', ' ', $role));
        $sections = [
            ROLE_ADMIN => 'System-wide',
            ROLE_HEAD_MARKETER => 'Marketing',
            ROLE_MARKETER => 'Marketing',
            ROLE_HEAD_MEDIA => 'Media',
            ROLE_MEDIA => 'Media',
            ROLE_HEAD_ACCOUNTING => 'Accounting',
            ROLE_ACCOUNTING => 'Accounting',
            ROLE_HEAD_FIELD => 'Field / Projects',
            ROLE_FIELD => 'Field / Projects',
            ROLE_CLIENT => 'Client',
        ];
        $section = $sections[$role] ?? 'General';

        $filename = 'reports_' . strtolower(str_replace(' ', '_', $roleLabel)) . '_' . date('Y-m-d') . '.pdf';

        $pdfGenerator = new PDFGenerator();
        $pdfGenerator->renderView('reports/pdf', [
            'role' => $role,
            'roleLabel' => $roleLabel,
            'section' => $section,
            'stats' => $stats,
            'trends' => $trends,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'generatedAt' => date('Y-m-d H:i:s'),
        ], $filename, true);
    }

    /**
     * Export reports as CSV.
     */
    public function exportCSV(): void
    {
        $user = $this->getUser();
        $role = $user['role'] ?? 'staff';
        $userId = $user['id'] ?? null;
        $userUnit = $user['unit'] ?? null;

        // Get date range filters
        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        // Get role-specific statistics
        $stats = $this->getRoleStats($role, $userId, $userUnit, $startDate, $endDate);
        $trends = $this->getTrendData($role, $userId, $userUnit);

        // Prepare CSV data
        $exportData = [];
        $headers = ['Metric', 'Value'];

        // Add totals
        if (isset($stats['totals'])) {
            foreach ($stats['totals'] as $key => $value) {
                if (is_numeric($value)) {
                    $exportData[] = [
                        'Metric' => ucwords(str_replace('_', ' ', $key)),
                        'Value' => $value,
                    ];
                }
            }
        }

        // Add financial data
        if (isset($stats['financial'])) {
            foreach ($stats['financial'] as $key => $value) {
                $formattedValue = (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || 
                    strpos($key, 'invoiced') !== false || strpos($key, 'outstanding') !== false) 
                    ? '₦' . number_format($value, 2) 
                    : number_format($value);
                $exportData[] = [
                    'Metric' => ucwords(str_replace('_', ' ', $key)),
                    'Value' => $formattedValue,
                ];
            }
        }

        // Add status breakdown
        if (isset($stats['status_breakdown'])) {
            foreach ($stats['status_breakdown'] as $key => $value) {
                $exportData[] = [
                    'Metric' => ucwords(str_replace('_', ' ', $key)),
                    'Value' => $value,
                ];
            }
        }

        // Add trend data
        if (!empty($trends['months']) && !empty($trends['data'])) {
            $exportData[] = ['Metric' => '', 'Value' => '']; // Empty row
            $exportData[] = ['Metric' => '6-Month Trends', 'Value' => ''];
            
            // Get trend headers from first data entry
            $firstData = $trends['data'][0] ?? [];
            $trendHeaders = array_keys($firstData);
            
            // Build trend headers array
            $trendHeaderLabels = ['Metric' => 'Month'];
            foreach ($trendHeaders as $header) {
                $trendHeaderLabels[ucwords(str_replace('_', ' ', $header))] = '';
            }
            
            // Add trend headers row
            $exportData[] = $trendHeaderLabels;

            // Add trend data rows
            foreach ($trends['months'] as $index => $month) {
                $trendRow = ['Metric' => $month];
                foreach ($trends['data'][$index] ?? [] as $key => $value) {
                    $formattedValue = (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || strpos($key, 'payments') !== false)
                        ? '₦' . number_format($value, 2)
                        : number_format($value);
                    $trendRow[ucwords(str_replace('_', ' ', $key))] = $formattedValue;
                }
                $exportData[] = $trendRow;
            }
            
            // Update headers to include trend columns
            $allHeaders = ['Metric', 'Value'];
            foreach ($trendHeaders as $header) {
                $allHeaders[] = ucwords(str_replace('_', ' ', $header));
            }
            $headers = $allHeaders;
        }

        $roleLabel = ucfirst(str_replace('_', ' ', $role));
        $filename = 'reports_' . strtolower(str_replace(' ', '_', $roleLabel)) . '_' . date('Y-m-d') . '.csv';

        // Use a more flexible export approach
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        
        // Write data rows (each row may have different keys)
        foreach ($exportData as $row) {
            // Get all unique keys from all rows for headers
            $rowKeys = array_keys($row);
            fputcsv($output, array_values($row));
        }
        
        fclose($output);
        exit;
    }

    /**
     * Export reports as Excel (CSV with .xls extension).
     */
    public function exportExcel(): void
    {
        $user = $this->getUser();
        $role = $user['role'] ?? 'staff';
        $userId = $user['id'] ?? null;
        $userUnit = $user['unit'] ?? null;

        // Get date range filters
        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        // Get role-specific statistics
        $stats = $this->getRoleStats($role, $userId, $userUnit, $startDate, $endDate);
        $trends = $this->getTrendData($role, $userId, $userUnit);

        // Prepare Excel data (same as CSV but with .xls extension)
        $exportData = [];
        $headers = ['Metric', 'Value'];

        // Add totals
        if (isset($stats['totals'])) {
            foreach ($stats['totals'] as $key => $value) {
                if (is_numeric($value)) {
                    $exportData[] = [
                        'Metric' => ucwords(str_replace('_', ' ', $key)),
                        'Value' => $value,
                    ];
                }
            }
        }

        // Add financial data
        if (isset($stats['financial'])) {
            foreach ($stats['financial'] as $key => $value) {
                $formattedValue = (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || 
                    strpos($key, 'invoiced') !== false || strpos($key, 'outstanding') !== false) 
                    ? '₦' . number_format($value, 2) 
                    : number_format($value);
                $exportData[] = [
                    'Metric' => ucwords(str_replace('_', ' ', $key)),
                    'Value' => $formattedValue,
                ];
            }
        }

        // Add status breakdown
        if (isset($stats['status_breakdown'])) {
            foreach ($stats['status_breakdown'] as $key => $value) {
                $exportData[] = [
                    'Metric' => ucwords(str_replace('_', ' ', $key)),
                    'Value' => $value,
                ];
            }
        }

        // Add trend data
        if (!empty($trends['months']) && !empty($trends['data'])) {
            $exportData[] = ['Metric' => '', 'Value' => '']; // Empty row
            $exportData[] = ['Metric' => '6-Month Trends', 'Value' => ''];
            
            // Get trend headers from first data entry
            $firstData = $trends['data'][0] ?? [];
            $trendHeaders = array_keys($firstData);
            
            // Build trend headers array
            $trendHeaderLabels = ['Metric' => 'Month'];
            foreach ($trendHeaders as $header) {
                $trendHeaderLabels[ucwords(str_replace('_', ' ', $header))] = '';
            }
            
            // Add trend headers row
            $exportData[] = $trendHeaderLabels;

            // Add trend data rows
            foreach ($trends['months'] as $index => $month) {
                $trendRow = ['Metric' => $month];
                foreach ($trends['data'][$index] ?? [] as $key => $value) {
                    $formattedValue = (strpos($key, 'revenue') !== false || strpos($key, 'paid') !== false || strpos($key, 'payments') !== false)
                        ? '₦' . number_format($value, 2)
                        : number_format($value);
                    $trendRow[ucwords(str_replace('_', ' ', $key))] = $formattedValue;
                }
                $exportData[] = $trendRow;
            }
        }

        $roleLabel = ucfirst(str_replace('_', ' ', $role));
        $filename = 'reports_' . strtolower(str_replace(' ', '_', $roleLabel)) . '_' . date('Y-m-d') . '.xls';

        // Set Excel headers
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        
        // Write data rows (each row may have different keys)
        foreach ($exportData as $row) {
            fputcsv($output, array_values($row));
        }
        
        fclose($output);
        exit;
    }

    /**
     * Financial analysis report.
     */
    public function financial(): void
    {
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_ACCOUNTING, ROLE_ACCOUNTING]);

        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        $data = $this->reportModel->getFinancialAnalysis($startDate, $endDate);

        // Format data for charts
        $chartData = [
            'payment_methods' => $this->reportBuilder->formatForChart(
                $data['payment_methods'] ?? [],
                'payment_method',
                'total'
            ),
            'revenue_by_month' => $this->reportBuilder->formatForChart(
                $data['revenue_by_month'] ?? [],
                'month',
                'total'
            ),
            'invoice_status' => $this->reportBuilder->formatForChart(
                $data['invoice_status'] ?? [],
                'status',
                'total'
            ),
        ];

        $this->render('reports/financial', [
            'pageTitle' => 'Financial Analysis Report',
            'data' => $data,
            'chartData' => $chartData,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Lead conversion analysis report.
     */
    public function leadConversion(): void
    {
        $user = $this->getUser();
        $role = $user['role'] ?? '';
        
        // Only admin and marketing roles can access
        $allowedRoles = [ROLE_ADMIN, ROLE_HEAD_MARKETER, ROLE_MARKETER];
        if (!in_array($role, $allowedRoles)) {
            $this->setFlash('error', 'You do not have permission to view this report.');
            $this->redirect('/reports');
            return;
        }

        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        $filters = [];
        if ($role !== ROLE_ADMIN && isset($user['id'])) {
            $filters['user_id'] = $user['id'];
        }
        if ($this->input('source')) {
            $filters['source'] = $this->input('source');
        }

        $data = $this->reportModel->getLeadConversionAnalysis($startDate, $endDate, $filters);

        // Format data for charts
        $chartData = [
            'leads_by_status' => $this->reportBuilder->formatForChart(
                $data['leads_by_status'] ?? [],
                'status',
                'count'
            ),
            'leads_by_source' => $this->reportBuilder->formatForChart(
                $data['leads_by_source'] ?? [],
                'source',
                'count'
            ),
            'conversion_funnel' => [
                'labels' => array_keys($data['conversion_funnel'] ?? []),
                'data' => array_values($data['conversion_funnel'] ?? []),
            ],
        ];

        $this->render('reports/leads', [
            'pageTitle' => 'Lead Conversion Analysis',
            'data' => $data,
            'chartData' => $chartData,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'source' => $filters['source'] ?? null,
            ],
        ]);
    }

    /**
     * Project performance analysis report.
     */
    public function projectPerformance(): void
    {
        $user = $this->getUser();
        $role = $user['role'] ?? '';
        
        // Only admin and field roles can access
        $allowedRoles = [ROLE_ADMIN, ROLE_HEAD_FIELD, ROLE_FIELD];
        if (!in_array($role, $allowedRoles)) {
            $this->setFlash('error', 'You do not have permission to view this report.');
            $this->redirect('/reports');
            return;
        }

        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        $filters = [];
        if ($role !== ROLE_ADMIN && isset($user['id'])) {
            $filters['user_id'] = $user['id'];
        }
        if ($this->input('stage')) {
            $filters['stage'] = $this->input('stage');
        }

        $data = $this->reportModel->getProjectPerformanceAnalysis($startDate, $endDate, $filters);

        // Format data for charts
        $chartData = [
            'projects_by_stage' => $this->reportBuilder->formatForChart(
                $data['projects_by_stage'] ?? [],
                'stage',
                'count'
            ),
        ];

        $this->render('reports/projects', [
            'pageTitle' => 'Project Performance Analysis',
            'data' => $data,
            'chartData' => $chartData,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'stage' => $filters['stage'] ?? null,
            ],
        ]);
    }

    /**
     * Unit productivity comparison report.
     */
    public function productivity(): void
    {
        $this->requireRole([ROLE_ADMIN]);

        $startDate = $this->input('start_date') ?: date('Y-m-01');
        $endDate = $this->input('end_date') ?: date('Y-m-t');

        $data = $this->reportModel->getUnitProductivityComparison($startDate, $endDate);

        // Format data for charts
        $chartData = [
            'units' => ['Marketing', 'Media', 'Accounting', 'Field'],
            'productivity_metrics' => [
                'leads' => [
                    $data['marketing']['leads'] ?? 0,
                    0, // Media doesn't have leads
                    0, // Accounting doesn't have leads
                    0, // Field doesn't have leads
                ],
                'conversion_rate' => [
                    $data['marketing']['conversion_rate'] ?? 0,
                    $data['media']['completion_rate'] ?? 0,
                    ($data['accounting']['invoices'] > 0) ? 
                        round(($data['accounting']['payments'] / $data['accounting']['invoices']) * 100, 2) : 0,
                    $data['field']['completion_rate'] ?? 0,
                ],
            ],
        ];

        $this->render('reports/productivity', [
            'pageTitle' => 'Unit Productivity Comparison',
            'data' => $data,
            'chartData' => $chartData,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }
}



