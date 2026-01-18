<?php
/**
 * Performance Tests
 *
 * Tests application performance under various loads and scenarios
 */

use DatabaseTestCase;
use App\Models\User;
use App\Models\Lead;
use App\Models\Property;
use App\Models\ReportModel;
use App\Utilities\Validator;
use App\Utilities\Security;

class PerformanceTest extends DatabaseTestCase
{
    private User $userModel;
    private Lead $leadModel;
    private Property $propertyModel;
    private ReportModel $reportModel;
    private Validator $validator;
    private Security $security;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userModel = new User();
        $this->leadModel = new Lead();
        $this->propertyModel = new Property();
        $this->reportModel = new ReportModel();
        $this->validator = new Validator();
        $this->security = new Security();
    }

    /**
     * Test database query performance with large datasets
     */
    public function testDatabaseQueryPerformance(): void
    {
        // Create test data
        $this->createLargeDataset(1000);

        // Test findAll performance
        $startTime = microtime(true);
        $users = $this->userModel->findAll();
        $queryTime = microtime(true) - $startTime;

        $this->assertLessThan(2.0, $queryTime, 'findAll query should complete within 2 seconds');
        $this->assertGreaterThanOrEqual(1000, count($users));

        // Test indexed query performance
        $startTime = microtime(true);
        $activeUsers = $this->userModel->findAll(['status' => 'active']);
        $indexedQueryTime = microtime(true) - $startTime;

        $this->assertLessThan(1.0, $indexedQueryTime, 'Indexed query should complete within 1 second');

        // Test complex query performance
        $startTime = microtime(true);
        $complexResults = $this->userModel->findAll([
            'status' => 'active',
            'role' => 'marketer'
        ]);
        $complexQueryTime = microtime(true) - $startTime;

        $this->assertLessThan(1.5, $complexQueryTime, 'Complex query should complete within 1.5 seconds');
    }

    /**
     * Test bulk operations performance
     */
    public function testBulkOperationsPerformance(): void
    {
        $bulkData = [];
        for ($i = 0; $i < 100; $i++) {
            $bulkData[] = createTestUser([
                'full_name' => "Bulk User {$i}",
                'email' => "bulk_user_{$i}_" . uniqid() . '@example.com',
            ]);
        }

        // Test bulk insert performance
        $startTime = microtime(true);
        $insertedIds = [];
        foreach ($bulkData as $userData) {
            $insertedIds[] = $this->userModel->create($userData);
        }
        $bulkInsertTime = microtime(true) - $startTime;

        $this->assertLessThan(5.0, $bulkInsertTime, 'Bulk insert should complete within 5 seconds');
        $this->assertCount(100, $insertedIds);

        // Test bulk update performance
        $startTime = microtime(true);
        foreach ($insertedIds as $id) {
            $this->userModel->update($id, ['phone' => '+1234567890']);
        }
        $bulkUpdateTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $bulkUpdateTime, 'Bulk update should complete within 3 seconds');
    }

    /**
     * Test validation performance with large datasets
     */
    public function testValidationPerformance(): void
    {
        $largeDataset = [];
        for ($i = 0; $i < 500; $i++) {
            $largeDataset[] = [
                'name' => "Test User {$i}",
                'email' => "user{$i}_" . uniqid() . '@example.com',
                'age' => rand(18, 80),
                'phone' => '+1234567890',
            ];
        }

        $rules = [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'age' => 'required|numeric|min:18|max:120',
            'phone' => 'required|min:10|max:15',
        ];

        // Test batch validation performance
        $startTime = microtime(true);
        $validCount = 0;
        foreach ($largeDataset as $data) {
            if ($this->validator->validate($data, $rules)) {
                $validCount++;
            }
        }
        $validationTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $validationTime, 'Batch validation should complete within 3 seconds');
        $this->assertEquals(500, $validCount, 'All test data should be valid');
    }

    /**
     * Test security utilities performance
     */
    public function testSecurityPerformance(): void
    {
        // Test password hashing performance
        $passwords = array_fill(0, 100, 'TestPassword123!');

        $startTime = microtime(true);
        $hashes = array_map([$this->security, 'hashPassword'], $passwords);
        $hashTime = microtime(true) - $startTime;

        $this->assertLessThan(2.0, $hashTime, 'Password hashing should complete within 2 seconds');
        $this->assertCount(100, $hashes);

        // Test password verification performance
        $testHash = reset($hashes);
        $startTime = microtime(true);
        for ($i = 0; $i < 100; $i++) {
            $this->security->verifyPassword('TestPassword123!', $testHash);
        }
        $verifyTime = microtime(true) - $startTime;

        $this->assertLessThan(1.0, $verifyTime, 'Password verification should complete within 1 second');

        // Test CSRF token generation performance
        $startTime = microtime(true);
        for ($i = 0; $i < 100; $i++) {
            $this->security->generateCsrfToken();
        }
        $tokenTime = microtime(true) - $startTime;

        $this->assertLessThan(0.5, $tokenTime, 'CSRF token generation should complete within 0.5 seconds');
    }

    /**
     * Test report generation performance
     */
    public function testReportGenerationPerformance(): void
    {
        // Create substantial test data for reports
        $this->createReportTestData(500);

        $startDate = date('Y-m-d', strtotime('-90 days'));
        $endDate = date('Y-m-d');

        // Test financial report performance
        $startTime = microtime(true);
        $financialData = $this->reportModel->getFinancialAnalysis($startDate, $endDate);
        $financialReportTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $financialReportTime, 'Financial report should generate within 3 seconds');
        $this->assertIsArray($financialData);

        // Test lead conversion report performance
        $startTime = microtime(true);
        $leadData = $this->reportModel->getLeadConversionAnalysis($startDate, $endDate);
        $leadReportTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $leadReportTime, 'Lead conversion report should generate within 3 seconds');
        $this->assertIsArray($leadData);
    }

    /**
     * Test memory usage during operations
     */
    public function testMemoryUsage(): void
    {
        $initialMemory = memory_get_usage();

        // Create large dataset
        $this->createLargeDataset(2000);

        $afterCreationMemory = memory_get_usage();
        $creationMemoryUsage = $afterCreationMemory - $initialMemory;

        // Should not use more than 50MB for dataset creation
        $this->assertLessThan(50 * 1024 * 1024, $creationMemoryUsage,
            'Memory usage for dataset creation should be less than 50MB');

        // Query large dataset
        $users = $this->userModel->findAll();
        $afterQueryMemory = memory_get_usage();
        $queryMemoryUsage = $afterQueryMemory - $afterCreationMemory;

        // Should not use excessive memory for querying
        $this->assertLessThan(20 * 1024 * 1024, $queryMemoryUsage,
            'Memory usage for querying should be less than 20MB');

        // Clean up
        unset($users);
        gc_collect_cycles();

        $finalMemory = memory_get_usage();
        $this->assertLessThan($initialMemory * 1.5, $finalMemory,
            'Final memory usage should not exceed 150% of initial usage');
    }

    /**
     * Test concurrent operations simulation
     */
    public function testConcurrentOperationsSimulation(): void
    {
        // Simulate concurrent user registrations
        $startTime = microtime(true);
        $userIds = [];

        for ($i = 0; $i < 50; $i++) {
            $userData = createTestUser([
                'full_name' => "Concurrent User {$i}",
                'email' => "concurrent_user_{$i}_" . uniqid() . '@example.com',
            ]);
            $userIds[] = $this->userModel->create($userData);
        }

        $concurrentTime = microtime(true) - $startTime;

        $this->assertLessThan(10.0, $concurrentTime, 'Concurrent operations should complete within 10 seconds');
        $this->assertCount(50, $userIds);

        // Simulate concurrent data access
        $startTime = microtime(true);
        $results = [];

        for ($i = 0; $i < 50; $i++) {
            $results[] = $this->userModel->find($userIds[$i % 50]);
        }

        $accessTime = microtime(true) - $startTime;

        $this->assertLessThan(5.0, $accessTime, 'Concurrent data access should complete within 5 seconds');
        $this->assertCount(50, $results);
    }

    /**
     * Test database connection pooling simulation
     */
    public function testDatabaseConnectionPooling(): void
    {
        $connections = [];

        // Simulate multiple connections
        $startTime = microtime(true);
        for ($i = 0; $i < 10; $i++) {
            $connections[] = $this->getConnection();
        }
        $connectionTime = microtime(true) - $startTime;

        $this->assertLessThan(2.0, $connectionTime, 'Database connections should be established within 2 seconds');
        $this->assertCount(10, $connections);

        // Test query performance across connections
        $startTime = microtime(true);
        foreach ($connections as $connection) {
            $stmt = $connection->prepare("SELECT COUNT(*) as count FROM users");
            $stmt->execute();
            $result = $stmt->fetch();
            $this->assertGreaterThanOrEqual(0, $result['count']);
        }
        $queryTime = microtime(true) - $startTime;

        $this->assertLessThan(3.0, $queryTime, 'Queries across connections should complete within 3 seconds');
    }

    /**
     * Test API response times simulation
     */
    public function testApiResponseTimes(): void
    {
        // Simulate API-like operations
        $operations = [
            'user_list' => function() { return $this->userModel->findAll(); },
            'user_create' => function() {
                return $this->userModel->create(createTestUser([
                    'email' => 'api_test_' . uniqid() . '@example.com'
                ]));
            },
            'user_search' => function() { return $this->userModel->findAll(['role' => 'marketer']); },
            'report_generate' => function() {
                return $this->reportModel->getFinancialAnalysis(
                    date('Y-m-d', strtotime('-30 days')),
                    date('Y-m-d')
                );
            },
        ];

        foreach ($operations as $operationName => $operation) {
            $startTime = microtime(true);
            $result = $operation();
            $responseTime = microtime(true) - $startTime;

            // Different operations have different acceptable response times
            $maxTime = match($operationName) {
                'user_list' => 1.0,
                'user_create' => 0.5,
                'user_search' => 0.8,
                'report_generate' => 2.0,
                default => 1.0,
            };

            $this->assertLessThan($maxTime, $responseTime,
                "{$operationName} should respond within {$maxTime} seconds");

            $this->assertNotNull($result, "{$operationName} should return a result");
        }
    }

    /**
     * Test peak load simulation
     */
    public function testPeakLoadSimulation(): void
    {
        // Simulate peak load with mixed operations
        $startTime = microtime(true);
        $operationsPerformed = 0;

        // Perform 100 mixed operations
        for ($i = 0; $i < 100; $i++) {
            $operation = rand(1, 4);

            switch ($operation) {
                case 1: // Create user
                    $this->userModel->create(createTestUser([
                        'email' => 'peak_load_' . $i . '_' . uniqid() . '@example.com'
                    ]));
                    break;
                case 2: // Find user
                    $this->userModel->find(rand(1, 100));
                    break;
                case 3: // List users
                    $this->userModel->findAll([], 'id ASC', 10);
                    break;
                case 4: // Validate data
                    $this->validator->validate(['email' => 'test@example.com'], ['email' => 'email']);
                    break;
            }

            $operationsPerformed++;
        }

        $peakLoadTime = microtime(true) - $startTime;

        $this->assertLessThan(15.0, $peakLoadTime, 'Peak load operations should complete within 15 seconds');
        $this->assertEquals(100, $operationsPerformed);
    }

    /**
     * Create large test dataset
     */
    private function createLargeDataset(int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $userData = createTestUser([
                'full_name' => "Performance Test User {$i}",
                'email' => "perf_user_{$i}_" . uniqid() . '@example.com',
                'role' => ['admin', 'marketer', 'client'][array_rand(['admin', 'marketer', 'client'])],
                'status' => ['active', 'inactive'][array_rand(['active', 'inactive'])],
            ]);

            $this->userModel->create($userData);
        }
    }

    /**
     * Create test data for report performance testing
     */
    private function createReportTestData(int $count): void
    {
        // Create test leads
        for ($i = 0; $i < $count; $i++) {
            $leadData = createTestLead([
                'status' => ['new', 'contacted', 'qualified', 'converted'][array_rand(['new', 'contacted', 'qualified', 'converted'])],
                'score' => rand(1, 100),
                'created_at' => date('Y-m-d H:i:s', strtotime("-" . rand(1, 90) . " days")),
            ]);
            $this->leadModel->create($leadData);
        }

        // Create test properties
        for ($i = 0; $i < $count / 2; $i++) {
            $propertyData = createTestProperty([
                'status' => ['available', 'sold', 'rented'][array_rand(['available', 'sold', 'rented'])],
                'price' => rand(50000, 500000),
            ]);
            $this->propertyModel->create($propertyData);
        }
    }
}


