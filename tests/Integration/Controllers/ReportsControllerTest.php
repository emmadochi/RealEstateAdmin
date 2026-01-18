<?php
/**
 * ReportsController Integration Tests
 */

use DatabaseTestCase;
use App\Controllers\ReportsController;
use App\Models\ReportModel;
use App\Utilities\ReportBuilder;

class ReportsControllerTest extends DatabaseTestCase
{
    private ReportsController $reportsController;
    private ReportModel $reportModel;
    private ReportBuilder $reportBuilder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->reportsController = new ReportsController();
        $this->reportModel = new ReportModel();
        $this->reportBuilder = new ReportBuilder();

        // Set up session for authenticated user
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = 1;
        $_SESSION['user_role'] = 'admin';
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    /**
     * Test reports index page
     */
    public function testReportsIndexPage(): void
    {
        ob_start();
        $this->reportsController->index();
        $output = ob_get_clean();

        $this->assertIsString($output);
        $this->assertStringContainsString('report', strtolower($output));
    }

    /**
     * Test financial reports
     */
    public function testFinancialReports(): void
    {
        // Create test financial data
        $this->createTestFinancialData();

        $_GET = [
            'start_date' => date('Y-m-d', strtotime('-30 days')),
            'end_date' => date('Y-m-d'),
        ];

        ob_start();
        $this->reportsController->financial();
        $output = ob_get_clean();

        $this->assertIsString($output);
        $this->assertStringContainsString('financial', strtolower($output));
    }

    /**
     * Test lead conversion reports
     */
    public function testLeadConversionReports(): void
    {
        // Create test lead data
        $this->createTestLeadData();

        $_GET = [
            'start_date' => date('Y-m-d', strtotime('-30 days')),
            'end_date' => date('Y-m-d'),
        ];

        ob_start();
        $this->reportsController->leadConversion();
        $output = ob_get_clean();

        $this->assertIsString($output);
        $this->assertStringContainsString('lead', strtolower($output));
    }

    /**
     * Test project performance reports
     */
    public function testProjectPerformanceReports(): void
    {
        // Create test project data
        $this->createTestProjectData();

        ob_start();
        $this->reportsController->projectPerformance();
        $output = ob_get_clean();

        $this->assertIsString($output);
        $this->assertStringContainsString('project', strtolower($output));
    }

    /**
     * Test productivity reports
     */
    public function testProductivityReports(): void
    {
        // Create test productivity data
        $this->createTestProductivityData();

        ob_start();
        $this->reportsController->productivity();
        $output = ob_get_clean();

        $this->assertIsString($output);
        $this->assertStringContainsString('productivity', strtolower($output));
    }

    /**
     * Test report data integrity
     */
    public function testReportDataIntegrity(): void
    {
        // Create test data
        $this->createTestFinancialData();

        $startDate = date('Y-m-d', strtotime('-30 days'));
        $endDate = date('Y-m-d');

        // Test ReportModel data retrieval
        $financialData = $this->reportModel->getFinancialAnalysis($startDate, $endDate);

        $this->assertIsArray($financialData);
        $this->assertArrayHasKey('revenue', $financialData);
        $this->assertArrayHasKey('expenses', $financialData);
        $this->assertArrayHasKey('profit', $financialData);

        // Ensure financial calculations are correct
        $expectedProfit = $financialData['revenue'] - $financialData['expenses'];
        $this->assertEquals($expectedProfit, $financialData['profit']);
    }

    /**
     * Test report date filtering
     */
    public function testReportDateFiltering(): void
    {
        // Create data with specific dates
        $this->createTestDataWithDates();

        // Test data within date range
        $startDate = date('Y-m-d', strtotime('-10 days'));
        $endDate = date('Y-m-d');

        $financialData = $this->reportModel->getFinancialAnalysis($startDate, $endDate);

        $this->assertIsArray($financialData);

        // Test data outside date range
        $oldStartDate = date('Y-m-d', strtotime('-60 days'));
        $oldEndDate = date('Y-m-d', strtotime('-31 days'));

        $oldFinancialData = $this->reportModel->getFinancialAnalysis($oldStartDate, $oldEndDate);

        // Should have less or equal data compared to recent range
        $this->assertLessThanOrEqual($financialData['revenue'], $oldFinancialData['revenue']);
    }

    /**
     * Test report export functionality
     */
    public function testReportExportFunctionality(): void
    {
        // Create test data
        $this->createTestFinancialData();

        $_GET = [
            'export' => 'pdf',
            'start_date' => date('Y-m-d', strtotime('-30 days')),
            'end_date' => date('Y-m-d'),
        ];

        // Mock PDF generation (would normally create a file)
        ob_start();
        try {
            $this->reportsController->exportFinancial();
            $output = ob_get_clean();

            // Should either output PDF content or redirect
            $this->assertIsString($output);
        } catch (Exception $e) {
            // Export might throw exception if PDF library not available in test
            $this->assertStringContainsString('pdf', strtolower($e->getMessage()));
        }
    }

    /**
     * Test report builder utility
     */
    public function testReportBuilderUtility(): void
    {
        // Test date range condition building
        $condition = $this->reportBuilder->buildDateRangeCondition(
            'created_at',
            '2024-01-01',
            '2024-01-31'
        );

        $this->assertIsArray($condition);
        $this->assertCount(2, $condition);
        $this->assertStringContainsString('DATE(created_at)', $condition[0]);
        $this->assertEquals(['2024-01-01', '2024-01-31'], $condition[1]);

        // Test percentage calculation
        $percentage = $this->reportBuilder->calculatePercentageChange(100, 120);
        $this->assertEquals(20.0, $percentage);

        $percentage = $this->reportBuilder->calculatePercentageChange(120, 100);
        $this->assertEquals(-16.67, $percentage);
    }

    /**
     * Test report caching (if implemented)
     */
    public function testReportCaching(): void
    {
        // Create test data
        $this->createTestFinancialData();

        $startDate = date('Y-m-d', strtotime('-30 days'));
        $endDate = date('Y-m-d');

        // First call - should generate report
        $startTime = microtime(true);
        $data1 = $this->reportModel->getFinancialAnalysis($startDate, $endDate);
        $firstCallTime = microtime(true) - $startTime;

        // Second call - should use cache if implemented
        $startTime = microtime(true);
        $data2 = $this->reportModel->getFinancialAnalysis($startDate, $endDate);
        $secondCallTime = microtime(true) - $startTime;

        // Data should be identical
        $this->assertEquals($data1, $data2);

        // Second call should be faster (if caching is implemented)
        // Note: This test might be flaky in some environments
        $this->assertLessThanOrEqual($firstCallTime, $secondCallTime * 1.1);
    }

    /**
     * Test report permissions
     */
    public function testReportPermissions(): void
    {
        // Test admin access
        $_SESSION['user_role'] = 'admin';

        ob_start();
        $this->reportsController->productivity();
        $output = ob_get_clean();

        $this->assertStringContainsString('productivity', strtolower($output));

        // Test non-admin access to admin-only reports
        $_SESSION['user_role'] = 'marketer';

        $this->expectException(Exception::class);
        $this->reportsController->productivity();
    }

    /**
     * Test report error handling
     */
    public function testReportErrorHandling(): void
    {
        // Test with invalid date range
        $_GET = [
            'start_date' => 'invalid-date',
            'end_date' => date('Y-m-d'),
        ];

        $this->expectException(Exception::class);
        $this->reportsController->financial();
    }

    /**
     * Test chart data generation
     */
    public function testChartDataGeneration(): void
    {
        $this->createTestLeadData();

        // Test chart data structure
        $chartData = $this->reportModel->getLeadConversionChartData(
            date('Y-m-d', strtotime('-30 days')),
            date('Y-m-d')
        );

        $this->assertIsArray($chartData);
        $this->assertArrayHasKey('labels', $chartData);
        $this->assertArrayHasKey('datasets', $chartData);
        $this->assertIsArray($chartData['labels']);
        $this->assertIsArray($chartData['datasets']);
    }

    /**
     * Helper methods to create test data
     */
    private function createTestFinancialData(): void
    {
        // Create test invoices
        $invoiceData = [
            'invoice_number' => 'INV-' . date('Y') . '-001',
            'client_id' => 1,
            'amount' => 50000,
            'tax' => 5000,
            'description' => 'Test invoice',
            'status' => 'paid',
            'due_date' => date('Y-m-d', strtotime('+30 days')),
            'issued_by' => 1,
        ];

        $invoiceId = $this->insertTestData('invoices', $invoiceData);

        // Create test payment
        $paymentData = [
            'invoice_id' => $invoiceId,
            'amount' => 55000,
            'payment_method' => 'bank_transfer',
            'reference' => 'PAY-001',
            'paid_by' => 1,
            'notes' => 'Test payment',
        ];

        $this->insertTestData('payments', $paymentData);
    }

    private function createTestLeadData(): void
    {
        $leadData = createTestLead([
            'status' => 'converted',
            'score' => 85,
            'created_at' => date('Y-m-d H:i:s', strtotime('-15 days')),
        ]);

        $this->insertTestData('leads', $leadData);
    }

    private function createTestProjectData(): void
    {
        $projectData = [
            'title' => 'Test Project',
            'description' => 'Test project description',
            'client_id' => 1,
            'assigned_to' => 1,
            'status' => 'completed',
            'budget' => 100000,
            'start_date' => date('Y-m-d', strtotime('-20 days')),
            'end_date' => date('Y-m-d', strtotime('-5 days')),
            'progress_percentage' => 100,
        ];

        $this->insertTestData('projects', $projectData);
    }

    private function createTestProductivityData(): void
    {
        // Create test activity logs for productivity metrics
        $activityData = [
            'user_id' => 2, // Test marketer
            'action' => 'lead_created',
            'description' => 'Created new lead',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test Browser',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->insertTestData('activity_logs', $activityData);
    }

    private function createTestDataWithDates(): void
    {
        // Create old data (outside recent range)
        $oldInvoice = [
            'invoice_number' => 'OLD-INV-001',
            'client_id' => 1,
            'amount' => 25000,
            'tax' => 2500,
            'description' => 'Old test invoice',
            'status' => 'paid',
            'due_date' => date('Y-m-d', strtotime('+30 days')),
            'issued_by' => 1,
            'created_at' => date('Y-m-d H:i:s', strtotime('-45 days')),
        ];

        $this->insertTestData('invoices', $oldInvoice);

        // Create recent data
        $this->createTestFinancialData();
    }
}


