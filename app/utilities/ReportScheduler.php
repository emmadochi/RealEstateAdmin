<?php
/**
 * Report Scheduler Utility
 *
 * Handles scheduled report generation and email delivery.
 */

namespace App\Utilities;

use App\Models\ScheduledReport;
use App\Models\User;
use App\Utilities\PDFGenerator;
use App\Utilities\Mailer;
use App\Controllers\ReportsController;

class ReportScheduler
{
    private ScheduledReport $scheduledReportModel;
    private User $userModel;
    private Mailer $mailer;

    public function __construct()
    {
        $this->scheduledReportModel = new ScheduledReport();
        $this->userModel = new User();
        $this->mailer = new Mailer();
    }

    /**
     * Process all due scheduled reports.
     */
    public function processDueReports(): array
    {
        $dueReports = $this->scheduledReportModel->getActive();
        $results = [];

        foreach ($dueReports as $report) {
            try {
                $result = $this->generateAndSendReport($report);
                $results[] = [
                    'report_id' => $report['id'],
                    'status' => 'success',
                    'message' => $result
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'report_id' => $report['id'],
                    'status' => 'error',
                    'message' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Generate and send a scheduled report.
     */
    private function generateAndSendReport(array $report): string
    {
        // Generate report data
        $reportData = $this->generateReportData($report);

        // Generate file based on format
        $filePath = $this->generateReportFile($report, $reportData);

        // Send email with attachment
        $this->sendReportEmail($report, $filePath);

        // Update next run time
        $this->scheduledReportModel->updateNextRun($report['id']);

        // Cleanup temporary file
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        return "Report '{$report['name']}' sent successfully to " . count(json_decode($report['recipients'], true)) . " recipients";
    }

    /**
     * Generate report data based on type.
     */
    private function generateReportData(array $report): array
    {
        $filters = json_decode($report['filters'] ?? '{}', true);

        // Create a temporary ReportsController to use its methods
        $reportsController = new ReportsController();

        // Set current user for role-based access
        $user = $this->userModel->find($report['user_id']);
        if (!$user) {
            throw new \Exception('Report owner not found');
        }

        // Simulate user session for role checks
        $_SESSION['user'] = $user;

        switch ($report['report_type']) {
            case 'financial':
                return $reportsController->getFinancialReport(
                    $filters['start_date'] ?? date('Y-m-01'),
                    $filters['end_date'] ?? date('Y-m-t'),
                    $filters
                );

            case 'lead-conversion':
                return $reportsController->getLeadConversionReport(
                    $filters['start_date'] ?? date('Y-m-01'),
                    $filters['end_date'] ?? date('Y-m-t'),
                    $filters
                );

            case 'project-performance':
                return $reportsController->getProjectPerformanceReport(
                    $filters['start_date'] ?? date('Y-m-01'),
                    $filters['end_date'] ?? date('Y-m-t'),
                    $filters
                );

            case 'productivity':
                return $reportsController->getUnitProductivityReport(
                    $filters['start_date'] ?? date('Y-m-01'),
                    $filters['end_date'] ?? date('Y-m-t')
                );

            case 'summary':
                // Get basic summary data
                return $reportsController->getRoleStats(
                    $user['role'],
                    $user['id'],
                    $user['unit'],
                    $filters['start_date'] ?? date('Y-m-01'),
                    $filters['end_date'] ?? date('Y-m-t')
                );

            default:
                throw new \Exception('Unknown report type: ' . $report['report_type']);
        }
    }

    /**
     * Generate report file based on format.
     */
    private function generateReportFile(array $report, array $data): string
    {
        $filename = 'scheduled_' . $report['report_type'] . '_' . date('Y-m-d') . '_' . $report['id'];

        switch ($report['format']) {
            case 'pdf':
                return $this->generatePDFReport($report, $data, $filename);

            case 'csv':
                return $this->generateCSVReport($report, $data, $filename);

            case 'excel':
                return $this->generateExcelReport($report, $data, $filename);

            default:
                throw new \Exception('Unsupported format: ' . $report['format']);
        }
    }

    /**
     * Generate PDF report.
     */
    private function generatePDFReport(array $report, array $data, string $filename): string
    {
        // For now, create a simple HTML template for PDF
        $html = $this->generatePDFTemplate($report, $data);

        $pdfGenerator = new PDFGenerator();
        $pdfPath = sys_get_temp_dir() . '/' . $filename . '.pdf';

        // Generate PDF from HTML
        $pdfGenerator->generateFromHTML($html, $pdfPath);

        return $pdfPath;
    }

    /**
     * Generate CSV report.
     */
    private function generateCSVReport(array $report, array $data, string $filename): string
    {
        $csvPath = sys_get_temp_dir() . '/' . $filename . '.csv';

        $fp = fopen($csvPath, 'w');

        // Write headers
        fputcsv($fp, ['Metric', 'Value']);

        // Write data based on report type
        switch ($report['report_type']) {
            case 'financial':
                $this->writeFinancialDataToCSV($fp, $data);
                break;
            case 'lead-conversion':
                $this->writeLeadDataToCSV($fp, $data);
                break;
            case 'project-performance':
                $this->writeProjectDataToCSV($fp, $data);
                break;
            case 'productivity':
                $this->writeProductivityDataToCSV($fp, $data);
                break;
        }

        fclose($fp);
        return $csvPath;
    }

    /**
     * Generate Excel report (CSV with .xls extension).
     */
    private function generateExcelReport(array $report, array $data, string $filename): string
    {
        // For Excel, we'll generate CSV and rename it
        return $this->generateCSVReport($report, $data, $filename . '_excel');
    }

    /**
     * Send report email.
     */
    private function sendReportEmail(array $report, string $filePath): void
    {
        $recipients = json_decode($report['recipients'], true);
        $user = $this->userModel->find($report['user_id']);

        $subject = "Scheduled Report: {$report['name']}";
        $body = $this->generateEmailBody($report, $user);

        foreach ($recipients as $email) {
            $this->mailer->sendWithAttachment(
                $email,
                $subject,
                $body,
                $filePath,
                basename($filePath)
            );
        }
    }

    /**
     * Generate PDF template HTML.
     */
    private function generatePDFTemplate(array $report, array $data): string
    {
        $user = $this->userModel->find($report['user_id']);

        $html = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
                .report-title { font-size: 24px; font-weight: bold; color: #333; }
                .report-meta { font-size: 12px; color: #666; margin-top: 10px; }
                .section { margin-bottom: 20px; }
                .section-title { font-size: 18px; font-weight: bold; color: #333; margin-bottom: 10px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f5f5f5; font-weight: bold; }
                .metric { font-weight: bold; }
                .value { text-align: right; }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='report-title'>{$report['name']}</div>
                <div class='report-meta'>
                    Generated on: " . date('Y-m-d H:i:s') . "<br>
                    Report Type: " . ucfirst(str_replace('-', ' ', $report['report_type'])) . "<br>
                    Period: {$data['period']['start']} to {$data['period']['end']}
                </div>
            </div>
        ";

        // Add report-specific content
        switch ($report['report_type']) {
            case 'financial':
                $html .= $this->generateFinancialPDFContent($data);
                break;
            case 'lead-conversion':
                $html .= $this->generateLeadPDFContent($data);
                break;
            case 'project-performance':
                $html .= $this->generateProjectPDFContent($data);
                break;
            case 'productivity':
                $html .= $this->generateProductivityPDFContent($data);
                break;
        }

        $html .= "</body></html>";
        return $html;
    }

    /**
     * Generate email body.
     */
    private function generateEmailBody(array $report, array $user): string
    {
        return "
        <html>
        <body>
            <h2>Scheduled Report: {$report['name']}</h2>
            <p>This is an automated report generated on " . date('Y-m-d H:i:s') . ".</p>
            <p><strong>Report Type:</strong> " . ucfirst(str_replace('-', ' ', $report['report_type'])) . "</p>
            <p><strong>Frequency:</strong> " . ucfirst($report['frequency']) . "</p>
            <p>The report is attached to this email.</p>
            <p>If you have any questions, please contact the system administrator.</p>
            <br>
            <p>Best regards,<br>Your Real Estate Portal</p>
        </body>
        </html>
        ";
    }

    // Helper methods for CSV data writing
    private function writeFinancialDataToCSV($fp, array $data): void
    {
        fputcsv($fp, ['Revenue', $data['revenue'] ?? 0]);
        fputcsv($fp, ['Total Invoiced', $data['invoiced'] ?? 0]);
        fputcsv($fp, ['Outstanding Amount', $data['outstanding'] ?? 0]);
        fputcsv($fp, ['Profit Margin (%)', $data['profit_margin'] ?? 0]);
        fputcsv($fp, ['Average Invoice', $data['average_invoice'] ?? 0]);
        fputcsv($fp, ['Average Payment', $data['average_payment'] ?? 0]);
    }

    private function writeLeadDataToCSV($fp, array $data): void
    {
        fputcsv($fp, ['Total Leads', $data['total_leads'] ?? 0]);
        fputcsv($fp, ['Converted Leads', $data['converted_leads'] ?? 0]);
        fputcsv($fp, ['Conversion Rate (%)', $data['conversion_rate'] ?? 0]);
        fputcsv($fp, ['Average Conversion Time (days)', $data['average_conversion_time'] ?? 0]);
    }

    private function writeProjectDataToCSV($fp, array $data): void
    {
        fputcsv($fp, ['Total Projects', $data['total_projects'] ?? 0]);
        fputcsv($fp, ['Completed Projects', $data['completed_projects'] ?? 0]);
        fputcsv($fp, ['Completion Rate (%)', $data['completion_rate'] ?? 0]);
        fputcsv($fp, ['Average Progress (%)', $data['average_progress'] ?? 0]);
        fputcsv($fp, ['Site Reports', $data['site_reports'] ?? 0]);
    }

    private function writeProductivityDataToCSV($fp, array $data): void
    {
        foreach ($data as $unit => $stats) {
            if (is_array($stats)) {
                fputcsv($fp, [$unit . ' - Leads', $stats['leads'] ?? 0]);
                fputcsv($fp, [$unit . ' - Completed', $stats['completed'] ?? 0]);
                fputcsv($fp, [$unit . ' - Conversion Rate (%)', $stats['conversion_rate'] ?? 0]);
                fputcsv($fp, [$unit . ' - Staff Count', $stats['staff_count'] ?? 0]);
            }
        }
    }

    // PDF content generation methods
    private function generateFinancialPDFContent(array $data): string
    {
        return "
        <div class='section'>
            <div class='section-title'>Financial Summary</div>
            <table>
                <tr><th class='metric'>Revenue</th><td class='value'>₦" . number_format($data['revenue'] ?? 0, 2) . "</td></tr>
                <tr><th class='metric'>Total Invoiced</th><td class='value'>₦" . number_format($data['invoiced'] ?? 0, 2) . "</td></tr>
                <tr><th class='metric'>Outstanding</th><td class='value'>₦" . number_format($data['outstanding'] ?? 0, 2) . "</td></tr>
                <tr><th class='metric'>Profit Margin</th><td class='value'>" . number_format($data['profit_margin'] ?? 0, 2) . "%</td></tr>
            </table>
        </div>
        ";
    }

    private function generateLeadPDFContent(array $data): string
    {
        return "
        <div class='section'>
            <div class='section-title'>Lead Conversion Summary</div>
            <table>
                <tr><th class='metric'>Total Leads</th><td class='value'>" . number_format($data['total_leads'] ?? 0) . "</td></tr>
                <tr><th class='metric'>Converted Leads</th><td class='value'>" . number_format($data['converted_leads'] ?? 0) . "</td></tr>
                <tr><th class='metric'>Conversion Rate</th><td class='value'>" . number_format($data['conversion_rate'] ?? 0, 2) . "%</td></tr>
                <tr><th class='metric'>Avg Conversion Time</th><td class='value'>" . number_format($data['average_conversion_time'] ?? 0, 1) . " days</td></tr>
            </table>
        </div>
        ";
    }

    private function generateProjectPDFContent(array $data): string
    {
        return "
        <div class='section'>
            <div class='section-title'>Project Performance Summary</div>
            <table>
                <tr><th class='metric'>Total Projects</th><td class='value'>" . number_format($data['total_projects'] ?? 0) . "</td></tr>
                <tr><th class='metric'>Completed Projects</th><td class='value'>" . number_format($data['completed_projects'] ?? 0) . "</td></tr>
                <tr><th class='metric'>Completion Rate</th><td class='value'>" . number_format($data['completion_rate'] ?? 0, 2) . "%</td></tr>
                <tr><th class='metric'>Site Reports</th><td class='value'>" . number_format($data['site_reports'] ?? 0) . "</td></tr>
            </table>
        </div>
        ";
    }

    private function generateProductivityPDFContent(array $data): string
    {
        $html = "<div class='section'><div class='section-title'>Unit Productivity Comparison</div><table>";
        foreach ($data as $unit => $stats) {
            if (is_array($stats) && isset($stats['conversion_rate'])) {
                $html .= "<tr><th class='metric'>" . ucfirst($unit) . " Conversion Rate</th><td class='value'>" . number_format($stats['conversion_rate'], 2) . "%</td></tr>";
            }
        }
        $html .= "</table></div>";
        return $html;
    }
}



