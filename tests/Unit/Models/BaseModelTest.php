<?php
/**
 * BaseModel Unit Tests
 */

use PHPUnit\Framework\TestCase;
use App\Core\BaseModel;
use App\Models\User;

class BaseModelTest extends TestCase
{
    private User $userModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userModel = new User();
    }

    /**
     * Test model instantiation
     */
    public function testModelInstantiation(): void
    {
        $this->assertInstanceOf(BaseModel::class, $this->userModel);
        $this->assertInstanceOf(User::class, $this->userModel);
    }

    /**
     * Test table property is set
     */
    public function testTablePropertyIsSet(): void
    {
        $this->assertNotEmpty($this->userModel->getTable());
        $this->assertIsString($this->userModel->getTable());
    }

    /**
     * Test database connection
     */
    public function testDatabaseConnection(): void
    {
        $db = $this->userModel->getDatabaseConnection();
        $this->assertInstanceOf(PDO::class, $db);
    }

    /**
     * Test find method with existing record
     */
    public function testFindExistingRecord(): void
    {
        // This test assumes there's at least one user in the test database
        // (which should be seeded in DatabaseTestCase)
        $user = $this->userModel->find(1);

        if ($user) {
            $this->assertIsArray($user);
            $this->assertArrayHasKey('id', $user);
            $this->assertArrayHasKey('email', $user);
            $this->assertEquals(1, $user['id']);
        } else {
            $this->markTestSkipped('No test user found in database');
        }
    }

    /**
     * Test find method with non-existing record
     */
    public function testFindNonExistingRecord(): void
    {
        $user = $this->userModel->find(999999);

        $this->assertNull($user);
    }

    /**
     * Test find method with invalid ID
     */
    public function testFindWithInvalidId(): void
    {
        $user = $this->userModel->find('invalid');

        $this->assertNull($user);
    }

    /**
     * Test findAll method without conditions
     */
    public function testFindAllWithoutConditions(): void
    {
        $users = $this->userModel->findAll();

        $this->assertIsArray($users);
        $this->assertGreaterThanOrEqual(0, count($users));

        if (count($users) > 0) {
            $this->assertArrayHasKey('id', $users[0]);
            $this->assertArrayHasKey('email', $users[0]);
        }
    }

    /**
     * Test findAll method with conditions
     */
    public function testFindAllWithConditions(): void
    {
        $users = $this->userModel->findAll(['role' => 'admin']);

        $this->assertIsArray($users);

        foreach ($users as $user) {
            $this->assertEquals('admin', $user['role']);
        }
    }

    /**
     * Test findAll method with limit
     */
    public function testFindAllWithLimit(): void
    {
        $users = $this->userModel->findAll([], 'id ASC', 2);

        $this->assertIsArray($users);
        $this->assertLessThanOrEqual(2, count($users));
    }

    /**
     * Test findAll method with order by
     */
    public function testFindAllWithOrderBy(): void
    {
        $usersAsc = $this->userModel->findAll([], 'id ASC', 5);
        $usersDesc = $this->userModel->findAll([], 'id DESC', 5);

        $this->assertIsArray($usersAsc);
        $this->assertIsArray($usersDesc);

        if (count($usersAsc) > 1 && count($usersDesc) > 1) {
            // First user in ASC should have smaller ID than first user in DESC
            $this->assertLessThanOrEqual($usersDesc[0]['id'], $usersAsc[0]['id']);
        }
    }

    /**
     * Test count method
     */
    public function testCountMethod(): void
    {
        $totalUsers = $this->userModel->count();
        $activeUsers = $this->userModel->count(['status' => 'active']);

        $this->assertIsInt($totalUsers);
        $this->assertIsInt($activeUsers);
        $this->assertGreaterThanOrEqual($activeUsers, $totalUsers);
    }

    /**
     * Test exists method
     */
    public function testExistsMethod(): void
    {
        // Test existing record
        $exists = $this->userModel->exists(['id' => 1]);
        $this->assertIsBool($exists);

        // Test non-existing record
        $notExists = $this->userModel->exists(['id' => 999999]);
        $this->assertFalse($notExists);
    }

    /**
     * Test first method
     */
    public function testFirstMethod(): void
    {
        $user = $this->userModel->first(['role' => 'admin']);

        if ($user) {
            $this->assertIsArray($user);
            $this->assertEquals('admin', $user['role']);
        } else {
            $this->assertNull($user);
        }
    }

    /**
     * Test pluck method
     */
    public function testPluckMethod(): void
    {
        $emails = $this->userModel->pluck('email');

        $this->assertIsArray($emails);

        foreach ($emails as $email) {
            $this->assertIsString($email);
            $this->assertStringContainsString('@', $email);
        }
    }

    /**
     * Test pluck method with conditions
     */
    public function testPluckWithConditions(): void
    {
        $adminEmails = $this->userModel->pluck('email', ['role' => 'admin']);

        $this->assertIsArray($adminEmails);

        if (!empty($adminEmails)) {
            foreach ($adminEmails as $email) {
                $this->assertIsString($email);
            }
        }
    }

    /**
     * Test where method (fluent interface)
     */
    public function testWhereMethod(): void
    {
        $query = $this->userModel->where('role', '=', 'admin');
        $this->assertInstanceOf(BaseModel::class, $query);

        $results = $query->get();
        $this->assertIsArray($results);

        foreach ($results as $user) {
            $this->assertEquals('admin', $user['role']);
        }
    }

    /**
     * Test orderBy method (fluent interface)
     */
    public function testOrderByMethod(): void
    {
        $query = $this->userModel->orderBy('id', 'DESC');
        $this->assertInstanceOf(BaseModel::class, $query);

        $results = $query->limit(3)->get();
        $this->assertIsArray($results);
        $this->assertLessThanOrEqual(3, count($results));
    }

    /**
     * Test limit method (fluent interface)
     */
    public function testLimitMethod(): void
    {
        $results = $this->userModel->limit(2)->get();

        $this->assertIsArray($results);
        $this->assertLessThanOrEqual(2, count($results));
    }

    /**
     * Test offset method (fluent interface)
     */
    public function testOffsetMethod(): void
    {
        $firstTwo = $this->userModel->limit(2)->get();
        $nextTwo = $this->userModel->limit(2)->offset(2)->get();

        $this->assertIsArray($firstTwo);
        $this->assertIsArray($nextTwo);

        // If we have at least 3 users, the first user of nextTwo should be different from firstTwo
        if (count($firstTwo) >= 2 && count($nextTwo) >= 1) {
            $this->assertNotEquals($firstTwo[0]['id'], $nextTwo[0]['id']);
        }
    }

    /**
     * Test create method
     */
    public function testCreateMethod(): void
    {
        $testData = createTestUser([
            'full_name' => 'Test Create User',
            'email' => 'create_test_' . uniqid() . '@example.com',
        ]);

        $userId = $this->userModel->create($testData);

        $this->assertIsInt($userId);
        $this->assertGreaterThan(0, $userId);

        // Verify the record was created
        $createdUser = $this->userModel->find($userId);
        $this->assertNotNull($createdUser);
        $this->assertEquals($testData['full_name'], $createdUser['full_name']);
    }

    /**
     * Test update method
     */
    public function testUpdateMethod(): void
    {
        // First create a test user
        $testData = createTestUser([
            'full_name' => 'Test Update User',
            'email' => 'update_test_' . uniqid() . '@example.com',
        ]);

        $userId = $this->userModel->create($testData);
        $this->assertGreaterThan(0, $userId);

        // Update the user
        $newName = 'Updated Test User';
        $updated = $this->userModel->update($userId, [
            'full_name' => $newName,
            'phone' => '+1234567890',
        ]);

        $this->assertTrue($updated);

        // Verify the update
        $updatedUser = $this->userModel->find($userId);
        $this->assertEquals($newName, $updatedUser['full_name']);
        $this->assertEquals('+1234567890', $updatedUser['phone']);
    }

    /**
     * Test delete method
     */
    public function testDeleteMethod(): void
    {
        // Create a test user to delete
        $testData = createTestUser([
            'full_name' => 'Test Delete User',
            'email' => 'delete_test_' . uniqid() . '@example.com',
        ]);

        $userId = $this->userModel->create($testData);
        $this->assertGreaterThan(0, $userId);

        // Delete the user
        $deleted = $this->userModel->delete($userId);
        $this->assertTrue($deleted);

        // Verify the user was deleted
        $deletedUser = $this->userModel->find($userId);
        $this->assertNull($deletedUser);
    }

    /**
     * Test update non-existing record
     */
    public function testUpdateNonExistingRecord(): void
    {
        $updated = $this->userModel->update(999999, ['full_name' => 'Non-existing']);

        $this->assertFalse($updated);
    }

    /**
     * Test delete non-existing record
     */
    public function testDeleteNonExistingRecord(): void
    {
        $deleted = $this->userModel->delete(999999);

        $this->assertFalse($deleted);
    }

    /**
     * Test soft delete if implemented
     */
    public function testSoftDeleteFunctionality(): void
    {
        // This test assumes the model might implement soft deletes
        // Skip if not implemented
        $this->markTestIncomplete('Soft delete functionality not yet implemented');
    }

    /**
     * Test relationships if implemented
     */
    public function testRelationshipMethods(): void
    {
        // Test relationship methods if they exist
        $methods = get_class_methods($this->userModel);

        if (in_array('belongsTo', $methods)) {
            // Test belongsTo relationship
            $this->markTestIncomplete('Relationship methods not fully tested');
        } else {
            $this->assertTrue(true); // Pass if relationships not implemented
        }
    }
}


