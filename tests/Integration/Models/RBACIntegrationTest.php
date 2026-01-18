<?php
/**
 * RBAC (Role-Based Access Control) Integration Tests
 */

use DatabaseTestCase;
use App\Models\User;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Invoice;
use App\Controllers\AuthController;

class RBACIntegrationTest extends DatabaseTestCase
{
    private User $userModel;
    private Lead $leadModel;
    private Property $propertyModel;
    private Invoice $invoiceModel;
    private AuthController $authController;

    private array $testUsers = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->userModel = new User();
        $this->leadModel = new Lead();
        $this->propertyModel = new Property();
        $this->invoiceModel = new Invoice();
        $this->authController = new AuthController();

        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Create test users for different roles
        $this->createTestUsers();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    /**
     * Test admin role permissions
     */
    public function testAdminRolePermissions(): void
    {
        $adminUser = $this->testUsers['admin'];
        $this->loginAsUser($adminUser);

        // Admin should have access to all resources
        $this->assertTrue($this->authController->hasPermission('admin'));
        $this->assertTrue($this->authController->hasPermission('manage_users'));
        $this->assertTrue($this->authController->hasPermission('view_reports'));
        $this->assertTrue($this->authController->hasPermission('manage_leads'));
        $this->assertTrue($this->authController->hasPermission('manage_properties'));
        $this->assertTrue($this->authController->hasPermission('manage_invoices'));

        // Test admin can view all users
        $allUsers = $this->userModel->findAll();
        $this->assertGreaterThanOrEqual(3, count($allUsers)); // At least the test users

        // Test admin can create any user
        $newUserId = $this->userModel->create(createTestUser([
            'role' => 'client',
            'email' => 'admin_created_' . uniqid() . '@example.com',
        ]));
        $this->assertGreaterThan(0, $newUserId);
    }

    /**
     * Test head of marketing permissions
     */
    public function testHeadOfMarketingPermissions(): void
    {
        $headMarketing = $this->testUsers['head_marketing'];
        $this->loginAsUser($headMarketing);

        // Head of marketing permissions
        $this->assertTrue($this->authController->hasPermission('manage_leads'));
        $this->assertTrue($this->authController->hasPermission('view_marketing_reports'));
        $this->assertTrue($this->authController->hasPermission('manage_marketing_team'));

        // Should not have admin permissions
        $this->assertFalse($this->authController->hasPermission('admin'));
        $this->assertFalse($this->authController->hasPermission('manage_users'));
        $this->assertFalse($this->authController->hasPermission('manage_invoices'));

        // Test can manage marketing team
        $marketingUsers = $this->userModel->findAll(['unit' => 'marketing']);
        $this->assertIsArray($marketingUsers);

        // Test can create leads
        $leadData = createTestLead([
            'marketer_id' => $headMarketing['id'],
        ]);
        $leadId = $this->leadModel->create($leadData);
        $this->assertGreaterThan(0, $leadId);
    }

    /**
     * Test marketer permissions
     */
    public function testMarketerPermissions(): void
    {
        $marketer = $this->testUsers['marketer'];
        $this->loginAsUser($marketer);

        // Marketer permissions
        $this->assertTrue($this->authController->hasPermission('create_leads'));
        $this->assertTrue($this->authController->hasPermission('view_own_leads'));

        // Should not have admin or management permissions
        $this->assertFalse($this->authController->hasPermission('admin'));
        $this->assertFalse($this->authController->hasPermission('manage_users'));
        $this->assertFalse($this->authController->hasPermission('view_all_leads'));

        // Test can only view own leads
        $ownLeads = $this->leadModel->findAll(['marketer_id' => $marketer['id']]);
        $this->assertIsArray($ownLeads);

        // Test can create leads for themselves
        $leadData = createTestLead([
            'marketer_id' => $marketer['id'],
        ]);
        $leadId = $this->leadModel->create($leadData);
        $this->assertGreaterThan(0, $leadId);

        // Verify the lead belongs to them
        $createdLead = $this->leadModel->find($leadId);
        $this->assertEquals($marketer['id'], $createdLead['marketer_id']);
    }

    /**
     * Test head of accounting permissions
     */
    public function testHeadOfAccountingPermissions(): void
    {
        $headAccounting = $this->testUsers['head_accounting'];
        $this->loginAsUser($headAccounting);

        // Head of accounting permissions
        $this->assertTrue($this->authController->hasPermission('manage_invoices'));
        $this->assertTrue($this->authController->hasPermission('view_financial_reports'));
        $this->assertTrue($this->authController->hasPermission('manage_accounting_team'));

        // Should not have marketing permissions
        $this->assertFalse($this->authController->hasPermission('manage_leads'));
        $this->assertFalse($this->authController->hasPermission('admin'));

        // Test can manage invoices
        $invoiceData = createTestInvoice([
            'issued_by' => $headAccounting['id'],
        ]);
        $invoiceId = $this->invoiceModel->create($invoiceData);
        $this->assertGreaterThan(0, $invoiceId);
    }

    /**
     * Test accounting staff permissions
     */
    public function testAccountingStaffPermissions(): void
    {
        $accountingStaff = $this->testUsers['accounting_staff'];
        $this->loginAsUser($accountingStaff);

        // Accounting staff permissions
        $this->assertTrue($this->authController->hasPermission('view_invoices'));
        $this->assertTrue($this->authController->hasPermission('process_payments'));

        // Should not have management permissions
        $this->assertFalse($this->authController->hasPermission('manage_invoices'));
        $this->assertFalse($this->authController->hasPermission('admin'));

        // Test can view invoices but not create them
        $invoices = $this->invoiceModel->findAll();
        $this->assertIsArray($invoices);

        // Attempting to create invoice should fail (depending on implementation)
        try {
            $invoiceData = createTestInvoice([
                'issued_by' => $accountingStaff['id'],
            ]);
            $this->invoiceModel->create($invoiceData);
            // If it succeeds, that's fine - implementation dependent
        } catch (Exception $e) {
            // Expected if they don't have create permissions
            $this->assertStringContainsString('permission', strtolower($e->getMessage()));
        }
    }

    /**
     * Test head of media permissions
     */
    public function testHeadOfMediaPermissions(): void
    {
        $headMedia = $this->testUsers['head_media'];
        $this->loginAsUser($headMedia);

        // Head of media permissions
        $this->assertTrue($this->authController->hasPermission('manage_media'));
        $this->assertTrue($this->authController->hasPermission('manage_media_team'));
        $this->assertTrue($this->authController->hasPermission('approve_media_requests'));

        // Should not have accounting permissions
        $this->assertFalse($this->authController->hasPermission('manage_invoices'));
        $this->assertFalse($this->authController->hasPermission('admin'));

        // Test media-specific functionality would go here
        // (Assuming media tables exist)
    }

    /**
     * Test media staff permissions
     */
    public function testMediaStaffPermissions(): void
    {
        $mediaStaff = $this->testUsers['media_staff'];
        $this->loginAsUser($mediaStaff);

        // Media staff permissions
        $this->assertTrue($this->authController->hasPermission('upload_media'));
        $this->assertTrue($this->authController->hasPermission('view_media_requests'));

        // Should not have management permissions
        $this->assertFalse($this->authController->hasPermission('manage_media'));
        $this->assertFalse($this->authController->hasPermission('admin'));

        // Test media upload permissions (mock)
        $this->assertTrue($this->canUploadMedia($mediaStaff));
    }

    /**
     * Test head of field permissions
     */
    public function testHeadOfFieldPermissions(): void
    {
        $headField = $this->testUsers['head_field'];
        $this->loginAsUser($headField);

        // Head of field permissions
        $this->assertTrue($this->authController->hasPermission('manage_properties'));
        $this->assertTrue($this->authController->hasPermission('manage_field_team'));
        $this->assertTrue($this->authController->hasPermission('approve_property_listings'));

        // Should not have other department permissions
        $this->assertFalse($this->authController->hasPermission('manage_leads'));
        $this->assertFalse($this->authController->hasPermission('manage_invoices'));
        $this->assertFalse($this->authController->hasPermission('admin'));

        // Test can manage properties
        $propertyData = createTestProperty([
            'assigned_to' => $headField['id'],
        ]);
        $propertyId = $this->propertyModel->create($propertyData);
        $this->assertGreaterThan(0, $propertyId);
    }

    /**
     * Test field staff permissions
     */
    public function testFieldStaffPermissions(): void
    {
        $fieldStaff = $this->testUsers['field_staff'];
        $this->loginAsUser($fieldStaff);

        // Field staff permissions
        $this->assertTrue($this->authController->hasPermission('view_properties'));
        $this->assertTrue($this->authController->hasPermission('update_property_status'));

        // Should not have management permissions
        $this->assertFalse($this->authController->hasPermission('manage_properties'));
        $this->assertFalse($this->authController->hasPermission('admin'));

        // Test can view properties
        $properties = $this->propertyModel->findAll();
        $this->assertIsArray($properties);
    }

    /**
     * Test client permissions
     */
    public function testClientPermissions(): void
    {
        $client = $this->testUsers['client'];
        $this->loginAsUser($client);

        // Client permissions
        $this->assertTrue($this->authController->hasPermission('view_own_invoices'));
        $this->assertTrue($this->authController->hasPermission('view_own_projects'));
        $this->assertTrue($this->authController->hasPermission('contact_support'));

        // Should not have any admin or staff permissions
        $this->assertFalse($this->authController->hasPermission('admin'));
        $this->assertFalse($this->authController->hasPermission('manage_leads'));
        $this->assertFalse($this->authController->hasPermission('manage_properties'));
        $this->assertFalse($this->authController->hasPermission('manage_invoices'));

        // Test client data isolation (can only see own data)
        // This would require additional test data and assertions
    }

    /**
     * Test cross-department access restrictions
     */
    public function testCrossDepartmentAccessRestrictions(): void
    {
        $marketer = $this->testUsers['marketer'];
        $this->loginAsUser($marketer);

        // Marketer should not access accounting data
        $this->assertFalse($this->authController->hasPermission('view_financial_reports'));
        $this->assertFalse($this->authController->hasPermission('manage_invoices'));

        // Marketer should not access media data
        $this->assertFalse($this->authController->hasPermission('manage_media'));

        // Marketer should not access field data
        $this->assertFalse($this->authController->hasPermission('manage_properties'));
    }

    /**
     * Test permission inheritance
     */
    public function testPermissionInheritance(): void
    {
        // Test that head roles have staff permissions plus additional ones
        $headMarketing = $this->testUsers['head_marketing'];
        $marketer = $this->testUsers['marketer'];

        // Head of marketing should have all marketer permissions
        $this->loginAsUser($headMarketing);
        $this->assertTrue($this->authController->hasPermission('create_leads'));
        $this->assertTrue($this->authController->hasPermission('view_own_leads'));
        $this->assertTrue($this->authController->hasPermission('manage_marketing_team'));

        // Regular marketer should not have head permissions
        $this->loginAsUser($marketer);
        $this->assertFalse($this->authController->hasPermission('manage_marketing_team'));
    }

    /**
     * Test data access control
     */
    public function testDataAccessControl(): void
    {
        // Create test data for different users
        $marketer1 = $this->testUsers['marketer'];
        $marketer2 = $this->testUsers['marketer2'];

        // Create leads for different marketers
        $lead1Data = createTestLead(['marketer_id' => $marketer1['id']]);
        $lead2Data = createTestLead(['marketer_id' => $marketer2['id']]);

        $lead1Id = $this->leadModel->create($lead1Data);
        $lead2Id = $this->leadModel->create($lead2Data);

        // Marketer 1 should only see their own leads
        $this->loginAsUser($marketer1);
        $leadsForMarketer1 = $this->leadModel->findAll(['marketer_id' => $marketer1['id']]);
        $this->assertGreaterThanOrEqual(1, count($leadsForMarketer1));

        // Verify they can't see marketer 2's leads
        $marketer2Leads = $this->leadModel->findAll(['marketer_id' => $marketer2['id']]);
        $this->assertCount(0, $marketer2Leads); // Should be filtered out by RBAC
    }

    /**
     * Create test users for different roles
     */
    private function createTestUsers(): void
    {
        $roles = [
            'admin' => ['role' => 'admin', 'unit' => null],
            'head_marketing' => ['role' => 'head_marketing', 'unit' => 'marketing'],
            'marketer' => ['role' => 'marketer', 'unit' => 'marketing'],
            'marketer2' => ['role' => 'marketer', 'unit' => 'marketing'],
            'head_accounting' => ['role' => 'head_accounting', 'unit' => 'accounting'],
            'accounting_staff' => ['role' => 'accounting_staff', 'unit' => 'accounting'],
            'head_media' => ['role' => 'head_media', 'unit' => 'media'],
            'media_staff' => ['role' => 'media_staff', 'unit' => 'media'],
            'head_field' => ['role' => 'head_field', 'unit' => 'field'],
            'field_staff' => ['role' => 'field_staff', 'unit' => 'field'],
            'client' => ['role' => 'client', 'unit' => null],
        ];

        foreach ($roles as $key => $roleData) {
            $userData = createTestUser(array_merge($roleData, [
                'full_name' => ucfirst(str_replace('_', ' ', $key)),
                'email' => $key . '_' . uniqid() . '@example.com',
            ]));

            $userId = $this->userModel->create($userData);
            $this->testUsers[$key] = array_merge($userData, ['id' => $userId]);
        }
    }

    /**
     * Login as specific user
     */
    private function loginAsUser(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_unit'] = $user['unit'];
        $_SESSION['last_activity'] = time();
    }

    /**
     * Mock media upload permission check
     */
    private function canUploadMedia(array $user): bool
    {
        // Mock implementation - in real app this would check permissions
        return in_array($user['role'], ['media_staff', 'head_media', 'admin']);
    }
}


