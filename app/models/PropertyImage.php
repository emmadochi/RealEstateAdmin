<?php
/**
 * Property Image Model
 * 
 * Handles property image operations
 */

namespace App\Models;

use App\Core\BaseModel;

class PropertyImage extends BaseModel
{
    protected $table = 'property_images';
    protected $primaryKey = 'image_id';

    /**
     * Find images by property ID
     * 
     * @param int $propertyId
     * @return array
     */
    public function findByProperty(int $propertyId): array
    {
        return $this->findAll(['property_id' => $propertyId], 'created_at ASC');
    }

    /**
     * Get primary image for property
     * 
     * @param int $propertyId
     * @return array|null
     */
    public function getPrimary(int $propertyId): ?array
    {
        return $this->findOne(['property_id' => $propertyId, 'is_primary' => 1]);
    }

    /**
     * Set primary image
     * 
     * @param int $imageId
     * @param int $propertyId
     * @return void
     */
    public function setPrimary(int $imageId, int $propertyId): void
    {
        // Remove primary flag from all images of this property
        $this->getDb()->update(
            $this->table,
            ['is_primary' => 0],
            "property_id = ?",
            [$propertyId]
        );

        // Set this image as primary
        $this->update($imageId, ['is_primary' => 1]);
    }

    /**
     * Delete image
     * 
     * @param int $imageId
     * @return int Number of affected rows
     */
    public function deleteImage(int $imageId): int
    {
        $image = $this->find($imageId);
        if ($image && file_exists(__DIR__ . '/../../uploads/images/' . $image['file_path'])) {
            unlink(__DIR__ . '/../../uploads/images/' . $image['file_path']);
        }
        return $this->delete($imageId);
    }
}

