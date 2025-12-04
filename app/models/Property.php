<?php
/**
 * Property Model
 * 
 * Handles property data operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;

class Property extends BaseModel
{
    protected $table = 'properties';
    protected $primaryKey = 'property_id';

    /**
     * Find properties by status
     * 
     * @param string $status
     * @return array
     */
    public function findByStatus(string $status): array
    {
        return $this->findAll(['status' => $status]);
    }

    /**
     * Find properties assigned to a marketer
     * 
     * @param int $marketerId
     * @return array
     */
    public function findByMarketer(int $marketerId): array
    {
        return $this->findAll(['assigned_to' => $marketerId]);
    }

    /**
     * Get property with images
     * 
     * @param int $propertyId
     * @return array|null
     */
    public function getWithImages(int $propertyId): ?array
    {
        $property = $this->find($propertyId);
        
        if (!$property) {
            return null;
        }

        // Get images
        $imageModel = new PropertyImage();
        $property['images'] = $imageModel->findByProperty($propertyId);
        $property['primary_image'] = $imageModel->getPrimary($propertyId);

        return $property;
    }

    /**
     * Approve property
     * 
     * @param int $propertyId
     * @param int $approvedBy
     * @return int Number of affected rows
     */
    public function approveProperty(int $propertyId, int $approvedBy): int
    {
        return $this->update($propertyId, [
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get pending approvals
     * 
     * @return array
     */
    public function getPendingApprovals(): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE approved_by IS NULL 
                ORDER BY created_at DESC";
        return $this->getDb()->fetchAll($sql);
    }

    /**
     * Search properties
     * 
     * @param string $searchTerm
     * @return array
     */
    public function search(string $searchTerm): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE title LIKE ? 
                   OR description LIKE ? 
                   OR location LIKE ?
                ORDER BY created_at DESC";
        $search = "%{$searchTerm}%";
        return $this->getDb()->fetchAll($sql, [$search, $search, $search]);
    }
}

