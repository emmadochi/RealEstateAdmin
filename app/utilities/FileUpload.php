<?php
/**
 * File Upload Utility Class
 * 
 * Handles secure file uploads for images, documents, and media
 * Reusable across all modules
 */

namespace App\Utilities;

use Exception;

class FileUpload
{
    private $config;
    private $allowedTypes = [];
    private $maxSize;
    private $uploadPath;

    public function __construct(string $type = 'image')
    {
        $this->config = require __DIR__ . '/../../config/config.php';
        $this->maxSize = $this->config['upload_max_size'];
        $this->setAllowedTypes($type);
    }

    /**
     * Set allowed file types based on upload type
     * 
     * @param string $type image, document, media
     * @return void
     */
    private function setAllowedTypes(string $type): void
    {
        switch ($type) {
            case 'image':
                $this->allowedTypes = $this->config['allowed_image_types'];
                // Store images inside the public folder so they can be served directly by the web server
                $this->uploadPath = __DIR__ . '/../../public/uploads/images/';
                break;
            case 'document':
                $this->allowedTypes = array_merge(
                    $this->config['allowed_document_types'],
                    ['text/csv', 'application/csv', 'text/plain']
                );
                $this->uploadPath = __DIR__ . '/../../public/uploads/documents/';
                break;
            case 'media':
                $this->allowedTypes = array_merge(
                    $this->config['allowed_image_types'],
                    ['video/mp4', 'video/quicktime', 'video/x-msvideo']
                );
                $this->uploadPath = __DIR__ . '/../../public/uploads/media/';
                break;
            default:
                $this->allowedTypes = $this->config['allowed_image_types'];
                $this->uploadPath = __DIR__ . '/../../public/uploads/images/';
        }
    }

    /**
     * Upload file
     * 
     * @param array $file $_FILES array element
     * @param string|null $customName Custom filename (without extension)
     * @return string|false Filename on success, false on failure
     */
    public function upload(array $file, ?string $customName = null)
    {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new Exception("No file uploaded or invalid upload.");
        }

        // Validate file
        $this->validateFile($file);

        // Generate unique filename
        $extension = $this->getExtension($file['name']);
        $filename = $customName ?: $this->generateUniqueName();
        $filename .= '.' . $extension;
        $filepath = $this->uploadPath . $filename;

        // Create directory if it doesn't exist
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception("Failed to move uploaded file.");
        }

        // If image, optionally resize (only if GD extension is available)
        if (strpos($file['type'], 'image/') === 0 && extension_loaded('gd')) {
            $this->resizeImageIfNeeded($filepath);
        }

        return $filename;
    }

    /**
     * Upload multiple files
     * 
     * @param array $files $_FILES array
     * @return array Array of filenames
     */
    public function uploadMultiple(array $files): array
    {
        $uploaded = [];
        
        if (isset($files['name']) && is_array($files['name'])) {
            // Multiple files
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                $file = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];
                
                if ($file['error'] === UPLOAD_ERR_OK) {
                    try {
                        $uploaded[] = $this->upload($file);
                    } catch (Exception $e) {
                        // Log error but continue with other files
                        error_log("Upload error: " . $e->getMessage());
                    }
                }
            }
        } else {
            // Single file
            if ($files['error'] === UPLOAD_ERR_OK) {
                $uploaded[] = $this->upload($files);
            }
        }

        return $uploaded;
    }

    /**
     * Validate uploaded file
     * 
     * @param array $file
     * @return void
     * @throws Exception
     */
    private function validateFile(array $file): void
    {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload error: " . $this->getUploadErrorMessage($file['error']));
        }

        // Check file size
        if ($file['size'] > $this->maxSize) {
            throw new Exception("File size exceeds maximum allowed size.");
        }

        // Check file type
        if (!in_array($file['type'], $this->allowedTypes)) {
            throw new Exception("File type not allowed. Allowed types: " . implode(', ', $this->allowedTypes));
        }

        // Additional security: check file extension
        $extension = strtolower($this->getExtension($file['name']));
        $allowedExtensions = [
            'jpg', 'jpeg', 'png', 'gif', 'webp',
            'pdf', 'doc', 'docx', 'dot', 'dotx', 'dotm',
            'xls', 'xlsx', 'xlsm', 'xlt', 'xltx', 'xltm',
            'ppt', 'pptx', 'pptm', 'pot', 'potx', 'potm', 'pps', 'ppsx', 'ppsm',
            'mp4', 'mov', 'avi',
            'csv', 'txt'
        ];
        if (!in_array($extension, $allowedExtensions)) {
            throw new Exception("File extension not allowed.");
        }
    }

    /**
     * Get file extension
     * 
     * @param string $filename
     * @return string
     */
    private function getExtension(string $filename): string
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    /**
     * Generate unique filename
     * 
     * @return string
     */
    private function generateUniqueName(): string
    {
        return uniqid('file_', true) . '_' . time();
    }

    /**
     * Resize image if needed
     * 
     * @param string $filepath
     * @param int $maxWidth
     * @param int $maxHeight
     * @return void
     */
    private function resizeImageIfNeeded(string $filepath, int $maxWidth = 1920, int $maxHeight = 1080): void
    {
        // Check if GD extension is available
        if (!extension_loaded('gd')) {
            return; // GD not available, skip resizing
        }

        $imageInfo = getimagesize($filepath);
        if (!$imageInfo) {
            return;
        }

        [$width, $height, $type] = $imageInfo;

        if ($width <= $maxWidth && $height <= $maxHeight) {
            return; // No resize needed
        }

        // Calculate new dimensions
        $ratio = min($maxWidth / $width, $maxHeight / $height);
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);

        // Create image resource
        $source = null;
        switch ($type) {
            case IMAGETYPE_JPEG:
                if (function_exists('imagecreatefromjpeg')) {
                    $source = imagecreatefromjpeg($filepath);
                }
                break;
            case IMAGETYPE_PNG:
                if (function_exists('imagecreatefrompng')) {
                    $source = imagecreatefrompng($filepath);
                }
                break;
            case IMAGETYPE_GIF:
                if (function_exists('imagecreatefromgif')) {
                    $source = imagecreatefromgif($filepath);
                }
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagecreatefromwebp')) {
                    $source = imagecreatefromwebp($filepath);
                }
                break;
            default:
                return; // Unsupported type
        }

        if (!$source) {
            return;
        }

        // Create resized image
        if (!function_exists('imagecreatetruecolor')) {
            imagedestroy($source);
            return;
        }
        
        $destination = imagecreatetruecolor($newWidth, $newHeight);
        if (!$destination) {
            imagedestroy($source);
            return;
        }
        
        // Preserve transparency for PNG and GIF
        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_GIF) {
            if (function_exists('imagealphablending')) {
                imagealphablending($destination, false);
            }
            if (function_exists('imagesavealpha')) {
                imagesavealpha($destination, true);
            }
            if (function_exists('imagecolorallocatealpha') && function_exists('imagefilledrectangle')) {
                $transparent = imagecolorallocatealpha($destination, 255, 255, 255, 127);
                imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
            }
        }

        if (function_exists('imagecopyresampled')) {
            imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        } else {
            imagedestroy($source);
            imagedestroy($destination);
            return;
        }

        // Save resized image
        switch ($type) {
            case IMAGETYPE_JPEG:
                if (function_exists('imagejpeg')) {
                    imagejpeg($destination, $filepath, 85);
                }
                break;
            case IMAGETYPE_PNG:
                if (function_exists('imagepng')) {
                    imagepng($destination, $filepath, 8);
                }
                break;
            case IMAGETYPE_GIF:
                if (function_exists('imagegif')) {
                    imagegif($destination, $filepath);
                }
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagewebp')) {
                    imagewebp($destination, $filepath, 85);
                }
                break;
        }

        if (function_exists('imagedestroy')) {
            imagedestroy($source);
            imagedestroy($destination);
        }
    }

    /**
     * Get upload error message
     * 
     * @param int $errorCode
     * @return string
     */
    private function getUploadErrorMessage(int $errorCode): string
    {
        return match($errorCode) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "File too large.",
            UPLOAD_ERR_PARTIAL => "File partially uploaded.",
            UPLOAD_ERR_NO_FILE => "No file uploaded.",
            UPLOAD_ERR_NO_TMP_DIR => "Missing temporary folder.",
            UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk.",
            UPLOAD_ERR_EXTENSION => "File upload stopped by extension.",
            default => "Unknown upload error.",
        };
    }

    /**
     * Delete file
     * 
     * @param string $filename
     * @return bool
     */
    public function delete(string $filename): bool
    {
        $filepath = $this->uploadPath . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }
}

