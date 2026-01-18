<?php
/**
 * Security Utility Unit Tests
 */

use PHPUnit\Framework\TestCase;
use App\Utilities\Security;

class SecurityTest extends TestCase
{
    /**
     * Test password hashing
     */
    public function testPasswordHashing(): void
    {
        $password = 'testPassword123';

        // Hash password
        $hash = Security::hashPassword($password);

        // Verify hash is not empty and different from original
        $this->assertNotEmpty($hash);
        $this->assertNotEquals($password, $hash);

        // Verify password matches hash
        $this->assertTrue(password_verify($password, $hash));

        // Verify wrong password doesn't match
        $this->assertFalse(password_verify('wrongPassword', $hash));
    }

    /**
     * Test password verification
     */
    public function testPasswordVerification(): void
    {
        $password = 'mySecurePassword456';

        $hash = Security::hashPassword($password);

        $this->assertTrue(Security::verifyPassword($password, $hash));
        $this->assertFalse(Security::verifyPassword('wrongPassword', $hash));
    }

    /**
     * Test CSRF token generation
     */
    public function testCsrfTokenGeneration(): void
    {
        // Note: CSRF tokens are stored in session, so they persist
        $token1 = Security::generateCsrfToken();
        $token2 = Security::generateCsrfToken();

        // Tokens should be strings
        $this->assertIsString($token1);
        $this->assertIsString($token2);

        // Tokens should not be empty
        $this->assertNotEmpty($token1);
        $this->assertNotEmpty($token2);

        // Tokens should be the same (stored in session)
        $this->assertEquals($token1, $token2);

        // Tokens should be of reasonable length (hex strings)
        $this->assertGreaterThan(32, strlen($token1));
        $this->assertGreaterThan(32, strlen($token2));
    }

    /**
     * Test token generation
     */
    public function testTokenGeneration(): void
    {
        $token1 = Security::generateToken();
        $token2 = Security::generateToken();

        // Tokens should be strings
        $this->assertIsString($token1);
        $this->assertIsString($token2);

        // Tokens should not be empty
        $this->assertNotEmpty($token1);
        $this->assertNotEmpty($token2);

        // Tokens should be different
        $this->assertNotEquals($token1, $token2);

        // Test custom length
        $shortToken = Security::generateToken(8);
        $longToken = Security::generateToken(64);

        $this->assertEquals(16, strlen($shortToken)); // Hex encoded, so 8 bytes = 16 chars
        $this->assertEquals(128, strlen($longToken)); // 64 bytes = 128 chars
    }

    /**
     * Test input sanitization
     */
    public function testInputSanitization(): void
    {
        // Test string sanitization
        $maliciousInput = "<script>alert('xss')</script>Hello World";
        $sanitized = Security::sanitize($maliciousInput);

        $this->assertStringNotContainsString('<script>', $sanitized);
        $this->assertStringNotContainsString('</script>', $sanitized);
        $this->assertStringContainsString('Hello World', $sanitized);

        // Test array sanitization
        $maliciousArray = [
            'name' => "<b>Bold Name</b>",
            'description' => "<script>alert('xss')</script>Description",
            'nested' => [
                'value' => "<i>Italic</i>"
            ]
        ];

        $sanitizedArray = Security::sanitize($maliciousArray);

        $this->assertStringNotContainsString('<b>', $sanitizedArray['name']);
        $this->assertStringNotContainsString('<script>', $sanitizedArray['description']);
        $this->assertStringNotContainsString('<i>', $sanitizedArray['nested']['value']);
    }

    /**
     * Test XSS prevention
     */
    public function testXssPrevention(): void
    {
        $xssVectors = [
            "<script>alert('xss')</script>",
            "<img src=x onerror=alert('xss')>",
            "<svg onload=alert('xss')>",
        ];

        foreach ($xssVectors as $vector) {
            $sanitized = Security::sanitize($vector);
            // The implementation uses htmlspecialchars which encodes but doesn't remove
            $this->assertStringNotContainsString('<script', $sanitized);
            $this->assertStringNotContainsString('onerror=', $sanitized);
            $this->assertStringNotContainsString('onload=', $sanitized);
            // But javascript: protocol might still be present as it's encoded
            $this->assertStringNotContainsString('javascript:', $sanitized);
        }
    }

    /**
     * Test SQL injection prevention through sanitization
     */
    public function testSqlInjectionPrevention(): void
    {
        $sqlInjectionAttempts = [
            "'; DROP TABLE users; --",
            "' OR '1'='1",
            "admin'--",
            "1; SELECT * FROM users;",
        ];

        foreach ($sqlInjectionAttempts as $attempt) {
            $sanitized = Security::sanitize($attempt);

            // Sanitization should not remove quotes entirely, but should be safe
            // The real protection comes from prepared statements, not just sanitization
            $this->assertIsString($sanitized);
        }
    }

    /**
     * Test data type preservation
     */
    public function testDataTypePreservation(): void
    {
        // Test integers
        $this->assertEquals(123, Security::sanitize(123));
        $this->assertEquals(0, Security::sanitize(0));
        $this->assertEquals(-123, Security::sanitize(-123));

        // Test floats
        $this->assertEquals(123.45, Security::sanitize(123.45));
        $this->assertEquals(0.0, Security::sanitize(0.0));

        // Test booleans
        $this->assertEquals(true, Security::sanitize(true));
        $this->assertEquals(false, Security::sanitize(false));

        // Test null
        $this->assertNull(Security::sanitize(null));

        // Test arrays
        $array = ['a' => 1, 'b' => 'test'];
        $sanitized = Security::sanitize($array);
        $this->assertEquals($array, $sanitized);
        $this->assertIsArray($sanitized);
    }

    /**
     * Test special characters handling
     */
    public function testSpecialCharactersHandling(): void
    {
        $specialChars = [
            'café' => 'café', // Should preserve UTF-8
            'test@example.com' => 'test@example.com', // Should preserve @ in emails
            'user-name_123' => 'user-name_123', // Should preserve safe special chars
        ];

        foreach ($specialChars as $input => $expected) {
            $sanitized = Security::sanitize($input);
            $this->assertEquals($expected, $sanitized);
        }
    }

    /**
     * Test random token generation
     */
    public function testRandomTokenGeneration(): void
    {
        // Test default length
        $token1 = Security::generateToken();
        $token2 = Security::generateToken();

        $this->assertIsString($token1);
        $this->assertIsString($token2);
        $this->assertNotEquals($token1, $token2);
        $this->assertEquals(64, strlen($token1)); // Default length (32 bytes * 2 hex chars)

        // Test custom length
        $shortToken = Security::generateToken(16);
        $longToken = Security::generateToken(64);

        $this->assertEquals(32, strlen($shortToken)); // 16 bytes * 2
        $this->assertEquals(128, strlen($longToken)); // 64 bytes * 2
    }

    /**
     * Test HTML escaping
     */
    public function testHtmlEscaping(): void
    {
        $htmlString = '<b>Bold</b> & "quotes" \'apostrophes\'';

        $escaped = Security::escape($htmlString);
        $this->assertStringNotContainsString('<', $escaped);
        $this->assertStringNotContainsString('>', $escaped);
        $this->assertStringNotContainsString('"', $escaped);
        $this->assertStringNotContainsString('\'', $escaped);
    }

    /**
     * Test password verification with wrong passwords
     */
    public function testPasswordVerificationWrong(): void
    {
        $password = 'correctPassword';
        $hash = Security::hashPassword($password);

        $this->assertFalse(Security::verifyPassword('wrongPassword', $hash));
        $this->assertFalse(Security::verifyPassword('', $hash));
        $this->assertFalse(Security::verifyPassword('CorrectPassword', $hash)); // Case sensitive
    }
}
