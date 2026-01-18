<?php
/**
 * Database Test Case Base Class
 *
 * Provides database setup and teardown for tests that need database access
 */

use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected static PDO $pdo;
    protected static bool $databaseCreated = false;

    /**
     * Set up database connection for tests
     */
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        // Create test database if it doesn't exist
        self::createTestDatabase();

        // Set up PDO connection
        $dsn = "mysql:host=" . TEST_DB_HOST . ";dbname=" . TEST_DB_NAME . ";charset=" . TEST_DB_CHARSET;

        try {
            self::$pdo = new PDO($dsn, TEST_DB_USER, TEST_DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException("Failed to connect to test database: " . $e->getMessage());
        }

        // Run migrations for test database
        self::runMigrations();
    }

    /**
     * Clean up after all tests in class
     */
    public static function tearDownAfterClass(): void
    {
        parent::tearDownAfterClass();

        // Clean up test data
        cleanupTestData();

        // Close database connection
        if (isset(self::$pdo)) {
            self::$pdo = null;
        }
    }

    /**
     * Set up before each test
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Start transaction for each test
        self::$pdo->beginTransaction();
    }

    /**
     * Clean up after each test
     */
    protected function tearDown(): void
    {
        parent::tearDown();

        // Rollback transaction to ensure test isolation
        if (self::$pdo->inTransaction()) {
            self::$pdo->rollBack();
        }
    }

    /**
     * Create test database if it doesn't exist
     */
    private static function createTestDatabase(): void
    {
        if (self::$databaseCreated) {
            return;
        }

        try {
            // Connect to MySQL without specifying database
            $pdo = new PDO(
                "mysql:host=" . TEST_DB_HOST . ";charset=" . TEST_DB_CHARSET,
                TEST_DB_USER,
                TEST_DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]
            );

            // Create test database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . TEST_DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            self::$databaseCreated = true;

        } catch (PDOException $e) {
            throw new RuntimeException("Failed to create test database: " . $e->getMessage());
        }
    }

    /**
     * Run database migrations for tests
     */
    private static function runMigrations(): void
    {
        $migrationFiles = glob(APP_ROOT . '/database/migrations/*.php');

        foreach ($migrationFiles as $migrationFile) {
            $migration = require $migrationFile;

            if (isset($migration['up'])) {
                try {
                    self::$pdo->exec($migration['up']);
                } catch (PDOException $e) {
                    // Migration might already be applied, continue
                    continue;
                }
            }
        }

        // Seed basic test data
        self::seedTestData();
    }

    /**
     * Seed basic test data
     */
    private static function seedTestData(): void
    {
        // Insert basic test users
        $testUsers = [
            [
                'id' => 1,
                'full_name' => 'Test Admin',
                'email' => TEST_ADMIN_EMAIL,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'unit' => null,
                'status' => 'active',
                'phone' => '+1234567890',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 2,
                'full_name' => 'Test Marketer',
                'email' => TEST_MARKETER_EMAIL,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'marketer',
                'unit' => 'marketing',
                'status' => 'active',
                'phone' => '+1234567890',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 3,
                'full_name' => 'Test Client',
                'email' => TEST_CLIENT_EMAIL,
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'client',
                'unit' => null,
                'status' => 'active',
                'phone' => '+1234567890',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($testUsers as $user) {
            try {
                $stmt = self::$pdo->prepare("INSERT IGNORE INTO users
                    (id, full_name, email, password, role, unit, status, phone, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $user['id'],
                    $user['full_name'],
                    $user['email'],
                    $user['password'],
                    $user['role'],
                    $user['unit'],
                    $user['status'],
                    $user['phone'],
                    $user['created_at'],
                ]);
            } catch (PDOException $e) {
                // User might already exist, continue
                continue;
            }
        }
    }

    /**
     * Get test database connection
     */
    protected function getConnection(): PDO
    {
        return self::$pdo;
    }

    /**
     * Insert test data and return ID
     */
    protected function insertTestData(string $table, array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = str_repeat('?, ', count($data) - 1) . '?';

        $stmt = self::$pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));

        return (int) self::$pdo->lastInsertId();
    }

    /**
     * Get test data by ID
     */
    protected function getTestData(string $table, int $id): ?array
    {
        $stmt = self::$pdo->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Clean up test data
     */
    protected function cleanupTestData(array $tables = []): void
    {
        $defaultTables = [
            'activity_logs',
            'payments',
            'invoices',
            'site_reports',
            'projects',
            'media_assets',
            'media_requests',
            'lead_notes',
            'leads',
            'properties',
        ];

        $tablesToClean = !empty($tables) ? $tables : $defaultTables;

        foreach ($tablesToClean as $table) {
            try {
                self::$pdo->exec("DELETE FROM {$table} WHERE created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
            } catch (PDOException $e) {
                // Table might not exist or other issues, continue
                continue;
            }
        }
    }

    /**
     * Assert that database has expected record count
     */
    protected function assertDatabaseCount(string $table, int $expectedCount, array $conditions = []): void
    {
        $whereClause = '';
        $params = [];

        if (!empty($conditions)) {
            $whereParts = [];
            foreach ($conditions as $column => $value) {
                $whereParts[] = "{$column} = ?";
                $params[] = $value;
            }
            $whereClause = "WHERE " . implode(" AND ", $whereParts);
        }

        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM {$table} {$whereClause}");
        $stmt->execute($params);
        $actualCount = (int) $stmt->fetch()['count'];

        $this->assertEquals($expectedCount, $actualCount,
            "Expected {$expectedCount} records in {$table}, but found {$actualCount}");
    }

    /**
     * Assert that database has specific record
     */
    protected function assertDatabaseHas(string $table, array $conditions): void
    {
        $whereParts = [];
        $params = [];

        foreach ($conditions as $column => $value) {
            $whereParts[] = "{$column} = ?";
            $params[] = $value;
        }

        $whereClause = "WHERE " . implode(" AND ", $whereParts);
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM {$table} {$whereClause}");
        $stmt->execute($params);
        $count = (int) $stmt->fetch()['count'];

        $this->assertGreaterThan(0, $count, "Expected to find record in {$table} with conditions: " . json_encode($conditions));
    }

    /**
     * Assert that database does not have specific record
     */
    protected function assertDatabaseMissing(string $table, array $conditions): void
    {
        $whereParts = [];
        $params = [];

        foreach ($conditions as $column => $value) {
            $whereParts[] = "{$column} = ?";
            $params[] = $value;
        }

        $whereClause = "WHERE " . implode(" AND ", $whereParts);
        $stmt = self::$pdo->prepare("SELECT COUNT(*) as count FROM {$table} {$whereClause}");
        $stmt->execute($params);
        $count = (int) $stmt->fetch()['count'];

        $this->assertEquals(0, $count, "Expected not to find record in {$table} with conditions: " . json_encode($conditions));
    }
}
?>


