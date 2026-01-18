<?php
/**
 * FileUpload Utility Unit Tests
 */

use PHPUnit\Framework\TestCase;
use App\Utilities\FileUpload;

class FileUploadTest extends TestCase
{
    private FileUpload $fileUpload;
    private string $testUploadDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testUploadDir = APP_ROOT . '/storage/test_uploads/';
        if (!is_dir($this->testUploadDir)) {
            mkdir($this->testUploadDir, 0755, true);
        }

        $this->fileUpload = new FileUpload([
            'upload_dir' => $this->testUploadDir,
            'max_file_size' => 5 * 1024 * 1024, // 5MB
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf'],
            'allowed_mime_types' => ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'],
        ]);
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        // Clean up test files
        $files = glob($this->testUploadDir . '*');
        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== '.gitkeep') {
                unlink($file);
            }
        }
    }

    /**
     * Test file validation - valid file
     */
    public function testValidFileValidation(): void
    {
        $mockFile = $this->createMockUploadedFile('test.jpg', 'image/jpeg', 1024);

        $result = $this->fileUpload->validateFile($mockFile);

        $this->assertTrue($result['valid']);
        $this->assertEmpty($result['errors']);
    }

    /**
     * Test file validation - invalid extension
     */
    public function testInvalidExtensionValidation(): void
    {
        $mockFile = $this->createMockUploadedFile('test.exe', 'application/octet-stream', 1024);

        $result = $this->fileUpload->validateFile($mockFile);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
        $this->assertStringContains('extension', strtolower($result['errors'][0]));
    }

    /**
     * Test file validation - invalid MIME type
     */
    public function testInvalidMimeTypeValidation(): void
    {
        $mockFile = $this->createMockUploadedFile('test.jpg', 'text/plain', 1024);

        $result = $this->fileUpload->validateFile($mockFile);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
        $this->assertStringContains('type', strtolower($result['errors'][0]));
    }

    /**
     * Test file validation - file too large
     */
    public function testFileTooLargeValidation(): void
    {
        $largeSize = 10 * 1024 * 1024; // 10MB (over 5MB limit)
        $mockFile = $this->createMockUploadedFile('large.jpg', 'image/jpeg', $largeSize);

        $result = $this->fileUpload->validateFile($mockFile);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
        $this->assertStringContains('size', strtolower($result['errors'][0]));
    }

    /**
     * Test file validation - empty file
     */
    public function testEmptyFileValidation(): void
    {
        $mockFile = $this->createMockUploadedFile('empty.jpg', 'image/jpeg', 0);

        $result = $this->fileUpload->validateFile($mockFile);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
        $this->assertStringContains('empty', strtolower($result['errors'][0]));
    }

    /**
     * Test file upload simulation
     */
    public function testFileUploadSimulation(): void
    {
        // Create a temporary file for testing
        $tempFile = tempnam(sys_get_temp_dir(), 'test_upload');
        file_put_contents($tempFile, 'test file content');

        $mockFile = [
            'name' => 'test_upload.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => $tempFile,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($tempFile),
        ];

        // Test upload processing (this would normally move the file)
        $result = $this->fileUpload->processUpload($mockFile, 'test_file.jpg');

        // In test environment, we can't actually move files, but we can test validation
        $this->assertIsArray($result);

        // Clean up
        unlink($tempFile);
    }

    /**
     * Test filename sanitization
     */
    public function testFilenameSanitization(): void
    {
        $unsafeNames = [
            '../../../etc/passwd',
            'file with spaces and symbols !@#$%^&*()',
            'file<with>tags',
            'file:with:colons',
            'file|with|pipes',
            'file"with"quotes',
            'file\'with\'quotes',
        ];

        $expectedSafeNames = [
            'etcpasswd',
            'file_with_spaces_and_symbols___________',
            'filewithtags',
            'filewithcolons',
            'filewithpipes',
            'filewithquotes',
            'filewithquotes',
        ];

        foreach ($unsafeNames as $index => $unsafeName) {
            $safeName = $this->fileUpload->sanitizeFilename($unsafeName);
            $this->assertEquals($expectedSafeNames[$index], $safeName);
        }
    }

    /**
     * Test unique filename generation
     */
    public function testUniqueFilenameGeneration(): void
    {
        $originalName = 'test.jpg';

        $unique1 = $this->fileUpload->generateUniqueFilename($originalName);
        $unique2 = $this->fileUpload->generateUniqueFilename($originalName);

        $this->assertNotEquals($unique1, $unique2);
        $this->assertStringEndsWith('.jpg', $unique1);
        $this->assertStringEndsWith('.jpg', $unique2);

        // Should contain timestamp or random component
        $this->assertNotEquals('test.jpg', $unique1);
        $this->assertNotEquals('test.jpg', $unique2);
    }

    /**
     * Test file type detection
     */
    public function testFileTypeDetection(): void
    {
        $testCases = [
            'image/jpeg' => 'image',
            'image/png' => 'image',
            'image/gif' => 'image',
            'application/pdf' => 'document',
            'text/plain' => 'document',
            'video/mp4' => 'video',
            'audio/mpeg' => 'audio',
        ];

        foreach ($testCases as $mimeType => $expectedType) {
            $detectedType = $this->fileUpload->getFileType($mimeType);
            $this->assertEquals($expectedType, $detectedType);
        }
    }

    /**
     * Test configuration validation
     */
    public function testConfigurationValidation(): void
    {
        // Test with valid configuration
        $validConfig = [
            'upload_dir' => '/tmp/uploads',
            'max_file_size' => 1024 * 1024,
            'allowed_extensions' => ['jpg', 'png'],
            'allowed_mime_types' => ['image/jpeg', 'image/png'],
        ];

        $upload = new FileUpload($validConfig);
        $this->assertInstanceOf(FileUpload::class, $upload);

        // Test with invalid configuration
        $invalidConfig = [
            'upload_dir' => '/nonexistent/directory',
            'max_file_size' => -1, // Invalid
            'allowed_extensions' => [], // Empty
        ];

        $this->expectException(\InvalidArgumentException::class);
        new FileUpload($invalidConfig);
    }

    /**
     * Test batch file processing
     */
    public function testBatchFileProcessing(): void
    {
        $mockFiles = [
            $this->createMockUploadedFile('file1.jpg', 'image/jpeg', 1024),
            $this->createMockUploadedFile('file2.png', 'image/png', 2048),
            $this->createMockUploadedFile('file3.exe', 'application/octet-stream', 512), // Invalid
        ];

        $results = $this->fileUpload->validateBatch($mockFiles);

        $this->assertIsArray($results);
        $this->assertCount(3, $results);

        // First two should be valid, third should be invalid
        $this->assertTrue($results[0]['valid']);
        $this->assertTrue($results[1]['valid']);
        $this->assertFalse($results[2]['valid']);
    }

    /**
     * Test upload directory creation
     */
    public function testUploadDirectoryCreation(): void
    {
        $nestedDir = $this->testUploadDir . 'nested/test/';
        $upload = new FileUpload(['upload_dir' => $nestedDir]);

        // Should create directory if it doesn't exist
        $this->assertTrue(is_dir($nestedDir) || $upload->ensureUploadDirectory());

        // Clean up
        if (is_dir($nestedDir)) {
            rmdir($nestedDir);
            rmdir(dirname($nestedDir));
        }
    }

    /**
     * Test file size formatting
     */
    public function testFileSizeFormatting(): void
    {
        $testCases = [
            512 => '512 B',
            1024 => '1.00 KB',
            1536 => '1.50 KB',
            1048576 => '1.00 MB',
            2147483648 => '2.00 GB',
        ];

        foreach ($testCases as $bytes => $expected) {
            $formatted = $this->fileUpload->formatFileSize($bytes);
            $this->assertEquals($expected, $formatted);
        }
    }

    /**
     * Helper method to create mock uploaded file
     */
    private function createMockUploadedFile(string $name, string $mimeType, int $size): array
    {
        return [
            'name' => $name,
            'type' => $mimeType,
            'tmp_name' => '/tmp/' . uniqid(),
            'error' => UPLOAD_ERR_OK,
            'size' => $size,
        ];
    }

    /**
     * Test error handling
     */
    public function testErrorHandling(): void
    {
        // Test with invalid file array
        $invalidFile = [
            'name' => null,
            'type' => null,
            'tmp_name' => null,
            'error' => UPLOAD_ERR_NO_FILE,
            'size' => 0,
        ];

        $result = $this->fileUpload->validateFile($invalidFile);

        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
    }
}


