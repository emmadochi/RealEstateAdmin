<?php
/**
 * OfficeDocument Model
 *
 * Handles storage and retrieval of uploaded office documents.
 */

namespace App\Models;

use App\Core\BaseModel;

class OfficeDocument extends BaseModel
{
    protected $table = 'office_documents';
    protected $primaryKey = 'id';

    /**
     * Get latest documents with optional limit.
     *
     * @param int $limit
     * @return array
     */
    public function getLatest(int $limit = 50): array
    {
        return $this->findAll([], 'created_at DESC', $limit);
    }

    /**
     * Find documents uploaded by a specific user.
     *
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public function findByUploader(int $userId, int $limit = 50): array
    {
        return $this->findAll(['uploaded_by' => $userId], 'created_at DESC', $limit);
    }

    /**
     * Search documents by title or file_name (simple LIKE search).
     *
     * @param string $term
     * @param int|null $uploadedBy
     * @return array
     */
    public function search(string $term, ?int $uploadedBy = null): array
    {
        $db = $this->getDb();
        $connection = $db->getConnection();
        $like = '%' . $connection->real_escape_string($term) . '%';

        $sql = "SELECT * FROM {$this->table} WHERE (title LIKE ? OR file_name LIKE ?)";
        $params = [$like, $like];

        if ($uploadedBy !== null) {
            $sql .= " AND uploaded_by = ?";
            $params[] = $uploadedBy;
        }

        $sql .= " ORDER BY created_at DESC";

        return $db->fetchAll($sql, $params);
    }
}


